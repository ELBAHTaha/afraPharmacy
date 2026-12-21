<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                ImageColumn::make('image')
                    ->label('Photo')
                    ->state(fn (Product $record): ?string => $record->imageUrl())
                    ->square()
                    ->imageSize(56),
                TextColumn::make('name_fr')
                    ->label('Produit')
                    ->description(fn (Product $record): string => $record->name_ar)
                    ->searchable(['name_fr', 'name_ar'])
                    ->sortable()
                    ->wrap(),
                TextColumn::make('category.name_fr')
                    ->label('Catégorie')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('price')
                    ->label('Prix')
                    ->formatStateUsing(fn (Product $record): string => $record->formattedPrice('fr'))
                    ->sortable(),
                ToggleColumn::make('is_published')
                    ->label('Publié'),
                ToggleColumn::make('is_featured')
                    ->label('Phare'),
                TextColumn::make('is_demo')
                    ->label('Exemple')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Démo' : '')
                    ->color('warning')
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Catégorie')
                    ->relationship('category', 'name_fr'),
                TernaryFilter::make('is_published')
                    ->label('Publication')
                    ->trueLabel('Publiés')
                    ->falseLabel('Brouillons (non publiés)'),
                TernaryFilter::make('is_featured')
                    ->label('Produits phares'),
                TernaryFilter::make('is_demo')
                    ->label('Produits de démonstration'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Voir')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (Product $record): string => route('products.show', ['locale' => 'fr', 'product' => $record]), shouldOpenInNewTab: true),
                EditAction::make(),
                DeleteAction::make()
                    ->modalDescription('Le produit et sa photo seront définitivement supprimés.'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')
                        ->label('Publier')
                        ->icon(Heroicon::OutlinedEye)
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['is_published' => true]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('unpublish')
                        ->label('Dépublier (brouillon)')
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['is_published' => false]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Aucun produit')
            ->emptyStateDescription('Ajoutez votre premier produit avec le bouton « Nouveau produit ».');
    }
}
