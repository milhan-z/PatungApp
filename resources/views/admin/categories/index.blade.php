<x-app-layout title="Kategori">
    <x-page-header title="Kategori" subtitle="Dipakai semua kos untuk mengelompokkan pengeluaran.">
        <x-slot:actions>
            <x-button :href="route('admin.categories.create')">Tambah kategori</x-button>
        </x-slot:actions>
    </x-page-header>

    @if ($categories->isEmpty())
        <x-empty-state title="Belum ada kategori." text="Tambahkan kategori seperti Listrik, Wifi, atau Galon."
            :action-url="route('admin.categories.create')" action-label="Tambah kategori" />
    @else
        <div class="card relative overflow-x-auto">
            <table class="w-full min-w-[520px] text-left">
                <thead class="border-b border-line text-meta text-ink-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Nama</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Warna</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Dipakai</th>
                        <th scope="col" class="px-5 py-3"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $category->name }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center gap-2 font-mono text-meta text-ink-muted">
                                    <span class="h-4 w-4 rounded-[4px] border border-line" style="background-color: {{ $category->color }}"></span>{{ $category->color }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right tabular-nums">{{ $category->expenses_count }} pengeluaran</td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-2">
                                    <x-button :href="route('admin.categories.edit', $category)" variant="secondary" size="sm">Ubah</x-button>
                                    <x-button type="button" variant="ghost" size="sm" class="text-negative hover:text-negative" @click="$dispatch('open-confirm', 'hapus-kategori-{{ $category->id }}')">Hapus</x-button>
                                </div>
                                <x-confirm-dialog name="hapus-kategori-{{ $category->id }}" :title="'Hapus kategori '.$category->name.'?'"
                                    :text="$category->expenses_count > 0 ? 'Kategori ini dipakai '.$category->expenses_count.' pengeluaran, jadi penghapusan akan ditolak.' : 'Kategori ini belum dipakai pengeluaran mana pun.'"
                                    :action="route('admin.categories.destroy', $category)" confirm-label="Hapus kategori" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>
