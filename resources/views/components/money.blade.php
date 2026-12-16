@props(['amount', 'signed' => false])

@php
    $amount = (int) $amount;
    $tone = match (true) {
        ! $signed => '',
        $amount > 0 => 'text-positive',
        $amount < 0 => 'text-negative',
        default => 'text-ink-muted',
    };
@endphp

<span {{ $attributes->merge(['class' => trim("money $tone")]) }}>{{ rupiah($amount, $signed) }}</span>
