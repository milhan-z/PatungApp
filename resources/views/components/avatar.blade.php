@props(['user', 'size' => 'md'])

@php
    // Warna pastel tetap per orang (berdasarkan id), supaya anggota kos mudah dikenali di daftar.
    $palette = [
        ['#FDE7D3', '#8A4B12'], ['#DDEBFB', '#1E4F8C'], ['#DCEFE9', '#0B5C52'],
        ['#F3E1F5', '#7A2E83'], ['#FBF0DA', '#7A5512'], ['#E6E4F9', '#433A9B'],
    ];
    [$bg, $ink] = $palette[((int) $user->id) % count($palette)];
    $sizes = ['xs' => 'h-6 w-6 text-[10px]', 'sm' => 'h-7 w-7 text-[11px]', 'md' => 'h-9 w-9 text-meta', 'lg' => 'h-11 w-11 text-body'];
@endphp

<span {{ $attributes->merge(['class' => $sizes[$size].' inline-flex shrink-0 items-center justify-center rounded-full font-bold']) }} style="background-color: {{ $bg }}; color: {{ $ink }}" aria-hidden="true">{{ $user->initials() }}</span>
