<x-guest-layout title="Buat kata sandi baru">
    <h1 class="text-title font-bold">Buat kata sandi baru</h1>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-input label="Email" name="email" type="email" :value="$request->email" required autocomplete="username" />
        <x-input label="Kata sandi baru" name="password" type="password" required autofocus autocomplete="new-password" hint="Minimal 8 karakter." />
        <x-input label="Ulangi kata sandi baru" name="password_confirmation" type="password" required autocomplete="new-password" />
        <x-button size="lg" class="w-full">Simpan kata sandi baru</x-button>
    </form>
</x-guest-layout>
