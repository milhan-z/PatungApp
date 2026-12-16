@props(['suggestions', 'members', 'pendingPairs' => [], 'house' => null, 'viewerId' => null])

@if (empty($suggestions))
    <div class="card px-5 py-8 text-center">
        <p class="inline-flex items-center gap-1.5 font-bold text-positive-ink"><x-icon name="check" class="h-4 w-4" />Semua anggota sudah lunas.</p>
        <p class="mt-1 text-meta text-ink-muted">Tidak ada yang perlu transfer saat ini.</p>
    </div>
@else
    <ul class="card divide-y divide-line/70 overflow-hidden">
        @foreach ($suggestions as $s)
            @php
                $pending = isset($pendingPairs[$s['from'].'-'.$s['to']]);
                $mine = $viewerId && $s['from'] === $viewerId;
            @endphp
            <li @class(['flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between', 'bg-accent-soft/60' => $mine])>
                <p class="flex min-w-0 flex-wrap items-center gap-x-2 gap-y-1">
                    <span class="inline-flex items-center gap-2 font-semibold"><x-avatar :user="$members[$s['from']]" size="sm" />{{ $mine ? 'Kamu' : $members[$s['from']]->firstName() }}</span>
                    <x-icon name="arrow-right" class="h-4 w-4 text-ink-muted" /><span class="sr-only">bayar ke</span>
                    <span class="inline-flex items-center gap-2 font-semibold"><x-avatar :user="$members[$s['to']]" size="sm" />{{ $viewerId && $s['to'] === $viewerId ? 'kamu' : $members[$s['to']]->firstName() }}</span>
                    <x-money :amount="$s['amount']" class="ml-1 font-bold" />
                </p>
                @if ($pending)
                    <x-status-badge status="pending" class="self-start sm:self-auto">Menunggu konfirmasi</x-status-badge>
                @elseif ($mine && $house)
                    <x-button :href="route('houses.settlements.create', ['house' => $house, 'to' => $s['to'], 'amount' => $s['amount']])" size="sm">Catat pembayaran</x-button>
                @endif
            </li>
        @endforeach
    </ul>
@endif
