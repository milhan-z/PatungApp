@props(['status'])

@php
    // Ikon ikut dipasang supaya status tetap terbaca tanpa mengandalkan warna.
    [$label, $classes, $icon] = match ($status) {
        'confirmed' => ['Diterima', 'bg-positive-soft text-positive-ink', 'check'],
        'rejected' => ['Ditolak', 'bg-negative-soft text-negative-ink', 'x'],
        default => ['Menunggu', 'bg-pending-bg text-pending-ink', 'clock'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full py-0.5 pl-2 pr-2.5 text-meta font-semibold whitespace-nowrap $classes"]) }}><x-icon :name="$icon" class="h-3.5 w-3.5" />{{ $slot->isEmpty() ? $label : $slot }}</span>
