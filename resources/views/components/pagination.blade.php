@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $pages = collect([1, $current - 1, $current, $current + 1, $last])
            ->filter(fn ($page) => $page >= 1 && $page <= $last)
            ->unique()
            ->sort()
            ->values();
    @endphp
    <div class="pagination-wrap">
        <div class="pagination-summary">Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data</div>
        <nav class="pagination-nav" aria-label="Navigasi halaman">
            @if ($paginator->onFirstPage())
                <span class="pagination-disabled" aria-disabled="true">Sebelumnya</span>
            @else
                <a class="pagination-link" rel="prev" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>
            @endif
            @php($previous = 0)
            @foreach ($pages as $page)
                @if ($previous && $page > $previous + 1)<span class="pagination-ellipsis" aria-hidden="true">…</span>@endif
                @if ($page === $current)
                    <span class="pagination-current" aria-current="page">{{ $page }}</span>
                @else
                    <a class="pagination-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @endif
                @php($previous = $page)
            @endforeach
            @if ($paginator->hasMorePages())
                <a class="pagination-link" rel="next" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>
            @else
                <span class="pagination-disabled" aria-disabled="true">Berikutnya</span>
            @endif
        </nav>
    </div>
@endif
