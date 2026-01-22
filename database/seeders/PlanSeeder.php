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
        // All plans have flat 1% daily return and 30-day investment period
        // Referral is fixed at $1 + 100 AG tokens per referral
        Plan::create([
            'name' => 'Bronze',
            'max' => 10000,
            'min' => 1000,
            'percentage_return' => 1, // Not used, but kept for compatibility
            'referral_bonus' => 1, // Not used, but kept for compatibility
        ]);

        Plan::create([
            'name' => 'Silver',
            'max' => 20000,
            'min' => 2000,
            'percentage_return' => 1,
            'referral_bonus' => 1,
        ]);
        
        Plan::create([
            'name' => 'Gold',
            'max' => 30000,
            'min' => 3000,
            'percentage_return' => 1,
            'referral_bonus' => 1,
        ]);
        
        Plan::create([
            'name' => 'Premium',
            'max' => 40000,
            'min' => 4000,
            'percentage_return' => 1,
            'referral_bonus' => 1,
        ]);
    }
}
