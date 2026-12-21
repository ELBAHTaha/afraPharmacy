{{-- Lightweight map thumbnail (illustration, no third-party request) linking to Google Maps. --}}
@php($directionsUrl = $settings->directionsUrl())

<div class="relative min-h-44 overflow-hidden bg-[#eef1e8]">
    <svg class="absolute inset-0 size-full" viewBox="0 0 320 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <rect width="320" height="180" fill="#eef1e8"/>
        <path d="M0 120c60-20 110-10 170-30s110-50 150-46v30c-40-2-90 28-150 48S50 140 0 150Z" fill="#d7ead0"/>
        <rect x="210" y="96" width="70" height="44" rx="8" fill="#cfe5c5"/>
        <g fill="none" stroke="#fff" stroke-linecap="round">
            <path d="M-10 60 330 40" stroke-width="12"/>
            <path d="M80 -10 120 190" stroke-width="10"/>
            <path d="M200 -10 230 190" stroke-width="8"/>
            <path d="M-10 140 330 110" stroke-width="7"/>
        </g>
        <g fill="none" stroke="#f6d48a" stroke-linecap="round">
            <path d="M-10 60 330 40" stroke-width="3"/>
        </g>
        <path d="M166 50c-9 0-16 7-16 16 0 12 16 28 16 28s16-16 16-28c0-9-7-16-16-16Z" fill="#e0453a"/>
        <circle cx="166" cy="66" r="6" fill="#fff"/>
    </svg>
    <div class="relative flex h-full min-h-44 items-end justify-center p-4">
        @if ($directionsUrl)
            <a href="{{ $directionsUrl }}" target="_blank" rel="noopener noreferrer" class="btn-light !text-sm">
                {{ __('site.info.maps') }}
                <x-ui-arrow-right class="size-4 flip-rtl" />
            </a>
        @else
            <p class="rounded-full bg-white/90 px-4 py-2 text-center text-[0.8125rem] text-ink-soft shadow-card">{{ __('site.info.map_pending') }}</p>
        @endif
    </div>
</div>
