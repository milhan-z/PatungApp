<x-guest-layout title="Verifikasi email">
    <h1 class="text-title font-bold">Verifikasi email</h1>
    <p class="mt-1 text-ink-muted">Buka tautan verifikasi yang kami kirim ke emailmu. Belum masuk? Kirim ulang di bawah.</p>

    @if (session('status') === 'verification-link-sent')
        <p class="mt-6 rounded-control bg-positive-soft px-4 py-3 text-meta font-semibold text-positive" role="status">Tautan verifikasi baru sudah dikirim.</p>
    @endif

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-button data-loading="Mengirim...">Kirim ulang email verifikasi</x-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-button variant="ghost">Keluar</x-button>
        </form>
    </div>
</x-guest-layout>
