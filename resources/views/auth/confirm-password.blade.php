<x-guest-layout title="Konfirmasi kata sandi">
    <h1 class="text-title font-bold">Konfirmasi kata sandi</h1>
    <p class="mt-1 text-ink-muted">Bagian ini butuh konfirmasi. Masukkan kata sandimu untuk lanjut.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf
        <x-input label="Kata sandi" name="password" type="password" required autocomplete="current-password" />
        <x-button size="lg" class="w-full" data-loading="Memeriksa...">Konfirmasi kata sandi</x-button>
    </form>
</x-guest-layout>
