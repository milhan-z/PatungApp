@php
    $toast = session('success') ? ['success', session('success')] : (session('error') ? ['error', session('error')] : null);
@endphp

@if ($toast)
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show"
        x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-end="opacity-0"
        class="fixed inset-x-4 top-4 z-50 lg:inset-x-auto lg:right-6 lg:top-6 lg:w-96"
        role="status" aria-live="polite">
        <div class="card flex items-start gap-3 px-4 py-3 {{ $toast[0] === 'error' ? 'border-negative' : 'border-positive' }}">
            <span class="mt-2 h-2 w-2 shrink-0 rounded-full {{ $toast[0] === 'error' ? 'bg-negative' : 'bg-positive' }}"></span>
            <p class="flex-1 text-body">{{ $toast[1] }}</p>
            <button type="button" @click="show = false" class="text-ink-muted hover:text-ink focus-ring rounded-sm" aria-label="Tutup">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>
    </div>
@endif
