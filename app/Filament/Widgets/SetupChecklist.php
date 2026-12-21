<?php

namespace App\Filament\Widgets;

use App\Models\PharmacySetting;
use App\Models\Product;
use Filament\Widgets\Widget;

/**
 * Reminds the pharmacist of the information still missing before the website goes live.
 */
class SetupChecklist extends Widget
{
    protected static ?int $sort = 2;

    protected string $view = 'filament.widgets.setup-checklist';

    protected int|string|array $columnSpan = 1;

    /**
     * @return array{missing: list<string>, demoProducts: int}
     */
    protected function getViewData(): array
    {
        return [
            'missing' => PharmacySetting::current()->missingInformation(),
            'demoProducts' => Product::query()->where('is_demo', true)->count(),
        ];
    }
}
