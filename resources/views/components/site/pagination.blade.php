@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex justify-center">
        <ul class="flex flex-wrap items-center gap-2">
            @if (! $paginator->onFirstPage())
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex size-11 items-center justify-center rounded-full bg-white text-afra-800 shadow-card hover:bg-afra-50" aria-label="{{ __('pagination.previous') }}">
                        <x-ui-chevron-right class="size-5 rotate-180 flip-rtl" />
                    </a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-2 text-ink-soft" aria-hidden="true">{{ $element }}</li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="flex size-11 items-center justify-center rounded-full bg-afra-600 font-semibold text-white shadow-button">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="flex size-11 items-center justify-center rounded-full bg-white font-medium text-ink shadow-card hover:bg-afra-50">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex size-11 items-center justify-center rounded-full bg-white text-afra-800 shadow-card hover:bg-afra-50" aria-label="{{ __('pagination.next') }}">
                        <x-ui-chevron-right class="size-5 flip-rtl" />
                    </a>
                </li>
            @endif
        </ul>
    </nav>
@endif
