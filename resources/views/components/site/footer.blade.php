@php
    $home = route('home', ['locale' => $locale]);
    $socialLinks = $settings->socialLinks();
@endphp

<footer class="relative mt-16 overflow-hidden bg-afra-900 text-afra-50">
    {{-- Soft wave edge, as in the approved design --}}
    <svg class="absolute inset-x-0 top-0 h-10 w-full -translate-y-px text-cream" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor" d="M0 0h1440v18c-240 30-480 42-720 30S240 12 0 34Z"/>
    </svg>
    <x-site.leaves class="pointer-events-none absolute -start-10 bottom-0 h-56 w-56 text-afra-700/70" />
    <x-site.leaves class="pointer-events-none absolute -end-8 -bottom-6 h-48 w-48 -scale-x-100 text-afra-700/60" />

    <div class="container-afra relative grid gap-10 pt-20 pb-10 md:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1.2fr_auto] lg:gap-12">
        <div>
            <x-site.logo inverse />
            <p @class([
                'mt-3 text-2xl text-afra-100 -rotate-2',
                'font-script' => ! $isRtl,
                'font-semibold' => $isRtl,
            ])>{{ __('site.footer.tagline') }}</p>
        </div>

        <nav aria-labelledby="footer-links">
            <h2 id="footer-links" class="text-lg font-semibold text-white">{{ __('site.footer.links') }}</h2>
            <ul class="mt-4 space-y-2 text-afra-100/90">
                <li><a class="hover:text-white" href="{{ $home }}">{{ __('site.nav.home') }}</a></li>
                <li><a class="hover:text-white" href="{{ route('products.index') }}">{{ __('site.nav.products') }}</a></li>
                <li><a class="hover:text-white" href="{{ $home }}#preparations">{{ __('site.nav.preparations') }}</a></li>
                <li><a class="hover:text-white" href="{{ route('tips.index') }}">{{ __('site.nav.tips') }}</a></li>
                <li><a class="hover:text-white" href="{{ $home }}#faq">{{ __('site.nav.faq') }}</a></li>
                <li><a class="hover:text-white" href="{{ $home }}#a-propos">{{ __('site.nav.about') }}</a></li>
                <li><a class="hover:text-white" href="{{ $home }}#services">{{ __('site.nav.services') }}</a></li>
                <li><a class="hover:text-white" href="{{ $home }}#contact">{{ __('site.nav.contact') }}</a></li>
            </ul>
        </nav>

        <div>
            <h2 class="text-lg font-semibold text-white">{{ __('site.footer.contact') }}</h2>
            <ul class="mt-4 space-y-3 text-afra-100/90">
                <li class="flex items-start gap-3">
                    <x-ui-map-pin class="mt-0.5 size-5 shrink-0 text-afra-300" />
                    <span>{{ $settings->address() ?? __('site.info.pending') }}</span>
                </li>
                @if ($settings->phone)
                    <li class="flex items-center gap-3">
                        <x-ui-phone class="size-5 shrink-0 text-afra-300" />
                        <a class="hover:text-white" href="{{ $settings->phoneUrl() }}" dir="ltr">{{ $settings->phone }}</a>
                    </li>
                @endif
                @if ($settings->email)
                    <li class="flex items-center gap-3">
                        <x-ui-mail class="size-5 shrink-0 text-afra-300" />
                        <a class="hover:text-white break-all" href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
                    </li>
                @endif
            </ul>

            @if ($socialLinks)
                <h2 class="mt-6 text-lg font-semibold text-white">{{ __('site.footer.follow') }}</h2>
                <ul class="mt-3 flex gap-3">
                    @foreach ($socialLinks as $network => $url)
                        <li>
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="flex size-11 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white hover:text-afra-900">
                                @svg('brand-'.$network, 'size-5')
                                <span class="sr-only">{{ __('site.social.'.$network) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="lg:self-center">
            <x-site.whatsapp-link
                :message="__('site.whatsapp.general_message', ['pharmacy' => $settings->pharmacy_name])"
                class="btn border-2 border-afra-300 px-6 py-3.5 text-white hover:bg-white hover:text-afra-900"
            >
                <x-brand-whatsapp class="size-6" />
                {{ __('site.hero.cta') }}
            </x-site.whatsapp-link>
        </div>
    </div>

    <div class="relative border-t border-white/10">
        <div class="container-afra flex justify-center pt-6">
            <p class="flex flex-wrap items-center justify-center gap-2.5 text-sm text-afra-100">
                {{ __('site.footer.developed_by') }}
                <a href="https://keyinov.com" target="_blank" rel="noopener" dir="ltr"
                   class="inline-flex items-center gap-1.5 rounded-full border border-afra-300/60 bg-white/10 px-4 py-1.5 font-bold tracking-wide text-white transition hover:border-white hover:bg-white hover:text-afra-900">
                    keyinov
                    <x-ui-arrow-right class="size-3.5 -rotate-45" />
                </a>
            </p>
        </div>
        <div class="container-afra flex flex-col gap-2 py-6 text-xs text-afra-100/70 md:flex-row md:items-center md:justify-between">
            <p>© {{ now()->year }} {{ $settings->pharmacy_name }}. {{ __('site.footer.rights') }}</p>
            <p class="max-w-2xl md:text-end">{{ __('site.footer.disclaimer') }} {{ __('site.footer.illustrations') }}</p>
        </div>
    </div>
</footer>
