<x-app-layout title="Semua kos">
    <x-page-header title="Semua kos" :subtitle="'Total pengeluaran dihitung untuk '.$month->translatedFormat('F Y').'.'" />

    <form method="GET" action="{{ route('admin.houses.index') }}" class="mb-6 flex gap-3">
        <div class="relative flex-1">
            <label for="q" class="sr-only">Cari nama kos</label>
            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-muted" />
            <input id="q" type="search" name="q" value="{{ $search }}" placeholder="Cari nama kos" class="field pl-9">
        </div>
        <x-button variant="secondary">Cari</x-button>
    </form>

    @if ($houses->isEmpty())
        <x-empty-state :title="$search ? 'Tidak ada kos bernama "'.$search.'".' : 'Belum ada kos.'" :text="$search ? 'Coba kata kunci lain.' : 'Kos muncul setelah pengguna membuatnya.'" />
    @else
        <div class="card relative overflow-x-auto">
            <table class="w-full min-w-[640px] text-left">
                <thead class="border-b border-line text-meta text-ink-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Nama kos</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Anggota</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Pengeluaran bulan ini</th>
                        <th scope="col" class="px-5 py-3"><span class="sr-only">Laporan</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($houses as $house)
                        <tr>
                            <td class="px-5 py-3">
                                <span class="block font-semibold">{{ $house->name }}</span>
                                <span class="block text-meta text-ink-muted">Bendahara awal {{ $house->creator->name }}</span>
                            </td>
                            <td class="px-5 py-3 text-right tabular-nums">{{ $house->members_count }}</td>
                            <td class="px-5 py-3 text-right"><x-money :amount="(int) $house->month_total" /></td>
                            <td class="px-5 py-3 text-right">
                                <x-button :href="route('houses.reports.pdf', [$house, 'month' => $month->format('Y-m')])" variant="secondary" size="sm">Unduh PDF</x-button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $houses->links() }}</div>
    @endif
</x-app-layout>
