<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // All AI packages have flat 50% ROI and 30-day investment period
        // Referral bonus is 20% of each AI package bought by a referred user.
        Plan::create([
            'name' => 'Bronze',
            'max' => 10000,
            'min' => 1000,
            'percentage_return' => 50, // Not used by payout logic, but kept for compatibility
            'referral_bonus' => 20, // Not used by payout logic, but kept for compatibility
        ]);

        Plan::create([
            'name' => 'Silver',
            'max' => 20000,
            'min' => 2000,
            'percentage_return' => 50,
            'referral_bonus' => 20,
        ]);
        
        Plan::create([
            'name' => 'Gold',
            'max' => 30000,
            'min' => 3000,
            'percentage_return' => 50,
            'referral_bonus' => 20,
        ]);
        
        Plan::create([
            'name' => 'Premium',
            'max' => 40000,
            'min' => 4000,
            'percentage_return' => 50,
            'referral_bonus' => 20,
        ]);
    }
}
