<x-layouts.site :title="__('site.meta.not_found_title')" noindex>
    <section class="container-afra flex flex-col items-center py-24 text-center">
        <span class="flex size-20 items-center justify-center rounded-full bg-afra-100 text-afra-600">
            <x-ui-package-search class="size-10" />
        </span>
        <p class="mt-6 text-6xl font-extrabold text-afra-200">404</p>
        <h1 class="mt-2 text-2xl font-bold text-afra-900 sm:text-3xl">{{ __('site.errors.not_found') }}</h1>
        <p class="mt-3 max-w-md text-ink-soft">{{ __('site.errors.not_found_help') }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home', ['locale' => $locale]) }}" class="btn-primary">{{ __('site.errors.back_home') }}</a>
            <a href="{{ route('products.index', ['locale' => $locale]) }}" class="btn-outline">{{ __('site.nav.all_products') }}</a>
        </div>
    </section>
</x-layouts.site>
