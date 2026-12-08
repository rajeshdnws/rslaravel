@props([
    'paginator',
])
@if ($paginator && method_exists($paginator, 'hasPages') && $paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="page-link disabled">Previous</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}">Previous</a>
        @endif

        <span class="page-status">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }} ({{ $paginator->total() }} total)</span>

        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}">Next</a>
        @else
            <span class="page-link disabled">Next</span>
        @endif
    </nav>
@endif
