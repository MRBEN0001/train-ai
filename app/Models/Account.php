<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'earned_total',
        'total_referral_commission',
        'ag_tokens',
        'last_withdrawal_date',
        'months_without_withdrawal',
        'status',
    ];

    protected $casts = [
        'last_withdrawal_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
