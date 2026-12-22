<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Lang;

class Project extends Model
{
    public const LOCALES = ['ru', 'en', 'kaa'];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'translations',
        'image',
        'icon',
        'gradient',
        'status',
        'status_color',
        'techs',
        'github',
        'demo',
        'demo_active',
        'sort_order',
    ];

    protected $casts = [
        'techs' => 'array',
        'translations' => 'array',
        'demo_active' => 'boolean',
    ];

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    protected function translated(string $field): string
    {
        $locale = app()->getLocale();
        $value = $this->translations[$locale][$field] ?? null;

        return filled($value) ? $value : (string) $this->{$field};
    }

    public function getTranslatedTitleAttribute(): string
    {
        return $this->translated('title');
    }

    public function getTranslatedDescriptionAttribute(): string
    {
        return $this->translated('description');
    }

    public function getTranslatedStatusAttribute(): string
    {
        $key = "projects.status.{$this->status}";
        return Lang::has($key) ? __($key) : $this->status;
    }

    /** Images are either bundled in public/images (bare filename) or uploaded to public/uploads. */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        $path = str_contains($this->image, '/') ? $this->image : 'images/' . $this->image;

        return is_file(public_path($path)) ? asset($path) : null;
    }
}
