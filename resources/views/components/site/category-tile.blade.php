@props(['category'])

<a href="{{ route('products.index', ['locale' => $locale, 'categorie' => $category->slug]) }}"
   {{ $attributes->class(['group flex flex-col items-center gap-3 rounded-2xl p-3 text-center transition hover:bg-afra-50 sm:flex-row sm:gap-4 sm:text-start']) }}
   aria-label="{{ __('site.categories.see', ['category' => $category->name()]) }}">
    <span class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-afra-100 to-afra-200/70 text-afra-700 ring-4 ring-afra-50 transition group-hover:scale-105">
        @if ($category->imageUrl())
            <img src="{{ $category->imageUrl() }}" alt="" class="size-full object-cover" loading="lazy" width="64" height="64">
        @else
            @svg('ui-'.$category->iconName(), 'size-8')
        @endif
    </span>
    <span class="text-sm font-medium leading-snug text-ink sm:flex-1 sm:text-[0.98rem]">{{ $category->name() }}</span>
    <span class="hidden size-8 shrink-0 items-center justify-center rounded-full bg-white sm:flex text-afra-800 shadow-card transition group-hover:bg-afra-600 group-hover:text-white">
        <x-ui-chevron-right class="size-4 flip-rtl" />
    </span>
</a>
