<x-app-layout title="Pengguna">
    <x-page-header title="Pengguna" />

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center" x-data
        x-on:change="if ($event.target.name !== 'q') $el.requestSubmit()">
        <div class="relative flex-1">
            <label for="q" class="sr-only">Cari nama atau email</label>
            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-muted" />
            <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama atau email" class="field pl-9">
        </div>
        <label for="role" class="sr-only">Peran</label>
        <select id="role" name="role" class="field sm:w-40">
            <option value="">Semua peran</option>
            <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
            <option value="user" @selected(($filters['role'] ?? '') === 'user')>Pengguna</option>
        </select>
        <label for="status" class="sr-only">Status</label>
        <select id="status" name="status" class="field sm:w-40">
            <option value="">Semua status</option>
            <option value="aktif" @selected(($filters['status'] ?? '') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(($filters['status'] ?? '') === 'nonaktif')>Nonaktif</option>
        </select>
        @if ($hasFilters)
            <a href="{{ route('admin.users.index') }}" class="link text-meta">Hapus filter</a>
        @endif
    </form>

    @if ($users->isEmpty())
        <x-empty-state title="Tidak ada pengguna yang cocok." text="Coba kata kunci lain atau hapus filter."
            :action-url="route('admin.users.index')" action-label="Hapus filter" />
    @else
        <ul class="card divide-y divide-line">
            @foreach ($users as $user)
                <li class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-3">
                        <x-avatar :user="$user" />
                        <div class="min-w-0">
                            <p class="flex flex-wrap items-center gap-2">
                                <span class="font-semibold break-words">{{ $user->name }}</span>
                                @if ($user->isAdmin())
                                    <span class="rounded-full bg-primary-soft px-2 py-0.5 text-meta font-semibold text-primary">Admin</span>
                                @endif
                                @unless ($user->is_active)
                                    <span class="rounded-full bg-negative-soft px-2 py-0.5 text-meta font-semibold text-negative-ink">Nonaktif</span>
                                @endunless
                            </p>
                            <p class="truncate text-meta text-ink-muted">{{ $user->email }} · {{ $user->houses_count }} kos</p>
                        </div>
                    </div>
                    @if ($user->is(auth()->user()))
                        <span class="text-meta text-ink-muted">Akunmu</span>
                    @else
                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                            @csrf
                            @method('PATCH')
                            <x-button :variant="$user->is_active ? 'secondary' : 'primary'" size="sm" data-loading="Menyimpan...">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</x-button>
                        </form>
                    @endif
                </li>
            @endforeach
        </ul>
        <div class="mt-6">{{ $users->links() }}</div>
    @endif
</x-app-layout>
