<?php

namespace App\Filament\Resources\Preparations\Pages;

use App\Filament\Resources\Preparations\PreparationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPreparations extends ListRecords
{
    protected static string $resource = PreparationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouvelle préparation'),
        ];
    }
}
