<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Socialgame extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];
    public function gamegachas(): HasMany
    {
        return $this->hasMany(Gamegacha::class);
    }
}
