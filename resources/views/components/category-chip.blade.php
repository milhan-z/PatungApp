@props(['category'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 text-meta text-ink-muted whitespace-nowrap']) }}>
    <span aria-hidden="true">{{ $category->emoji() }}</span>{{ $category->name }}
</span>
