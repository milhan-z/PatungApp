@props(['status'])

@php
    [$label, $classes] = match ($status) {
        'confirmed' => ['Diterima', 'bg-positive-soft text-positive'],
        'rejected' => ['Ditolak', 'bg-negative-soft text-negative'],
        default => ['Menunggu', 'bg-pending-bg text-pending-ink'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-meta font-semibold whitespace-nowrap $classes"]) }}>{{ $slot->isEmpty() ? $label : $slot }}</span>
