@php
    $title = $tip->title();
    $askMessage = __('site.tips.ask_message', ['pharmacy' => $settings->pharmacy_name, 'tip' => $title]);
    $articleSchema = $isAdminPreview ? null : [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $title,
        'description' => $tip->summary(),
        'inLanguage' => $locale,
        'dateModified' => $tip->updated_at?->toAtomString(),
        'url' => route('tips.show', ['healthTip' => $tip]),
        'publisher' => ['@type' => 'Pharmacy', 'name' => $settings->pharmacy_name],
    ];
@endphp

<x-layouts.site
    :title="$title"
    :description="$tip->summary()"
    :json-ld="array_filter([$articleSchema])"
    :noindex="$isAdminPreview"
>
    @if ($isAdminPreview)
        <div class="bg-sky-50 px-4 py-2 text-center text-sm text-sky-900" role="note">{{ __('site.tips.preview_notice') }}</div>
    @endif

    <div class="container-afra pt-8">
        <nav aria-label="Breadcrumb" class="text-sm text-ink-soft">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('home') }}" class="hover:text-afra-700">{{ __('site.nav.home') }}</a></li>
                <li aria-hidden="true"><x-ui-chevron-right class="size-3.5 flip-rtl" /></li>
                <li><a href="{{ route('tips.index') }}" class="hover:text-afra-700">{{ __('site.nav.tips') }}</a></li>
            </ol>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_20rem] lg:gap-12">
            <article class="card p-6 sm:p-10">
                <span class="flex size-16 items-center justify-center rounded-2xl bg-afra-100 text-afra-700">
                    @svg('ui-'.$tip->iconName(), 'size-8')
                </span>
                <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-afra-900 sm:text-4xl">{{ $title }}</h1>
                <p class="mt-4 text-lg leading-relaxed text-ink">{{ $tip->summary() }}</p>

                <x-site.text-blocks :blocks="$tip->bodyBlocks()" class="mt-8 border-t border-cream-300/70 pt-8 text-[1.05rem]" />

                <p class="mt-10 flex gap-3 rounded-3xl bg-afra-50 p-5 text-sm leading-relaxed text-ink-soft ring-1 ring-afra-100">
                    <x-ui-info class="mt-0.5 size-5 shrink-0 text-afra-700" />
                    <span>{{ __('site.tips.disclaimer') }}</span>
                </p>
            </article>

            <aside class="space-y-6">
                <div class="relative overflow-hidden rounded-4xl bg-afra-800 p-7 text-white shadow-card lg:sticky lg:top-32">
                    <x-site.leaves class="pointer-events-none absolute -end-8 -bottom-8 h-36 w-36 text-afra-700/60" />
                    <div class="relative">
                        <h2 class="text-xl font-bold">{{ __('site.tips.ask_title') }}</h2>
                        <p class="mt-2 text-afra-100">{{ __('site.tips.ask_text') }}</p>
                        <x-site.whatsapp-link :message="$askMessage" class="btn mt-6 bg-white px-5 py-3 text-afra-800 hover:bg-afra-50">
                            <x-brand-whatsapp class="size-5" />
                            {{ __('site.tips.ask_cta') }}
                        </x-site.whatsapp-link>
                    </div>
                </div>
            </aside>
        </div>

        @if ($otherTips->isNotEmpty())
            <section aria-labelledby="other-tips-title" class="mt-16">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <h2 id="other-tips-title" class="section-title">{{ __('site.tips.others') }}</h2>
                    <a href="{{ route('tips.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-afra-700 hover:text-afra-900">
                        {{ __('site.tips.view_all') }}
                        <x-ui-arrow-right class="size-4 flip-rtl" />
                    </a>
                </div>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($otherTips as $otherTip)
                        <x-site.health-tip-card :tip="$otherTip" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.site>
