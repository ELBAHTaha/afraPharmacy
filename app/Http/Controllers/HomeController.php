<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\HealthTip;
use App\Models\Preparation;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Number of products shown in "Nos produits phares".
     */
    private const int FEATURED_COUNT = 4;

    /**
     * Number of health tips shown on the homepage (featured ones first).
     */
    private const int TIPS_COUNT = 3;

    public function __invoke(): View
    {
        $featured = Product::query()
            ->published()
            ->featured()
            ->with('category')
            ->latest('updated_at')
            ->limit(self::FEATURED_COUNT)
            ->get();

        // Complete the row with the most recent published products when fewer are marked as featured.
        if ($featured->count() < self::FEATURED_COUNT) {
            $featured = $featured->concat(
                Product::query()
                    ->published()
                    ->whereKeyNot($featured->modelKeys())
                    ->with('category')
                    ->latest()
                    ->limit(self::FEATURED_COUNT - $featured->count())
                    ->get()
            );
        }

        return view('pages.home', [
            'featuredProducts' => $featured,
            'categories' => Category::activeForNavigation(),
            'preparations' => Preparation::query()->published()->ordered()->get(),
            'healthTips' => HealthTip::query()
                ->published()
                ->orderByDesc('is_featured')
                ->ordered()
                ->limit(self::TIPS_COUNT)
                ->get(),
            'faqs' => Faq::query()->published()->ordered()->get(),
        ]);
    }
}
