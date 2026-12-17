@props(['category', 'size' => 'md'])

<span {{ $attributes->merge(['class' => ($size === 'sm' ? 'h-8 w-8 rounded-[10px]' : 'h-10 w-10 rounded-tile').' inline-flex shrink-0 items-center justify-center']) }}
    style="background-color: {{ $category->color }}1F; color: {{ $category->color }}" aria-hidden="true">
    <x-icon :name="$category->icon()" class="h-[55%] w-[55%]" />
</span>
