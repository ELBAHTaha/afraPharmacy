<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\App;

/**
 * Bilingual columns follow the `{attribute}_{locale}` convention (name_fr, name_ar, ...).
 */
trait HasTranslations
{
    /**
     * Read a translated attribute, falling back to French when the requested translation is empty.
     */
    public function translate(string $attribute, ?string $locale = null): ?string
    {
        $locale ??= App::getLocale();
        $fallbackLocale = config('pharmacy.default_locale');

        $value = $this->getAttribute("{$attribute}_{$locale}");

        if (blank($value) && $locale !== $fallbackLocale) {
            $value = $this->getAttribute("{$attribute}_{$fallbackLocale}");
        }

        return blank($value) ? null : (string) $value;
    }
}
