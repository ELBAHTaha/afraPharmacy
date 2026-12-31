@php
    $home = route('home', ['locale' => $locale]);
    $isHome = request()->routeIs('home');
    $isProducts = request()->routeIs('products.*');
    $sectionLinks = [
        ['label' => __('site.nav.tips'), 'href' => route('tips.index'), 'active' => request()->routeIs('tips.*')],
        ['label' => __('site.nav.about'), 'href' => $home.'#a-propos'],
        ['label' => __('site.nav.services'), 'href' => $home.'#services'],
        ['label' => __('site.nav.contact'), 'href' => $home.'#contact'],
    ];
    $generalMessage = __('site.whatsapp.general_message', ['pharmacy' => $settings->pharmacy_name]);
@endphp

<header
    x-data="{ menuOpen: false }"
    @keydown.escape.window="menuOpen = false"
    class="sticky top-0 z-30 border-b border-cream-300/60 bg-white/90 backdrop-blur supports-[backdrop-filter]:bg-white/80"
>
    <div class="container-afra flex h-18 items-center gap-3 max-sm:gap-2 lg:h-22 lg:gap-3 xl:gap-5">
        <x-site.logo />

        {{-- Desktop navigation --}}
        <nav aria-label="{{ __('site.nav.main') }}" class="hidden flex-1 lg:block">
            <ul class="flex items-center gap-0.5 text-[0.9rem] font-medium whitespace-nowrap text-ink xl:gap-1 xl:text-[0.95rem]">
                <li>
                    <a href="{{ $home }}" @class([
                        'rounded-full px-3 py-2 transition xl:px-4',
                        'bg-afra-600 text-white shadow-button' => $isHome,
                        'hover:text-afra-700' => ! $isHome,
                    ]) @if ($isHome) aria-current="page" @endif>{{ __('site.nav.home') }}</a>
                </li>
                <li x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false" class="relative">
                    <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-haspopup="true" aria-controls="menu-produits" @class([
                        'inline-flex items-center gap-1 rounded-full px-3 py-2 transition xl:px-4',
                        'bg-afra-600 text-white shadow-button' => $isProducts,
                        'hover:text-afra-700' => ! $isProducts,
                    ])>
                        {{ __('site.nav.products') }}
                        <x-ui-chevron-down class="size-4 transition" ::class="open && 'rotate-180'" />
                    </button>
                    <div id="menu-produits" x-cloak x-show="open" x-transition.origin.top class="absolute start-0 top-full mt-3 w-72 rounded-3xl bg-white p-2 shadow-card-hover ring-1 ring-cream-300/70">
                        <a href="{{ route('products.index') }}" class="flex items-center justify-between rounded-2xl px-4 py-3 font-semibold text-afra-800 hover:bg-afra-50">
                            {{ __('site.nav.all_products') }}
                            <x-ui-arrow-right class="size-4 flip-rtl" />
                        </a>
                        @foreach ($navCategories as $navCategory)
                            <a href="{{ route('products.index', ['categorie' => $navCategory->slug]) }}" class="flex items-center gap-3 rounded-2xl px-4 py-2.5 text-ink hover:bg-afra-50">
                                <span class="flex size-9 items-center justify-center rounded-full bg-afra-100 text-afra-700">
                                    @svg('ui-'.$navCategory->iconName(), 'size-5')
                                </span>
                                {{ $navCategory->name() }}
                            </a>
                        @endforeach
                    </div>
                </li>
                @foreach ($sectionLinks as $link)
                    @php($isActive = $link['active'] ?? false)
                    <li>
                        <a href="{{ $link['href'] }}" @class([
                            'rounded-full px-3 py-2 transition xl:px-4',
                            'bg-afra-600 text-white shadow-button' => $isActive,
                            'hover:text-afra-700' => ! $isActive,
                        ]) @if ($isActive) aria-current="page" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="ms-auto flex items-center gap-2 max-sm:gap-0.5 lg:gap-3">
            <x-site.language-switch class="inline-flex max-sm:[&>a]:px-1.5" />

            <form action="{{ route('products.index') }}" method="get" role="search" class="relative hidden 2xl:block">
                <label for="header-search" class="sr-only">{{ __('site.nav.search_label') }}</label>
                <input id="header-search" type="search" name="q" maxlength="100" value="{{ request()->routeIs('products.index') && is_string(request('q')) ? \Illuminate\Support\Str::limit(request('q'), 100, '') : '' }}"
                       placeholder="{{ __('site.nav.search_placeholder_short') }}"
                       class="w-52 rounded-full border border-cream-300 bg-white py-2.5 ps-5 pe-11 text-sm shadow-sm placeholder:text-ink-soft/60 focus:border-afra-500 focus:ring-2 focus:ring-afra-200 focus:outline-none">
                <button type="submit" class="absolute inset-y-0 end-1 my-1 flex w-9 items-center justify-center rounded-full text-ink hover:bg-afra-50" aria-label="{{ __('site.nav.search_submit') }}">
                    <x-ui-search class="size-[1.1rem]" />
                </button>
            </form>

            <a href="{{ route('products.index') }}" class="flex size-10 items-center justify-center rounded-full text-ink hover:bg-afra-50 max-[359px]:hidden 2xl:hidden" aria-label="{{ __('site.nav.search_label') }}">
                <x-ui-search class="size-5" />
            </a>

            <x-site.whatsapp-link :message="$generalMessage" class="btn-primary hidden !px-5 md:inline-flex lg:max-xl:!px-3">
                <x-brand-whatsapp class="size-5" />
                <span class="lg:max-xl:sr-only">{{ __('site.nav.contact_us') }}</span>
            </x-site.whatsapp-link>

            <button type="button" class="flex size-10 items-center justify-center rounded-full text-afra-900 hover:bg-afra-50 lg:hidden"
                    @click="menuOpen = ! menuOpen" :aria-expanded="menuOpen.toString()" aria-controls="menu-mobile">
                <span class="sr-only" x-text="menuOpen ? @js(__('site.nav.close_menu')) : @js(__('site.nav.open_menu'))">{{ __('site.nav.open_menu') }}</span>
                <x-ui-menu class="size-6" x-show="! menuOpen" />
                <x-ui-x class="size-6" x-cloak x-show="menuOpen" />
            </button>
        </div>
    </div>

    {{-- Mobile navigation --}}
    <div id="menu-mobile" x-cloak x-show="menuOpen" x-collapse class="border-t border-cream-300/60 bg-white lg:hidden">
        <nav aria-label="{{ __('site.nav.main') }}" class="container-afra space-y-5 py-5">
            <form action="{{ route('products.index') }}" method="get" role="search" class="relative">
                <label for="mobile-search" class="sr-only">{{ __('site.nav.search_label') }}</label>
                <input id="mobile-search" type="search" name="q" maxlength="100" placeholder="{{ __('site.nav.search_placeholder') }}" class="field pe-12">
                <button type="submit" class="absolute inset-y-0 end-1.5 my-1.5 flex w-10 items-center justify-center rounded-full bg-afra-600 text-white" aria-label="{{ __('site.nav.search_submit') }}">
                    <x-ui-search class="size-4" />
                </button>
            </form>

            <ul class="grid gap-1 text-base font-medium">
                <li><a href="{{ $home }}" class="block rounded-2xl px-4 py-3 hover:bg-afra-50" @if ($isHome) aria-current="page" @endif>{{ __('site.nav.home') }}</a></li>
                <li><a href="{{ route('products.index') }}" class="block rounded-2xl px-4 py-3 hover:bg-afra-50" @if ($isProducts) aria-current="page" @endif>{{ __('site.nav.all_products') }}</a></li>
                @foreach ($navCategories as $navCategory)
                    <li>
                        <a href="{{ route('products.index', ['categorie' => $navCategory->slug]) }}" class="flex items-center gap-3 rounded-2xl px-4 py-2.5 text-ink-soft hover:bg-afra-50" @click="menuOpen = false">
                            <span class="flex size-8 items-center justify-center rounded-full bg-afra-100 text-afra-700">@svg('ui-'.$navCategory->iconName(), 'size-4')</span>
                            {{ $navCategory->name() }}
                        </a>
                    </li>
                @endforeach
                @foreach ($sectionLinks as $link)
                    <li><a href="{{ $link['href'] }}" class="block rounded-2xl px-4 py-3 hover:bg-afra-50" @click="menuOpen = false" @if ($link['active'] ?? false) aria-current="page" @endif>{{ $link['label'] }}</a></li>
                @endforeach
            </ul>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-cream-300/60 pt-5">
                <x-site.language-switch />
                <x-site.whatsapp-link :message="$generalMessage" class="btn-primary">
                    <x-brand-whatsapp class="size-5" />
                    {{ __('site.nav.contact_us') }}
                </x-site.whatsapp-link>
            </div>
        </nav>
    </div>
</header>
