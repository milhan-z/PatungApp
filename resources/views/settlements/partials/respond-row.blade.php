<li class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex min-w-0 gap-3">
        <x-avatar :user="$settlement->fromUser" class="mt-0.5" />
        <div class="min-w-0">
        <p><span class="font-semibold">{{ $settlement->fromUser->name }}</span> mengirim <x-money :amount="$settlement->amount" class="font-semibold" /></p>
        <p class="text-meta text-ink-muted">
            Transfer {{ $settlement->paid_at->translatedFormat('j M Y') }}
            @if ($settlement->note) · {{ $settlement->note }} @endif
            @if ($settlement->proof_path) · <a href="{{ Storage::url($settlement->proof_path) }}" target="_blank" rel="noopener" class="link">Lihat bukti</a> @endif
        </p>
        </div>
    </div>
    <div class="flex gap-2">
        <form method="POST" action="{{ route('settlements.reject', $settlement) }}">
            @csrf
            @method('PATCH')
            <x-button variant="secondary" size="sm" data-loading="Menolak...">Tolak</x-button>
        </form>
        <form method="POST" action="{{ route('settlements.confirm', $settlement) }}">
            @csrf
            @method('PATCH')
            <x-button variant="positive" size="sm" data-loading="Menerima...">Terima</x-button>
        </form>
    </div>
</li>
