<x-app-layout title="Pengeluaran">
    <x-page-header title="Pengeluaran" :subtitle="$month->translatedFormat('F Y')">
        <x-slot:actions>
            @if ($month->isSameMonth(now()))
                <x-button type="button" variant="secondary" @click="$dispatch('open-confirm', 'salin-bulan-lalu')">Salin dari bulan lalu</x-button>
            @endif
            <x-button :href="route('houses.expenses.create', $house)" class="hidden lg:inline-flex">Catat pengeluaran</x-button>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" action="{{ route('houses.expenses.index', $house) }}" class="mb-6 space-y-3" x-data
        x-on:change="if ($event.target.name !== 'q') $el.requestSubmit()">
        <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <label for="q" class="sr-only">Cari judul pengeluaran</label>
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-muted" />
                <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul, misalnya galon" class="field pl-9">
            </div>
            <label for="paid_by" class="sr-only">Dibayar oleh</label>
            <select id="paid_by" name="paid_by" class="field sm:w-48">
                <option value="">Dibayar oleh siapa saja</option>
                @foreach ($members as $member)
                    <option value="{{ $member->id }}" @selected(($filters['paid_by'] ?? '') == $member->id)>{{ $member->name }}</option>
                @endforeach
            </select>
            <x-month-picker :month="$month" route="houses.expenses.index" :params="['house' => $house]" />
        </div>
        <fieldset class="flex flex-wrap items-center gap-2">
            <legend class="sr-only">Kategori</legend>
            @php $activeCategory = $filters['category'] ?? ''; @endphp
            <label @class(['cursor-pointer rounded-full border px-3.5 py-1.5 text-meta font-semibold transition-colors duration-150 ease-out has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary', 'border-primary bg-primary text-white' => $activeCategory === '', 'border-line/70 bg-surface hover:bg-bg' => $activeCategory !== ''])>
                <input type="radio" name="category" value="" class="sr-only" @checked($activeCategory === '')>Semua
            </label>
            @foreach ($categories as $category)
                <label @class(['inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-meta font-semibold transition-colors duration-150 ease-out has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary', 'border-primary bg-primary text-white' => $activeCategory == $category->id, 'border-line bg-surface hover:bg-bg' => $activeCategory != $category->id])>
                    <input type="radio" name="category" value="{{ $category->id }}" class="sr-only" @checked($activeCategory == $category->id)>
                    <span class="h-2 w-2 shrink-0 rounded-full ring-1 ring-white/70" style="background-color: {{ $category->color }}" aria-hidden="true"></span>{{ $category->name }}
                </label>
            @endforeach
            @if ($hasFilters)
                <a href="{{ route('houses.expenses.index', [$house, 'month' => $month->format('Y-m')]) }}" class="link ml-1 text-meta">Hapus filter</a>
            @endif
        </fieldset>
        <noscript><x-button variant="secondary" size="sm">Terapkan filter</x-button></noscript>
    </form>

    @if ($expenses->isEmpty())
        @if ($hasFilters)
            <x-empty-state icon="search" title="Tidak ada pengeluaran yang cocok." text="Coba kata kunci lain atau hapus filter kategori dan pembayar."
                :action-url="route('houses.expenses.index', [$house, 'month' => $month->format('Y-m')])" action-label="Hapus filter" />
        @else
            <x-empty-state icon="receipt" :title="'Belum ada pengeluaran di '.$month->translatedFormat('F Y').'.'" text="Catat talangan pertama, misalnya wifi atau galon."
                :action-url="route('houses.expenses.create', $house)" action-label="Catat pengeluaran" />
        @endif
    @else
        {{-- Desktop: tabel --}}
        <div class="card hidden overflow-hidden lg:block">
            <table class="w-full text-left">
                <thead class="border-b border-line text-meta text-ink-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Tanggal</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Judul</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Dibayar oleh</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Total</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Bagianmu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($expenses as $expense)
                        <tr class="group relative transition-colors duration-150 ease-out hover:bg-bg">
                            <td class="whitespace-nowrap px-5 py-3 text-ink-muted">{{ $expense->expense_date->translatedFormat('j M Y') }}</td>
                            <td class="px-5 py-3">
                                <span class="flex items-center gap-3">
                                    <x-category-icon :category="$expense->category" size="sm" />
                                    <span class="min-w-0">
                                        <a href="{{ route('houses.expenses.show', [$house, $expense]) }}" class="block font-semibold break-words after:absolute after:inset-0 focus-ring rounded-sm">{{ $expense->title }}</a>
                                        <span class="text-meta text-ink-muted">{{ $expense->category->name }}</span>
                                    </span>
                                </span>
                            </td>
                            <td class="px-5 py-3"><span class="inline-flex items-center gap-2"><x-avatar :user="$expense->payer" size="xs" />{{ $expense->payer->name }}</span></td>
                            <td class="px-5 py-3 text-right"><x-money :amount="$expense->amount" /></td>
                            <td class="px-5 py-3 text-right">
                                @if ($expense->my_share)
                                    <x-money :amount="$expense->my_share" class="font-semibold" />
                                @else
                                    <span class="text-ink-muted">Tidak ikut</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- HP: dikelompokkan per tanggal --}}
        <div class="space-y-5 lg:hidden">
            @foreach ($expenses->getCollection()->groupBy(fn ($e) => $e->expense_date->toDateString()) as $date => $group)
                <section>
                    <h2 class="mb-2 px-1 text-meta font-bold text-ink-muted">{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, j M Y') }}</h2>
                    <ul class="card divide-y divide-line">
                        @foreach ($group as $expense)
                            <li>
                                <a href="{{ route('houses.expenses.show', [$house, $expense]) }}" class="flex items-center gap-3 px-4 py-3 transition-colors duration-150 hover:bg-bg focus-ring rounded-card">
                                    <x-category-icon :category="$expense->category" />
                                    <span class="min-w-0 flex-1">
                                        <span class="block font-semibold break-words">{{ $expense->title }}</span>
                                        <span class="mt-0.5 flex flex-wrap items-center gap-x-2 text-meta text-ink-muted">
                                            {{ $expense->category->name }} · dibayar {{ $expense->payer->firstName() }}
                                        </span>
                                    </span>
                                    <span class="shrink-0 text-right">
                                        <x-money :amount="$expense->amount" class="font-semibold" />
                                        <span class="block text-meta text-ink-muted">
                                            @if ($expense->my_share) bagianmu {{ rupiah($expense->my_share) }} @else tidak ikut @endif
                                        </span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>

        <div class="mt-6">{{ $expenses->links() }}</div>
    @endif

    <x-confirm-dialog name="salin-bulan-lalu" title="Salin Wifi dan Kebersihan dari bulan lalu?"
        :text="'Pengeluaran kategori Wifi dan Kebersihan '.now()->subMonthNoOverflow()->translatedFormat('F').' akan dicatat lagi untuk '.now()->translatedFormat('F Y').' dengan pembayar dan pembagian yang sama. Yang sudah ada bulan ini dilewati.'"
        :action="route('houses.expenses.copy', $house)" method="POST" confirm-label="Salin pengeluaran" variant="primary" />
</x-app-layout>
