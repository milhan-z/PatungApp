@php
    $editing = $expense->exists;
    $oldShares = old('shares', $shares);
    $config = [
        'members' => $members->map(fn ($m) => ['id' => $m->id, 'name' => $m->name])->values(),
        'amount' => old('amount', $expense->amount),
        'title' => old('title', $expense->title ?? ''),
        'categoryId' => old('category_id', $expense->category_id),
        'split' => old('split_type', $expense->split_type),
        'participants' => array_map('intval', old('participants', $participants)),
        'shares' => collect($oldShares)->map(fn ($v) => preg_replace('/\D/', '', (string) $v))->all(),
    ];
    $detailsOpen = old('note', $expense->note) || $expense->receipt_path || $errors->hasAny(['note', 'receipt']);
@endphp

<x-app-layout :title="$editing ? 'Ubah pengeluaran' : 'Catat pengeluaran'">
    <div class="mx-auto max-w-form">
        <x-page-header :title="$editing ? 'Ubah pengeluaran' : 'Catat pengeluaran'" />

        <form method="POST" enctype="multipart/form-data" novalidate
            action="{{ $editing ? route('houses.expenses.update', [$house, $expense]) : route('houses.expenses.store', $house) }}"
            x-data="expenseForm(@js($config))" class="space-y-8">
            @csrf
            @if ($editing) @method('PUT') @endif

            {{-- Berapa --}}
            <div class="space-y-1.5">
                <label for="amount" class="block text-meta font-semibold">Berapa totalnya?</label>
                <div class="flex items-center rounded-control border bg-surface focus-within:ring-2 focus-within:ring-primary {{ $errors->has('amount') ? 'border-negative' : 'border-line focus-within:border-primary' }}">
                    <span class="pl-4 text-title font-bold text-ink-muted">Rp</span>
                    <input id="amount" name="amount" type="text" inputmode="numeric" autocomplete="off" placeholder="0"
                        :value="amountText" @input="onAmount($event)" autofocus
                        class="w-full border-0 bg-transparent px-2 py-3 text-figure font-bold tabular-nums focus:ring-0"
                        @error('amount') aria-invalid="true" aria-describedby="amount_error" @enderror>
                </div>
                @error('amount')<p id="amount_error" class="text-meta text-negative">{{ $message }}</p>@enderror
            </div>

            {{-- Untuk apa --}}
            <div class="space-y-4">
                <x-input label="Untuk apa?" name="title" x-model="title" maxlength="100" placeholder="Wifi Desember" />
                <fieldset class="min-w-0">
                    <legend class="mb-1.5 text-meta font-semibold">Kategori</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($categories as $category)
                            <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-3.5 py-2 text-meta font-semibold transition-colors duration-150 ease-out has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary has-[:focus-visible]:ring-offset-2"
                                :class="categoryId === '{{ $category->id }}' ? 'border-primary bg-primary text-white' : 'border-line bg-surface hover:bg-bg'">
                                <input type="radio" name="category_id" value="{{ $category->id }}" class="sr-only" x-model="categoryId">
                                <span class="h-2 w-2 shrink-0 rounded-full ring-1 ring-white/70" style="background-color: {{ $category->color }}" aria-hidden="true"></span>{{ $category->name }}
                            </label>
                        @endforeach
                    </div>
                    @error('category_id')<p class="mt-1.5 text-meta text-negative">{{ $message }}</p>@enderror
                </fieldset>
            </div>

            {{-- Siapa bayar --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="paid_by" class="block text-meta font-semibold">Dibayar oleh</label>
                    <select id="paid_by" name="paid_by" class="field @error('paid_by') field-error @enderror">
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected(old('paid_by', $expense->paid_by) == $member->id)>{{ $member->name }}{{ $member->is(auth()->user()) ? ' (kamu)' : '' }}</option>
                        @endforeach
                    </select>
                    @error('paid_by')<p class="text-meta text-negative">{{ $message }}</p>@enderror
                </div>
                <x-input label="Tanggal" name="expense_date" type="date" :value="$expense->expense_date?->format('Y-m-d')" :max="now()->format('Y-m-d')" />
            </div>

            {{-- Dibagi ke siapa --}}
            <fieldset class="min-w-0 space-y-3">
                <legend class="text-meta font-semibold">Dibagi ke siapa?</legend>
                <input type="hidden" name="split_type" :value="split">
                <div class="grid grid-cols-2 rounded-full border border-line/70 bg-surface p-1" role="tablist">
                    <button type="button" role="tab" :aria-selected="split === 'equal'" @click="split = 'equal'"
                        class="h-9 rounded-full font-semibold transition-colors duration-150 ease-out focus-ring" :class="split === 'equal' ? 'bg-primary text-white' : 'text-ink-muted hover:text-ink'">Bagi rata</button>
                    <button type="button" role="tab" :aria-selected="split === 'exact'" @click="split = 'exact'"
                        class="h-9 rounded-full font-semibold transition-colors duration-150 ease-out focus-ring" :class="split === 'exact' ? 'bg-primary text-white' : 'text-ink-muted hover:text-ink'">Nominal tertentu</button>
                </div>

                <ul x-show="split === 'equal'" class="card divide-y divide-line">
                    @foreach ($members as $member)
                        <li>
                            <label class="flex cursor-pointer items-center justify-between gap-3 px-4 py-3">
                                <span class="flex min-w-0 items-center gap-3">
                                    <input type="checkbox" value="{{ $member->id }}" x-model="participants" :name="split === 'equal' ? 'participants[]' : ''"
                                        class="h-5 w-5 rounded border-line text-primary focus:ring-primary">
                                    <x-avatar :user="$member" size="sm" /><span class="truncate">{{ $member->name }}</span>
                                </span>
                                <span class="money text-ink-muted" x-text="equalShares[{{ $member->id }}] !== undefined ? format(equalShares[{{ $member->id }}]) : 'Tidak ikut'"></span>
                            </label>
                        </li>
                    @endforeach
                </ul>

                <div x-show="split === 'exact'" x-cloak>
                    <ul class="card divide-y divide-line">
                        @foreach ($members as $member)
                            <li class="flex items-center justify-between gap-3 px-4 py-2.5">
                                <label for="share_{{ $member->id }}" class="flex min-w-0 items-center gap-3"><x-avatar :user="$member" size="sm" /><span class="truncate">{{ $member->name }}</span></label>
                                <input type="hidden" :name="split === 'exact' ? 'participants[]' : ''" value="{{ $member->id }}">
                                <div class="flex items-center gap-2">
                                    <button type="button" class="px-1 py-1 text-meta font-semibold text-primary hover:underline focus-ring rounded-sm" x-show="remaining > 0" @click="fillRemaining({{ $member->id }})">Isi sisa</button>
                                    <div class="flex w-36 items-center rounded-control border border-line bg-surface focus-within:border-primary focus-within:ring-2 focus-within:ring-primary">
                                        <span class="pl-3 text-meta text-ink-muted">Rp</span>
                                        <input id="share_{{ $member->id }}" type="text" inputmode="numeric" autocomplete="off" placeholder="0"
                                            :name="split === 'exact' ? 'shares[{{ $member->id }}]' : ''" :value="shareTexts[{{ $member->id }}]" @input="onShare({{ $member->id }}, $event)"
                                            class="w-full border-0 bg-transparent px-2 py-2 text-right tabular-nums focus:ring-0">
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-2 text-meta font-semibold" aria-live="polite">
                        <span x-show="remaining === 0 && amount > 0" class="text-positive">Pas</span>
                        <span x-show="remaining > 0" class="text-pending-ink">Sisa <span x-text="format(remaining)"></span> belum dibagi</span>
                        <span x-show="remaining < 0" class="text-negative">Kelebihan <span x-text="format(-remaining)"></span></span>
                    </p>
                </div>
                @error('participants')<p class="text-meta text-negative">{{ $message }}</p>@enderror
                @error('participants.*')<p class="text-meta text-negative">{{ $message }}</p>@enderror
                @error('shares')<p class="text-meta text-negative">{{ $message }}</p>@enderror
                @error('shares.*')<p class="text-meta text-negative">{{ $message }}</p>@enderror
            </fieldset>

            {{-- Detail tambahan --}}
            <div x-data="{ open: @js($detailsOpen) }" class="border-t border-line pt-4">
                <button type="button" @click="open = !open" :aria-expanded="open" class="flex items-center gap-2 font-semibold text-primary focus-ring rounded-sm">
                    <x-icon name="chevron-down" class="h-4 w-4 transition-transform duration-150" x-bind:class="open && 'rotate-180'" />
                    Tambah detail <span class="font-normal text-ink-muted">(foto struk, catatan)</span>
                </button>
                <div x-show="open" x-cloak class="mt-4 space-y-4">
                    <div class="space-y-1.5">
                        <label for="receipt" class="block text-meta font-semibold">Foto struk</label>
                        <input id="receipt" name="receipt" type="file" accept="image/*" @change="previewReceipt($event)"
                            class="block w-full text-meta file:mr-3 file:rounded-control file:border file:border-line file:bg-surface file:px-3 file:py-2 file:font-semibold file:text-ink hover:file:bg-bg">
                        <p class="text-meta text-ink-muted">JPG atau PNG, maksimal 2 MB.</p>
                        @error('receipt')<p class="text-meta text-negative">{{ $message }}</p>@enderror
                        <img x-show="receiptPreview" x-cloak :src="receiptPreview" alt="Pratinjau struk" class="mt-2 max-h-48 rounded-control border border-line">
                        @if ($expense->receipt_path)
                            <img x-show="!receiptPreview" src="{{ Storage::url($expense->receipt_path) }}" alt="Struk saat ini" class="mt-2 max-h-48 rounded-control border border-line">
                        @endif
                    </div>
                    <x-input label="Catatan" name="note" type="textarea" :value="$expense->note" maxlength="1000" placeholder="Misalnya: token 50 kWh" />
                </div>
            </div>

            <div class="sticky bottom-[calc(4rem+env(safe-area-inset-bottom))] -mx-4 border-t border-line bg-bg/95 px-4 py-3 sm:mx-0 sm:border-0 sm:bg-transparent sm:px-0 lg:static">
                <p id="save_hint" x-show="!valid" x-text="missing" aria-live="polite" class="mb-2 text-center text-meta text-ink-muted sm:text-right"></p>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ $editing ? route('houses.expenses.show', [$house, $expense]) : route('houses.expenses.index', $house) }}" class="link text-center">Batal</a>
                    <x-button size="lg" x-bind:disabled="!valid" aria-describedby="save_hint" class="w-full sm:w-auto">Simpan pengeluaran</x-button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
