@php
    $user = auth()->user();
    $houseNav = $currentHouse ? [
        ['Beranda', 'home', route('houses.show', $currentHouse), request()->routeIs('houses.show')],
        ['Pengeluaran', 'receipt', route('houses.expenses.index', $currentHouse), request()->routeIs('houses.expenses.*')],
        ['Saldo', 'wallet', route('houses.balances', $currentHouse), request()->routeIs('houses.balances')],
        ['Pembayaran', 'transfer', route('houses.settlements.index', $currentHouse), request()->routeIs('houses.settlements.*')],
        ['Laporan', 'document', route('houses.reports', $currentHouse), request()->routeIs('houses.reports')],
        ['Pengaturan kos', 'settings', route('houses.edit', $currentHouse), request()->routeIs('houses.edit')],
    ] : [];
    $adminNav = $user->isAdmin() ? [
        ['Ringkasan', 'chart', route('admin.dashboard'), request()->routeIs('admin.dashboard')],
        ['Kategori', 'tag', route('admin.categories.index'), request()->routeIs('admin.categories.*')],
        ['Pengguna', 'users', route('admin.users.index'), request()->routeIs('admin.users.*')],
        ['Semua kos', 'building', route('admin.houses.index'), request()->routeIs('admin.houses.*')],
    ] : [];
@endphp
@php
    $badge = fn ($label) => $label === 'Pembayaran' && $pendingForMe > 0
        ? '<span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-pending-bg px-1.5 text-meta font-bold text-pending-ink" aria-label="'.$pendingForMe.' menunggu konfirmasimu">'.$pendingForMe.'</span>'
        : '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body>
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-control focus:bg-surface focus:px-4 focus:py-2">Lewati ke konten</a>

    {{-- Sidebar desktop --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col border-r border-line/70 bg-surface lg:flex">
        <div class="px-5 pt-6 pb-4">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-title font-bold tracking-tight focus-ring rounded-sm"><x-logo class="h-6 w-6 shrink-0 text-primary" />PatungApp</a>
        </div>

        @if ($navHouses->isNotEmpty())
            <div class="px-3 pb-3" x-data="{ open: false }" @click.outside="open = false">
                @if ($navHouses->count() > 1)
                    <button type="button" @click="open = !open" :aria-expanded="open"
                        class="flex w-full items-center justify-between gap-2 rounded-control bg-bg px-3 py-2.5 text-left hover:bg-primary-soft focus-ring">
                        <span class="truncate font-semibold">{{ $currentHouse->name }}</span>
                        <x-icon name="chevron-down" class="h-4 w-4 text-ink-muted" />
                    </button>
                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="card absolute left-3 right-3 z-40 mt-1 py-1">
                        @foreach ($navHouses as $navHouse)
                            <a href="{{ route('houses.show', $navHouse) }}" class="block truncate px-3 py-2 hover:bg-bg {{ $navHouse->is($currentHouse) ? 'font-semibold' : '' }}">{{ $navHouse->name }}</a>
                        @endforeach
                        <a href="{{ route('houses.index') }}" class="block border-t border-line px-3 py-2 text-meta text-ink-muted hover:bg-bg">Buat atau gabung kos lain</a>
                    </div>
                @else
                    <a href="{{ route('houses.index') }}" class="block truncate rounded-control bg-bg px-3 py-2.5 font-semibold hover:bg-primary-soft focus-ring" title="Lihat semua kos">{{ $currentHouse->name }}</a>
                @endif
            </div>
        @endif

        @if ($currentHouse)
            <div class="px-3 pb-4">
                <x-button :href="route('houses.expenses.create', $currentHouse)" class="w-full"><x-icon name="plus" class="h-4 w-4" />Catat pengeluaran</x-button>
            </div>
        @endif

        <nav class="flex-1 overflow-y-auto px-3" aria-label="Navigasi utama">
            <ul class="space-y-0.5">
                @forelse ($houseNav as [$label, $icon, $url, $active])
                    <li>
                        <a href="{{ $url }}" @class(['flex items-center gap-3 rounded-control px-3 py-2.5 transition-colors duration-150 ease-out focus-ring', 'bg-primary-soft font-bold text-primary' => $active, 'text-ink-muted hover:bg-bg hover:text-ink' => ! $active]) @if ($active) aria-current="page" @endif>
                            <x-icon :name="$icon" />{{ $label }}{!! $badge($label) !!}
                        </a>
                    </li>
                @empty
                    <li>
                        <a href="{{ route('houses.index') }}" @class(['flex items-center gap-3 rounded-control px-3 py-2 transition-colors duration-150 ease-out focus-ring', 'bg-primary-soft font-semibold text-primary' => request()->routeIs('houses.index'), 'text-ink-muted hover:bg-bg hover:text-ink' => ! request()->routeIs('houses.index')]) @if (request()->routeIs('houses.index')) aria-current="page" @endif>
                            <x-icon name="home" />Kos saya
                        </a>
                    </li>
                @endforelse
            </ul>

            @if ($adminNav)
                <p class="mt-6 px-3 pb-1 text-meta font-semibold text-ink-muted">Admin</p>
                <ul class="space-y-0.5">
                    @foreach ($adminNav as [$label, $icon, $url, $active])
                        <li>
                            <a href="{{ $url }}" @class(['flex items-center gap-3 rounded-control px-3 py-2.5 transition-colors duration-150 ease-out focus-ring', 'bg-primary-soft font-bold text-primary' => $active, 'text-ink-muted hover:bg-bg hover:text-ink' => ! $active]) @if ($active) aria-current="page" @endif>
                                <x-icon :name="$icon" />{{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </nav>

        <div class="border-t border-line p-3">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-control px-2 py-2 hover:bg-bg focus-ring">
                <x-avatar :user="$user" />
                <span class="min-w-0">
                    <span class="block truncate font-semibold">{{ $user->name }}</span>
                    <span class="block truncate text-meta text-ink-muted">{{ $user->email }}</span>
                </span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" data-loading="Keluar..." class="flex w-full items-center gap-3 rounded-control px-3 py-2 text-ink-muted hover:bg-bg hover:text-ink focus-ring">
                    <x-icon name="logout" />Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Bar atas HP --}}
    <header class="sticky top-0 z-30 flex h-14 items-center justify-between gap-3 border-b border-line bg-surface px-4 lg:hidden">
        <a href="{{ $currentHouse ? route('houses.index') : route('dashboard') }}" class="flex min-w-0 items-center gap-2 font-bold focus-ring rounded-sm">
            @if ($currentHouse)
                <x-logo class="h-5 w-5 shrink-0 text-primary" /><span class="truncate">{{ $currentHouse->name }}</span>
            @else
                <x-logo class="h-5 w-5 shrink-0 text-primary" />PatungApp
            @endif
        </a>
        <a href="{{ route('profile.edit') }}" class="focus-ring rounded-full" aria-label="Profil">
            <x-avatar :user="$user" size="sm" />
        </a>
    </header>

    <main id="konten" class="pb-28 lg:pb-12 lg:pl-64" x-data>
        <div class="mx-auto max-w-content px-4 py-6 sm:px-6 lg:px-10 lg:py-10">
            {{ $slot }}
        </div>
    </main>

    {{-- Navigasi bawah HP --}}
    <div x-data="{ more: false }">
        <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-surface pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Navigasi utama">
            <ul class="grid h-16 grid-cols-5">
                @if ($currentHouse)
                    @foreach ([$houseNav[0], $houseNav[1]] as [$label, $icon, $url, $active])
                        <li><a href="{{ $url }}" @class(['flex h-full flex-col items-center justify-center gap-0.5 text-xs focus-ring', 'font-semibold text-primary' => $active, 'text-ink-muted' => ! $active])><x-icon :name="$icon" />{{ $label }}</a></li>
                    @endforeach
                    <li class="flex items-center justify-center">
                        <a href="{{ route('houses.expenses.create', $currentHouse) }}" class="flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white transition duration-150 ease-out hover:bg-primary-hover active:scale-95 focus-ring" aria-label="Tambah pengeluaran">
                            <x-icon name="plus" class="h-6 w-6" />
                        </a>
                    </li>
                    @php [$label, $icon, $url, $active] = $houseNav[2]; @endphp
                    <li><a href="{{ $url }}" @class(['flex h-full flex-col items-center justify-center gap-0.5 text-xs focus-ring', 'font-semibold text-primary' => $active, 'text-ink-muted' => ! $active])><x-icon :name="$icon" />{{ $label }}</a></li>
                @elseif ($adminNav)
                    @foreach ($adminNav as [$label, $icon, $url, $active])
                        <li><a href="{{ $url }}" @class(['flex h-full flex-col items-center justify-center gap-0.5 text-xs focus-ring', 'font-semibold text-primary' => $active, 'text-ink-muted' => ! $active])><x-icon :name="$icon" />{{ $label }}</a></li>
                    @endforeach
                @else
                    <li class="col-span-4"><a href="{{ route('houses.index') }}" class="flex h-full flex-col items-center justify-center gap-0.5 text-xs font-semibold text-primary focus-ring"><x-icon name="home" />Kos saya</a></li>
                @endif
                <li>
                    <button type="button" @click="more = true" class="relative flex h-full w-full flex-col items-center justify-center gap-0.5 text-xs text-ink-muted focus-ring" :aria-expanded="more">
                        <x-icon name="more" />Lainnya
                        @if ($pendingForMe > 0)
                            <span class="absolute right-[calc(50%-18px)] top-2.5 h-2.5 w-2.5 rounded-full bg-negative ring-2 ring-surface"></span>
                            <span class="sr-only">, {{ $pendingForMe }} pembayaran menunggu konfirmasimu</span>
                        @endif
                    </button>
                </li>
            </ul>
        </nav>

        <div x-show="more" x-cloak class="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu lainnya" @keydown.escape.window="more = false">
            <div class="absolute inset-0 bg-ink/40" @click="more = false" x-show="more" x-transition.opacity.duration.150ms></div>
            <div class="absolute inset-x-0 bottom-0 rounded-t-card border-t border-line bg-surface pb-[calc(env(safe-area-inset-bottom)+1rem)] pt-2"
                x-show="more" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="translate-y-full" x-transition:leave="transition ease-in duration-150" x-transition:leave-end="translate-y-full" x-trap.noscroll="more">
                <div class="mx-auto mb-2 h-1 w-10 rounded-full bg-line"></div>
                <ul class="px-2">
                    @foreach (array_slice($houseNav, 3) as [$label, $icon, $url, $active])
                        <li><a href="{{ $url }}" class="flex items-center gap-3 rounded-control px-3 py-3 hover:bg-bg {{ $active ? 'font-semibold text-primary' : '' }}"><x-icon :name="$icon" />{{ $label }}{!! $badge($label) !!}</a></li>
                    @endforeach
                    @if ($currentHouse)
                        <li><a href="{{ route('houses.index') }}" class="flex items-center gap-3 rounded-control px-3 py-3 hover:bg-bg"><x-icon name="building" />Ganti atau gabung kos</a></li>
                        @foreach ($adminNav as [$label, $icon, $url, $active])
                            <li><a href="{{ $url }}" class="flex items-center gap-3 rounded-control px-3 py-3 hover:bg-bg"><x-icon :name="$icon" />Admin: {{ $label }}</a></li>
                        @endforeach
                    @elseif ($adminNav)
                        <li><a href="{{ route('houses.index') }}" class="flex items-center gap-3 rounded-control px-3 py-3 hover:bg-bg"><x-icon name="home" />Kos saya</a></li>
                    @endif
                    <li><a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-control px-3 py-3 hover:bg-bg"><x-icon name="user" />Profil</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" data-loading="Keluar..." class="flex w-full items-center gap-3 rounded-control px-3 py-3 text-left hover:bg-bg"><x-icon name="logout" />Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <x-toast />
    @stack('scripts')
</body>
</html>
