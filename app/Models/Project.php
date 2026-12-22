<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Lang;

class Project extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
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

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getTranslatedTitleAttribute(): string
    {
        return (string) $this->tr('title');
    }

    public function getTranslatedDescriptionAttribute(): string
    {
        return (string) $this->tr('description');
    }

    /** Long-form case study (markdown); null when nothing was written yet. */
    public function getContentHtmlAttribute(): ?string
    {
        $content = $this->tr('content');

        return filled($content)
            ? Str::markdown($content, ['html_input' => 'strip', 'allow_unsafe_links' => false])
            : null;
    }

    public function getHasLiveDemoAttribute(): bool
    {
        return $this->demo_active && $this->demo && $this->demo !== '#';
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
