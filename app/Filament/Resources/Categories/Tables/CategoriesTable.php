<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name_fr')
                    ->label('Catégorie')
                    ->description(fn (Category $record): string => $record->name_ar)
                    ->searchable(['name_fr', 'name_ar'])
                    ->wrap(),
                TextColumn::make('products_count')
                    ->label('Produits')
                    ->counts('products')
                    ->badge(),
                ToggleColumn::make('is_active')
                    ->label('Visible'),
                TextColumn::make('updated_at')
                    ->label('Modifiée le')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->modalDescription('La catégorie sera supprimée. Seules les catégories ajoutées et vides peuvent être supprimées.'),
            ])
            ->paginated(false);
    }
}
