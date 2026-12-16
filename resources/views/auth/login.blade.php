<x-guest-layout title="Masuk">
    <h1 class="text-page font-extrabold">Masuk ke PatungApp</h1>
    <p class="mt-1 text-ink-muted">Belum punya akun? <a href="{{ route('register') }}" class="link">Daftar dulu</a></p>

    <x-auth-status class="mt-6" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf
        <x-input label="Email" name="email" type="email" required autofocus autocomplete="username" />
        <x-input label="Kata sandi" name="password" type="password" required autocomplete="current-password" />

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex min-h-6 items-center gap-2 py-1 text-meta">
                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-line text-primary focus:ring-primary">
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="link inline-block py-1 text-meta">Lupa kata sandi?</a>
        </div>

        <x-button size="lg" class="w-full" data-loading="Masuk...">Masuk</x-button>
    </form>
</x-guest-layout>
