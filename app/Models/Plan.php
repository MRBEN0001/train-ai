<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'plan_image',
        'plan',
        'max',
        'min',
        'duration',
        'percentage_return',
        'referral_bonus'
    ];

    protected $attributes = [
        'duration' => '30',
        'percentage_return' => 50,
        'referral_bonus' => 20,
    ];

    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }
}
