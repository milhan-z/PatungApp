@php $editing = $category->exists; @endphp

<x-app-layout :title="$editing ? 'Ubah kategori' : 'Tambah kategori'">
    <div class="mx-auto max-w-form">
        <x-page-header :title="$editing ? 'Ubah kategori '.$category->name : 'Tambah kategori'" />

        <form method="POST" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
            class="card p-6" x-data="{ color: @js(old('color', $category->color)), name: @js(old('name', $category->name ?? '')) }">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="space-y-5">
            <x-input label="Nama kategori" name="name" x-model="name" maxlength="50" required placeholder="Misalnya: Air & Galon" />

            <div class="space-y-1.5">
                <label for="color_text" class="block text-meta font-semibold">Warna</label>
                <div class="flex items-center gap-3">
                    <input type="color" x-model="color" aria-label="Pilih warna" class="h-10 w-14 cursor-pointer rounded-control border border-line bg-surface p-1">
                    <input id="color_text" name="color" type="text" x-model="color" maxlength="7" class="field w-32 font-mono uppercase @error('color') field-error @enderror">
                </div>
                @error('color')<p class="text-meta text-negative">{{ $message }}</p>@enderror
                <p class="text-meta text-ink-muted">Contoh tampilan:
                    <span class="ml-1 inline-flex items-center gap-1.5 text-ink"><span class="h-2 w-2 rounded-full" :style="`background-color: ${color}`"></span><span x-text="name || 'Nama kategori'"></span></span>
                </p>
            </div>

            <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('admin.categories.index') }}" class="link text-center">Batal</a>
                <x-button>Simpan kategori</x-button>
            </div>
            </div>
        </form>
    </div>
</x-app-layout>
