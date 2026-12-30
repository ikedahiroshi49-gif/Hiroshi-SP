<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offical_Gacha_Rate extends Model
{
    use HasFactory;

    protected $table = 'offical_gacha_rates';

    protected $fillable = [
        'user_id',
        'gamegacha_id',
        'offical_name',
        'offical_rarity_R',
        'offical_rarity_SR',
        'offical_rarity_SSR',
        'offical_rarity_LR',
        'offical_rarity_UR',
        'offical_rarity_character',
        'offical_gacha_rates',
    ];

    public function gamegacha(): BelongsTo
    {
        return $this->belongsTo(Gamegacha::class, 'gamegacha_id');
    }
}