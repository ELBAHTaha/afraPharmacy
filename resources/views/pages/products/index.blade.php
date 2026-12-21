@php
    $pageTitle = $activeCategory ? $activeCategory->name() : __('site.meta.catalogue_title');
    $pageDescription = $activeCategory
        ? ($activeCategory->description() ?? __('site.meta.category_description', ['category' => $activeCategory->name()]))
        : __('site.meta.catalogue_description');
    $baseQuery = array_filter(['q' => $search ?: null, 'tri' => $sort !== 'recent' ? $sort : null]);
@endphp

<x-layouts.site :title="$pageTitle" :description="$pageDescription" :noindex="filled($search)">
    <section class="relative overflow-hidden bg-linear-to-b from-afra-50 to-cream pt-10 pb-8">
        <x-site.leaves class="pointer-events-none absolute -end-10 -top-6 h-56 w-56 text-afra-200/70" />
        <div class="container-afra relative">
            <nav aria-label="Breadcrumb" class="text-sm text-ink-soft">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-afra-700">{{ __('site.nav.home') }}</a></li>
                    <li aria-hidden="true"><x-ui-chevron-right class="size-3.5 flip-rtl" /></li>
                    @if ($activeCategory)
                        <li><a href="{{ route('products.index') }}" class="hover:text-afra-700">{{ __('site.nav.products') }}</a></li>
                        <li aria-hidden="true"><x-ui-chevron-right class="size-3.5 flip-rtl" /></li>
                        <li aria-current="page" class="font-medium text-afra-800">{{ $activeCategory->name() }}</li>
                    @else
                        <li aria-current="page" class="font-medium text-afra-800">{{ __('site.nav.products') }}</li>
                    @endif
                </ol>
            </nav>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-afra-900 sm:text-4xl">{{ $pageTitle }}</h1>
            <p class="mt-3 max-w-2xl text-ink-soft">{{ $activeCategory?->description() ?? __('site.catalogue.intro') }}</p>
        </div>
    </section>

    <div class="container-afra">
        {{-- Toolbar: search + sort --}}
        <form action="{{ route('products.index') }}" method="get" role="search"
              class="card -mt-2 flex flex-col gap-3 p-3 sm:flex-row sm:items-center">
            @if ($activeCategory)
                <input type="hidden" name="categorie" value="{{ $activeCategory->slug }}">
            @endif
            <div class="relative flex-1">
                <label for="catalogue-search" class="sr-only">{{ __('site.nav.search_label') }}</label>
                <x-ui-search class="pointer-events-none absolute start-4 top-1/2 size-5 -translate-y-1/2 text-ink-soft/60" />
                <input id="catalogue-search" type="search" name="q" value="{{ $search }}" maxlength="100"
                       placeholder="{{ __('site.catalogue.search_placeholder') }}" class="field !ps-12">
            </div>
            <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                <label for="catalogue-sort" class="sr-only text-sm whitespace-nowrap text-ink-soft sm:not-sr-only">{{ __('site.catalogue.sort') }}</label>
                <select id="catalogue-sort" name="tri" x-data @change="$el.form.requestSubmit()"
                        class="min-w-0 flex-1 rounded-full border border-cream-300 bg-white py-3 ps-4 pe-10 text-sm sm:flex-none focus:border-afra-500 focus:ring-2 focus:ring-afra-200 focus:outline-none">
                    @foreach (\App\Http\Controllers\ProductController::SORTS as $option)
                        <option value="{{ $option }}" @selected($sort === $option)>{{ __('site.catalogue.sort_options.'.$option) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary shrink-0 !px-5 !py-3">{{ __('site.nav.search_submit') }}</button>
            </div>
        </form>

        {{-- Category filter --}}
        <nav aria-label="{{ __('site.catalogue.categories') }}" class="mt-6 -mx-4 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0">
            <ul class="flex gap-2 sm:flex-wrap">
                <li>
                    <a href="{{ route('products.index', $baseQuery) }}" @class([
                        'inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium whitespace-nowrap transition',
                        'border-afra-600 bg-afra-600 text-white shadow-button' => ! $activeCategory,
                        'border-cream-300 bg-white text-ink hover:border-afra-400' => $activeCategory,
                    ]) @if (! $activeCategory) aria-current="page" @endif>
                        {{ __('site.catalogue.all') }}
                    </a>
                </li>
                @foreach ($categories as $category)
                    @php($isActive = $activeCategory?->is($category))
                    <li>
                        <a href="{{ route('products.index', [...$baseQuery, 'categorie' => $category->slug]) }}" @class([
                            'inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium whitespace-nowrap transition',
                            'border-afra-600 bg-afra-600 text-white shadow-button' => $isActive,
                            'border-cream-300 bg-white text-ink hover:border-afra-400' => ! $isActive,
                        ]) @if ($isActive) aria-current="page" @endif>
                            @svg('ui-'.$category->iconName(), 'size-4')
                            {{ $category->name() }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-ink-soft" role="status">
                {{ trans_choice('site.catalogue.results', $products->total(), ['count' => $products->total()]) }}
                @if ($search)
                    {{ __('site.catalogue.results_for', ['q' => $search]) }}
                @endif
            </p>
            @if ($search || $activeCategory || $sort !== 'recent')
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-afra-700 hover:text-afra-900">{{ __('site.catalogue.reset') }}</a>
            @endif
        </div>

        @if ($products->isNotEmpty())
            <div class="mt-5 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-site.product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $products->onEachSide(1)->links('components.site.pagination') }}
            </div>
        @else
            <div class="card mt-6 flex flex-col items-center px-6 py-14 text-center">
                <span class="flex size-16 items-center justify-center rounded-full bg-afra-100 text-afra-600">
                    <x-ui-package-search class="size-8" />
                </span>
                <h2 class="mt-5 text-xl font-semibold text-afra-900">{{ __('site.catalogue.no_results') }}</h2>
                <p class="mt-2 max-w-md text-ink-soft">{{ __('site.catalogue.no_results_help') }}</p>
                <x-site.whatsapp-link
                    :message="$search
                        ? __('site.whatsapp.search_message', ['pharmacy' => $settings->pharmacy_name, 'q' => $search])
                        : __('site.whatsapp.general_message', ['pharmacy' => $settings->pharmacy_name])"
                    class="btn-primary mt-6">
                    <x-brand-whatsapp class="size-5" />
                    {{ __('site.catalogue.ask_whatsapp') }}
                </x-site.whatsapp-link>
            </div>
        @endif
    </div>
</x-layouts.site>
