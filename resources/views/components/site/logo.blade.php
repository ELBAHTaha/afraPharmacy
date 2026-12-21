@props(['inverse' => false, 'compact' => false])

@php
    $nameParts = explode(' ', $settings->pharmacy_name, 2);
@endphp

<a href="{{ route('home', ['locale' => $locale]) }}" {{ $attributes->class(['inline-flex items-center gap-2.5 shrink-0']) }} aria-label="{{ $settings->pharmacy_name }} — {{ __('site.nav.home') }}">
    @if ($settings->logoUrl())
        <img src="{{ $settings->logoUrl() }}" alt="" class="h-12 w-auto sm:h-14" width="56" height="56">
    @else
        <img src="{{ asset($inverse ? 'images/logo-mark-white.webp' : 'images/logo-mark.webp') }}" alt="" width="185" height="168" class="h-12 w-auto sm:h-14">
    @endif
    @unless ($compact)
        <span @class([
            'font-sans font-bold leading-[0.95] tracking-tight text-[1.35rem] sm:text-[1.6rem]',
            'text-white' => $inverse,
            'text-afra-900' => ! $inverse,
        ]) dir="ltr">
            <span class="block">{{ $nameParts[0] }}</span>
            @isset($nameParts[1])
                <span @class(['block', 'text-afra-200' => $inverse, 'text-afra-600' => ! $inverse])>{{ $nameParts[1] }}</span>
            @endisset
        </span>
    @endunless
</a>
