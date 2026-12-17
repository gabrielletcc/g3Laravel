@if ($paginator->total() > 0)
    <div class="ad-pagination">
        <span>Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
        @if ($paginator->hasPages())
            <nav class="ad-pages" aria-label="Pages">
                @if ($paginator->onFirstPage())
                    <span class="is-disabled">&lsaquo; Prev</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}">&lsaquo; Prev</a>
                @endif
                @foreach (range(1, $paginator->lastPage()) as $page)
                    @if ($page === $paginator->currentPage())
                        <span class="is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}">{{ $page }}</a>
                    @endif
                @endforeach
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}">Next &rsaquo;</a>
                @else
                    <span class="is-disabled">Next &rsaquo;</span>
                @endif
            </nav>
        @endif
    </div>
@endif
