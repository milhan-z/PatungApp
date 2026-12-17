<x-app-layout title="Laporan">
    <x-page-header title="Laporan bulanan" :subtitle="$house->name">
        <x-slot:actions>
            <x-month-picker :month="$month" route="houses.reports" :params="['house' => $house]" />
        </x-slot:actions>
    </x-page-header>

    <section class="card p-6" aria-labelledby="ringkasan-laporan">
        <h2 id="ringkasan-laporan" class="sr-only">Ringkasan</h2>
        <p class="text-ink-muted">Total pengeluaran {{ $periodLabel }}</p>
        <p class="mt-1 text-figure font-bold money">{{ rupiah($total) }}</p>
        <p class="mt-1 text-meta text-ink-muted">{{ $count }} transaksi · {{ $memberCount }} anggota · rata-rata {{ rupiah($average) }} per orang</p>
        <x-button :href="route('houses.reports.pdf', [$house, 'month' => $month->format('Y-m')])" class="mt-5">
            <x-icon name="download" class="h-4 w-4" />Unduh PDF {{ $month->translatedFormat('F Y') }}
        </x-button>
    </section>

    <div class="mt-10 space-y-10">
        <section aria-labelledby="per-kategori" class="min-w-0">
            <h2 id="per-kategori" class="mb-3 font-bold">Per kategori</h2>
            @if ($byCategory->isEmpty())
                <x-empty-state title="Belum ada pengeluaran di bulan ini." />
            @else
                <div class="card relative overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="border-b border-line text-meta text-ink-muted">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">Kategori</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">Total</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">Porsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($byCategory as $row)
                                <tr>
                                    <td class="px-5 py-3">
                                        <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full" style="background-color: {{ $row['color'] }}"></span>{{ $row['name'] }}</span>
                                        <span class="block text-meta text-ink-muted">{{ $row['count'] }} transaksi</span>
                                    </td>
                                    <td class="px-5 py-3 text-right"><x-money :amount="$row['total']" /></td>
                                    <td class="px-5 py-3 text-right tabular-nums text-ink-muted">{{ number_format($row['percent'], 1, ',', '.') }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section aria-labelledby="per-anggota" class="min-w-0">
            <h2 id="per-anggota" class="mb-3 font-bold">Per anggota</h2>
            <div class="card relative overflow-x-auto">
                <table class="w-full min-w-[640px] text-left">
                    <thead class="border-b border-line text-meta text-ink-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Nama</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Saldo awal</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Menalangi</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Bagian</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Bayar/terima</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Saldo akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($memberRows as $row)
                            <tr>
                                <td class="px-5 py-3">{{ $row['name'] }}</td>
                                <td class="px-5 py-3 text-right"><x-money :amount="$row['opening']" signed /></td>
                                <td class="px-5 py-3 text-right"><x-money :amount="$row['paid']" /></td>
                                <td class="px-5 py-3 text-right"><x-money :amount="$row['share']" /></td>
                                <td class="px-5 py-3 text-right"><x-money :amount="$row['settled']" signed /></td>
                                <td class="px-5 py-3 text-right"><x-money :amount="$row['balance']" signed class="font-semibold" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-2 text-meta text-ink-muted">Saldo akhir = saldo awal + menalangi &minus; bagian + bayar/terima, dihitung sampai akhir {{ $month->translatedFormat('F Y') }}. Bayar/terima hanya menghitung pembayaran yang sudah diterima.</p>
        </section>
    </div>
</x-app-layout>
