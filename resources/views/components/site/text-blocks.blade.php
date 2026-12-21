{{-- Renders App\Support\PlainTextBlocks output: escaped paragraphs and bullet lists, no HTML from the admin. --}}
@props(['blocks'])

<div {{ $attributes->class(['space-y-4 leading-relaxed text-ink-soft']) }}>
    @foreach ($blocks as $block)
        @if ($block['type'] === 'list')
            <ul class="space-y-2.5">
                @foreach ($block['items'] as $item)
                    <li class="flex gap-3">
                        <x-ui-check class="mt-1 size-5 shrink-0 text-afra-600" />
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p>{!! nl2br(e($block['text'])) !!}</p>
        @endif
    @endforeach
</div>
