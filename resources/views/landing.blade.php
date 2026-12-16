@php
    $steps = [
        ['Catat talangan', 'Hilman bayar wifi Rp300.000? Catat nominalnya, siapa yang bayar, dan siapa saja yang ikut patungan.'],
        ['Bagi otomatis', 'Bagian tiap orang dihitung sampai rupiah terakhir. Saldo semua anggota langsung terlihat, lengkap dengan saran siapa transfer ke siapa.'],
        ['Lunasi dan konfirmasi', 'Setelah transfer, catat pembayarannya. Saldo baru berkurang setelah penerima menekan Terima.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => null])
    <meta name="description" content="Catat siapa yang menalangi listrik, wifi, dan galon. PatungApp menghitung bagian tiap orang dan siapa transfer ke siapa.">
</head>
<body>
    <header class="mx-auto flex max-w-content items-center justify-between px-6 py-6">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-title font-extrabold tracking-tight focus-ring rounded-sm"><x-logo class="h-7 w-7 shrink-0 text-primary" />PatungApp</a>
        <div class="flex items-center gap-2">
            @auth
                <x-button :href="route('dashboard')" size="sm">Buka dasbor</x-button>
            @else
                <a href="{{ route('login') }}" class="link px-3 py-1">Masuk</a>
                <x-button :href="route('register')" size="sm">Daftar</x-button>
            @endauth
        </div>
    </header>

    <main>
        <section class="mx-auto max-w-content px-6 pb-12 pt-10 lg:pt-16">
            <div class="max-w-2xl">
                <h1 class="text-[36px] font-extrabold leading-[1.1] tracking-tight sm:text-[52px]">Patungan kos tanpa hitung manual dan tanpa sungkan menagih.</h1>
                <p class="mt-5 text-ink-muted sm:text-[18px] sm:leading-8">Catat siapa yang menalangi listrik, wifi, dan galon. PatungApp menghitung bagian tiap orang dan siapa transfer ke siapa.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <x-button :href="route('dashboard')" size="lg">Buka dasbor</x-button>
                    @else
                        <x-button :href="route('register')" size="lg">Daftar gratis</x-button>
                        <x-button :href="route('login')" variant="secondary" size="lg">Masuk</x-button>
                    @endauth
                </div>
                @guest
                    <p class="mt-4 text-meta text-ink-muted">Diajak teman kos? Daftar dulu, lalu masukkan kode undangan 6 karakter dari bendaharamu.</p>
                @endguest
            </div>
        </section>

        <section class="mx-auto max-w-content px-6 pb-16">
            <figure class="overflow-hidden rounded-card border border-line">
                <img src="{{ asset('images/dashboard.png') }}" width="1280" height="800" loading="lazy"
                    alt="Beranda kos di PatungApp: kartu saldo Rp395.000 yang akan diterima Hilman, ringkasan Desember, grafik per kategori, dan grafik enam bulan."
                    class="w-full">
            </figure>
            <p class="mt-3 text-meta text-ink-muted">Beranda Kontrakan Keputih Gg. 2, data contoh Desember 2026.</p>
        </section>

        <section class="border-t border-line bg-surface" aria-labelledby="cara-kerja">
            <div class="mx-auto max-w-content px-6 py-16">
                <h2 id="cara-kerja" class="text-page font-extrabold">Cara kerjanya</h2>
                <ol class="mt-8 grid gap-8 md:grid-cols-3">
                    @foreach ($steps as $i => [$heading, $text])
                        <li class="border-t-2 border-primary pt-4">
                            <p class="text-meta font-bold text-ink-muted">Langkah {{ $i + 1 }}</p>
                            <h3 class="mt-1 text-title font-bold">{{ $heading }}</h3>
                            <p class="mt-2 text-ink-muted">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>

                <dl class="mt-14 grid gap-8 border-t border-line pt-8 md:grid-cols-2">
                    <div>
                        <dt class="font-bold">Tagih lewat WhatsApp</dt>
                        <dd class="mt-1 text-ink-muted">Satu tombol menyusun rekap siapa kurang berapa, lengkap dengan nomor rekening bendahara.</dd>
                    </div>
                    <div>
                        <dt class="font-bold">Laporan PDF</dt>
                        <dd class="mt-1 text-ink-muted">Rekap bulanan dan kuitansi tiap pembayaran, siap dikirim ke grup.</dd>
                    </div>
                </dl>
            </div>
        </section>
    </main>

    <footer class="mx-auto flex max-w-content flex-wrap items-center gap-2 px-6 py-8 text-meta text-ink-muted">
        <x-logo class="h-4 w-4 text-primary" />PatungApp · Final project PBKK kelas C ITS · Muhammad Hilman Azhar dan A. Wildan Kevin Assyauqi
    </footer>
</body>
</html>
