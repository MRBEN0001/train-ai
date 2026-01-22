<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('investments', function (Blueprint $table) {
            $table->date('lock_date')->nullable()->after('start_date');
            $table->date('investment_end_date')->nullable()->after('lock_date');
        });
    }

    public function down()
    {
        Schema::table('investments', function (Blueprint $table) {
            $table->dropColumn('lock_date');
            $table->dropColumn('investment_end_date');
        });
    }
};

