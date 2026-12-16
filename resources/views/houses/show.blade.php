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
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="hidden text-meta font-semibold text-ink-muted lg:block">{{ $house->name }}</p>
            <h1 class="mt-0.5 text-page font-extrabold">Hai, {{ $user->firstName() }}</h1>
        </div>
        <x-month-picker :month="$month" route="houses.show" :params="['house' => $house]" />
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="rounded-card bg-primary p-6 text-white lg:col-span-2 lg:p-8" aria-label="Saldo kamu">
            <div>
                @if ($myBalance < 0)
                    <p class="inline-flex items-center gap-1.5 font-semibold text-white/80"><x-icon name="arrow-up-right" class="h-4 w-4" />Kamu masih perlu bayar</p>
                    <p class="mt-3 text-hero font-extrabold money">{{ rupiah(-$myBalance) }}</p>
                    <ul class="mt-6 flex flex-wrap gap-2">
                        @foreach ($myDebts as $debt)
                            <li>
                                @if (isset($pendingPairs[$user->id.'-'.$debt['to']]))
                                    <span class="inline-flex h-10 items-center gap-2 rounded-full bg-pending-bg px-4 text-meta text-pending-ink">
                                        <x-icon name="clock" class="h-4 w-4" /><span class="font-semibold">Menunggu {{ $members[$debt['to']]->firstName() }}</span>
                                    </span>
                                @else
                                    <x-button :href="route('houses.settlements.create', ['house' => $house, 'to' => $debt['to'], 'amount' => $debt['amount']])" :variant="$loop->first ? 'accent' : 'on-dark'">
                                        Bayar ke {{ $members[$debt['to']]->firstName() }} <span class="money font-normal">{{ rupiah($debt['amount']) }}</span>
                                    </x-button>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @elseif ($myBalance > 0)
                    <p class="inline-flex items-center gap-1.5 font-semibold text-white/80"><x-icon name="arrow-down-left" class="h-4 w-4" />Kamu akan menerima</p>
                    <p class="mt-3 text-hero font-extrabold money">{{ rupiah($myBalance) }}</p>
                    <ul class="mt-5 flex flex-wrap gap-2">
                        @foreach ($myCredits as $credit)
                            <li class="inline-flex items-center gap-2 rounded-full bg-white/10 py-1 pl-1 pr-3 text-meta">
                                <x-avatar :user="$members[$credit['from']]" size="xs" />
                                <span>{{ $members[$credit['from']]->firstName() }}</span>
                                <span class="money font-bold">{{ rupiah($credit['amount']) }}</span>
                                @if (isset($pendingPairs[$credit['from'].'-'.$user->id]))
                                    <x-icon name="clock" class="h-3.5 w-3.5 text-accent" /><span class="sr-only">menunggu konfirmasi</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <x-button :href="'https://wa.me/?text='.rawurlencode($waText)" variant="light" class="mt-6" target="_blank" rel="noopener"><x-icon name="chat" class="h-4 w-4" />Ingatkan lewat WhatsApp</x-button>
                @else
                    <p class="inline-flex items-center gap-1.5 font-semibold text-white/80"><x-icon name="check" class="h-4 w-4" />Saldo kamu</p>
                    <p class="mt-3 text-hero font-extrabold money">Rp0</p>
                    <p class="mt-2 font-semibold text-white/90">Beres. Tidak ada yang perlu kamu bayar atau tagih.</p>
                @endif
                <p class="mt-6 flex items-start gap-1.5 text-meta text-white/75">
                    <x-icon name="info" class="mt-px h-4 w-4" />Saldo dihitung dari semua bulan, jadi tidak ikut berubah saat bulan diganti.
                </p>
            </div>
        </section>

        <dl class="card grid grid-cols-3 divide-x divide-line lg:grid-cols-1 lg:divide-x-0 lg:divide-y">
            <div class="flex flex-col justify-center px-4 py-4 lg:px-6">
                <dt class="text-meta text-ink-muted">Total {{ $month->translatedFormat('F') }}</dt>
                <dd class="mt-0.5 font-extrabold sm:text-title money">{{ rupiah($monthTotal) }}</dd>
            </div>
            <div class="flex flex-col justify-center px-4 py-4 lg:px-6">
                <dt class="text-meta text-ink-muted">Transaksi</dt>
                <dd class="mt-0.5 font-extrabold sm:text-title tabular-nums">{{ $monthCount }}</dd>
            </div>
            <div class="relative flex flex-col justify-center px-4 py-4 transition-colors duration-150 ease-out hover:bg-bg lg:rounded-b-card lg:px-6">
                <dt class="text-meta text-ink-muted">Menunggu konfirmasi</dt>
                <dd @class(['mt-0.5 font-extrabold sm:text-title tabular-nums', 'text-pending-ink' => $pendingCount > 0])>
                    <a href="{{ route('houses.settlements.index', [$house, 'tab' => 'semua']) }}" class="after:absolute after:inset-0 focus-ring rounded-sm">{{ $pendingCount }}<span class="sr-only"> pembayaran, lihat daftar</span></a>
                </dd>
            </div>
        </dl>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <section class="card min-w-0 p-5" aria-labelledby="grafik-kategori">
            <h2 id="grafik-kategori" class="font-bold">Per kategori, {{ $month->translatedFormat('F') }}</h2>
            @if ($byCategory->isEmpty())
                <p class="mt-6 pb-4 text-meta text-ink-muted">Belum ada pengeluaran di bulan ini.</p>
            @else
                <x-bar-chart id="chart-kategori" class="mt-4" horizontal :label="'Total pengeluaran per kategori '.$month->translatedFormat('F Y')"
                    :labels="$byCategory->pluck('name')->all()" :values="$byCategory->pluck('total')->all()" :colors="$byCategory->pluck('color')->all()" />
            @endif
        </section>
        <section class="card min-w-0 p-5" aria-labelledby="grafik-bulanan">
            <h2 id="grafik-bulanan" class="font-bold">6 bulan terakhir</h2>
            <x-bar-chart id="chart-bulanan" class="mt-4" label="Total pengeluaran 6 bulan terakhir"
                :labels="array_keys($monthly)" :values="array_values($monthly)" />
        </section>
    </div>

    @if ($incoming->isNotEmpty())
        <section class="mt-8" aria-labelledby="menunggu">
            <h2 id="menunggu" class="mb-3 font-bold">Menunggu konfirmasimu</h2>
            <ul class="card divide-y divide-line">
                @foreach ($incoming as $settlement)
                    @include('settlements.partials.respond-row', ['settlement' => $settlement])
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mt-8" aria-labelledby="aktivitas">
        <div class="mb-3 flex items-baseline justify-between gap-3">
            <h2 id="aktivitas" class="font-bold">Aktivitas terbaru</h2>
            <a href="{{ route('houses.expenses.index', $house) }}" class="link inline-block py-1 text-meta">Lihat semua pengeluaran</a>
        </div>
        @if ($activities->isEmpty())
            <x-empty-state icon="clock" title="Belum ada aktivitas." text="Catat pengeluaran pertama, misalnya wifi atau galon bulan ini."
                :action-url="route('houses.expenses.create', $house)" action-label="Catat pengeluaran" />
        @else
            <ul class="card divide-y divide-line/70">
                @foreach ($activities as $activity)
                    <li class="flex items-start gap-3 px-5 py-3.5">
                        @if ($activity->user)
                            <x-avatar :user="$activity->user" size="sm" class="mt-0.5" />
                        @else
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-bg text-ink-muted" aria-hidden="true"><x-icon name="building" class="h-4 w-4" /></span>
                        @endif
                        <span class="min-w-0 flex-1 break-words">{{ $activity->description }}</span>
                        <time class="shrink-0 text-meta text-ink-muted" datetime="{{ $activity->created_at->toIso8601String() }}">{{ $activity->created_at->translatedFormat('j M, H.i') }}</time>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-app-layout>
