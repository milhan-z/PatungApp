@php
    $user = auth()->user();
    $shareText = "Gabung kos {$house->name} di PatungApp, kode: {$house->invite_code}";
@endphp

<x-app-layout title="Pengaturan kos">
    <x-page-header title="Pengaturan kos" :subtitle="$isTreasurer ? null : 'Hanya bendahara yang bisa mengubah info kos.'" />

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
        <section class="card p-6" aria-labelledby="info-kos">
            <h2 id="info-kos" class="font-bold">Info kos</h2>
            @if ($isTreasurer)
                <form method="POST" action="{{ route('houses.update', $house) }}" class="mt-5 max-w-form space-y-4">
                    @csrf
                    @method('PUT')
                    <x-input label="Nama kos" name="name" :value="$house->name" maxlength="100" required />
                    <x-input label="Alamat" name="address" :value="$house->address" maxlength="255" />
                    <x-input label="Info rekening" name="payment_info" :value="$house->payment_info" maxlength="255" placeholder="BCA 1234567890 a.n. Nama" hint="Tampil di form pembayaran anggota." />
                    <x-button>Simpan info kos</x-button>
                </form>
            @else
                <dl class="mt-4 space-y-3">
                    <div><dt class="text-meta text-ink-muted">Nama</dt><dd class="font-semibold break-words">{{ $house->name }}</dd></div>
                    <div><dt class="text-meta text-ink-muted">Alamat</dt><dd class="break-words">{{ $house->address ?: 'Belum diisi' }}</dd></div>
                    <div><dt class="text-meta text-ink-muted">Info rekening</dt><dd class="break-words">{{ $house->payment_info ?: 'Belum diisi' }}</dd></div>
                </dl>
            @endif
        </section>

        <section class="card p-6" aria-labelledby="kode-undangan">
            <h2 id="kode-undangan" class="font-bold">Kode undangan</h2>
            <p class="mt-1 text-meta text-ink-muted">Teman kos memasukkan kode ini setelah mendaftar di PatungApp.</p>
            <p class="mt-4 font-mono text-figure font-bold tracking-[0.2em]">{{ $house->invite_code }}</p>
            <div class="mt-4 flex flex-wrap gap-2" x-data="copyText(@js($house->invite_code))">
                <x-button type="button" variant="secondary" size="sm" @click="copy">
                    <span x-text="copied ? 'Tersalin' : 'Salin kode'">Salin kode</span>
                </x-button>
                <x-button :href="'https://wa.me/?text='.rawurlencode($shareText)" variant="secondary" size="sm" target="_blank" rel="noopener">Bagikan ke WhatsApp</x-button>
            </div>
        </section>
    </div>

    <section class="mt-10" aria-labelledby="anggota">
        <h2 id="anggota" class="mb-3 font-bold">Anggota ({{ $members->count() }})</h2>
        <ul class="card divide-y divide-line">
            @foreach ($members as $member)
                @php
                    $isSelf = $member->is($user);
                    $memberIsTreasurer = $member->pivot->role === 'bendahara';
                @endphp
                <li class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-3">
                        <x-avatar :user="$member" />
                        <div class="min-w-0">
                            <p class="flex flex-wrap items-center gap-2">
                                <span class="font-semibold break-words">{{ $member->name }}{{ $isSelf ? ' (kamu)' : '' }}</span>
                                <span class="rounded-full px-2 py-0.5 text-meta {{ $memberIsTreasurer ? 'bg-primary-soft font-semibold text-primary' : 'border border-line text-ink-muted' }}">{{ ucfirst($member->pivot->role) }}</span>
                            </p>
                            <p class="text-meta text-ink-muted">Saldo <x-money :amount="$balances[$member->id] ?? 0" signed /></p>
                        </div>
                    </div>
                    @if ($isTreasurer && ! $isSelf)
                        <div class="flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('houses.members.role', [$house, $member]) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="role" value="{{ $memberIsTreasurer ? 'anggota' : 'bendahara' }}">
                                <x-button variant="secondary" size="sm" data-loading="Menyimpan...">{{ $memberIsTreasurer ? 'Jadikan anggota' : 'Jadikan bendahara' }}</x-button>
                            </form>
                            <x-button type="button" variant="ghost" size="sm" class="text-negative hover:text-negative" @click="$dispatch('open-confirm', 'keluarkan-{{ $member->id }}')">Keluarkan</x-button>
                        </div>
                        <x-confirm-dialog name="keluarkan-{{ $member->id }}" :title="'Keluarkan '.$member->firstName().' dari kos?'"
                            text="Riwayat pengeluaran dan pembayarannya tetap tersimpan. Anggota dengan saldo belum nol tidak bisa dikeluarkan."
                            :action="route('houses.members.destroy', [$house, $member])" confirm-label="Keluarkan" />
                    @endif
                </li>
            @endforeach
        </ul>
    </section>

    <section class="mt-10 border-t border-line pt-6">
        <h2 class="font-bold">Keluar dari kos</h2>
        <p class="mt-1 text-meta text-ink-muted">Kamu hanya bisa keluar kalau saldomu sudah nol.</p>
        <x-button type="button" variant="secondary" class="mt-3 text-negative" @click="$dispatch('open-confirm', 'keluar-kos')">Keluar dari kos</x-button>
        <x-confirm-dialog name="keluar-kos" :title="'Keluar dari '.$house->name.'?'"
            :text="$members->count() === 1 ? 'Kamu satu-satunya anggota, jadi kos ini beserta semua datanya akan dihapus.' : 'Kamu perlu kode undangan lagi kalau mau bergabung kembali.'"
            :action="route('houses.members.destroy', [$house, $user])" confirm-label="Keluar dari kos" />
    </section>

    @if ($isTreasurer)
        <section class="mt-10 border-t border-line pt-6" aria-labelledby="hapus-kos">
            <h2 id="hapus-kos" class="font-bold">Hapus kos</h2>
            <p class="mt-1 text-meta text-ink-muted">Kos hanya bisa dihapus kalau saldo semua anggota sudah nol dan tidak ada pembayaran yang menunggu konfirmasi.</p>
            <x-button type="button" variant="secondary" class="mt-3 text-negative" @click="$dispatch('open-confirm', 'hapus-kos')">Hapus kos</x-button>
            <x-confirm-dialog name="hapus-kos" :title="'Hapus '.$house->name.'?'"
                text="Semua pengeluaran, pembayaran, dan riwayat aktivitas kos ini ikut terhapus dan tidak bisa dikembalikan."
                :action="route('houses.destroy', $house)" confirm-label="Hapus kos" />
        </section>
    @endif
</x-app-layout>
