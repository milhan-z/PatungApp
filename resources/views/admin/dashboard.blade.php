<x-app-layout title="Ringkasan admin">
    <x-page-header title="Ringkasan admin" />

    <p class="text-ink-muted">
        <span class="font-semibold text-ink">{{ $userCount }}</span> pengguna
        · <span class="font-semibold text-ink">{{ $houseCount }}</span> kos
        · <span class="font-semibold text-ink">{{ $monthTransactions }}</span> transaksi {{ now()->translatedFormat('F Y') }}
    </p>

    <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
        <section class="card min-w-0 p-5" aria-labelledby="grafik-transaksi">
            <h2 id="grafik-transaksi" class="font-bold">Transaksi per bulan, semua kos</h2>
            <x-bar-chart id="chart-transaksi" class="mt-4" label="Jumlah transaksi pengeluaran per bulan di semua kos" :currency="false"
                :labels="array_keys($monthly)" :values="array_values($monthly)" />
        </section>

        <section class="card min-w-0 p-5" aria-labelledby="kategori-teratas">
            <h2 id="kategori-teratas" class="font-bold">5 kategori terbanyak</h2>
            @if ($topCategories->isEmpty())
                <p class="mt-4 text-meta text-ink-muted">Belum ada pengeluaran tercatat.</p>
            @else
                <ol class="mt-4 space-y-3">
                    @foreach ($topCategories as $category)
                        <li class="flex items-center justify-between gap-3">
                            <span class="inline-flex min-w-0 items-center gap-2">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $category['color'] }}"></span>
                                <span class="truncate">{{ $category['name'] }}</span>
                            </span>
                            <span class="text-right text-meta">
                                <span class="font-semibold">{{ $category['count'] }} transaksi</span>
                                <span class="block text-ink-muted money">{{ rupiah($category['total']) }}</span>
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>

    <section class="mt-10" aria-labelledby="kos-terbaru">
        <div class="mb-3 flex items-baseline justify-between gap-3">
            <h2 id="kos-terbaru" class="font-bold">Kos terbaru</h2>
            <a href="{{ route('admin.houses.index') }}" class="link inline-block py-1 text-meta">Lihat semua kos</a>
        </div>
        @if ($latestHouses->isEmpty())
            <x-empty-state title="Belum ada kos." text="Kos muncul di sini setelah pengguna membuatnya." />
        @else
            <div class="card relative overflow-x-auto">
                <table class="w-full min-w-[560px] text-left">
                    <thead class="border-b border-line text-meta text-ink-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Nama kos</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Dibuat oleh</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Anggota</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Dibuat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($latestHouses as $house)
                            <tr>
                                <td class="px-5 py-3 font-semibold">{{ $house->name }}</td>
                                <td class="px-5 py-3">{{ $house->creator->name }}</td>
                                <td class="px-5 py-3 text-right tabular-nums">{{ $house->members_count }}</td>
                                <td class="px-5 py-3 text-ink-muted">{{ $house->created_at->translatedFormat('j M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-app-layout>
