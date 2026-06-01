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
            $response = ['success' => false, 'message' => 'You do not have sufficient balance for the AI package you want to buy. Consider reducing the amount or depositing to your account balance.'];
            return $response;
        }
        // $paymentOption = $this->determinePaymentOption($requestedCoin->balance, $request->amount);
        DB::transaction(function () use ($request, $requestedCoin) {
            $user = auth()->user();
            $startDate = Carbon::today();
            $lockDate = $startDate->copy()->addDays(7);
            $investmentEndDate = $startDate->copy()->addDays(30); // 30 days investment period
            $firstPaymentDate = $startDate->copy()->addDay(); // Payments start tomorrow, not today
            
            $investmentAmount = floatval($request->amount);
            $totalPayout = $investmentAmount + (($investmentAmount * 50) / 100);
            $dailyPayout = $totalPayout / 30;
            
            // Preserve the existing AG-token reward for users who keep reinvesting without withdrawals.
            $account = $user->account;
            
            // Check if user has ANY withdrawal history by checking withdrawals table
            $hasWithdrawalHistory = Withdrawal::where('user_id', $user->id)->exists();
            
            if (!$hasWithdrawalHistory) {
                // Count closed (completed) investments - these are previous investments that ended
                $closedInvestmentsCount = Investment::where('user_id', $user->id)
                    ->where('status', investmentStatuses()['closed'])
                    ->count();
                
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
                                'ag_tokens' => 100
                            ]));
                        } catch (\Throwable $error) {
                            Log::error('SMTP network error (no-withdrawal bonus email):' . $error->getMessage());
                            // Don't let email errors stop the bonus processing
                        }
                    }
                }
            }
            
            // Daily payout includes the invested capital plus 50% ROI spread across 30 days.
            $totalDailyRoi = $dailyPayout;
            
            $investment = Investment::create([
                'user_id' => $user->id,
                'company_wallet_id' => $request->coin,
                'plan_id' => $request->plan,
                'amount' => $request->amount,
                'roi' => $totalDailyRoi,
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

            // Pay referral commission only after the referred user buys an AI package.
            if ($user->referral) {
                $referrer = $this->getInvestorReferral($user->id);
                if ($referrer && $referrer->account) {
                    $referralCommission = $investmentAmount * 0.20;
                    $referrerCoin = Coin::where('user_id', $referrer->id)
                        ->where('company_wallet_id', $investment->company_wallet_id)
                        ->first();
                    
                    if ($referrerCoin) {
                        $referrerCoin->update([
                            'balance' => $referrerCoin->balance + $referralCommission
                        ]);
                    }
                    
                    $currentBalance = $referrer->account->balance ?? 0;
                    $currentCommission = $referrer->account->total_referral_commission ?? 0;
                    
                    $referrer->account->update([
                        'balance' => $currentBalance + $referralCommission,
                        'total_referral_commission' => $currentCommission + $referralCommission,
                    ]);
                    
                    ReferralCommission::create([
                        'user_id' => $referrer->id,
                        'investment_id' => $investment->id,
                        'commission' => $referralCommission,
                        'is_paid' => true
                    ]);
                    
                    try {
                        Mail::to($referrer->email)->send(new BonusNotificationMail([
                            'name' => $referrer->name,
                            'bonus_type' => 'Referral Bonus',
                            'cash_amount' => $referralCommission,
                            'investment_amount' => $investmentAmount,
                            'referred_user' => $user->name,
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
        return ($amount + (($amount * 50) / 100)) / 30;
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
