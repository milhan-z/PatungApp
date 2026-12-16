@props(['variant' => 'primary', 'href' => null, 'type' => 'submit', 'size' => 'md'])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-control font-semibold transition-colors duration-150 ease-out focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:opacity-40 disabled:cursor-not-allowed whitespace-nowrap';
    $sizes = [
        'sm' => 'h-8 px-3 text-meta',
        'md' => 'h-10 px-4 text-body',
        'lg' => 'h-12 px-5 text-body',
    ];
    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-hover',
        'secondary' => 'bg-surface text-ink border border-line hover:bg-bg',
        'danger' => 'bg-negative text-white hover:bg-[#9A4521]',
        'ghost' => 'text-ink-muted hover:text-ink hover:bg-bg',
        'positive' => 'bg-positive text-white hover:bg-[#346A43]',
    ];
    $classes = "$base {$sizes[$size]} {$variants[$variant]}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
