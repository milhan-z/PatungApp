<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => null])
    <meta name="description" content="Catat siapa yang menalangi listrik, wifi, dan galon. PatungApp menghitung bagian tiap orang dan siapa transfer ke siapa.">
</head>
<body>
    <header class="mx-auto flex max-w-content items-center justify-between px-6 py-6">
        <a href="{{ route('landing') }}" class="text-title font-bold tracking-tight focus-ring rounded-sm">PatungApp</a>
        @auth
            <a href="{{ route('dashboard') }}" class="link">Buka dasbor</a>
        @else
            <a href="{{ route('login') }}" class="link">Masuk</a>
        @endauth
    </header>

    <main>
        <section class="mx-auto max-w-content px-6 pb-16 pt-10 lg:pt-16">
            <div class="max-w-2xl">
                <h1 class="text-[28px] font-bold leading-tight sm:text-figure">Patungan kos tanpa hitung manual dan tanpa sungkan menagih.</h1>
                <p class="mt-4 text-ink-muted sm:text-[18px] sm:leading-7">Catat siapa yang menalangi listrik, wifi, dan galon. PatungApp menghitung bagian tiap orang dan siapa transfer ke siapa.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <x-button :href="route('dashboard')" size="lg">Buka dasbor</x-button>
                    @else
                        <x-button :href="route('register')" size="lg">Buat kos</x-button>
                        <x-button :href="route('login')" variant="secondary" size="lg">Masuk</x-button>
                    @endauth
                </div>
            </div>

            <figure class="mt-12 lg:mt-16">
                <img src="{{ asset('images/dashboard.png') }}" width="1280" height="800" loading="lazy"
                    alt="Tampilan dashboard kos di PatungApp: kartu saldo, grafik pengeluaran per kategori, dan pembayaran yang menunggu konfirmasi."
                    class="w-full rounded-card border border-line">
                <figcaption class="mt-3 text-meta text-ink-muted">Dashboard Kontrakan Keputih Gg. 2, data contoh Desember 2026.</figcaption>
            </figure>
        </section>

        <section class="border-t border-line bg-surface" aria-labelledby="cara-kerja">
            <div class="mx-auto max-w-content px-6 py-16">
                <h2 id="cara-kerja" class="text-title font-bold">Cara kerjanya</h2>
                <ol class="mt-8 grid gap-10 md:grid-cols-3 md:gap-8">
                    <li>
                        <p class="text-meta font-semibold text-ink-muted">Langkah 1</p>
                        <h3 class="mt-1 font-bold">Catat talangan</h3>
                        <p class="mt-2 text-ink-muted">Hilman bayar wifi Rp300.000? Catat nominal, siapa yang bayar, dan siapa saja yang ikut patungan.</p>
                    </li>
                    <li>
                        <p class="text-meta font-semibold text-ink-muted">Langkah 2</p>
                        <h3 class="mt-1 font-bold">Bagi otomatis</h3>
                        <p class="mt-2 text-ink-muted">Bagian tiap orang dihitung sampai rupiah terakhir. Saldo semua anggota langsung terlihat, beserta saran transfer paling sedikit.</p>
                    </li>
                    <li>
                        <p class="text-meta font-semibold text-ink-muted">Langkah 3</p>
                        <h3 class="mt-1 font-bold">Lunasi dan konfirmasi</h3>
                        <p class="mt-2 text-ink-muted">Setelah transfer, catat pembayarannya. Utang baru berkurang setelah penerima menekan Terima.</p>
                    </li>
                </ol>
            </div>
        </section>
    </main>

    <footer class="mx-auto max-w-content px-6 py-8 text-meta text-ink-muted">
        PatungApp · Final project PBKK kelas C ITS · Muhammad Hilman Azhar dan A. Wildan Kevin Assyauqi
    </footer>
</body>
</html>
