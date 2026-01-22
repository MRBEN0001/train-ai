<?php

namespace App\Services;

use App\Models\Coin;
use App\Models\Plan;
use App\Models\User;
use App\Models\Setting;
use App\Models\Investment;
use App\Models\CompanyWallet;
use App\Models\AgToken;
use App\Models\Withdrawal;
use Illuminate\Support\Carbon;
use App\Models\ReferralCommission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvestmentActivatedMail;
use App\Mail\NewInvestmentNotificationMail;
use App\Mail\BonusNotificationMail;

class InvestmentService
{
    public function createInvestment($request)
    {
        $response = [];
        $requestedCoin = Coin::where('user_id', me()->id)->where('company_Wallet_id', $request->coin)->first();
        $requestedCoinBalance = $requestedCoin->balance;

        if (!$this->eligibleInvestment($request->amount, $request->plan)) {
            $response = ['success' => false, 'message' => Null];
            return $response;
        }
        if ((float)$request->amount > (float)$requestedCoinBalance) {
            $response = ['success' => false, 'message' => 'You do not have sufficient balance for the amount you want to invest. Consider reducing the amount or deposit to your wallet'];
            return $response;
        }
        // $paymentOption = $this->determinePaymentOption($requestedCoin->balance, $request->amount);
        DB::transaction(function () use ($request, $requestedCoin) {
            $user = auth()->user();
            $startDate = Carbon::today();
            $lockDate = $startDate->copy()->addDays(30);
            $investmentEndDate = $startDate->copy()->addDays(30); // 30 days investment period
            $firstPaymentDate = $startDate->copy()->addDay(); // Payments start tomorrow, not today
            
            // Calculate daily ROI: 1% of capital/plan
            // Formula: (amount * 1) / 100 = 1% of amount
            // Example: $50 * 1 / 100 = $0.50
            $dailyRoi = (floatval($request->amount) * 1) / 100;
            
            // Check for no-withdrawal bonus: $0.5 per day for each previous completed investment
            // Bonus only applies if user has NO withdrawal history (checks withdrawals table)
            $account = $user->account;
            $noWithdrawalBonus = 0;
            
            // Check if user has ANY withdrawal history by checking withdrawals table
            $hasWithdrawalHistory = Withdrawal::where('user_id', $user->id)->exists();
            
            if (!$hasWithdrawalHistory) {
                // Count closed (completed) investments - these are previous investments that ended
                $closedInvestmentsCount = Investment::where('user_id', $user->id)
                    ->where('status', investmentStatuses()['closed'])
                    ->count();
                
                // Add $0.5 per closed investment (stacks for each reinvestment)
                // Example: 1 closed investment = $0.5 bonus, 2 closed = $1.0 bonus, 3 closed = $1.5 bonus, etc.
                $noWithdrawalBonus = 0.5 * $closedInvestmentsCount;
                
                // Give 100 AG tokens immediately when they create a new investment
                // (if they have at least 1 closed investment, meaning this is at least their 2nd investment)
                // AG tokens are given once per month - check if a month has passed since last token
                if ($closedInvestmentsCount > 0) {
                    // Check when AG tokens were last given for no-withdrawal bonus
                    $lastAgToken = AgToken::where('user_id', $user->id)
                        ->where('source', 'no_withdrawal_bonus')
                        ->latest('created_at')
                        ->first();
                    
                    $shouldGiveTokens = false;
                    $currentMonth = Carbon::today()->format('Y-m');
                    
                    if (!$lastAgToken) {
                        // First time getting no-withdrawal bonus tokens - give immediately
                        $shouldGiveTokens = true;
                    } else {
                        // Check if a new month has passed since last token was given
                        $lastTokenMonth = Carbon::parse($lastAgToken->created_at)->format('Y-m');
                        $shouldGiveTokens = ($currentMonth != $lastTokenMonth);
                    }
                    
                    if ($shouldGiveTokens) {
                        // Update account ag_tokens (for backwards compatibility)
                        $currentAgTokens = $account->ag_tokens ?? 0;
                        $account->update([
                            'ag_tokens' => $currentAgTokens + 100
                        ]);
                        
                        // Create AG token record in ag_tokens table
                        AgToken::create([
                            'user_id' => $user->id,
                            'amount' => 100,
                            'source' => 'no_withdrawal_bonus'
                        ]);
                        
                        // Send email notification for no-withdrawal bonus
                        try {
                            Mail::to($user->email)->send(new BonusNotificationMail([
                                'name' => $user->name,
                                'bonus_type' => 'No-Withdrawal Bonus',
                                'ag_tokens' => 100,
                                'roi_bonus' => $noWithdrawalBonus
                            ]));
                        } catch (\Throwable $error) {
                            Log::error('SMTP network error (no-withdrawal bonus email):' . $error->getMessage());
                            // Don't let email errors stop the bonus processing
                        }
                    }
                }
            }
            
            // Calculate total ROI with bonus (bonus is added to daily return)
            $totalDailyRoi = $dailyRoi + $noWithdrawalBonus;
            
            // Check if this is the referred user's FIRST investment (for one-time referral bonus)
            $isFirstInvestment = false;
            if ($user->referral) {
                $previousInvestmentsCount = Investment::where('user_id', $user->id)->count();
                $isFirstInvestment = ($previousInvestmentsCount === 0);
            }
            
            $investment = Investment::create([
                'user_id' => $user->id,
                'company_wallet_id' => $request->coin,
                'plan_id' => $request->plan,
                'amount' => $request->amount,
                'roi' => $totalDailyRoi, // 1% daily return + bonus if applicable
                'start_date' => $startDate,
                'lock_date' => $lockDate,
                'investment_end_date' => $investmentEndDate,
                'next_payment_date' => $firstPaymentDate, // First payment tomorrow
                'working_days_paid' => 0,
                'last_payment_date' => null,
                'payment_option' => 'wallet'
            ]);

            $requestedCoin->update([
                'balance' => $requestedCoin->balance - $request->amount
            ]);

            me()->account->update([
                'balance' => me()->account->balance - $request->amount
            ]);

            $investment->update(['status' => investmentStatuses()['active']]);

            // New referral system: $1 + 100 AG tokens per referral (ONE-TIME bonus when referred user makes FIRST investment)
            // IMPORTANT: Process referral bonus BEFORE email to ensure it always runs
            if ($user->referral && $isFirstInvestment) {
                // Only give referral bonus if this is their first investment
                $referrer = $this->getInvestorReferral($user->id);
                if ($referrer && $referrer->account) {
                    // Get referrer's coin wallet (same coin as the investment)
                    $referrerCoin = Coin::where('user_id', $referrer->id)
                        ->where('company_wallet_id', $investment->company_wallet_id)
                        ->first();
                    
                    // Give $1 to referrer - add to account balance and coin balance (if coin wallet exists)
                    if ($referrerCoin) {
                        // Add $1 to referrer's coin wallet
                        $referrerCoin->update([
                            'balance' => $referrerCoin->balance + 1.00
                        ]);
                    }
                    
                    // Always add $1 to referrer's account balance and update referral commission total
                    // Even if coin wallet doesn't exist, account balance should still be updated
                    $currentBalance = $referrer->account->balance ?? 0;
                    $currentCommission = $referrer->account->total_referral_commission ?? 0;
                    $currentAgTokens = $referrer->account->ag_tokens ?? 0;
                    
                    $referrer->account->update([
                        'balance' => $currentBalance + 1.00,
                        'total_referral_commission' => $currentCommission + 1.00,
                        'ag_tokens' => $currentAgTokens + 100
                    ]);
                    
                    // Create referral commission record
                    ReferralCommission::create([
                        'user_id' => $referrer->id,
                        'investment_id' => $investment->id,
                        'commission' => 1.00, // Fixed $1 per referral (one-time)
                        'is_paid' => true // Mark as paid since we're adding to balance immediately
                    ]);
                    
                    // Create AG token record
                    AgToken::create([
                        'user_id' => $referrer->id,
                        'amount' => 100,
                        'source' => 'referral',
                        'referral_id' => $user->id
                    ]);
                    
                    // Send email notification for referral bonus
                    try {
                        Mail::to($referrer->email)->send(new BonusNotificationMail([
                            'name' => $referrer->name,
                            'bonus_type' => 'Referral Bonus',
                            'cash_amount' => 1.00,
                            'ag_tokens' => 100
                        ]));
                    } catch (\Throwable $error) {
                        Log::error('SMTP network error (referral bonus email):' . $error->getMessage());
                        // Don't let email errors stop the bonus processing
                    }
                }
                }

            // Send email after referral processing (don't let email errors stop referral bonus)
            try {
                Mail::to(me()->email)->send(new InvestmentActivatedMail([
                    'name' => me()->name,
                    'amount' => $investment->amount,
                    'coin' => $investment->companyWallet->coin,
                    'due_date' => $investment->next_payment_date // Payments start tomorrow, not today
                ]));
            } catch (\Throwable $error) {
                Log::error('SMTP network error:' . $error->getMessage());
                // Don't return here - let the transaction complete even if email fails
            }
        });
        $response = ['success' => true, 'message' => 'You will recieve an email as soon as your transaction is approved'];

        return $response;
    }

    public function getWalletAddress($id)
    {
        $coin = CompanyWallet::find($id);
        return $coin->wallet_address;
    }

    public function saveTransactionReference($reference, $id)
    {
        $investment = Investment::find($id);
        $investment->update([
            'transaction_reference' => $reference
        ]);
        try {
            Mail::to(config('app.mail'))->send(new NewInvestmentNotificationMail([
                'coin' => $investment->companyWallet->coin,
                'amount' => $investment->amount,
                'user' => $investment->user->name
            ]));
        } catch (\Throwable $error) {
            Log::error('SMTP network error:' . $error->getMessage());
        }

        return true;
    }

    public function investmentDueDate()
    {
    }

    private function determinePaymentOption($balance, $investmentAmount)
    {
        return $balance >= $investmentAmount ? 'wallet' : 'deposit';
    }

    private function getRoi($amount, $id)
    {
        // New logic: 1% of capital/plan daily
        return ($amount * 1) / 100;
    }

    private function eligibleInvestment($amount, $id)
    {
        $isEligible = false;
        $selectedPlan = Plan::find($id);
        if (($amount <= $selectedPlan->max) && ($amount >= $selectedPlan->min)) {
            $isEligible = true;
        }
        return $isEligible;
    }

    private function getInvestorReferral($investor)
    {
        $user = User::find($investor);
        if (!$user || !$user->referral) {
            return null;
        }
        
        // The user's referral field contains the referral code (e.g., "Mrben")
        // Find the user who has this as their referral_link
        $referrer = User::where('referral_link', $user->referral)->first();
        return $referrer;
    }
}
