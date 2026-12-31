<div {{ $attributes->class(['items-center rounded-full bg-cream-200 p-1 text-sm font-semibold']) }} role="group" aria-label="{{ __('site.nav.language') }}">
    @foreach (config('pharmacy.locales') as $availableLocale)
        @php($isCurrent = $availableLocale === $locale)
        <a href="{{ \App\Support\LocalizedUrl::forLocale($availableLocale) }}"
           hreflang="{{ $availableLocale }}"
           lang="{{ $availableLocale }}"
           title="{{ __('site.languages.'.$availableLocale) }}"
           @if ($isCurrent) aria-current="true" @endif
           @class([
               'rounded-full px-2.5 py-1.5 uppercase transition max-[359px]:px-1.5 sm:px-3.5',
               'bg-afra-600 text-white shadow-button' => $isCurrent,
               'text-ink hover:text-afra-700' => ! $isCurrent,
           ])>
            <span aria-hidden="true">{{ $availableLocale }}</span>
            <span class="sr-only">{{ __('site.languages.'.$availableLocale) }}</span>
        </a>
    @endforeach
</div>
