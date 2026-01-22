<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('accounts', function (Blueprint $table) {
            if (!Schema::hasColumn('accounts', 'ag_tokens')) {
                $table->integer('ag_tokens')->default(0)->after('total_referral_commission');
            }
            if (!Schema::hasColumn('accounts', 'last_withdrawal_date')) {
                $table->date('last_withdrawal_date')->nullable()->after('ag_tokens');
            }
            if (!Schema::hasColumn('accounts', 'months_without_withdrawal')) {
                $table->integer('months_without_withdrawal')->default(0)->after('last_withdrawal_date');
            }
        });
    }

    public function down()
    {
        Schema::table('accounts', function (Blueprint $table) {
            if (Schema::hasColumn('accounts', 'ag_tokens')) {
                $table->dropColumn('ag_tokens');
            }
            if (Schema::hasColumn('accounts', 'last_withdrawal_date')) {
                $table->dropColumn('last_withdrawal_date');
            }
            if (Schema::hasColumn('accounts', 'months_without_withdrawal')) {
                $table->dropColumn('months_without_withdrawal');
            }
        });
    }
};

