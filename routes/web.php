<?php

use App\Http\Controllers\HealthTipController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleRedirectController;
use App\Http\Controllers\PreparationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SeoController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
|
| Every public page lives under a language prefix: /fr/... (default) or /ar/... (RTL).
| The administration panel (/admin) is registered by Filament (AdminPanelProvider).
|
*/

Route::get('/', LocaleRedirectController::class)->name('root');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::prefix('{locale}')
    ->whereIn('locale', config('pharmacy.locales'))
    ->middleware(SetLocale::class)
    ->group(function (): void {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
        Route::get('/produits/{product:slug}', [ProductController::class, 'show'])->name('products.show');
        Route::get('/preparations/{preparation:slug}', [PreparationController::class, 'show'])->name('preparations.show');
        Route::get('/conseils-sante', [HealthTipController::class, 'index'])->name('tips.index');
        Route::get('/conseils-sante/{healthTip:slug}', [HealthTipController::class, 'show'])->name('tips.show');
    });
