@php
    $phones = $recipients->mapWithKeys(fn ($r) => [$r->id => ['name' => $r->firstName(), 'phone' => $r->phone]]);
@endphp

<x-app-layout title="Catat pembayaran">
    <div class="mx-auto max-w-form">
        <x-page-header title="Catat pembayaran" subtitle="Saldo baru berubah setelah penerima mengonfirmasi." />

        @if ($recipients->isEmpty())
            <x-empty-state title="Belum ada anggota lain di kos ini." text="Bagikan kode undangan dulu supaya teman kos bisa bergabung."
                :action-url="route('houses.edit', $house)" action-label="Lihat kode undangan" />
        @else
            <form method="POST" action="{{ route('houses.settlements.store', $house) }}" enctype="multipart/form-data" class="space-y-5"
                x-data="{ to: '{{ old('to_user_id', $to) }}', amountText: formatThousands('{{ old('amount', $amount) }}'), proofPreview: null, people: @js($phones) }">
                @csrf

                @if ($house->payment_info)
                    <div class="card p-4" x-data="copyText(@js($house->payment_info))">
                        <p class="text-meta text-ink-muted">Info rekening kos</p>
                        <div class="mt-1 flex items-start justify-between gap-3">
                            <p class="font-semibold break-words">{{ $house->payment_info }}</p>
                            <x-button type="button" variant="secondary" size="sm" @click="copy"><span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span></x-button>
                        </div>
                        <p class="mt-2 text-meta text-ink-muted" x-show="to && people[to]?.phone" x-cloak>
                            No. HP <span x-text="people[to]?.name"></span>: <span class="font-semibold text-ink" x-text="people[to]?.phone"></span>
                        </p>
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label for="to_user_id" class="block text-meta font-semibold">Ke siapa?</label>
                    <select id="to_user_id" name="to_user_id" x-model="to" class="field @error('to_user_id') field-error @enderror">
                        <option value="">Pilih penerima</option>
                        @foreach ($recipients as $recipient)
                            <option value="{{ $recipient->id }}" @selected(old('to_user_id', $to) == $recipient->id)>{{ $recipient->name }}</option>
                        @endforeach
                    </select>
                    @error('to_user_id')<p class="text-meta text-negative">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-1.5">
                    <label for="amount" class="block text-meta font-semibold">Nominal</label>
                    <div class="flex items-center rounded-control border bg-surface focus-within:ring-2 focus-within:ring-primary {{ $errors->has('amount') ? 'border-negative' : 'border-line focus-within:border-primary' }}">
                        <span class="pl-3 font-semibold text-ink-muted">Rp</span>
                        <input id="amount" name="amount" type="text" inputmode="numeric" autocomplete="off" placeholder="0"
                            :value="amountText" @input="amountText = formatThousands($event.target.value); $event.target.value = amountText"
                            class="w-full border-0 bg-transparent px-2 py-2.5 text-title font-bold tabular-nums focus:ring-0">
                    </div>
                    @error('amount')<p class="text-meta text-negative">{{ $message }}</p>@enderror
                </div>

                <x-input label="Tanggal transfer" name="paid_at" type="date" :value="now()->format('Y-m-d')" :max="now()->format('Y-m-d')" />

                <div class="space-y-1.5">
                    <label for="proof" class="block text-meta font-semibold">Bukti transfer (opsional)</label>
                    <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,application/pdf"
                        @change="const f = $event.target.files[0]; proofPreview = f && f.type.startsWith('image/') ? URL.createObjectURL(f) : null"
                        class="block w-full text-meta file:mr-3 file:rounded-control file:border file:border-line file:bg-surface file:px-3 file:py-2 file:font-semibold file:text-ink hover:file:bg-bg">
                    <p class="text-meta text-ink-muted">JPG, PNG, atau PDF, maksimal 2 MB.</p>
                    @error('proof')<p class="text-meta text-negative">{{ $message }}</p>@enderror
                    <img x-show="proofPreview" x-cloak :src="proofPreview" alt="Pratinjau bukti transfer" class="mt-2 max-h-48 rounded-control border border-line">
                </div>

                <x-input label="Catatan (opsional)" name="note" maxlength="255" placeholder="Misalnya: lewat GoPay" />

                <p id="send_hint" x-show="!to || parseThousands(amountText) < 500" x-text="!to ? 'Pilih penerima transfer.' : 'Isi nominal, minimal Rp500.'" aria-live="polite" class="-mb-4 text-center text-meta text-ink-muted sm:text-right"></p>
                <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('houses.balances', $house) }}" class="link text-center">Batal</a>
                    <x-button size="lg" x-bind:disabled="!to || parseThousands(amountText) < 500" aria-describedby="send_hint" data-loading="Mengirim..." class="w-full sm:w-auto">Kirim untuk dikonfirmasi</x-button>
                </div>
            </form>
        @endif
    </div>
</x-app-layout>
