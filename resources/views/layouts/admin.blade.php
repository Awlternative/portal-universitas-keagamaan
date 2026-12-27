@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;

    $menuItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'squares-2x2', 'adminOnly' => false],
        ['label' => 'Agenda Kajian', 'route' => 'admin.events.index', 'active' => request()->routeIs('admin.events.*'), 'icon' => 'calendar-days', 'adminOnly' => false],
        ['label' => 'Berita', 'route' => 'admin.news.index', 'active' => request()->routeIs('admin.news.*'), 'icon' => 'newspaper', 'adminOnly' => false],
        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'active' => request()->routeIs('admin.announcements.*'), 'icon' => 'megaphone', 'adminOnly' => false],
        ['label' => 'Program Studi', 'route' => 'admin.programs.index', 'active' => request()->routeIs('admin.programs.*'), 'icon' => 'academic-cap', 'adminOnly' => true],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'active' => request()->routeIs('admin.facilities.*'), 'icon' => 'building-library', 'adminOnly' => true],
        ['label' => 'Manajemen Pengguna', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*'), 'icon' => 'users', 'adminOnly' => true],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — Panel Admin UMN</title>
    <meta name="theme-color" content="#0F4C3A">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-umn.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600;700&family=PT+Sans:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen overflow-x-clip bg-surface font-body text-body-md text-on-surface antialiased"
    x-data="{
        sidebarOpen: false,
        deleteModal: { open: false, action: '', title: '' },
        openDelete(action, title) {
            this.deleteModal = { open: true, action, title };
        },
        closeDelete() {
            this.deleteModal = { open: false, action: '', title: '' };
        }
    }"
    @keydown.escape.window="sidebarOpen = false; closeDelete()"
>
    <div class="flex min-h-screen">
        {{-- Overlay Drawer Mobile --}}
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-40 bg-on-surface/50 lg:hidden"
            @click="sidebarOpen = false"
            aria-hidden="true"
        ></div>

        {{-- Sidebar Kiri --}}
        <aside
            id="admin-sidebar"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col bg-primary text-on-primary transition-transform duration-[220ms] ease-[cubic-bezier(0.2,0,0,1)] lg:static lg:translate-x-0"
            aria-label="Navigasi panel admin"
        >
            {{-- Brand --}}
            <div class="flex h-16 items-center justify-between gap-2 border-b border-on-primary/15 px-5 lg:h-20">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded bg-surface-container-lowest p-1">
                        <img
                            src="{{ asset('images/logo-umn.svg') }}"
                            alt="Logo Universitas Muslim Nusantara"
                            width="36"
                            height="36"
                            class="h-full w-full object-cover"
                        >
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate font-display text-title-md font-bold text-on-primary">Panel UMN</span>
                        <span class="block truncate font-label text-[10px] uppercase tracking-[0.14em] text-accent">Administrasi Portal</span>
                    </span>
                </a>
                <button
                    type="button"
                    class="inline-flex h-9 w-9 items-center justify-center rounded border border-on-primary/20 text-on-primary lg:hidden"
                    aria-label="Tutup menu admin"
                    @click="sidebarOpen = false"
                >
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            {{-- Navigasi Menu --}}
            <nav class="flex-1 overflow-y-auto px-3 py-5">
                <ul class="space-y-1">
                    @foreach ($menuItems as $item)
                        @if (! $item['adminOnly'] || $isAdmin)
                            <li>
                                <a
                                    href="{{ route($item['route']) }}"
                                    @if ($item['active']) aria-current="page" @endif
                                    class="flex items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg transition-colors {{ $item['active'] ? 'bg-on-primary/15 text-on-primary shadow-[inset_3px_0_0_0_var(--color-accent)]' : 'text-surface-container-low hover:bg-on-primary/10 hover:text-on-primary' }}"
                                >
                                    <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0 {{ $item['active'] ? 'text-accent' : 'text-surface-container-low/80' }}" />
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </nav>

            {{-- Logout --}}
            <div class="border-t border-on-primary/15 p-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg text-surface-container-low transition-colors hover:bg-on-primary/10 hover:text-on-primary"
                    >
                        <x-icon name="logout" class="h-5 w-5 shrink-0 text-accent" />
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Header Atas --}}
            <header class="sticky top-0 z-30 flex min-h-16 items-center justify-between gap-3 border-b border-outline-variant bg-surface-container-lowest px-4 py-3 sm:px-6 lg:min-h-20">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded border border-outline-variant text-on-surface hover:border-primary hover:bg-surface-container-low hover:text-primary lg:hidden"
                        aria-label="Buka menu admin"
                        aria-controls="admin-sidebar"
                        :aria-expanded="sidebarOpen.toString()"
                        @click="sidebarOpen = true"
                    >
                        <x-icon name="bars-3" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0">
                        <p class="truncate font-display text-headline-sm font-semibold text-on-surface">@yield('page_title', 'Dashboard Admin')</p>
                        @hasSection('page_subtitle')
                            <p class="hidden truncate font-body text-body-md text-on-surface-variant sm:block">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    @if ($user)
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-label text-label-md {{ $isAdmin ? 'bg-primary-container text-on-primary-container' : 'bg-secondary-container text-on-secondary-container' }}"
                            title="Peran pengguna aktif"
                        >
                            <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
                            {{ $user->roleLabel() }}
                        </span>
                        <span class="hidden max-w-[10rem] truncate font-body text-body-md text-on-surface-variant md:inline">
                            {{ $user->name }}
                        </span>
                    @endif

                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-label text-label-md text-primary transition-colors hover:border-primary hover:bg-surface-container-low"
                    >
                        <x-icon name="globe-alt" class="h-4 w-4 shrink-0" />
                        <span class="hidden sm:inline">Lihat Portal Publik</span>
                        <span class="sm:hidden">Portal</span>
                    </a>
                </div>
            </header>

            {{-- Konten --}}
            <main class="flex-1 p-4 sm:p-6">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div
                        role="status"
                        class="mb-5 flex items-start gap-3 rounded-md border border-primary/25 bg-status-scheduled-bg px-4 py-3 text-status-scheduled-text"
                    >
                        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" />
                        <p class="font-body text-body-md">{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        role="alert"
                        class="mb-5 flex items-start gap-3 rounded-md border border-status-cancelled-text/25 bg-status-cancelled-bg px-4 py-3 text-status-cancelled-text"
                    >
                        <x-icon name="exclamation-triangle" class="mt-0.5 h-5 w-5 shrink-0" />
                        <p class="font-body text-body-md">{{ session('error') }}</p>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-outline-variant bg-surface-container-lowest px-4 py-3 text-center font-body text-body-md text-on-surface-variant sm:px-6 sm:text-left">
                &copy; {{ date('Y') }} Universitas Muslim Nusantara — Panel Administrasi Portal.
            </footer>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus (Alpine.js) --}}
    <div
        x-cloak
        x-show="deleteModal.open"
        class="fixed inset-0 z-[70] flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-modal-title"
    >
        <div
            class="fixed inset-0 bg-on-surface/50"
            @click="closeDelete()"
            aria-hidden="true"
        ></div>
        <div class="relative w-full max-w-md rounded-lg border border-outline-variant bg-surface-container-lowest p-6 shadow-xl">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-status-cancelled-bg text-status-cancelled-text">
                    <x-icon name="exclamation-triangle" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 id="delete-modal-title" class="font-display text-headline-sm font-semibold text-on-surface">
                        Konfirmasi Hapus Data
                    </h2>
                    <p class="mt-2 font-body text-body-md text-on-surface-variant">
                        Apakah Anda yakin ingin menghapus
                        <strong class="font-label text-on-surface" x-text="deleteModal.title"></strong>?
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    @click="closeDelete()"
                    class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-4 py-2 font-label text-label-lg text-on-surface hover:bg-surface-container-low"
                >
                    Batal
                </button>
                <form method="POST" :action="deleteModal.action">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded bg-error px-4 py-2 font-label text-label-lg text-on-error hover:bg-error/90 sm:w-auto"
                    >
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
