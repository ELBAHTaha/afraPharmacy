<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HealthTip;
use App\Models\Preparation;
use App\Models\Product;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * XML sitemap listing every public page in both languages (with hreflang alternates).
     */
    public function sitemap(): Response
    {
        $locales = config('pharmacy.locales');

        $pages = collect([
            ['route' => 'home', 'parameters' => [], 'lastmod' => null],
            ['route' => 'products.index', 'parameters' => [], 'lastmod' => Product::query()->published()->max('updated_at')],
        ]);

        $pages->push(['route' => 'tips.index', 'parameters' => [], 'lastmod' => HealthTip::query()->published()->max('updated_at')]);

        HealthTip::query()
            ->published()
            ->select(['id', 'slug', 'updated_at'])
            ->orderBy('id')
            ->each(function (HealthTip $tip) use ($pages): void {
                $pages->push(['route' => 'tips.show', 'parameters' => ['healthTip' => $tip->slug], 'lastmod' => $tip->updated_at]);
            });

        Preparation::query()
            ->published()
            ->select(['id', 'slug', 'updated_at'])
            ->orderBy('id')
            ->each(function (Preparation $preparation) use ($pages): void {
                $pages->push(['route' => 'preparations.show', 'parameters' => ['preparation' => $preparation->slug], 'lastmod' => $preparation->updated_at]);
            });

        foreach (Category::activeForNavigation() as $category) {
            $pages->push(['route' => 'products.index', 'parameters' => ['categorie' => $category->slug], 'lastmod' => $category->updated_at]);
        }

        Product::query()
            ->published()
            ->select(['id', 'slug', 'updated_at'])
            ->orderBy('id')
            ->each(function (Product $product) use ($pages): void {
                $pages->push(['route' => 'products.show', 'parameters' => ['product' => $product->slug], 'lastmod' => $product->updated_at]);
            });

        return response()
            ->view('seo.sitemap', ['pages' => $pages, 'locales' => $locales])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
