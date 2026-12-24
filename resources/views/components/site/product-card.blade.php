@props(['product'])

@php
    $name = $product->name();
    $url = route('products.show', ['locale' => $locale, 'product' => $product]);
@endphp

<article class="group relative flex h-full flex-col rounded-3xl bg-white p-4 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover">
    @if ($product->is_demo)
        <span class="absolute start-4 top-4 z-10 rounded-full bg-amber-100 px-2.5 py-1 text-[0.8125rem] font-semibold text-amber-800" title="{{ __('site.product.demo_notice') }}">
            {{ __('site.product.demo_badge') }}
        </span>
    @endif

    <a href="{{ $url }}" class="relative block aspect-square overflow-hidden rounded-2xl bg-gradient-to-b from-cream to-white" tabindex="-1" aria-hidden="true">
        @if ($product->imageUrl())
            <img src="{{ $product->imageUrl() }}" alt="" loading="lazy" decoding="async" width="400" height="400"
                 class="size-full object-contain p-3 mix-blend-multiply transition duration-500 group-hover:scale-105">
        @else
            <span class="flex size-full flex-col items-center justify-center gap-2 text-afra-300">
                @svg('ui-'.($product->category?->iconName() ?? 'leaf'), 'size-12')
                <span class="text-xs text-ink-soft/70">{{ __('site.product.no_image') }}</span>
            </span>
        @endif
    </a>

    <div class="mt-4 flex flex-1 flex-col items-center text-center">
        @if ($product->category)
            <p class="text-[0.8125rem] font-medium text-afra-600">{{ $product->category->name() }}</p>
        @endif
        <h3 class="mt-1 line-clamp-2 text-[0.95rem] font-medium text-ink">
            <a href="{{ $url }}" class="after:absolute after:inset-0 after:rounded-3xl focus-visible:outline-none">{{ $name }}</a>
        </h3>
        @if ($product->hasPrice())
            <p class="mt-1.5 text-xl font-bold text-afra-700" @if($locale === 'ar') dir="rtl" @endif>{{ $product->formattedPrice() }}</p>
        @else
            <p class="mt-2 text-sm font-semibold text-afra-700">{{ $product->formattedPrice() }}</p>
        @endif

        <a href="{{ $product->whatsappUrl($settings) }}" target="_blank" rel="noopener noreferrer"
           class="btn-primary btn-sm relative z-10 mt-auto translate-y-1 !py-2"
           aria-label="{{ __('site.product.whatsapp_aria', ['name' => $name]) }}">
            <x-brand-whatsapp class="size-4" />
            {{ __('site.product.contact') }}
        </a>
    </div>
</article>
