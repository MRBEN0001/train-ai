<?php

namespace App\Services;

use App\Models\Coin;
use App\Models\User;
use App\Models\ReferralCommission;

class UserService
{
    public function getEarnings($id)
    {
        $earnings = User::find($id)->commissions;
        return $earnings;
    }

    public function getReferrals()
    {
        $myReferralCode = auth()->user()->referral_link;
        $referrals = User::where('referral', $myReferralCode)->get();
        return $referrals;
    }

    public function updateAccount($request, $id)
    {
        Coin::where('user_id', auth()->user()->id)->update([
            'wallet_address' => $request->account_number,
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'account_number' => $request->account_number,
        ]);
        return true;
    }

    public function getReferralCommissions($id)
    {
        $user = User::find($id);
        return $user->commissions;
    }
}
