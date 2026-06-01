<?php

namespace App\Services;

use App\Models\Coin;
use App\Models\Plan;
use App\Models\Investment;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class WithdrawalService
{
    public function requestWithrawal($request)
    {
        $transactionResponse = DB::transaction(function () use ($request) {
            $response = [];
            $user = auth()->user();
            $account = $user->account;
            
            $latestInvestment = Investment::where('user_id', $user->id)
                ->latest()
                ->first();
            
            if (!$latestInvestment) {
                $response = ['success' => false, 'message' => 'You need to buy an AI package before requesting withdrawal.'];
                return $response;
            }

            $investmentStartDate = Carbon::parse($latestInvestment->start_date ?? $latestInvestment->created_at)->startOfDay();
            $nextEligibleWithdrawalDate = $investmentStartDate->copy()->addDays(7);

            if ($account->last_withdrawal_date) {
                $weeklyWithdrawalDate = Carbon::parse($account->last_withdrawal_date)->startOfDay()->addDays(7);
                $nextEligibleWithdrawalDate = $weeklyWithdrawalDate->greaterThan($nextEligibleWithdrawalDate)
                    ? $weeklyWithdrawalDate
                    : $nextEligibleWithdrawalDate;
            }

            if (Carbon::today()->lt($nextEligibleWithdrawalDate)) {
                $daysLeft = Carbon::today()->diffInDays($nextEligibleWithdrawalDate);
                $response = ['success' => false, 'message' => "You can only withdraw every 7 days from your investment date. Please wait {$daysLeft} more day(s)."];
                return $response;
            }
            
            $myCoin = getSelectedCoin($request->coin);

            if (!$myCoin->bank_name || !$myCoin->account_name || !$myCoin->account_number) {
                $response = ['success' => false, 'message' => 'Please bind your bank details before requesting withdrawal.'];
                return $response;
            }

            $withdrawalFee = 1.00;
            $totalRequired = $request->amount + $withdrawalFee;
            
            if ($myCoin->balance < $totalRequired) {
                $response = ['success' => false, 'message' => 'You do not have sufficient balance. Remember there is a ' . config('app.currency') . '1 withdrawal fee.'];
                return $response;
            }
            
            // All checks passed - process withdrawal
            $netAmount = $request->amount - $withdrawalFee;
            
            $myCoin->update([
                'balance' => $myCoin->balance - $request->amount
            ]);
            
            $account->update([
                'balance' => $account->balance - $request->amount,
                'last_withdrawal_date' => Carbon::now(),
                'months_without_withdrawal' => 0 // Reset bonus counter
            ]);

            Withdrawal::create([
                'user_id' => $user->id,
                'company_wallet_id' => $request->coin,
                'amount' => $request->amount,
                'fee' => $withdrawalFee,
                'net_amount' => $netAmount,
                'status' => 'Pending'
            ]);
            
            $response = ['success' => true, 'message' => 'You have successfully submitted your withdrawal request. A ' . config('app.currency') . '1 fee has been deducted.'];
            return $response;
        });

        return $transactionResponse;
    }

    public function updateWithdrawalStatus()
    {
    }
}
