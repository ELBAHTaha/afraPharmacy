<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;

class ProductsByCategory extends Widget
{
    protected static ?int $sort = 3;

    protected string $view = 'filament.widgets.products-by-category';

    protected int|string|array $columnSpan = 1;

    /**
     * @return Collection<int, Category>
     */
    public function getCategories(): Collection
    {
        return Category::query()
            ->ordered()
            ->withCount([
                'products',
                'products as published_products_count' => fn ($query) => $query->where('is_published', true),
            ])
            ->get();
    }
}
