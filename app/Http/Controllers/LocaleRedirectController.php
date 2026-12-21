<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * "/" sends visitors to the language they chose last time (French by default).
 */
class LocaleRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $locale = $request->cookie(SetLocale::COOKIE);

        if (! in_array($locale, config('pharmacy.locales'), true)) {
            $locale = config('pharmacy.default_locale');
        }

        return redirect()->route('home', ['locale' => $locale]);
    }
}
