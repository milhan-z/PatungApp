@php
    $me = auth()->id();
    $tabs = ['masuk' => 'Masuk', 'keluar' => 'Keluar', 'semua' => 'Semua'];
@endphp

<x-app-layout title="Pembayaran">
    <x-page-header title="Pembayaran">
        <x-slot:actions>
            <x-button :href="route('houses.settlements.create', $house)">Catat pembayaran</x-button>
        </x-slot:actions>
    </x-page-header>

    <nav class="mb-5 inline-flex rounded-control border border-line bg-surface p-1" aria-label="Filter pembayaran">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('houses.settlements.index', [$house, 'tab' => $key]) }}" @if ($tab === $key) aria-current="page" @endif
                @class(['rounded-[4px] px-4 py-1.5 font-semibold transition-colors duration-150 ease-out focus-ring', 'bg-primary text-white' => $tab === $key, 'text-ink-muted hover:text-ink' => $tab !== $key])>{{ $label }}</a>
        @endforeach
    </nav>

    @if ($settlements->isEmpty())
        <x-empty-state
            :title="match ($tab) { 'masuk' => 'Belum ada pembayaran masuk untukmu.', 'keluar' => 'Kamu belum pernah mencatat pembayaran.', default => 'Belum ada pembayaran di kos ini.' }"
            text="Pembayaran muncul di sini setelah dicatat dari halaman Saldo."
            :action-url="route('houses.balances', $house)" action-label="Lihat saran pelunasan" />
    @else
        <ul class="card divide-y divide-line">
            @foreach ($settlements as $settlement)
                @php
                    $incoming = $settlement->to_user_id === $me;
                    $outgoing = $settlement->from_user_id === $me;
                @endphp
                <li class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <p class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <span class="font-semibold">{{ $outgoing ? 'Kamu' : $settlement->fromUser->firstName() }}</span>
                            <span class="text-ink-muted">ke</span>
                            <span class="font-semibold">{{ $incoming ? 'kamu' : $settlement->toUser->firstName() }}</span>
                            <x-money :amount="$settlement->amount" class="font-bold" />
                            <x-status-badge :status="$settlement->status" />
                        </p>
                        <p class="mt-0.5 text-meta text-ink-muted break-words">
                            Transfer {{ $settlement->paid_at->translatedFormat('j M Y') }}
                            @if ($settlement->responded_at) · dijawab {{ $settlement->responded_at->translatedFormat('j M Y') }} @endif
                            @if ($settlement->note) · {{ $settlement->note }} @endif
                            @if ($settlement->proof_path) · <a href="{{ Storage::url($settlement->proof_path) }}" target="_blank" rel="noopener" class="link">Lihat bukti</a> @endif
                        </p>
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-2">
                        @if ($settlement->isPending() && $incoming)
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
                        @elseif ($settlement->isPending() && $outgoing)
                            <x-button type="button" variant="secondary" size="sm" @click="$dispatch('open-confirm', 'batal-{{ $settlement->id }}')">Batalkan</x-button>
                            <x-confirm-dialog name="batal-{{ $settlement->id }}" :title="'Batalkan pembayaran '.rupiah($settlement->amount).' ke '.$settlement->toUser->firstName().'?'"
                                text="Catatan pembayaran ini akan dihapus. Kalau uangnya sudah terkirim, minta penerima mengonfirmasi saja."
                                :action="route('settlements.destroy', $settlement)" confirm-label="Batalkan pembayaran" />
                        @elseif ($settlement->status === 'confirmed')
                            <x-button :href="route('settlements.receipt', $settlement)" variant="ghost" size="sm">Kuitansi PDF</x-button>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
        <div class="mt-6">{{ $settlements->links() }}</div>
    @endif
</x-app-layout>
