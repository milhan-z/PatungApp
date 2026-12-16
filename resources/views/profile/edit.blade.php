<x-app-layout title="Profil">
    <div class="mx-auto max-w-form space-y-6">
        <x-page-header title="Profil" class="mb-0" />

        <section class="card p-6" aria-labelledby="info-profil">
            <h2 id="info-profil" class="font-bold">Info akun</h2>
            <p class="mt-1 text-meta text-ink-muted">Nama dan nomor HP tampil ke teman satu kos.</p>
            <form method="POST" action="{{ route('profile.update') }}" class="mt-5">
                @csrf
                @method('PATCH')
                <div class="space-y-4">
                    <x-input label="Nama lengkap" name="name" :value="$user->name" required maxlength="255" autocomplete="name" />
                    <x-input label="Email" name="email" type="email" :value="$user->email" required autocomplete="username" />
                    <x-input label="Nomor HP (opsional)" name="phone" type="tel" :value="$user->phone" maxlength="20" placeholder="081234567890" hint="Ditampilkan di form pembayaran supaya teman bisa transfer lewat e-wallet." />
                    <x-button>Simpan profil</x-button>
                </div>
            </form>
        </section>

        <section class="card p-6" aria-labelledby="ganti-sandi">
            <h2 id="ganti-sandi" class="font-bold">Ganti kata sandi</h2>
            <form method="POST" action="{{ route('password.update') }}" class="mt-5">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <x-input label="Kata sandi saat ini" name="current_password" id="update_password_current_password" type="password" autocomplete="current-password" />
                    <x-input label="Kata sandi baru" name="password" id="update_password_password" type="password" autocomplete="new-password" hint="Minimal 8 karakter." />
                    <x-input label="Ulangi kata sandi baru" name="password_confirmation" id="update_password_password_confirmation" type="password" autocomplete="new-password" />
                    <x-button>Ganti kata sandi</x-button>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
