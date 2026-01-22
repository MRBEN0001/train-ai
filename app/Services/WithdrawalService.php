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
            
            // Check 1: Cannot withdraw if there's an active investment that hasn't ended
            $activeInvestment = Investment::where('user_id', $user->id)
                ->where('status', investmentStatuses()['active'])
                ->latest()
                ->first();
            
            if ($activeInvestment) {
                // Check if investment period has ended
                if (Carbon::parse($activeInvestment->investment_end_date)->isFuture()) {
                    $response = ['success' => false, 'message' => 'You cannot withdraw while your investment is still running. Please wait until the investment period ends or withdraw before reinvesting.'];
                    return $response;
                }
                
                // Check 2: 30-day lock period - can only withdraw after lock_date
                if ($activeInvestment->lock_date && Carbon::parse($activeInvestment->lock_date)->isFuture()) {
                    $daysLeft = Carbon::now()->diffInDays(Carbon::parse($activeInvestment->lock_date));
                    $response = ['success' => false, 'message' => "Your capital is locked for {$daysLeft} more day(s). You can request withdrawal after the lock period ends."];
                    return $response;
                }
            }
            
            // Check 3: Only once per month
            if ($account->last_withdrawal_date) {
                $lastWithdrawal = Carbon::parse($account->last_withdrawal_date);
                $now = Carbon::now();
                
                // Check if withdrawal was made in the same month
                if ($lastWithdrawal->year == $now->year && $lastWithdrawal->month == $now->month) {
                    $response = ['success' => false, 'message' => 'You can only withdraw once per month. You have already made a withdrawal this month.'];
                    return $response;
                }
            }
            
            // Check 4: Sufficient balance (including fee)
            $myCoin = getSelectedCoin($request->coin);
            $withdrawalFee = 1.00;
            $totalRequired = $request->amount + $withdrawalFee;
            
            if ($myCoin->balance < $totalRequired) {
                $response = ['success' => false, 'message' => 'You do not have sufficient balance. Remember there is a $1 withdrawal fee.'];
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
            
            $response = ['success' => true, 'message' => 'You have successfully submitted your withdrawal request. A $1 fee has been deducted.'];
            return $response;
        });

        return $transactionResponse;
    }

    public function updateWithdrawalStatus()
    {
    }
}
