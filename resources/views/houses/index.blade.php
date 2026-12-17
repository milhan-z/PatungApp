<x-app-layout title="Mulai">
    <x-page-header title="Mulai pakai PatungApp" subtitle="Kamu belum tergabung di kos mana pun. Buat kos baru, atau masukkan kode undangan dari bendahara kosmu." />

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="card p-6" aria-labelledby="buat-kos">
            <h2 id="buat-kos" class="text-title font-bold">Buat kos baru</h2>
            <p class="mt-1 text-meta text-ink-muted">Kamu otomatis jadi bendahara dan dapat kode undangan untuk teman kos.</p>
            <form method="POST" action="{{ route('houses.store') }}" class="mt-5 space-y-4">
                @csrf
                <x-input label="Nama kos" name="name" maxlength="100" required placeholder="Kontrakan Keputih Gg. 2" />
                <x-input label="Alamat (opsional)" name="address" maxlength="255" />
                <x-input label="Info rekening bendahara (opsional)" name="payment_info" maxlength="255" placeholder="BCA 1234567890 a.n. Nama" hint="Muncul di form pembayaran supaya teman tahu harus transfer ke mana." />
                <x-button class="w-full sm:w-auto">Buat kos</x-button>
            </form>
        </section>

        <section class="card p-6" aria-labelledby="gabung-kos">
            <h2 id="gabung-kos" class="text-title font-bold">Gabung pakai kode</h2>
            <p class="mt-1 text-meta text-ink-muted">Minta kode 6 karakter ke bendahara kosmu.</p>
            <form method="POST" action="{{ route('houses.join') }}" class="mt-5" x-data="codeInput(@js(old('invite_code', '')))">
                @csrf
                <input type="hidden" name="invite_code" :value="code">
                <label class="block text-meta font-semibold" id="kode-label">Kode undangan</label>
                <div x-ref="row" class="mt-1.5 flex gap-2" role="group" aria-labelledby="kode-label">
                    @for ($i = 0; $i < 6; $i++)
                        <input type="text" inputmode="text" autocomplete="off" autocapitalize="characters" maxlength="6"
                            aria-label="Karakter {{ $i + 1 }}" :value="boxes[{{ $i }}]"
                            @input="onInput({{ $i }}, $event)" @keydown.backspace="onBackspace({{ $i }}, $event)" @paste.prevent="onPaste({{ $i }}, $event)"
                            class="field h-12 w-full max-w-12 px-0 text-center font-mono text-title font-bold uppercase @error('invite_code') field-error @enderror">
                    @endfor
                </div>
                @error('invite_code')
                    <p class="mt-1.5 text-meta text-negative">{{ $message }}</p>
                @enderror
                <x-button class="mt-5 w-full sm:w-auto" x-bind:disabled="code.length !== 6" aria-describedby="join_hint" data-loading="Mencari kos...">Gabung kos</x-button>
                <p id="join_hint" x-show="code.length !== 6" class="mt-2 text-meta text-ink-muted">Isi 6 karakter kode undangan.</p>
            </form>
        </section>
    </div>
</x-app-layout>
