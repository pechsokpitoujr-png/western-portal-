@if ($paginator->total() > 0)
    <div class="pagination">
        <span class="showing">Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results</span>

        @if ($paginator->hasPages())
            <div class="page">
                @if ($paginator->onFirstPage())
                    <div class="page-btn back disabled"><i class="fa-solid fa-chevron-left"></i></div>
                @else
                    <a class="page-btn back" href="{{ $paginator->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i></a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <div class="page-number"><span>{{ $element }}</span></div>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            <a class="page-number {{ $page == $paginator->currentPage() ? 'active' : '' }}" href="{{ $url }}"><span>{{ $page }}</span></a>
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a class="page-btn next" href="{{ $paginator->nextPageUrl() }}"><i class="fa-solid fa-chevron-right"></i></a>
                @else
                    <div class="page-btn next disabled"><i class="fa-solid fa-chevron-right"></i></div>
                @endif
            </div>
        @endif
    </div>
@endif
