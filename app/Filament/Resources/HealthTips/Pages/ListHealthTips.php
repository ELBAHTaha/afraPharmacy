<?php

namespace App\Filament\Resources\HealthTips\Pages;

use App\Filament\Resources\HealthTips\HealthTipResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHealthTips extends ListRecords
{
    protected static string $resource = HealthTipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouveau conseil'),
        ];
    }
}
