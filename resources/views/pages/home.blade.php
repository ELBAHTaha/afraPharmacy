@php
    $generalMessage = __('site.whatsapp.general_message', ['pharmacy' => $settings->pharmacy_name]);
    $prescriptionMessage = __('site.whatsapp.prescription_message', ['pharmacy' => $settings->pharmacy_name]);
    $customHeroImage = $settings->heroImageUrl();
    $mapEmbedUrl = $settings->mapEmbedUrl($locale);
    $heroName = str(__('site.hero.name', ['pharmacy' => $settings->pharmacy_name]));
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
        'location' => true,
        'featured' => true,
        'prescription' => true,
        'services' => true,
        'preparations' => $preparations->isNotEmpty(),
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
    {{-- Gold panel (name, pharmacist, contact details) fading into a photo of the pharmacy. --}}
    <section class="relative isolate overflow-hidden bg-gold-50 lg:flex lg:items-center" aria-labelledby="hero-title">
        <div class="absolute inset-0 -z-20 bg-[radial-gradient(60rem_30rem_at_0%_100%,var(--color-gold-200),transparent_70%),radial-gradient(40rem_24rem_at_30%_0%,white,transparent_75%)] rtl:-scale-x-100"></div>
        <x-site.leaves class="pointer-events-none absolute -start-16 bottom-2 -z-10 size-56 text-gold-400/35 rtl:-scale-x-100 lg:size-72" />

        <div class="px-4 pt-9 pb-7 text-center sm:px-6 lg:min-w-0 lg:flex-1 lg:ps-8 lg:pe-4 lg:py-8">
            <h1 id="hero-title" class="leading-none font-bold">
                <span class="text-gold block px-2 ltr:pt-1 ltr:pb-2 ltr:font-logo ltr:text-[4.75rem] ltr:font-normal rtl:pt-3 rtl:text-6xl rtl:leading-[1.3] ltr:sm:text-[5.5rem] ltr:lg:text-[5rem] ltr:xl:text-[6.75rem] rtl:xl:text-7xl">{{ $heroName->before(' ') }}</span>
                @if ($heroName->contains(' '))
                    <span class="text-gold block font-extrabold uppercase ltr:-mt-2 ltr:text-7xl ltr:tracking-[0.06em] rtl:-mt-2 rtl:pt-3 rtl:pb-2 rtl:text-7xl rtl:leading-[1.3] ltr:sm:text-8xl ltr:xl:text-[7rem] rtl:xl:text-8xl">{{ $heroName->after(' ') }}</span>
                @endif
                <span class="sr-only">, {{ __('site.hero.locality') }}</span>
            </h1>

            <p class="mx-auto mt-3 flex max-w-md items-center gap-3 text-lg lg:max-w-xs xl:max-w-md font-medium text-gold-700 ltr:tracking-[0.14em] sm:text-xl">
                <span class="h-px flex-1 bg-linear-to-r from-transparent to-gold-400 rtl:bg-linear-to-l" aria-hidden="true"></span>
                {{ __('site.hero.tagline') }}
                <span class="h-px flex-1 bg-linear-to-l from-transparent to-gold-400 rtl:bg-linear-to-r" aria-hidden="true"></span>
            </p>

            @if ($settings->pharmacistName())
                <p class="mt-4 text-2xl font-semibold text-gold-800 sm:text-[1.7rem]">{{ __('site.about.pharmacist', ['name' => $settings->pharmacistName()]) }}</p>
            @endif

            <ul class="mx-auto mt-3 flex max-w-md flex-wrap justify-center gap-x-6 gap-y-1 font-medium text-gold-900 sm:text-lg">
                @if ($settings->phoneUrl())
                    <li>
                        <a href="{{ $settings->phoneUrl() }}" class="inline-flex items-center gap-2.5 py-1 hover:text-afra-700">
                            <x-ui-phone class="size-5 shrink-0 text-gold-600" />
                            <span class="sr-only">{{ __('site.hero.phone') }}</span>
                            <span dir="ltr">{{ $settings->phone }}</span>
                        </a>
                    </li>
                @endif
                @if ($settings->hasWhatsApp())
                    <li>
                        <x-site.whatsapp-link :message="$generalMessage" class="inline-flex items-center gap-2.5 py-1 hover:text-afra-700">
                            <x-brand-whatsapp class="size-5 shrink-0 text-gold-600" />
                            <span class="sr-only">WhatsApp</span>
                            <span dir="ltr">{{ \App\Support\WhatsApp::displayNumber($settings->whatsapp_number) }}</span>
                        </x-site.whatsapp-link>
                    </li>
                @endif
                @if ($settings->address())
                    <li>
                        <a href="{{ $settings->directionsUrl() ?? '#contact' }}" target="_blank" rel="noopener noreferrer" class="block py-1 text-balance hover:text-afra-700">
                            <x-ui-map-pin class="me-1 inline size-5 align-[-0.2em] text-gold-600" />
                            {{ $settings->address() }}
                            <span class="sr-only">{{ __('site.whatsapp.opens_in_new_tab') }}</span>
                        </a>
                    </li>
                @endif
            </ul>

            <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                <x-site.whatsapp-link :message="$generalMessage" class="btn-primary group">
                    <x-brand-whatsapp class="size-5" />
                    {{ __('site.hero.cta') }}
                </x-site.whatsapp-link>
                <a href="{{ route('products.index') }}" class="btn-outline">{{ __('site.hero.secondary_cta') }}</a>
            </div>
        </div>

        {{-- Half of the hero on desktop. The shop photo is never cropped top or bottom: it takes the full height, and its
             stretched, blurred edge fills what remains of the half. On phones the frame has the proportions of the shop front. --}}
        <div class="hero-photo relative isolate mx-auto aspect-[840/903] w-full overflow-hidden sm:mb-8 sm:max-w-xl sm:rounded-4xl lg:mx-0 lg:mb-0 lg:aspect-auto lg:min-h-[clamp(36rem,min(50vw,100svh-7.75rem),50rem)] lg:w-1/2 lg:max-w-5xl lg:shrink-0 lg:self-stretch lg:rounded-none">
            @unless ($customHeroImage)
                <img src="{{ asset('images/hero-boutique.webp') }}" alt="" width="956" height="903" aria-hidden="true"
                     class="absolute inset-0 -z-10 hidden size-full origin-left scale-x-[6] object-fill blur-[3px] lg:block rtl:origin-right">
            @endunless
            <img src="{{ $customHeroImage ?? asset('images/hero-boutique.webp') }}"
                 alt="{{ __('site.hero.photo_alt', ['pharmacy' => $settings->pharmacy_name]) }}" width="956" height="903" fetchpriority="high"
                 @class([
                     'absolute inset-y-0 end-0 size-full object-cover',
                     'hero-photo object-left lg:aspect-[956/903] lg:w-auto lg:max-w-full' => ! $customHeroImage,
                 ])>
        </div>
    </section>

    <div class="{{ $bands['location'] }} !border-t-0 !pt-0">
        {{-- ============ CATEGORIES ============ --}}
        <section aria-labelledby="categories-title" class="mt-6 sm:mt-8">
            <div class="container-afra">
                <h2 id="categories-title" class="sr-only">{{ __('site.categories.title') }}</h2>
                <div class="card grid grid-cols-2 gap-1 p-2 sm:p-3 lg:grid-cols-4 lg:divide-x lg:divide-cream-300/70">
                    @foreach ($categories as $category)
                        <x-site.category-tile :category="$category" class="lg:mx-2" />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ ADDRESS, HOURS & MAP ============ --}}
        <section id="adresse" aria-labelledby="location-title" class="container-afra mt-8 scroll-mt-28 sm:mt-10">
            <div class="grid overflow-hidden rounded-4xl bg-white shadow-card lg:grid-cols-[1fr_1.4fr]">
                <div class="flex flex-col gap-6 p-6 sm:p-9">
                    <div class="flex items-start gap-4">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-afra-100 text-afra-700">
                            <x-ui-map-pin class="size-6" />
                        </span>
                        <div class="min-w-0">
                            <h2 id="location-title" class="section-title">{{ __('site.info.address') }}</h2>
                            <p class="mt-2 text-lg leading-relaxed font-medium text-ink sm:text-xl">{{ $settings->address() ?? __('site.info.pending') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-afra-100 text-afra-700">
                            <x-ui-clock class="size-6" />
                        </span>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-afra-900">{{ __('site.info.hours') }}</h3>
                            <p class="mt-1 whitespace-pre-line text-ink-soft">{{ $settings->openingHours() ?? __('site.info.pending') }}</p>
                        </div>
                    </div>

                    <div class="mt-auto flex flex-wrap gap-3">
                        @if ($settings->directionsUrl())
                            <a href="{{ $settings->directionsUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-primary">
                                <x-ui-navigation class="size-5" /> {{ __('site.info.directions') }}
                                <span class="sr-only">{{ __('site.whatsapp.opens_in_new_tab') }}</span>
                            </a>
                        @endif
                        @if ($settings->phoneUrl())
                            <a href="{{ $settings->phoneUrl() }}" class="btn-outline">
                                <x-ui-phone class="size-5" /> <span dir="ltr">{{ $settings->phone }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- The interactive map only appears once the pharmacist has set the address; until then a placeholder is shown. --}}
                @if ($mapEmbedUrl)
                    <iframe src="{{ $mapEmbedUrl }}" title="{{ __('site.info.map_title') }}"
                            class="h-80 w-full bg-afra-50 lg:h-full lg:min-h-96" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                @else
                    <x-site.map-preview />
                @endif
            </div>

            <ul class="mt-6 flex flex-wrap justify-center gap-x-10 gap-y-3 text-sm font-medium text-ink">
                <li class="flex items-center gap-2.5">
                    <x-ui-shield-check class="size-6 shrink-0 text-afra-700" />
                    {{ __('site.trust.selection') }}
                </li>
                <li class="flex items-center gap-2.5">
                    <x-ui-headset class="size-6 shrink-0 text-afra-700" />
                    {{ __('site.trust.advice') }}
                </li>
            </ul>
        </section>
    </div>

    {{-- ============ FEATURED PRODUCTS + TEAM CARD ============ --}}
    <section aria-labelledby="featured-title" class="{{ $bands['featured'] }}">
        <div class="container-afra grid gap-6 xl:grid-cols-[1fr_19rem]">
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
        </div>
    </section>

    {{-- ============ PRESCRIPTION ============ --}}
    <section id="ordonnance" aria-labelledby="prescription-title" class="{{ $bands['prescription'] }} scroll-mt-20">
        <div class="container-afra">
            <div class="relative grid overflow-hidden rounded-5xl bg-afra-800 text-white shadow-card-hover lg:grid-cols-[1.2fr_1fr]">
                <img src="{{ asset('images/fond-ordonnance.webp') }}" alt="" width="1493" height="632" loading="lazy" decoding="async"
                     class="fond-fade-start pointer-events-none absolute inset-0 size-full object-cover opacity-35 mix-blend-screen lg:translate-x-[9%] lg:opacity-50 rtl:-scale-x-100 rtl:lg:-translate-x-[9%]">
                <div class="relative p-8 sm:p-12">
                    <p class="eyebrow text-afra-200"><x-ui-file-text class="size-4" /> {{ __('site.prescription.eyebrow') }}</p>
                    <h2 id="prescription-title" class="mt-3 text-3xl font-bold sm:text-4xl">{{ __('site.prescription.title') }}</h2>
                    <p class="mt-2 text-xl text-afra-100">{{ __('site.prescription.subtitle') }}</p>
                    <p class="mt-5 max-w-xl text-afra-100 lg:max-w-md">{{ __('site.prescription.text') }}</p>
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
                    <p class="mt-8 flex gap-3 rounded-2xl bg-afra-900/60 p-4 text-sm leading-relaxed text-afra-100 ring-1 ring-white/10">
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
                $serviceIcons = ['advice' => 'headset', 'proximity' => 'store', 'prescription' => 'file-text', 'preparations' => 'leaf', 'wellness' => 'heart-pulse'];
                $services = \Illuminate\Support\Arr::except(__('site.services.items'), $preparations->isEmpty() ? ['preparations'] : []);
            @endphp
            <div @class(['mt-8 grid gap-5 sm:grid-cols-2', 'lg:grid-cols-3 xl:grid-cols-5' => count($services) === 5, 'lg:grid-cols-4' => count($services) !== 5])>
                @foreach ($services as $key => $service)
                    <article class="card group relative flex flex-col p-6 transition hover:-translate-y-1 hover:shadow-card-hover sm:max-lg:last:odd:col-span-2">
                        <span class="flex size-14 items-center justify-center rounded-2xl bg-afra-100 text-afra-700">
                            @svg('ui-'.$serviceIcons[$key], 'size-7')
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-afra-900">
                            @isset($service['link'])
                                <a href="#{{ $key }}" class="after:absolute after:inset-0 after:rounded-3xl">{{ $service['title'] }}</a>
                            @else
                                {{ $service['title'] }}
                            @endisset
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $service['text'] }}</p>
                        @isset($service['link'])
                            <p class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-afra-700" aria-hidden="true">
                                {{ $service['link'] }}
                                <x-ui-arrow-right class="size-4 shrink-0 transition group-hover:translate-x-0.5 flip-rtl" />
                            </p>
                        @endisset
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ PREPARATIONS ============ --}}
    @if ($preparations->isNotEmpty())
        <section id="preparations" aria-labelledby="preparations-title" class="{{ $bands['preparations'] }} isolate scroll-mt-20">
            <img src="{{ asset('images/fond-preparations.webp') }}" alt="" width="604" height="456" loading="lazy" decoding="async"
                 class="fond-preparations pointer-events-none absolute end-0 top-0 -z-10 hidden h-80 w-auto mix-blend-multiply lg:block rtl:-scale-x-100">
            <div class="container-afra">
                <div class="max-w-2xl">
                    <p class="eyebrow"><x-ui-leaf class="size-4" /> {{ __('site.preparations.eyebrow') }}</p>
                    <h2 id="preparations-title" class="section-title mt-2">{{ __('site.preparations.title') }}</h2>
                    <p class="mt-3 text-ink-soft">{{ __('site.preparations.intro') }}</p>
                </div>
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($preparations as $preparation)
                        <x-site.preparation-card :preparation="$preparation" />
                    @endforeach
                </div>
                <p class="mt-6 flex items-start gap-2 text-sm text-ink-soft">
                    <x-ui-info class="mt-0.5 size-4 shrink-0" />
                    {{ __('site.preparations.disclaimer') }}
                </p>
            </div>
        </section>
    @endif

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
        <section id="faq" aria-labelledby="faq-title" class="{{ $bands['faq'] }} isolate scroll-mt-20">
            <img src="{{ asset('images/fond-faq.webp') }}" alt="" width="1344" height="756" loading="lazy" decoding="async"
                 class="fond-fade-top pointer-events-none absolute inset-x-0 bottom-0 -z-10 h-96 w-full object-cover object-left-bottom lg:h-full rtl:-scale-x-100">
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
        $contactRows = [
            ['icon' => 'clock', 'title' => __('site.info.hours'), 'value' => $settings->openingHours() ?? __('site.info.pending')],
            ['icon' => 'moon', 'title' => __('site.info.garde'), 'value' => $settings->gardeInformation() ?? __('site.info.garde_help')],
            ['icon' => 'map-pin', 'title' => __('site.info.address'), 'value' => $settings->address() ?? __('site.info.pending')],
        ];
    @endphp
    <section id="a-propos" aria-labelledby="about-title" class="{{ $bands['about'] }} isolate scroll-mt-20">
        <img src="{{ asset('images/fond-a-propos.webp') }}" alt="" width="1344" height="756" loading="lazy" decoding="async"
             class="fond-fade-both pointer-events-none absolute inset-x-0 bottom-0 -z-10 h-96 w-full object-cover object-left-bottom lg:h-3/4 rtl:-scale-x-100">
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
        </div>
    </section>
</x-layouts.site>
