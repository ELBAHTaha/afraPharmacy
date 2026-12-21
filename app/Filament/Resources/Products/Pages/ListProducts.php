<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('deleteDemoProducts')
                ->label('Supprimer les produits de démonstration')
                ->icon(Heroicon::OutlinedTrash)
                ->color('danger')
                ->outlined()
                ->visible(fn (): bool => Product::query()->where('is_demo', true)->exists())
                ->requiresConfirmation()
                ->modalHeading('Supprimer tous les produits de démonstration ?')
                ->modalDescription('Les produits marqués « Exemple » seront supprimés. Vos vrais produits ne sont pas concernés.')
                ->modalSubmitActionLabel('Oui, supprimer les exemples')
                ->action(function (): void {
                    $count = 0;

                    Product::query()->where('is_demo', true)->each(function (Product $product) use (&$count): void {
                        $product->delete();
                        $count++;
                    });

                    Notification::make()->success()->title("{$count} produit(s) de démonstration supprimé(s).")->send();
                }),
            CreateAction::make()
                ->label('Nouveau produit'),
        ];
    }
}
