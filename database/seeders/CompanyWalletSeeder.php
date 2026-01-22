<?php

namespace Database\Seeders;

use App\Models\Wallet;
use App\Models\CompanyWallet;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CompanyWalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Delete all existing wallets except USDT (if any)
        CompanyWallet::where('coin', '!=', 'USDT')->delete();
        
        // Only USDT on NEAR blockchain for Atlas Group
        $usdtWallet = CompanyWallet::where('coin', 'USDT')->first();
        
        if (!$usdtWallet) {
            CompanyWallet::create([
                'coin' => 'USDT',
                'abbr' => 'USDT',
                'wallet_address' => 'YOUR_NEAR_WALLET_ADDRESS_HERE', // Update this with actual NEAR wallet address
            ]);
        }
    }
}
