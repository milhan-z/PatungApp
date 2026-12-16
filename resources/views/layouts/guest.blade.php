@php
    $sample = collect([
        ['id' => 1, 'name' => 'Hilman Azhar'],
        ['id' => 2, 'name' => 'Wildan Kevin'],
        ['id' => 3, 'name' => 'Dimas Pratama'],
        ['id' => 4, 'name' => 'Raka Aditya'],
    ])->mapWithKeys(fn ($row) => [$row['id'] => (new \App\Models\User)->forceFill($row)]);
    $sampleSuggestions = app(\App\Services\BalanceService::class)->suggestions([1 => 220000, 2 => -60000, 3 => -80000, 4 => -80000]);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body>
    <div class="grid min-h-screen lg:grid-cols-2">
        <main class="flex flex-col px-6 py-8 sm:px-10">
            <a href="{{ route('landing') }}" class="text-title font-bold tracking-tight focus-ring self-start rounded-sm">PatungApp</a>
            <div class="my-auto w-full max-w-sm self-center py-10">
                {{ $slot }}
            </div>
        </main>

        <aside class="hidden border-l border-line bg-surface lg:flex lg:flex-col lg:justify-center lg:px-12" aria-label="Contoh tampilan">
            <div class="mx-auto w-full max-w-md">
                <p class="text-meta text-ink-muted">Contoh dari kos 4 orang</p>
                <h2 class="mt-1 font-bold">Saran pelunasan</h2>
                <p class="mb-4 mt-0.5 text-meta text-ink-muted">Hilman menalangi wifi Rp300.000, Wildan beli galon Rp20.000. Cukup 3 transfer.</p>
                <x-suggestion-list :suggestions="$sampleSuggestions" :members="$sample" :pending-pairs="['3-1' => true]" />
            </div>
        </aside>
    </div>
    <x-toast />
</body>
</html>
