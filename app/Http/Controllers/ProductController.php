<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Sort options accepted in the "tri" query parameter.
     *
     * @var list<string>
     */
    public const array SORTS = ['recent', 'price_asc', 'price_desc', 'name'];

    /**
     * Public catalogue: published products, filtered by category, searched by name and sorted.
     * Query parameters are sanitised rather than validated so that a bad link never shows an error page.
     */
    public function index(Request $request, string $locale): View
    {
        $categories = Category::activeForNavigation();

        $categorySlug = $request->query('categorie');
        $activeCategory = is_string($categorySlug) ? $categories->firstWhere('slug', $categorySlug) : null;

        $search = is_string($request->query('q')) ? Str::limit(trim(strip_tags($request->query('q'))), 100, '') : '';

        $sort = in_array($request->query('tri'), self::SORTS, true) ? $request->query('tri') : 'recent';

        $products = Product::query()
            ->published()
            ->with('category')
            ->when($activeCategory, fn ($query) => $query->where('category_id', $activeCategory->id))
            ->search($search)
            ->when($sort === 'recent', fn ($query) => $query->latest()->orderByDesc('id'))
            ->when($sort === 'price_asc', fn ($query) => $query->orderByRaw('price is null')->orderBy('price')->orderBy('id'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderByRaw('price is null')->orderByDesc('price')->orderBy('id'))
            ->when($sort === 'name', fn ($query) => $query->orderBy($locale === 'ar' ? 'name_ar' : 'name_fr'))
            ->paginate(config('pharmacy.products_per_page'))
            ->withQueryString();

        return view('pages.products.index', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    /**
     * Product page. Unpublished products are only visible to administrators (preview).
     */
    public function show(Request $request, string $locale, Product $product): View
    {
        $product->load('category');

        $isPubliclyVisible = $product->is_published && $product->category?->is_active;
        $isAdminPreview = ! $isPubliclyVisible && $request->user()?->isAdmin();

        abort_unless($isPubliclyVisible || $isAdminPreview, 404);

        $related = Product::query()
            ->published()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->with('category')
            ->latest()
            ->limit(4)
            ->get();

        return view('pages.products.show', [
            'product' => $product,
            'related' => $related,
            'isAdminPreview' => $isAdminPreview,
        ]);
    }
}
