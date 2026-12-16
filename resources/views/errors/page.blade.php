<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => $heading])
</head>
<body>
    <main class="mx-auto flex min-h-screen max-w-form flex-col justify-center px-6 py-16">
        <p class="text-meta font-bold text-ink-muted">Kode {{ $code }}</p>
        <h1 class="mt-2 text-page font-extrabold">{{ $heading }}</h1>
        <p class="mt-2 text-ink-muted">{{ $text }}</p>
        <div class="mt-6 flex flex-wrap gap-2">
            <x-button :href="url()->previous() !== url()->current() ? url()->previous() : url('/dashboard')" variant="secondary">Kembali</x-button>
            <x-button :href="url('/dashboard')">Ke beranda</x-button>
        </div>
    </main>
</body>
</html>
