<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('company_wallets', function (Blueprint $table) {
            if (!Schema::hasColumn('company_wallets', 'bank_name')) {
                $table->string('bank_name')->nullable()->after('wallet_address');
            }

            if (!Schema::hasColumn('company_wallets', 'account_name')) {
                $table->string('account_name')->nullable()->after('bank_name');
            }

            if (!Schema::hasColumn('company_wallets', 'account_number')) {
                $table->string('account_number')->nullable()->after('account_name');
            }
        });

        DB::table('company_wallets')
            ->whereNull('account_number')
            ->update(['account_number' => DB::raw('wallet_address')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_wallets', function (Blueprint $table) {
            if (Schema::hasColumn('company_wallets', 'account_number')) {
                $table->dropColumn('account_number');
            }

            if (Schema::hasColumn('company_wallets', 'account_name')) {
                $table->dropColumn('account_name');
            }

            if (Schema::hasColumn('company_wallets', 'bank_name')) {
                $table->dropColumn('bank_name');
            }
        });
    }
};
