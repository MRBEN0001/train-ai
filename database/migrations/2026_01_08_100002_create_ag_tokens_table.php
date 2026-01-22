<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ag_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->integer('amount')->default(0);
            $table->string('source')->nullable(); // 'referral', 'no_withdrawal_bonus'
            $table->unsignedBigInteger('referral_id')->nullable();
            $table->timestamps();
            
            $table->foreign('referral_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ag_tokens');
    }
};

