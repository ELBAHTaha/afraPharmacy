<?php

namespace App\Filament\Resources\HealthTips;

use App\Filament\Resources\HealthTips\Pages\CreateHealthTip;
use App\Filament\Resources\HealthTips\Pages\EditHealthTip;
use App\Filament\Resources\HealthTips\Pages\ListHealthTips;
use App\Filament\Resources\HealthTips\Schemas\HealthTipForm;
use App\Filament\Resources\HealthTips\Tables\HealthTipsTable;
use App\Models\HealthTip;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HealthTipResource extends Resource
{
    protected static ?string $model = HealthTip::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLightBulb;

    protected static ?string $recordTitleAttribute = 'title_fr';

    protected static ?string $modelLabel = 'conseil santé';

    protected static ?string $pluralModelLabel = 'conseils santé';

    protected static ?string $navigationLabel = 'Conseils santé';

    protected static ?string $slug = 'conseils';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return HealthTipForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HealthTipsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHealthTips::route('/'),
            'create' => CreateHealthTip::route('/create'),
            'edit' => EditHealthTip::route('/{record}/edit'),
        ];
    }
}
