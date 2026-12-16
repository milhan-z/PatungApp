@props(['title', 'text' => null, 'actionUrl' => null, 'actionLabel' => null, 'icon' => 'document'])

<div {{ $attributes->merge(['class' => 'card px-6 py-10 text-center']) }}>
    <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-bg text-ink-muted" aria-hidden="true"><x-icon :name="$icon" /></span>
    <p class="font-bold">{{ $title }}</p>
    @if ($text)
        <p class="mt-1 text-meta text-ink-muted max-w-sm mx-auto">{{ $text }}</p>
    @endif
    {{ $slot }}
    @if ($actionUrl && $actionLabel)
        <x-button :href="$actionUrl" variant="secondary" class="mt-4">{{ $actionLabel }}</x-button>
    @endif
</div>
