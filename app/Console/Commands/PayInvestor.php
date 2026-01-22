<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Coin;
use App\Models\User;
use App\Models\AgToken;
use App\Mail\AdminMail;
use App\Models\Investment;
use Illuminate\Console\Command;
use App\Models\ReferralCommission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvestorWasPaidTodayMail;
use App\Mail\InvestorPaymentCompletedMail;
use App\Mail\PartnersPaymentCompletedMail;

class PayInvestor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pay:investor';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This commands automatically pays investor roi once payement due date is reached';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $paidInvestments = [];
        
        DB::transaction(function () use (&$paidInvestments) {
            $activeInvestments = Investment::where('status', investmentStatuses()['active'])->get();

            foreach ($activeInvestments as $investment) {
                $startDate = Carbon::parse($investment->start_date);
                $investmentEndDate = Carbon::parse($investment->investment_end_date)->startOfDay();
                $today = Carbon::today();
                $nextPaymentDate = $investment->next_payment_date ? Carbon::parse($investment->next_payment_date)->startOfDay() : $startDate->copy()->addDay();
                $lastPaymentDate = $investment->last_payment_date ? Carbon::parse($investment->last_payment_date)->startOfDay() : null;

                // Check if today is the payment date and payment hasn't been made today
                // Compare dates only (not datetime) to ensure it works regardless of time of day
                $shouldPayToday = ($today->toDateString() >= $nextPaymentDate->toDateString()) && ($lastPaymentDate === null || $lastPaymentDate->toDateString() != $today->toDateString());
                $isLastDay = $today->eq($investmentEndDate);
                $hasEnded = $today->gt($investmentEndDate);
                
                // If investment has ended (past the end date), close it and return capital
                if ($hasEnded && $investment->status === investmentStatuses()['active']) {
                    $coinInvested = Coin::where('user_id', $investment->user_id)
                        ->where('company_wallet_id', $investment->company_wallet_id)
                        ->first();
                    
                    if ($coinInvested) {
                        // Return capital to coin wallet
                        $coinInvested->update([
                            'balance' => $coinInvested->balance + $investment->amount
                        ]);
                        
                        // Return capital to account balance
                        $investment->user->account->update([
                            'balance' => $investment->user->account->balance + $investment->amount,
                        ]);
                    }
                    
                    // Close the investment
                    $investment->update([
                        'status' => investmentStatuses()['closed']
                    ]);
                    
                    continue;
                }

                // Check if today is the payment date (including the last day)
                if ($shouldPayToday || $isLastDay) {
                    $coinInvested = Coin::where('user_id', $investment->user_id)
                        ->where('company_wallet_id', $investment->company_wallet_id)
                        ->first();

                    if (!$coinInvested) {
                        continue;
                    }

                    // Use the stored ROI value which already includes the no-withdrawal bonus
                    // The bonus was calculated and stored when the investment was created
                    $totalDailyReturn = floatval($investment->roi);
                    
                    // Get user account (still needed for other operations)
                    $account = $investment->user->account;

                    // Update coin balance
                    $coinInvested->update([
                        'balance' => $coinInvested->balance + $totalDailyReturn
                    ]);

                    // Update account balance
                    $account->update([
                        'balance' => $account->balance + $totalDailyReturn,
                        'earned_total' => $account->earned_total + $totalDailyReturn
                    ]);
                    
                    // Note: AG tokens for no-withdrawal bonus are now given when investment is created,
                    // not during daily payments. This was moved to InvestmentService.

                    // Update last payment date
                    $investment->update([
                        'last_payment_date' => Carbon::today(),
                        'next_payment_date' => Carbon::tomorrow(),
                        'working_days_paid' => $investment->working_days_paid + 1
                    ]);
                    
                    // If today is the last day (investment_end_date), also return capital and close investment
                    if ($isLastDay) {
                        // Return capital to coin wallet
                        $coinInvested->update([
                            'balance' => $coinInvested->balance + $investment->amount
                        ]);
                        
                        // Return capital to account balance
                        $account->update([
                            'balance' => $account->balance + $investment->amount,
                        ]);
                        
                        // Close the investment
                        $investment->update([
                            'status' => investmentStatuses()['closed']
                        ]);
                    }

                    // Store investment details for email sending after transaction commits
                    $paidInvestments[] = [
                        'user_id' => $investment->user_id,
                        'user_email' => $investment->user->email,
                        'user_name' => $investment->user->name,
                        'roi' => $totalDailyReturn,
                        'coin' => $investment->companyWallet->coin,
                    ];

                    // Admin email notification removed - users are the only ones receiving ROI payment emails
                    // $data = ['subject' => 'New Payment Notification', 'name' => $investment->user->name, 'roi' => $totalDailyReturn, 'coin' => $investment->companyWallet->coin];
                    // try {
                    //     Mail::to(config('app.email'))->send(new AdminMail($data));
                    // } catch (\Throwable $e) {
                    //     // Log error but continue
                    // }
                }
            }
            
            // Process no-withdrawal bonus tracking (run monthly check)
            $this->updateNoWithdrawalBonuses();
        });
        
        // Send emails AFTER transaction commits to ensure all payments are processed
        // This ensures every paid investor receives their email notification
        foreach ($paidInvestments as $paidInvestment) {
            $this->sendPaymentEmail($paidInvestment);
        }
        
        return Command::SUCCESS;
    }
    
    /**
     * Send ROI payment email to investor
     * Separated to ensure emails are sent even if one fails
     */
    private function sendPaymentEmail($paidInvestment)
    {
        try {
            $userEmail = $paidInvestment['user_email'] ?? null;
            
            if (empty($userEmail)) {
                Log::warning("PayInvestor: User ID {$paidInvestment['user_id']} has no email address. Skipping email notification.");
                return;
            }
            
            // Force synchronous sending (not queued) to ensure immediate delivery
            Mail::to($userEmail)->send(new InvestorPaymentCompletedMail([
                'name' => $paidInvestment['user_name'],
                'roi' => $paidInvestment['roi'],
                'coin' => $paidInvestment['coin'],
            ]));
            
            Log::info("PayInvestor: ROI payment email sent successfully to {$userEmail} (User ID: {$paidInvestment['user_id']}, Amount: {$paidInvestment['roi']})");
            
        } catch (\Throwable $e) {
            // Log error with details but continue processing other investors
            $userEmail = $paidInvestment['user_email'] ?? 'no email';
            Log::error("PayInvestor: Failed to send ROI payment email to User ID {$paidInvestment['user_id']} ({$userEmail})", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'investment_data' => $paidInvestment
            ]);
        }
    }
    
    private function updateNoWithdrawalBonuses()
    {
        // Update months_without_withdrawal for all users
        $users = User::whereHas('account')->get();
        
        foreach ($users as $user) {
            $account = $user->account;
            if (!$account) continue;
            
            if ($account->last_withdrawal_date) {
                // User has withdrawn before - count months since last withdrawal
                $lastWithdrawal = Carbon::parse($account->last_withdrawal_date);
                $monthsSinceWithdrawal = $lastWithdrawal->diffInMonths(Carbon::now());
                
                if ($monthsSinceWithdrawal > $account->months_without_withdrawal) {
                    $account->update([
                        'months_without_withdrawal' => $monthsSinceWithdrawal
                    ]);
                }
            } else {
                // User never withdrew - count from account creation
                $monthsSinceAccount = Carbon::parse($account->created_at)->diffInMonths(Carbon::now());
                if ($monthsSinceAccount > $account->months_without_withdrawal) {
                    $account->update([
                        'months_without_withdrawal' => $monthsSinceAccount
                    ]);
                }
            }
        }
    }



    private function getInvestorReferral($investor)
    {
        $user = User::find($investor);
        $userReferralId = $user->referral;
        $referral = User::where('referral_link', $userReferralId)->first();
        return $referral;
    }

    private function payInvestorReferral($investment)
    {
        // New referral system: $1 per referral (paid when investment is made, not daily)
        // This is handled in InvestmentService, so this method is kept for compatibility
    }
}
