<x-filament-widgets::widget>
    <x-filament::section heading="Produits par catégorie" icon="heroicon-o-squares-2x2">
        <ul class="divide-y divide-gray-100 dark:divide-white/10">
            @foreach ($this->getCategories() as $category)
                <li class="flex items-center justify-between gap-4 py-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-gray-950 dark:text-white">{{ $category->name_fr }}</p>
                        <p class="text-xs text-gray-500">{{ $category->published_products_count }} publié(s)@unless ($category->is_active) · catégorie masquée @endunless</p>
                    </div>
                    <x-filament::badge :color="$category->products_count ? 'primary' : 'gray'">{{ $category->products_count }}</x-filament::badge>
                </li>
            @endforeach
        </ul>
    </x-filament::section>
</x-filament-widgets::widget>
