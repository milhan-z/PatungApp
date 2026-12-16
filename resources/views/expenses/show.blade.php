@php
    $editCheck = Gate::inspect('update', $expense);
    $canEdit = $editCheck->allowed();
    $lockedByFormerMember = ! $canEdit
        && (auth()->user()->isTreasurerOf($house) || $expense->created_by === auth()->id())
        && $expense->involvesFormerMember();
@endphp

<x-app-layout :title="$expense->title">
    <div class="mx-auto max-w-form">
        <a href="{{ route('houses.expenses.index', [$house, 'month' => $expense->expense_date->format('Y-m')]) }}" class="link inline-block py-1 text-meta">Kembali ke pengeluaran</a>

        <section class="card mt-4 p-6">
            <x-category-icon :category="$expense->category" class="mb-4 !h-14 !w-14 !text-3xl" />
            <p class="text-figure font-extrabold money">{{ rupiah($expense->amount) }}</p>
            <h1 class="mt-1 text-title font-bold break-words">{{ $expense->title }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-ink-muted">
                <x-category-chip :category="$expense->category" />
                <span>Dibayar {{ $expense->payer->firstName() }}, {{ $expense->expense_date->translatedFormat('j M Y') }}</span>
            </div>
            @if ($expense->note)
                <p class="mt-4 whitespace-pre-line break-words border-t border-line pt-4">{{ $expense->note }}</p>
            @endif
        </section>

        <section class="mt-8" aria-labelledby="pembagian">
            <h2 id="pembagian" class="mb-3 font-bold">Pembagian {{ $expense->split_type === 'equal' ? 'rata' : 'nominal tertentu' }}</h2>
            <div class="card overflow-hidden">
            <table class="w-full text-left">
                <thead class="sr-only"><tr><th scope="col">Anggota</th><th scope="col">Bagian</th></tr></thead>
                <tbody class="divide-y divide-line">
                    @foreach ($expense->shares->sortBy('user_id') as $share)
                        <tr>
                            <td class="px-5 py-3">{{ $share->user->name }}{{ $share->user_id === auth()->id() ? ' (kamu)' : '' }}</td>
                            <td class="px-5 py-3 text-right"><x-money :amount="$share->amount" /></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t border-line font-semibold">
                    <tr>
                        <td class="px-5 py-3">Total</td>
                        <td class="px-5 py-3 text-right"><x-money :amount="$expense->shares->sum('amount')" /></td>
                    </tr>
                </tfoot>
            </table>
            </div>
        </section>

        @if ($expense->receipt_path)
            <section class="mt-8" aria-labelledby="struk">
                <h2 id="struk" class="mb-3 font-bold">Struk</h2>
                <a href="{{ Storage::url($expense->receipt_path) }}" target="_blank" rel="noopener" class="inline-block focus-ring rounded-control">
                    <img src="{{ Storage::url($expense->receipt_path) }}" alt="Foto struk {{ $expense->title }}" class="max-h-56 rounded-control border border-line">
                </a>
            </section>
        @endif

        <p class="mt-8 text-meta text-ink-muted">Dicatat {{ $expense->creator->firstName() }} pada {{ $expense->created_at->translatedFormat('j M Y, H.i') }}</p>

        @if ($lockedByFormerMember)
            <p class="mt-4 text-meta text-ink-muted">{{ $editCheck->message() }}</p>
        @endif

        @if ($canEdit)
            <div class="mt-4 flex flex-wrap gap-2">
                <x-button :href="route('houses.expenses.edit', [$house, $expense])" variant="secondary">Ubah</x-button>
                <x-button type="button" variant="ghost" class="text-negative hover:text-negative" @click="$dispatch('open-confirm', 'hapus-pengeluaran')">Hapus</x-button>
            </div>
            <x-confirm-dialog name="hapus-pengeluaran" :title="'Hapus '.$expense->title.'?'" text="Saldo semua anggota akan dihitung ulang."
                :action="route('houses.expenses.destroy', [$house, $expense])" confirm-label="Hapus pengeluaran" />
        @endif
    </div>
</x-app-layout>
