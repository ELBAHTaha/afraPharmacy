<?php

namespace App\Filament\Resources\Preparations\Pages;

use App\Filament\Resources\Preparations\PreparationResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPreparation extends EditRecord
{
    protected static string $resource = PreparationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('Voir sur le site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn (): string => route('preparations.show', ['locale' => 'fr', 'preparation' => $this->getRecord()]), shouldOpenInNewTab: true),
            DeleteAction::make(),
        ];
    }
}
