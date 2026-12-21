{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($pages as $page)
@foreach ($locales as $pageLocale)
    <url>
        <loc>{{ route($page['route'], ['locale' => $pageLocale, ...$page['parameters']]) }}</loc>
@foreach ($locales as $alternateLocale)
        <xhtml:link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ route($page['route'], ['locale' => $alternateLocale, ...$page['parameters']]) }}"/>
@endforeach
@if ($page['lastmod'])
        <lastmod>{{ \Illuminate\Support\Carbon::parse($page['lastmod'])->toAtomString() }}</lastmod>
@endif
    </url>
@endforeach
@endforeach
</urlset>
