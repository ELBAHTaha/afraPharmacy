<x-filament-widgets::widget>
    <x-filament::section heading="Avant la mise en ligne" icon="heroicon-o-clipboard-document-check">
        @if (empty($missing) && $demoProducts === 0)
            <p class="text-sm text-success-600">Tout est prêt : les informations de la pharmacie sont complètes et aucun produit de démonstration n’est publié.</p>
        @else
            <ul class="space-y-2 text-sm">
                @foreach ($missing as $field)
                    <li class="flex items-start gap-2 text-gray-700 dark:text-gray-200">
                        <x-filament::icon icon="heroicon-o-exclamation-circle" class="mt-0.5 h-5 w-5 text-warning-500" />
                        <span>À compléter : <strong>{{ $field }}</strong></span>
                    </li>
                @endforeach
                @if ($demoProducts > 0)
                    <li class="flex items-start gap-2 text-gray-700 dark:text-gray-200">
                        <x-filament::icon icon="heroicon-o-beaker" class="mt-0.5 h-5 w-5 text-warning-500" />
                        <span>{{ $demoProducts }} produit(s) de démonstration à remplacer ou supprimer.</span>
                    </li>
                @endif
            </ul>
            <div class="mt-4 flex flex-wrap gap-2">
                @if (! empty($missing))
                    <x-filament::button tag="a" size="sm" :href="\App\Filament\Pages\ManagePharmacySettings::getUrl()">Compléter les paramètres</x-filament::button>
                @endif
                @if ($demoProducts > 0)
                    <x-filament::button tag="a" size="sm" color="gray" :href="\App\Filament\Resources\Products\ProductResource::getUrl('index', ['filters' => ['is_demo' => ['value' => 1]]])">Voir les exemples</x-filament::button>
                @endif
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
