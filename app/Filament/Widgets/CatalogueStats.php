<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogueStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $total = Product::query()->count();
        $published = Product::query()->where('is_published', true)->count();

        return [
            Stat::make('Produits au total', $total)
                ->icon(Heroicon::OutlinedShoppingBag),
            Stat::make('Publiés sur le site', $published)
                ->description('Visibles par les visiteurs')
                ->color('success')
                ->icon(Heroicon::OutlinedEye),
            Stat::make('Brouillons', $total - $published)
                ->description('Non publiés')
                ->color('gray')
                ->icon(Heroicon::OutlinedEyeSlash),
            Stat::make('Catégories visibles', Category::query()->where('is_active', true)->count())
                ->icon(Heroicon::OutlinedSquares2x2),
        ];
    }
}
