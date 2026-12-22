<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = ['name', 'role', 'text', 'avatar', 'rating', 'project_id', 'is_published', 'sort_order'];

    protected $casts = ['is_published' => 'boolean'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderByDesc('id');
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar && is_file(public_path($this->avatar)) ? asset($this->avatar) : null;
    }

    public function getInitialsAttribute(): string
    {
        return collect(preg_split('/\s+/u', trim($this->name)))->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }
}
