@php
    $user = auth()->user();
    $waText = null;
    if ($myCredits->isNotEmpty()) {
        $lines = $myCredits->map(fn ($s) => '- '.$members[$s['from']]->firstName().': '.rupiah($s['amount']))->implode("\n");
        $waText = "Halo, ini rekap patungan {$house->name} per ".now()->translatedFormat('j M Y').":\n{$lines}\n"
            .($house->payment_info ? "Transfer ke {$house->payment_info}. " : '')
            .'Setelah transfer, catat di PatungApp ya. Makasih!';
    }
@endphp

<x-app-layout :title="$house->name">
    <x-page-header :title="$house->name">
        <x-slot:actions>
            <x-month-picker :month="$month" route="houses.show" :params="['house' => $house]" />
        </x-slot:actions>
    </x-page-header>

    <section class="card p-6 lg:p-8" aria-label="Saldo kamu">
        @if ($myBalance < 0)
            <p class="text-ink-muted">Kamu perlu bayar</p>
            <p class="mt-1 text-figure font-bold text-negative money">{{ rupiah(-$myBalance) }}</p>
            <ul class="mt-5 flex flex-wrap gap-2">
                @foreach ($myDebts as $debt)
                    <li>
                        @if (isset($pendingPairs[$user->id.'-'.$debt['to']]))
                            <span class="inline-flex h-10 items-center gap-2 rounded-control bg-pending-bg px-4 text-pending-ink">
                                <span class="font-semibold">Menunggu konfirmasi</span> {{ $members[$debt['to']]->firstName() }}
                            </span>
                        @else
                            <x-button :href="route('houses.settlements.create', ['house' => $house, 'to' => $debt['to'], 'amount' => $debt['amount']])" :variant="$loop->first ? 'primary' : 'secondary'">
                                Bayar ke {{ $members[$debt['to']]->firstName() }} <span class="money font-normal">{{ rupiah($debt['amount']) }}</span>
                            </x-button>
                        @endif
                    </li>
                @endforeach
            </ul>
        @elseif ($myBalance > 0)
            <p class="text-ink-muted">Teman kos berutang ke kamu</p>
            <p class="mt-1 text-figure font-bold text-positive money">{{ rupiah($myBalance) }}</p>
            <ul class="mt-3 space-y-1 text-meta">
                @foreach ($myCredits as $credit)
                    <li class="flex flex-wrap items-center gap-x-2">
                        <span>{{ $members[$credit['from']]->name }}</span>
                        <x-money :amount="$credit['amount']" class="font-semibold" />
                        @if (isset($pendingPairs[$credit['from'].'-'.$user->id]))
                            <x-status-badge status="pending" />
                        @endif
                    </li>
                @endforeach
            </ul>
            <x-button :href="'https://wa.me/?text='.rawurlencode($waText)" variant="secondary" class="mt-5" target="_blank" rel="noopener">Ingatkan lewat WhatsApp</x-button>
        @else
            <p class="text-ink-muted">Saldo kamu</p>
            <p class="mt-1 text-figure font-bold">Rp0</p>
            <p class="mt-1 text-positive font-semibold">Kamu sudah lunas bulan ini.</p>
        @endif
    </section>

    <p class="mt-4 text-meta text-ink-muted">
        {{ $month->translatedFormat('F Y') }}:
        <span class="font-semibold text-ink money">{{ rupiah($monthTotal) }}</span> total pengeluaran
        · {{ $monthCount }} transaksi
        · {{ $pendingCount }} pembayaran menunggu
    </p>

    @if ($incoming->isNotEmpty())
        <section class="mt-10" aria-labelledby="menunggu">
            <h2 id="menunggu" class="mb-3 font-bold">Menunggu konfirmasimu</h2>
            <ul class="card divide-y divide-line">
                @foreach ($incoming as $settlement)
                    @include('settlements.partials.respond-row', ['settlement' => $settlement])
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mt-10" aria-labelledby="aktivitas">
        <div class="mb-3 flex items-baseline justify-between gap-3">
            <h2 id="aktivitas" class="font-bold">Aktivitas terbaru</h2>
            <a href="{{ route('houses.expenses.index', $house) }}" class="link text-meta">Lihat semua pengeluaran</a>
        </div>
        @if ($activities->isEmpty())
            <x-empty-state title="Belum ada aktivitas." text="Catat pengeluaran pertama, misalnya wifi atau galon bulan ini."
                :action-url="route('houses.expenses.create', $house)" action-label="Catat pengeluaran" />
        @else
            <ul class="card divide-y divide-line">
                @foreach ($activities as $activity)
                    <li class="flex items-start justify-between gap-4 px-5 py-3">
                        <span class="min-w-0 break-words">{{ $activity->description }}</span>
                        <time class="shrink-0 text-meta text-ink-muted" datetime="{{ $activity->created_at->toIso8601String() }}">{{ $activity->created_at->translatedFormat('j M, H.i') }}</time>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-app-layout>
