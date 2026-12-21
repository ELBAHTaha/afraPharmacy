<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Models\PharmacySetting;
use App\Models\Product;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View as ViewFactory;
use Illuminate\View\View;

/**
 * Shares the pharmacy information and navigation data with the public views.
 *
 * Called once per request by the SetLocale middleware, and as a view composer for error pages
 * (which can be rendered outside the localized routes).
 */
class SiteComposer
{
    public function compose(View $view): void
    {
        if (ViewFactory::shared('settings') !== null) {
            return;
        }

        // Errors raised before the SetLocale middleware ran (e.g. an unknown product slug): use the URL prefix.
        $segment = request()->segment(1);

        if (in_array($segment, config('pharmacy.locales'), true)) {
            App::setLocale($segment);
        }

        static::share();
    }

    public static function share(): void
    {
        $locale = App::getLocale();

        URL::defaults(['locale' => $locale]);

        ViewFactory::share([
            'settings' => PharmacySetting::current(),
            'navCategories' => Category::activeForNavigation(),
            'locale' => $locale,
            'isRtl' => in_array($locale, config('pharmacy.rtl_locales'), true),
            'hasDemoProducts' => Cache::rememberForever(
                Product::DEMO_CACHE_KEY,
                fn () => Product::query()->published()->where('is_demo', true)->exists(),
            ),
        ]);
    }
}
