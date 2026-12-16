<x-guest-layout title="Lupa kata sandi">
    <h1 class="text-title font-bold">Lupa kata sandi</h1>
    <p class="mt-1 text-ink-muted">Masukkan email akunmu. Kami kirim tautan untuk membuat kata sandi baru.</p>

    <x-auth-status class="mt-6" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf
        <x-input label="Email" name="email" type="email" required autofocus />
        <x-button size="lg" class="w-full" data-loading="Mengirim...">Kirim tautan ganti kata sandi</x-button>
    </form>

    <p class="mt-6 text-meta"><a href="{{ route('login') }}" class="link">Kembali ke halaman masuk</a></p>
</x-guest-layout>
