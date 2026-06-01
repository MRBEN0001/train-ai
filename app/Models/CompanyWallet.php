<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class CompanyWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'coin',
        'abbr',
        'wallet_address',
        'bank_name',
        'account_name',
        'account_number',
    ];

    protected static function booted(): void
    {
        static::saving(function (CompanyWallet $companyWallet) {
            if (!Schema::hasColumn('company_wallets', 'account_number')) {
                return;
            }

            if ($companyWallet->account_number) {
                $companyWallet->wallet_address = $companyWallet->account_number;
            }

            if (!$companyWallet->account_number && $companyWallet->wallet_address) {
                $companyWallet->account_number = $companyWallet->wallet_address;
            }
        });
    }

    public function coins()
    {
        return $this->hasMany(Coin::class);
    }
}
