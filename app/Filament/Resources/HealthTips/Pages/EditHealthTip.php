<?php

namespace App\Filament\Resources\HealthTips\Pages;

use App\Filament\Resources\HealthTips\HealthTipResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditHealthTip extends EditRecord
{
    protected static string $resource = HealthTipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('Voir sur le site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn (): string => route('tips.show', ['locale' => 'fr', 'healthTip' => $this->getRecord()]), shouldOpenInNewTab: true),
            DeleteAction::make(),
        ];
    }
}
