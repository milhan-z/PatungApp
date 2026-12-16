<x-guest-layout title="Daftar">
    <h1 class="text-page font-extrabold">Buat akun</h1>
    <p class="mt-1 text-ink-muted">Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk</a></p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf
        <x-input label="Nama lengkap" name="name" required autofocus autocomplete="name" maxlength="255" />
        <x-input label="Email" name="email" type="email" required autocomplete="username" />
        <x-input label="Kata sandi" name="password" type="password" required autocomplete="new-password" hint="Minimal 8 karakter." />
        <x-input label="Ulangi kata sandi" name="password_confirmation" type="password" required autocomplete="new-password" />

        <x-button size="lg" class="w-full" data-loading="Membuat akun...">Buat akun</x-button>
    </form>
</x-guest-layout>
