{{-- Questions open with the native <details> element: works without JavaScript and with screen readers. --}}
@props(['faqs'])

<div {{ $attributes->class(['space-y-3']) }}>
    @foreach ($faqs as $faq)
        <details class="card group p-0 open:shadow-card-hover" @if ($loop->first) open @endif>
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-3xl px-6 py-5 text-start font-semibold text-afra-900 transition hover:text-afra-700 [&::-webkit-details-marker]:hidden">
                <span>{{ $faq->question() }}</span>
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-afra-100 text-afra-700 transition group-open:rotate-180 group-open:bg-afra-600 group-open:text-white">
                    <x-ui-chevron-down class="size-5" />
                </span>
            </summary>
            <div class="px-6 pb-6 leading-relaxed text-ink-soft">
                <p>{!! nl2br(e($faq->answer())) !!}</p>
            </div>
        </details>
    @endforeach
</div>
