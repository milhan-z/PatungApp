@props(['category'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 text-meta text-ink-muted whitespace-nowrap']) }}>
    <span class="h-2 w-2 shrink-0 rounded-full" style="background-color: {{ $category->color }}" aria-hidden="true"></span>{{ $category->name }}
</span>
