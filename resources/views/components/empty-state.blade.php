@props(['title', 'text' => null, 'actionUrl' => null, 'actionLabel' => null])

<div {{ $attributes->merge(['class' => 'card px-6 py-10 text-center']) }}>
    <p class="font-semibold">{{ $title }}</p>
    @if ($text)
        <p class="mt-1 text-meta text-ink-muted max-w-sm mx-auto">{{ $text }}</p>
    @endif
    {{ $slot }}
    @if ($actionUrl && $actionLabel)
        <x-button :href="$actionUrl" variant="secondary" class="mt-4">{{ $actionLabel }}</x-button>
    @endif
</div>
