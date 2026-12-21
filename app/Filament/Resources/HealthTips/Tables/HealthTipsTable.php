<?php

namespace App\Filament\Resources\HealthTips\Tables;

use App\Models\HealthTip;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class HealthTipsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title_fr')
                    ->label('Conseil')
                    ->description(fn (HealthTip $record): string => $record->title_ar)
                    ->searchable(['title_fr', 'title_ar', 'summary_fr', 'summary_ar'])
                    ->wrap(),
                ToggleColumn::make('is_featured')
                    ->label('Accueil'),
                ToggleColumn::make('is_published')
                    ->label('Visible'),
                TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Supprimer la sélection'),
                ]),
            ])
            ->paginated(false);
    }
}
