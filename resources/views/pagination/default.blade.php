@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-between gap-3">
        <p class="text-meta text-ink-muted">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-10 items-center rounded-control border border-line px-4 opacity-40 cursor-not-allowed">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex h-10 items-center rounded-control border border-line bg-surface px-4 font-semibold hover:bg-bg focus-ring">Sebelumnya</a>
            @endif
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex h-10 items-center rounded-control border border-line bg-surface px-4 font-semibold hover:bg-bg focus-ring">Berikutnya</a>
            @else
                <span class="inline-flex h-10 items-center rounded-control border border-line px-4 opacity-40 cursor-not-allowed">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
