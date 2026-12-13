@if ($paginator->hasPages())
    <nav class="pagination">
        @if ($paginator->onFirstPage())
            <span class="disabled"><span class="page-link">{{ __('السابق') }}</span></span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('السابق') }}</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="disabled"><span class="page-link">{{ $element }}</span></span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="active"><span class="page-link">{{ $page }}</span></span>
                    @else
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('التالي') }}</a>
        @else
            <span class="disabled"><span class="page-link">{{ __('التالي') }}</span></span>
        @endif

        <span class="info">
            {{ __('عرض :from–:to من :total', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
        </span>
    </nav>
@endif
