@php
    $title = $preparation->title();
    $askMessage = __('site.whatsapp.preparation_message', ['pharmacy' => $settings->pharmacy_name, 'preparation' => $title]);
@endphp

<x-layouts.site
    :title="$title"
    :description="$preparation->summary()"
    :image="$preparation->imageUrl()"
    :noindex="$isAdminPreview"
>
    @if ($isAdminPreview)
        <div class="bg-sky-50 px-4 py-2 text-center text-sm text-sky-900" role="note">{{ __('site.preparations.preview_notice') }}</div>
    @endif

    <div class="container-afra pt-8">
        <nav aria-label="Breadcrumb" class="text-sm text-ink-soft">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('home') }}" class="hover:text-afra-700">{{ __('site.nav.home') }}</a></li>
                <li aria-hidden="true"><x-ui-chevron-right class="size-3.5 flip-rtl" /></li>
                <li><a href="{{ route('home') }}#preparations" class="hover:text-afra-700">{{ __('site.nav.preparations') }}</a></li>
            </ol>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_20rem] lg:gap-12">
            <article class="card overflow-hidden">
                @if ($preparation->imageUrl())
                    <img src="{{ $preparation->imageUrl() }}" alt="{{ $title }}" class="max-h-96 w-full object-cover" fetchpriority="high">
                @endif
                <div class="p-6 sm:p-10">
                    <span class="flex size-16 items-center justify-center rounded-2xl bg-gold-50 text-gold-600 ring-1 ring-gold-200">
                        @svg('ui-'.$preparation->iconName(), 'size-8')
                    </span>
                    <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-afra-900 sm:text-4xl">{{ $title }}</h1>
                    <p class="mt-4 text-lg leading-relaxed text-ink">{{ $preparation->summary() }}</p>

                    <x-site.text-blocks :blocks="$preparation->bodyBlocks()" class="mt-8 border-t border-cream-300/70 pt-8 text-[1.05rem]" />

                    <p class="mt-10 flex gap-3 rounded-3xl bg-afra-50 p-5 text-sm leading-relaxed text-ink-soft ring-1 ring-afra-100">
                        <x-ui-info class="mt-0.5 size-5 shrink-0 text-afra-700" />
                        <span>{{ __('site.preparations.disclaimer') }}</span>
                    </p>
                </div>
            </article>

            <aside>
                <div class="relative overflow-hidden rounded-4xl bg-afra-800 p-7 text-white shadow-card lg:sticky lg:top-32">
                    <x-site.leaves class="pointer-events-none absolute -end-8 -bottom-8 h-36 w-36 text-afra-700/60" />
                    <div class="relative">
                        <h2 class="text-xl font-bold">{{ __('site.preparations.ask_title') }}</h2>
                        <p class="mt-2 text-afra-100">{{ __('site.preparations.ask_text') }}</p>
                        <x-site.whatsapp-link :message="$askMessage" class="btn mt-6 bg-white px-5 py-3 text-afra-800 hover:bg-afra-50">
                            <x-brand-whatsapp class="size-5" />
                            {{ __('site.preparations.cta') }}
                        </x-site.whatsapp-link>
                    </div>
                </div>
            </aside>
        </div>

        @if ($otherPreparations->isNotEmpty())
            <section aria-labelledby="other-preparations-title" class="mt-16">
                <h2 id="other-preparations-title" class="section-title">{{ __('site.preparations.others') }}</h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($otherPreparations as $otherPreparation)
                        <x-site.preparation-card :preparation="$otherPreparation" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.site>
