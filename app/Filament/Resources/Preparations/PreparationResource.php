<?php

namespace App\Filament\Resources\Preparations;

use App\Filament\Resources\Preparations\Pages\CreatePreparation;
use App\Filament\Resources\Preparations\Pages\EditPreparation;
use App\Filament\Resources\Preparations\Pages\ListPreparations;
use App\Filament\Resources\Preparations\Schemas\PreparationForm;
use App\Filament\Resources\Preparations\Tables\PreparationsTable;
use App\Models\Preparation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PreparationResource extends Resource
{
    protected static ?string $model = Preparation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;

    protected static ?string $recordTitleAttribute = 'title_fr';

    protected static ?string $modelLabel = 'préparation';

    protected static ?string $pluralModelLabel = 'préparations';

    protected static ?string $navigationLabel = 'Préparations';

    protected static ?string $slug = 'preparations';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return PreparationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PreparationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPreparations::route('/'),
            'create' => CreatePreparation::route('/create'),
            'edit' => EditPreparation::route('/{record}/edit'),
        ];
    }
}
