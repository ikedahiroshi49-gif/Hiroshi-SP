<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gamegacha extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'socialgame_id',
        'name',
        'gacha_type',
        'rarity_R',
        'rarity_SR',
        'rarity_SSR',
        'rarity_UR',
        'rarity_character'
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function socialgame(): BelongsTo
    {
        return $this->belongsTo(Socialgame::class);
    }

    public function officalGachaRates(): HasMany
    {
        return $this->hasMany(Offical_Gacha_Rate::class, 'gamegacha_id');
    }

    public function getGachaTypeLabelAttribute(): string
    {
        return match ($this->gacha_type) {
            1 => '有償クリスタル',
            2 => '無償クリスタル',
            3 => '無償ガチャ',
            4 => '広告ガチャ',
            5 => 'チケットガチャ',
            default => '未設定',
        };
    }
}
