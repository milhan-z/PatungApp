@props(['month', 'route', 'params' => []])

@php
    $prev = $month->copy()->subMonthNoOverflow();
    $next = $month->copy()->addMonthNoOverflow();
    $isCurrent = $month->isSameMonth(now());
    $query = request()->except(['month', 'page']);
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center rounded-control border border-line bg-surface']) }}>
    <a href="{{ route($route, [...$params, ...$query, 'month' => $prev->format('Y-m')]) }}" class="flex h-10 w-10 items-center justify-center text-ink-muted hover:text-ink focus-ring rounded-l-control" aria-label="Bulan sebelumnya">
        <x-icon name="chevron-left" class="h-4 w-4" />
    </a>
    <span class="min-w-[9.5rem] text-center font-semibold">{{ $month->translatedFormat('F Y') }}</span>
    @if ($isCurrent)
        <span class="flex h-10 w-10 items-center justify-center text-ink-muted opacity-40 cursor-not-allowed" aria-hidden="true"><x-icon name="chevron-right" class="h-4 w-4" /></span>
    @else
        <a href="{{ route($route, [...$params, ...$query, 'month' => $next->format('Y-m')]) }}" class="flex h-10 w-10 items-center justify-center text-ink-muted hover:text-ink focus-ring rounded-r-control" aria-label="Bulan berikutnya">
            <x-icon name="chevron-right" class="h-4 w-4" />
        </a>
    @endif
</div>
