<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected $casts = ['created_at' => 'datetime'];

    public function getFlagAttribute(): string
    {
        if (! $this->country_code || strlen($this->country_code) !== 2) {
            return '🌐';
        }

        return implode('', array_map(fn ($c) => mb_chr(0x1F1E6 + ord($c) - 65), str_split(strtoupper($this->country_code))));
    }
}
