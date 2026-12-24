@php
    $name = $product->name();
    $description = $product->description();
    $productSchema = $product->is_demo ? null : array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $name,
        'description' => $description,
        'image' => $product->imageUrl(),
        'category' => $product->category?->name(),
        'url' => route('products.show', ['locale' => $locale, 'product' => $product]),
        'offers' => $product->hasPrice() ? [
            '@type' => 'Offer',
            'price' => number_format((float) $product->price, 2, '.', ''),
            'priceCurrency' => 'MAD',
            'seller' => ['@type' => 'Pharmacy', 'name' => $settings->pharmacy_name],
        ] : null,
    ]);
@endphp

<x-layouts.site
    :title="$name"
    :description="$description ?? __('site.meta.product_description', ['name' => $name, 'price' => $product->formattedPrice()])"
    :image="$product->imageUrl()"
    :json-ld="array_filter([$productSchema])"
    :noindex="$isAdminPreview"
>
    @if ($isAdminPreview)
        <div class="bg-sky-50 px-4 py-2 text-center text-sm text-sky-900" role="note">{{ __('site.product.preview_notice') }}</div>
    @endif

    <div class="container-afra pt-8">
        <nav aria-label="Breadcrumb" class="text-sm text-ink-soft">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('home') }}" class="hover:text-afra-700">{{ __('site.nav.home') }}</a></li>
                <li aria-hidden="true"><x-ui-chevron-right class="size-3.5 flip-rtl" /></li>
                <li><a href="{{ route('products.index') }}" class="hover:text-afra-700">{{ __('site.nav.products') }}</a></li>
                @if ($product->category)
                    <li aria-hidden="true"><x-ui-chevron-right class="size-3.5 flip-rtl" /></li>
                    <li><a href="{{ route('products.index', ['categorie' => $product->category->slug]) }}" class="hover:text-afra-700">{{ $product->category->name() }}</a></li>
                @endif
            </ol>
        </nav>

        <article class="mt-6 grid gap-8 lg:grid-cols-2 lg:gap-12">
            <div class="card relative flex aspect-square items-center justify-center overflow-hidden bg-linear-to-b from-cream to-white p-6 sm:p-10">
                @if ($product->is_demo)
                    <span class="absolute start-5 top-5 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ __('site.product.demo_badge') }}</span>
                @endif
                @if ($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $name }}" width="800" height="800" class="max-h-full w-auto object-contain mix-blend-multiply" fetchpriority="high">
                @else
                    <div class="flex flex-col items-center gap-3 text-afra-300">
                        @svg('ui-'.($product->category?->iconName() ?? 'leaf'), 'size-24')
                        <span class="text-sm text-ink-soft">{{ __('site.product.no_image') }}</span>
                    </div>
                @endif
            </div>

            <div class="flex flex-col">
                @if ($product->category)
                    <a href="{{ route('products.index', ['categorie' => $product->category->slug]) }}" class="eyebrow hover:text-afra-800">
                        @svg('ui-'.$product->category->iconName(), 'size-4')
                        {{ $product->category->name() }}
                    </a>
                @endif
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-afra-900 sm:text-4xl">{{ $name }}</h1>

                <div class="mt-5 rounded-3xl bg-afra-50 p-5">
                    @if ($product->hasPrice())
                        <p class="text-sm text-ink-soft">{{ __('site.product.price_label') }}</p>
                        <p class="mt-1 text-3xl font-bold text-afra-700">{{ $product->formattedPrice() }}</p>
                        <p class="mt-2 text-xs leading-relaxed text-ink-soft">{{ __('site.product.price_note') }}</p>
                    @else
                        <p class="text-2xl font-bold text-afra-700">{{ $product->formattedPrice() }}</p>
                        <p class="mt-2 text-xs leading-relaxed text-ink-soft">{{ __('site.product.price_on_request_note') }}</p>
                    @endif
                </div>

                <a href="{{ $product->whatsappUrl($settings) }}" target="_blank" rel="noopener noreferrer" class="btn-primary mt-6 !py-4 text-base sm:self-start">
                    <x-brand-whatsapp class="size-6" />
                    {{ __('site.product.whatsapp') }}
                    <span class="sr-only">{{ __('site.whatsapp.opens_in_new_tab') }}</span>
                </a>
                <p class="mt-3 flex items-center gap-2 text-sm text-ink-soft">
                    <x-ui-headset class="size-4 text-afra-600" />
                    {{ __('site.product.advice') }}
                </p>

                @if ($description)
                    <section class="mt-8 border-t border-cream-300 pt-6" aria-labelledby="description-title">
                        <h2 id="description-title" class="text-lg font-semibold text-afra-900">{{ __('site.product.description') }}</h2>
                        <div class="mt-3 leading-relaxed whitespace-pre-line text-ink-soft">{{ $description }}</div>
                    </section>
                @endif

                @if ($product->is_demo)
                    <p class="mt-6 rounded-2xl bg-amber-50 p-4 text-sm text-amber-900">{{ __('site.product.demo_notice') }}</p>
                @endif
            </div>
        </article>

        @if ($related->isNotEmpty())
            <section class="mt-16" aria-labelledby="related-title">
                <div class="flex items-end justify-between gap-3">
                    <h2 id="related-title" class="section-title">{{ __('site.product.related') }}</h2>
                    <a href="{{ route('products.index', ['categorie' => $product->category->slug]) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-afra-700 hover:text-afra-900">
                        {{ __('site.featured.view_all') }} <x-ui-arrow-right class="size-4 flip-rtl" />
                    </a>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-4">
                    @foreach ($related as $relatedProduct)
                        <x-site.product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </section>
        @endif

        <div class="mt-12">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 font-semibold text-afra-700 hover:text-afra-900">
                <x-ui-arrow-right class="size-4 rotate-180 flip-rtl" />
                {{ __('site.product.back') }}
            </a>
        </div>
    </div>
</x-layouts.site>
