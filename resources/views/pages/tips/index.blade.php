<x-layouts.site :title="__('site.meta.tips_title')" :description="__('site.meta.tips_description')">
    <section class="relative overflow-hidden bg-linear-to-b from-afra-50 to-cream pt-10 pb-8">
        <x-site.leaves class="pointer-events-none absolute -end-10 -top-6 h-56 w-56 text-afra-200/70" />
        <div class="container-afra relative">
            <nav aria-label="Breadcrumb" class="text-sm text-ink-soft">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-afra-700">{{ __('site.nav.home') }}</a></li>
                    <li aria-hidden="true"><x-ui-chevron-right class="size-3.5 flip-rtl" /></li>
                    <li aria-current="page" class="font-medium text-afra-800">{{ __('site.nav.tips') }}</li>
                </ol>
            </nav>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-afra-900 sm:text-4xl">{{ __('site.tips.title') }}</h1>
            <p class="mt-3 max-w-2xl text-ink-soft">{{ __('site.tips.intro') }}</p>
        </div>
    </section>

    <div class="container-afra pt-4">
        @if ($tips->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($tips as $tip)
                    <x-site.health-tip-card :tip="$tip" />
                @endforeach
            </div>
        @else
            <div class="card p-8 text-center text-ink-soft">{{ __('site.tips.empty') }}</div>
        @endif

        <p class="mt-10 flex gap-3 rounded-3xl bg-afra-50 p-5 text-sm leading-relaxed text-ink-soft ring-1 ring-afra-100">
            <x-ui-info class="mt-0.5 size-5 shrink-0 text-afra-700" />
            <span>{{ __('site.tips.disclaimer') }}</span>
        </p>
    </div>
</x-layouts.site>
