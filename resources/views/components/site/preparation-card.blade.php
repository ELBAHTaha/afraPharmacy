@props(['preparation'])

<article {{ $attributes->class(['card group relative flex flex-col p-6 transition hover:-translate-y-1 hover:shadow-card-hover']) }}>
    <span class="flex size-14 items-center justify-center rounded-2xl bg-gold-50 text-gold-600 ring-1 ring-gold-200">
        @svg('ui-'.$preparation->iconName(), 'size-7')
    </span>
    <h3 class="mt-5 text-lg font-semibold leading-snug text-afra-900">
        <a href="{{ route('preparations.show', ['preparation' => $preparation]) }}" class="after:absolute after:inset-0 after:rounded-3xl">
            {{ $preparation->title() }}
        </a>
    </h3>
    <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-soft">{{ $preparation->summary() }}</p>
    <p class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-afra-700" aria-hidden="true">
        {{ __('site.preparations.read') }}
        <x-ui-arrow-right class="size-4 transition group-hover:translate-x-0.5 flip-rtl" />
    </p>
</article>
