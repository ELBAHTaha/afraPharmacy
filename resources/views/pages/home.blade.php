@php
    $generalMessage = __('site.whatsapp.general_message', ['pharmacy' => $settings->pharmacy_name]);
    $prescriptionMessage = __('site.whatsapp.prescription_message', ['pharmacy' => $settings->pharmacy_name]);
    $customHeroImage = $settings->heroImageUrl();
    $faqSchema = $faqs->isEmpty() ? null : [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq->question(),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer()],
        ])->all(),
    ];

    // Section backgrounds, assigned from the bottom of the page: the last section fades into the
    // footer, and light and tinted (mint / cream) bands alternate above it, whichever optional
    // sections (health tips, FAQ) are shown.
    $sections = array_keys(array_filter([
        'featured' => true,
        'info' => true,
        'prescription' => true,
        'services' => true,
        'tips' => $healthTips->isNotEmpty(),
        'faq' => $faqs->isNotEmpty(),
        'about' => true,
    ]));
    $bands = [];
    foreach (array_reverse($sections) as $position => $section) {
        $bands[$section] = match (true) {
            $position === 0 => 'band-end',
            $position % 2 === 0 => 'band-light',
            $position % 4 === 1 => 'band-mint',
            default => 'band-cream',
        };
    }
@endphp

<x-layouts.site :json-ld="array_filter([$faqSchema])">
    {{-- ============ HERO ============ --}}
    <section class="relative isolate overflow-hidden bg-cream" aria-labelledby="hero-title">
        <div class="absolute inset-0 -z-10">
            <img src="{{ asset('images/hero-shelves.webp') }}" alt="" width="1600" height="563"
                 class="size-full object-cover object-right rtl:-scale-x-100">
            <div class="absolute inset-0 bg-linear-to-r from-cream from-30% via-cream/80 via-55% to-cream/10 rtl:bg-linear-to-l"></div>
            <div class="absolute inset-x-0 bottom-0 h-24 bg-linear-to-t from-cream to-transparent"></div>
        </div>
        <x-site.leaves class="pointer-events-none absolute -start-14 top-10 -z-10 hidden h-72 w-72 text-afra-200/80 md:block" />

        <div class="container-afra grid items-center gap-8 pt-12 pb-24 md:pt-16 lg:min-h-[34rem] lg:grid-cols-[1.05fr_1fr] lg:pb-28">
            <div class="animate-fade-up">
                <p class="eyebrow">
                    <x-ui-map-pin class="size-4" />
                    {{ __('site.hero.eyebrow') }}
                </p>
                <h1 id="hero-title" class="mt-4 text-[2.9rem] leading-[1.02] font-extrabold tracking-tight text-afra-900 sm:text-6xl lg:text-[4.4rem]">
                    <span class="block">{{ __('site.hero.title_start') }}</span>
                    <span class="block">
                        @if (filled(__('site.hero.title_middle')))
                            {{ __('site.hero.title_middle') }}
                        @endif
                        <span class="relative inline-block">
                            {{ __('site.hero.title_highlight') }}
                            <svg class="absolute -bottom-3 start-0 h-4 w-full text-afra-600" viewBox="0 0 300 16" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M4 12C80 3 190 1 296 8" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </span>
                </h1>
                <p class="mt-7 max-w-md text-lg leading-relaxed text-ink-soft">{{ __('site.hero.text') }}</p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <x-site.whatsapp-link :message="$generalMessage" class="btn-primary group !px-6 !py-3.5 text-base">
                        <x-brand-whatsapp class="size-6" />
                        {{ __('site.hero.cta') }}
                        <x-ui-arrow-right class="size-4 transition group-hover:translate-x-0.5 flip-rtl" />
                    </x-site.whatsapp-link>
                    <a href="{{ route('products.index') }}" class="btn-outline">{{ __('site.hero.secondary_cta') }}</a>
                </div>

                <p class="mt-6 flex items-center gap-2 text-sm text-ink-soft">
                    <x-ui-heart-handshake class="size-5 text-afra-600" />
                    {{ __('site.hero.trust') }}
                </p>
            </div>

            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                @if ($customHeroImage)
                    <img src="{{ $customHeroImage }}" alt="{{ __('site.hero.photo_alt', ['pharmacy' => $settings->pharmacy_name]) }}" width="720" height="560" fetchpriority="high"
                         class="aspect-[4/3] w-full rounded-5xl object-cover shadow-card-hover ring-8 ring-white/70">
                @else
                    <img src="{{ asset('images/pharmacie-afra-comptoir.webp') }}"
                         srcset="{{ asset('images/pharmacie-afra-comptoir-560.webp') }} 560w, {{ asset('images/pharmacie-afra-comptoir.webp') }} 960w"
                         sizes="(min-width: 1024px) 36rem, (min-width: 640px) 28rem, 100vw"
                         alt="{{ __('site.hero.photo_alt', ['pharmacy' => $settings->pharmacy_name]) }}" width="960" height="850" fetchpriority="high"
                         class="w-full rounded-5xl object-cover shadow-card-hover ring-8 ring-white/70">
                @endif
            </div>
        </div>
    </section>

    <div class="{{ $bands['featured'] }} !border-t-0 !pt-0">
        {{-- ============ CATEGORIES ============ --}}
        <section aria-labelledby="categories-title" class="relative z-10 -mt-14">
            <div class="container-afra">
                <h2 id="categories-title" class="sr-only">{{ __('site.categories.title') }}</h2>
                <div class="card grid grid-cols-2 gap-1 p-2 sm:p-3 lg:grid-cols-4 lg:divide-x lg:divide-cream-300/70">
                    @foreach ($categories as $category)
                        <x-site.category-tile :category="$category" class="lg:mx-2" />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ FEATURED PRODUCTS + TEAM CARD ============ --}}
        <section aria-labelledby="featured-title" class="container-afra mt-14 grid gap-6 xl:grid-cols-[1fr_19rem]">
            <div>
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <h2 id="featured-title" class="section-title flex items-center gap-4">
                        <span class="hidden h-0.5 w-12 rounded bg-afra-400 sm:block" aria-hidden="true"></span>
                        {{ __('site.featured.title') }}
                    </h2>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-afra-700 hover:text-afra-900">
                        {{ __('site.featured.view_all') }}
                        <x-ui-arrow-right class="size-4 flip-rtl" />
                    </a>
                </div>

                @if ($featuredProducts->isNotEmpty())
                    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-4">
                        @foreach ($featuredProducts as $product)
                            <x-site.product-card :product="$product" />
                        @endforeach
                    </div>
                @else
                    <div class="card mt-6 p-8 text-center text-ink-soft">{{ __('site.featured.empty') }}</div>
                @endif
            </div>

            <aside class="relative overflow-hidden rounded-4xl bg-linear-to-br from-afra-100 via-afra-50 to-cream-200 p-7 shadow-card xl:mt-14" aria-labelledby="team-title">
                <x-site.leaves class="pointer-events-none absolute -end-6 -top-6 h-28 w-28 text-afra-300/40" />
                <x-ui-stethoscope class="pointer-events-none absolute -end-4 -bottom-5 size-36 rotate-12 text-afra-600/15" aria-hidden="true" />
                <div class="relative">
                    <h2 id="team-title" class="text-2xl font-bold leading-tight text-afra-900">{{ __('site.team.title') }}</h2>
                    <p class="mt-3 text-ink-soft">{{ __('site.team.text') }}</p>
                    <x-site.whatsapp-link :message="$generalMessage" class="btn-outline mt-6">
                        {{ __('site.team.cta') }}
                        <x-ui-arrow-right class="size-4 flip-rtl" />
                    </x-site.whatsapp-link>
                </div>
            </aside>
        </section>

    </div>

    {{-- ============ TRUST & PRACTICAL INFO STRIP ============ --}}
    <section aria-label="{{ __('site.info.hours') }} · {{ __('site.info.address') }}" class="{{ $bands['info'] }}">
        <div class="container-afra">
            <div class="grid overflow-hidden rounded-4xl bg-white shadow-card lg:grid-cols-[1fr_20rem]">
                <ul class="grid gap-6 p-6 sm:grid-cols-2 lg:grid-cols-4 lg:gap-0 lg:divide-x lg:divide-cream-300 lg:p-8">
                    <li class="flex items-start gap-3 lg:flex-col lg:px-5">
                        <x-ui-shield-check class="size-8 shrink-0 text-afra-700" />
                        <p class="text-sm font-medium text-ink">{{ __('site.trust.selection') }}</p>
                    </li>
                    <li class="flex items-start gap-3 lg:flex-col lg:px-5">
                        <x-ui-headset class="size-8 shrink-0 text-afra-700" />
                        <p class="text-sm font-medium text-ink">{{ __('site.trust.advice') }}</p>
                    </li>
                    <li class="flex items-start gap-3 lg:flex-col lg:px-5">
                        <x-ui-clock class="size-8 shrink-0 text-afra-700" />
                        <div class="text-sm">
                            <p class="font-semibold text-ink">{{ __('site.info.hours') }}</p>
                            <p class="mt-1 whitespace-pre-line text-ink-soft">{{ $settings->openingHours() ?? __('site.info.pending') }}</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 lg:flex-col lg:px-5">
                        <x-ui-map-pin class="size-8 shrink-0 text-afra-700" />
                        <div class="text-sm">
                            <p class="font-semibold text-ink">{{ __('site.info.address') }}</p>
                            <p class="mt-1 text-ink-soft">{{ $settings->address() ?? __('site.info.pending') }}</p>
                        </div>
                    </li>
                </ul>
                <x-site.map-preview />
            </div>
        </div>
    </section>

    {{-- ============ PRESCRIPTION ============ --}}
    <section id="ordonnance" aria-labelledby="prescription-title" class="{{ $bands['prescription'] }} scroll-mt-20">
        <div class="container-afra">
            <div class="relative grid overflow-hidden rounded-5xl bg-afra-800 text-white shadow-card-hover lg:grid-cols-[1.2fr_1fr]">
                <x-site.leaves class="pointer-events-none absolute -end-10 -top-10 h-64 w-64 text-afra-700/60" />
                <div class="relative p-8 sm:p-12">
                    <p class="eyebrow text-afra-200"><x-ui-file-text class="size-4" /> {{ __('site.prescription.eyebrow') }}</p>
                    <h2 id="prescription-title" class="mt-3 text-3xl font-bold sm:text-4xl">{{ __('site.prescription.title') }}</h2>
                    <p class="mt-2 text-xl text-afra-100">{{ __('site.prescription.subtitle') }}</p>
                    <p class="mt-5 max-w-xl text-afra-100/90">{{ __('site.prescription.text') }}</p>
                    <x-site.whatsapp-link :message="$prescriptionMessage" class="btn mt-8 bg-white px-7 py-3.5 text-base text-afra-800 shadow-lg hover:bg-afra-50">
                        <x-ui-camera class="size-5" />
                        {{ __('site.prescription.cta') }}
                    </x-site.whatsapp-link>
                </div>
                <div class="relative bg-afra-900/40 p-8 sm:p-12">
                    <ol class="space-y-5">
                        @foreach (__('site.prescription.steps') as $step)
                            <li class="flex items-start gap-4">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-afra-500 font-bold">{{ $loop->iteration }}</span>
                                <span class="pt-1.5 text-afra-50">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                    <p class="mt-8 flex gap-3 rounded-2xl bg-white/10 p-4 text-sm leading-relaxed text-afra-100">
                        <x-ui-info class="mt-0.5 size-5 shrink-0" />
                        <span>{{ __('site.prescription.disclaimer') }}</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ SERVICES ============ --}}
    <section id="services" aria-labelledby="services-title" class="{{ $bands['services'] }} scroll-mt-20">
        <div class="container-afra">
            <div class="max-w-2xl">
                <p class="eyebrow">{{ __('site.services.eyebrow') }}</p>
                <h2 id="services-title" class="section-title mt-2">{{ __('site.services.title') }}</h2>
            </div>
            @php
                $serviceIcons = ['advice' => 'headset', 'proximity' => 'store', 'prescription' => 'file-text', 'wellness' => 'heart-pulse'];
            @endphp
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (__('site.services.items') as $key => $service)
                    <article class="card p-6 transition hover:-translate-y-1 hover:shadow-card-hover">
                        <span class="flex size-14 items-center justify-center rounded-2xl bg-afra-100 text-afra-700">
                            @svg('ui-'.$serviceIcons[$key], 'size-7')
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-afra-900">{{ $service['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $service['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ HEALTH TIPS ============ --}}
    @if ($healthTips->isNotEmpty())
        <section id="conseils" aria-labelledby="tips-title" class="{{ $bands['tips'] }} scroll-mt-20">
            <div class="container-afra">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="max-w-2xl">
                        <p class="eyebrow"><x-ui-lightbulb class="size-4" /> {{ __('site.tips.eyebrow') }}</p>
                        <h2 id="tips-title" class="section-title mt-2">{{ __('site.tips.title') }}</h2>
                        <p class="mt-3 text-ink-soft">{{ __('site.tips.intro') }}</p>
                    </div>
                    <a href="{{ route('tips.index') }}" class="btn-outline">
                        {{ __('site.tips.view_all') }}
                        <x-ui-arrow-right class="size-4 flip-rtl" />
                    </a>
                </div>
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($healthTips as $tip)
                        <x-site.health-tip-card :tip="$tip" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ FAQ ============ --}}
    @if ($faqs->isNotEmpty())
        <section id="faq" aria-labelledby="faq-title" class="{{ $bands['faq'] }} scroll-mt-20">
            <div class="container-afra grid gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:gap-14">
                <div>
                    <p class="eyebrow"><x-ui-message-circle-question class="size-4" /> {{ __('site.faq.eyebrow') }}</p>
                    <h2 id="faq-title" class="section-title mt-2">{{ __('site.faq.title') }}</h2>
                    <p class="mt-3 text-ink-soft">{{ __('site.faq.intro') }}</p>
                    <div class="mt-8 hidden rounded-4xl bg-white p-6 shadow-card lg:block">
                        <p class="font-semibold text-afra-900">{{ __('site.faq.more') }}</p>
                        <x-site.whatsapp-link :message="$generalMessage" class="btn-primary mt-4">
                            <x-brand-whatsapp class="size-5" /> {{ __('site.faq.more_cta') }}
                        </x-site.whatsapp-link>
                    </div>
                </div>
                <div>
                    <x-site.faq-list :faqs="$faqs" />
                    <div class="mt-6 flex flex-wrap items-center gap-3 lg:hidden">
                        <p class="font-semibold text-afra-900">{{ __('site.faq.more') }}</p>
                        <x-site.whatsapp-link :message="$generalMessage" class="btn-primary">
                            <x-brand-whatsapp class="size-5" /> {{ __('site.faq.more_cta') }}
                        </x-site.whatsapp-link>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ============ ABOUT + CONTACT ============ --}}
    @php
        $mapEmbedUrl = $settings->mapEmbedUrl($locale);
        $contactRows = [
            ['icon' => 'clock', 'title' => __('site.info.hours'), 'value' => $settings->openingHours() ?? __('site.info.pending')],
            ['icon' => 'moon', 'title' => __('site.info.garde'), 'value' => $settings->gardeInformation() ?? __('site.info.garde_help')],
            ['icon' => 'map-pin', 'title' => __('site.info.address'), 'value' => $settings->address() ?? __('site.info.pending')],
        ];
    @endphp
    <section id="a-propos" aria-labelledby="about-title" class="{{ $bands['about'] }} scroll-mt-20">
        <div class="container-afra">
            <div class="grid items-center gap-10 lg:grid-cols-[1.1fr_1fr] lg:gap-14">
                <div>
                    <p class="eyebrow">{{ __('site.about.eyebrow') }}</p>
                    <h2 id="about-title" class="section-title mt-2">{{ __('site.about.title') }}</h2>
                    <div class="prose-afra mt-5 text-lg leading-relaxed text-ink-soft">
                        @foreach (__('site.about.paragraphs') as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    @if ($settings->pharmacistName())
                        <div class="mt-6 flex items-center gap-3">
                            <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-afra-100 text-afra-700">
                                <x-ui-stethoscope class="size-6" />
                            </span>
                            <p class="leading-snug">
                                <span class="block font-semibold text-afra-900">{{ __('site.about.pharmacist', ['name' => $settings->pharmacistName()]) }}</span>
                                <span class="text-sm text-ink-soft">{{ __('site.about.pharmacist_role') }}</span>
                            </p>
                        </div>
                    @endif
                    <a href="{{ route('products.index') }}" class="btn-primary mt-8">
                        {{ __('site.hero.secondary_cta') }}
                        <x-ui-arrow-right class="size-4 flip-rtl" />
                    </a>
                </div>

                <section id="contact" aria-labelledby="contact-title" class="card scroll-mt-28 p-6 sm:p-8">
                    <img src="{{ asset('images/pharmacie-afra-devanture.webp') }}" alt="{{ __('site.contact.storefront_alt', ['pharmacy' => $settings->pharmacy_name]) }}"
                         width="960" height="540" loading="lazy" decoding="async"
                         class="mb-6 aspect-video w-full rounded-3xl object-cover">
                    <p class="eyebrow">{{ __('site.contact.eyebrow') }}</p>
                    <h2 id="contact-title" class="mt-2 text-2xl font-bold text-afra-900">{{ __('site.contact.title') }}</h2>
                    <p class="mt-2 text-ink-soft">{{ __('site.contact.text') }}</p>

                    <dl class="mt-6 divide-y divide-cream-300/70">
                        @foreach ($contactRows as $row)
                            <div class="flex items-start gap-4 py-4 first:pt-0">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-afra-100 text-afra-700">
                                    @svg('ui-'.$row['icon'], 'size-5')
                                </span>
                                <div class="min-w-0 text-sm leading-relaxed">
                                    <dt class="font-semibold text-afra-900">{{ $row['title'] }}</dt>
                                    <dd class="mt-0.5 whitespace-pre-line text-ink-soft">{{ $row['value'] }}</dd>
                                    @if ($row['icon'] === 'map-pin' && $settings->directionsUrl())
                                        <dd class="mt-1.5">
                                            <a href="{{ $settings->directionsUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-semibold text-afra-700 hover:text-afra-900">
                                                <x-ui-navigation class="size-4" /> {{ __('site.info.directions') }}
                                            </a>
                                        </dd>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </dl>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <x-site.whatsapp-link :message="$generalMessage" class="btn-primary">
                            <x-brand-whatsapp class="size-5" /> {{ __('site.info.whatsapp') }}
                        </x-site.whatsapp-link>
                        <x-site.whatsapp-link :message="$prescriptionMessage" class="btn-outline">
                            <x-ui-camera class="size-5" /> {{ __('site.prescription.cta') }}
                        </x-site.whatsapp-link>
                        @if ($settings->phoneUrl())
                            <a href="{{ $settings->phoneUrl() }}" class="btn-light">
                                <x-ui-phone class="size-5" /> <span dir="ltr">{{ $settings->phone }}</span>
                            </a>
                        @endif
                    </div>
                </section>
            </div>

            {{-- The interactive map only appears once the pharmacist has set it; until then the info strip shows the placeholder. --}}
            @if ($mapEmbedUrl)
                <div class="mt-8 overflow-hidden rounded-4xl bg-white shadow-card">
                    <iframe src="{{ $mapEmbedUrl }}" title="{{ __('site.info.map_title') }}"
                            class="h-80 w-full lg:h-96" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            @endif
        </div>
    </section>
</x-layouts.site>
