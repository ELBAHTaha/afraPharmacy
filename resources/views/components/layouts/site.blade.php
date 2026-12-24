@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'jsonLd' => [],
    'noindex' => false,
])

@php
    use App\Support\LocalizedUrl;

    $pageTitle = $title
        ? $title.' | '.$settings->pharmacy_name
        : __('site.meta.home_title');
    $pageDescription = \Illuminate\Support\Str::limit(strip_tags($description ?? __('site.meta.home_description')), 160);
    $canonical = LocalizedUrl::canonical();
    $canonicalQuery = parse_url($canonical, PHP_URL_QUERY);
    $alternates = collect(config('pharmacy.locales'))->mapWithKeys(fn ($alternateLocale) => [
        $alternateLocale => LocalizedUrl::forLocale($alternateLocale, false).($canonicalQuery ? '?'.$canonicalQuery : ''),
    ]);
    $ogImage = $image ?? $settings->heroImageUrl() ?? asset('images/og-pharmacie-afra.jpg');

    $pharmacySchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Pharmacy',
        'name' => $settings->pharmacy_name,
        'url' => route('home', ['locale' => $locale]),
        'logo' => $settings->logoUrl() ?? asset('images/logo-pharmacie-afra.png'),
        'telephone' => $settings->phone,
        'email' => $settings->email,
        'address' => $settings->address('fr') ? [
            '@type' => 'PostalAddress',
            'streetAddress' => $settings->address('fr'),
            'addressLocality' => 'Nador',
            'addressCountry' => 'MA',
        ] : null,
        'hasMap' => $settings->directionsUrl(),
        'sameAs' => array_values($settings->socialLinks()) ?: null,
    ]);
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" class="scroll-pt-24">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#246629">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if ($noindex || ! app()->isProduction())
        <meta name="robots" content="noindex, nofollow">
    @endif

    <link rel="canonical" href="{{ $canonical }}">
    @foreach ($alternates as $alternateLocale => $alternateUrl)
        <link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ $alternateUrl }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternates[config('pharmacy.default_locale')] }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $settings->pharmacy_name }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:locale" content="{{ $locale === 'ar' ? 'ar_MA' : 'fr_MA' }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png" sizes="96x96">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    {{ \Illuminate\Support\Facades\Vite::fonts($isRtl ? ['cairo'] : ['outfit', 'caveat', 'norican']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @foreach (array_filter([$pharmacySchema, ...$jsonLd]) as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endforeach
</head>
<body class="min-h-screen flex flex-col overflow-x-clip">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-50 focus:rounded-full focus:bg-white focus:px-5 focus:py-3 focus:shadow-card">
        {{ __('site.skip_to_content') }}
    </a>

    <x-site.announcement />
    <x-site.header />

    @if ($hasDemoProducts)
        <div class="bg-amber-50 text-amber-900 text-center text-xs sm:text-sm px-4 py-2 border-b border-amber-200" role="note">
            {{ __('site.demo_banner') }}
        </div>
    @endif

    <main id="contenu" class="flex-1">
        {{ $slot }}
    </main>

    <x-site.footer />
    <x-site.floating-whatsapp />
</body>
</html>
