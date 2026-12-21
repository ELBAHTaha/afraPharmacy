<?php

namespace App\Support;

use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

/**
 * URL of the current page in another language (language switcher and hreflang links).
 */
class LocalizedUrl
{
    public static function forLocale(string $locale, bool $withQuery = true): string
    {
        $route = Route::current();

        if ($route === null || ! array_key_exists('locale', $route->parameters())) {
            return route('home', ['locale' => $locale]);
        }

        $url = route($route->getName(), array_merge($route->parameters(), ['locale' => $locale]));

        $query = Request::query();

        return $withQuery && $query !== [] ? $url.'?'.http_build_query($query) : $url;
    }

    /**
     * Canonical URL: the current URL, keeping only the query parameters that change the content.
     *
     * @param  list<string>  $meaningfulParameters
     */
    public static function canonical(array $meaningfulParameters = ['categorie', 'page']): string
    {
        $query = array_filter(
            Request::only($meaningfulParameters),
            fn ($value, $key) => filled($value) && ! ($key === 'page' && (string) $value === '1'),
            ARRAY_FILTER_USE_BOTH,
        );

        return Request::url().($query !== [] ? '?'.http_build_query($query) : '');
    }
}
