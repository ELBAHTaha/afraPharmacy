<?php

namespace App\Providers;

use App\View\Composers\SiteComposer;
use BladeUI\Icons\Factory as IconFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Inline SVG icon sets used by the public website: <x-ui-pill />, <x-brand-whatsapp />, @svg('ui-pill').
        $this->callAfterResolving(IconFactory::class, function (IconFactory $factory): void {
            $factory->add('afra-ui', ['path' => resource_path('svg/ui'), 'prefix' => 'ui']);
            $factory->add('afra-brands', ['path' => resource_path('svg/brands'), 'prefix' => 'brand']);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceHttps();
        }

        View::composer('errors::*', SiteComposer::class);
    }
}
