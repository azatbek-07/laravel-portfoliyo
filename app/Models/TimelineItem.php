<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class TimelineItem extends Model
{
    use HasTranslations;

    public const TYPES = [
        'work' => ['label' => 'Ish tajribasi', 'icon' => 'briefcase'],
        'education' => ['label' => "Ta'lim", 'icon' => 'graduation-cap'],
        'achievement' => ['label' => 'Yutuq', 'icon' => 'trophy'],
    ];

    protected $fillable = ['type', 'title', 'organization', 'period', 'description', 'translations', 'is_current', 'is_visible', 'sort_order'];

    protected $casts = [
        'translations' => 'array',
        'is_current' => 'boolean',
        'is_visible' => 'boolean',
    ];

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getIconAttribute(): string
    {
        return self::TYPES[$this->type]['icon'] ?? 'circle';
    }
}
