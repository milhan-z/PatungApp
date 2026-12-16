<x-app-layout title="Saldo">
    <x-page-header title="Saldo" subtitle="Dihitung dari semua bulan, bukan hanya bulan ini." />

    <section aria-labelledby="saldo-anggota">
        <h2 id="saldo-anggota" class="sr-only">Saldo tiap anggota</h2>
        <ul class="card divide-y divide-line/70">
            @foreach ($balances as $userId => $balance)
                @php $width = round(abs($balance) / $maxAbs * 50, 2); @endphp
                <li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-2 px-5 py-4 sm:grid-cols-[220px_minmax(0,1fr)_132px]">
                    <span class="flex min-w-0 items-center gap-3">
                        @isset($members[$userId])<x-avatar :user="$members[$userId]" />@endisset
                        <span class="truncate font-semibold">{{ $members[$userId]->name ?? 'Mantan anggota' }}{{ $userId === auth()->id() ? ' (kamu)' : '' }}</span>
                    </span>
                    <span class="text-right sm:order-last">
                        <x-money :amount="$balance" signed class="block font-bold" />
                        <span class="block text-meta text-ink-muted">{{ $balance > 0 ? 'akan menerima' : ($balance < 0 ? 'perlu bayar' : 'lunas') }}</span>
                    </span>
                    <div class="relative col-span-2 h-2.5 rounded-full bg-bg sm:col-span-1" aria-hidden="true">
                        <span class="absolute inset-y-[-4px] left-1/2 w-px bg-line"></span>
                        @if ($balance > 0)
                            <span class="absolute inset-y-0 left-1/2 rounded-r-full bg-positive" style="width: {{ $width }}%"></span>
                        @elseif ($balance < 0)
                            <span class="absolute inset-y-0 right-1/2 rounded-l-full bg-negative" style="width: {{ $width }}%"></span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="mt-10" aria-labelledby="saran">
        <h2 id="saran" class="font-bold">Saran pelunasan</h2>
        <p class="mb-3 mt-0.5 text-meta text-ink-muted">Ikuti daftar transfer ini dan semua saldo kembali nol. Transfermu sendiri ditandai.</p>
        <x-suggestion-list :suggestions="$suggestions" :members="$members" :pending-pairs="$pendingPairs" :house="$house" :viewer-id="auth()->id()" />
    </section>
</x-app-layout>
