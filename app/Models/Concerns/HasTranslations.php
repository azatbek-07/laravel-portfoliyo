<?php

namespace App\Models\Concerns;

/**
 * Base (Uzbek) values live in their own columns; other locales are stored in
 * a `translations` JSON column as {"ru": {"title": "..."}, "en": {...}}.
 */
trait HasTranslations
{
    public const LOCALES = ['ru', 'en', 'kaa'];

    public function tr(string $field): ?string
    {
        $value = $this->translations[app()->getLocale()][$field] ?? null;

        return filled($value) ? $value : $this->{$field};
    }
}
