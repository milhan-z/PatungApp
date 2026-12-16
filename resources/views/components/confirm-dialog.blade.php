@props(['name', 'title', 'text' => null, 'action', 'method' => 'DELETE', 'confirmLabel', 'variant' => 'danger'])

<div x-data="{ open: false }" x-on:open-confirm.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:keydown.escape.window="open = false" x-show="open" x-cloak
    class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" role="dialog" aria-modal="true" aria-labelledby="{{ $name }}_title">
    <div class="fixed inset-0 bg-ink/40" @click="open = false"></div>
    <div class="card relative w-full max-w-md p-6" x-trap.noscroll="open">
        <h2 id="{{ $name }}_title" class="text-title font-bold">{{ $title }}</h2>
        @if ($text)
            <p class="mt-2 text-ink-muted">{{ $text }}</p>
        @endif
        {{ $slot }}
        <form method="POST" action="{{ $action }}" class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            @csrf
            @method($method)
            <x-button type="button" variant="secondary" @click="open = false">Batal</x-button>
            <x-button :variant="$variant" data-loading="Memproses...">{{ $confirmLabel }}</x-button>
        </form>
    </div>
</div>
