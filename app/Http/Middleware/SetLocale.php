<?php

namespace App\Http\Middleware;

use App\View\Composers\SiteComposer;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the language from the URL prefix (/fr, /ar) and remembers it for the next visit.
 */
class SetLocale
{
    public const string COOKIE = 'afra_locale';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = (string) $request->route('locale');

        if (! in_array($locale, config('pharmacy.locales'), true)) {
            abort(404);
        }

        App::setLocale($locale);
        SiteComposer::share();

        if ($request->cookie(self::COOKIE) !== $locale) {
            Cookie::queue(self::COOKIE, $locale, 60 * 24 * 365);
        }

        return $next($request);
    }
}
