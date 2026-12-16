@props(['suggestions', 'members', 'pendingPairs' => [], 'house' => null, 'viewerId' => null])

@if (empty($suggestions))
    <div class="card px-5 py-6 text-center">
        <p class="font-semibold text-positive">Semua anggota sudah lunas.</p>
        <p class="mt-1 text-meta text-ink-muted">Tidak ada yang perlu transfer saat ini.</p>
    </div>
@else
    <ul class="card divide-y divide-line">
        @foreach ($suggestions as $s)
            @php
                $pending = isset($pendingPairs[$s['from'].'-'.$s['to']]);
                $mine = $viewerId && $s['from'] === $viewerId;
            @endphp
            <li @class(['flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between', 'bg-primary-soft/40' => $mine])>
                <p class="min-w-0">
                    <span class="font-semibold">{{ $members[$s['from']]->firstName() }}</span>
                    <span class="text-ink-muted">ke</span>
                    <span class="font-semibold">{{ $members[$s['to']]->firstName() }}</span>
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
