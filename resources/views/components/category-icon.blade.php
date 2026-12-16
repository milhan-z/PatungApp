@props(['category', 'size' => 'md'])

<span {{ $attributes->merge(['class' => ($size === 'sm' ? 'h-8 w-8 text-base rounded-[10px]' : 'h-10 w-10 text-lg rounded-tile').' inline-flex shrink-0 items-center justify-center']) }}
    style="background-color: {{ $category->color }}26" aria-hidden="true">{{ $category->emoji() }}</span>
