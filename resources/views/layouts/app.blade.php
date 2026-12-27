@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Agenda Kajian', 'url' => route('events.index'), 'active' => request()->routeIs('events.*')],
        ['label' => 'Berita', 'url' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
        ['label' => 'Program Studi', 'url' => route('programs.index'), 'active' => request()->routeIs('programs.*')],
        ['label' => 'Fasilitas', 'url' => route('facilities.index'), 'active' => request()->routeIs('facilities.*')],
    ];

    $loginUrl = \Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login');
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — Universitas Muslim Nusantara</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Universitas Muslim Nusantara (UMN), Banjarmasin, Kalimantan Selatan — Unggul dalam Ilmu, Kokoh dalam Nilai Keagamaan.')">
    <meta name="theme-color" content="#0F4C3A">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-umn.svg') }}">

    {{-- Google Fonts: Crimson Pro, PT Sans, Spline Sans Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600;700&family=PT+Sans:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="flex min-h-screen flex-col overflow-x-clip bg-surface font-body text-body-md text-on-surface antialiased"
    x-data="{ mobileOpen: false }"
    @keydown.escape.window="mobileOpen = false"
    :style="mobileOpen ? 'overflow: hidden' : ''"
>
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded focus:bg-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-on-primary"
    >
        Lewati ke konten utama
    </a>

    {{-- ================= NAVBAR ================= --}}
    <header class="sticky top-0 z-40 border-b border-outline-variant bg-surface-container-lowest/95 backdrop-blur">
        <div class="page-container flex h-16 items-center justify-between gap-4 md:h-20">
            {{-- Logo & Nama Universitas --}}
            <a
                href="{{ route('home') }}"
                class="flex min-w-0 items-center gap-2.5 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                aria-label="Universitas Muslim Nusantara — Beranda"
            >
                <img
                    src="{{ asset('images/logo-umn.svg') }}"
                    alt="Logo Universitas Muslim Nusantara"
                    width="44"
                    height="44"
                    class="h-10 w-10 shrink-0 rounded object-cover md:h-11 md:w-11"
                >
                <span class="min-w-0">
                    <span class="block font-display text-[17px] font-bold leading-[1.05] text-primary md:text-title-lg">
                        Universitas Muslim <span class="block sm:inline">Nusantara</span>
                    </span>
                    <span class="mt-0.5 hidden font-label text-[10px] font-bold uppercase tracking-[0.14em] text-secondary sm:block">
                        Banjarmasin, Kalimantan Selatan
                    </span>
                </span>
            </a>

            {{-- Navigasi Desktop --}}
            <nav class="hidden items-center gap-0.5 xl:flex" aria-label="Navigasi utama">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['url'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="relative rounded px-3 py-2 font-label text-label-lg transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary {{ $item['active'] ? 'bg-surface-container-low text-primary' : 'text-on-surface hover:bg-surface-container-low hover:text-primary' }}"
                    >
                        {{ $item['label'] }}
                        @if ($item['active'])
                            <span class="absolute inset-x-2 bottom-0 h-0.5 rounded-full bg-accent" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            {{-- Aksi Kanan --}}
            <div class="flex shrink-0 items-center gap-2">
                @auth
                <a
                    href="{{ url('/admin') }}"
                    class="hidden items-center justify-center gap-2 rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary xl:inline-flex"
                >
                    <x-icon name="user" class="h-4 w-4" />
                    <span>Panel Admin</span>
                </a>
                @else
                <a
                    href="{{ $loginUrl }}"
                    class="hidden items-center justify-center gap-2 rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary xl:inline-flex"
                >
                    <x-icon name="login" class="h-4 w-4" />
                    <span>Login Admin</span>
                </a>
                @endauth

                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface transition-colors hover:border-primary hover:bg-surface-container-low hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary xl:hidden"
                    aria-label="Buka menu navigasi"
                    aria-controls="mobile-navigation"
                    :aria-expanded="mobileOpen.toString()"
                    @click="mobileOpen = true; $nextTick(() => $refs.mobileClose?.focus())"
                >
                    <x-icon name="bars-3" class="h-5 w-5" />
                </button>
            </div>
        </div>
    </header>

    {{-- ================= DRAWER NAVIGASI MOBILE ================= --}}
    <div
        x-cloak
        x-show="mobileOpen"
        x-transition:enter="transition-opacity ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 bg-on-surface/50 xl:hidden"
        aria-hidden="true"
        @click="mobileOpen = false"
    ></div>

    <aside
        id="mobile-navigation"
        x-cloak
        x-show="mobileOpen"
        x-transition:enter="transition-transform ease-[cubic-bezier(0.2,0,0,1)] duration-[220ms]"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-[60] flex w-72 max-w-[86vw] flex-col overflow-y-auto border-l border-outline-variant bg-surface-container-lowest shadow-xl xl:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu navigasi"
    >
        <div class="flex items-center justify-between gap-3 border-b border-outline-variant px-5 py-4">
            <div class="flex min-w-0 items-center gap-2.5">
                <img
                    src="{{ asset('images/logo-umn.svg') }}"
                    alt="Logo Universitas Muslim Nusantara"
                    width="36"
                    height="36"
                    class="h-9 w-9 shrink-0 rounded object-cover"
                >
                <span class="font-display text-title-md font-bold leading-tight text-primary">
                    Universitas Muslim<br>Nusantara
                </span>
            </div>
            <button
                type="button"
                x-ref="mobileClose"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded border border-outline-variant text-on-surface transition-colors hover:border-primary hover:bg-surface-container-low hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                aria-label="Tutup menu navigasi"
                @click="mobileOpen = false"
            >
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        <nav class="flex-1 px-4 py-5" aria-label="Navigasi mobile">
            <ul class="space-y-1">
                @foreach ($navItems as $item)
                    <li>
                        <a
                            href="{{ $item['url'] }}"
                            @if ($item['active']) aria-current="page" @endif
                            class="flex items-center justify-between rounded px-3 py-2.5 font-label text-label-lg transition-colors {{ $item['active'] ? 'bg-surface-container-low text-primary shadow-[inset_3px_0_0_0_var(--color-accent)]' : 'text-on-surface hover:bg-surface-container-low hover:text-primary' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            <x-icon name="chevron-right" class="h-4 w-4 opacity-60" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="border-t border-outline-variant px-5 py-5">
            <a
                href="{{ $loginUrl }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                <x-icon name="login" class="h-4 w-4" />
                <span>Login Admin</span>
            </a>
            <p class="mt-4 text-center font-body text-body-md text-on-surface-variant">
                Unggul dalam Ilmu,<br>Kokoh dalam Nilai Keagamaan
            </p>
        </div>
    </aside>

    {{-- ================= KONTEN UTAMA ================= --}}
    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="relative mt-auto overflow-hidden bg-primary text-on-primary">
        <div class="pattern-gold pointer-events-none absolute inset-0 opacity-50" aria-hidden="true"></div>

        <div class="page-container relative py-12 md:py-16">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
                {{-- Profil Singkat --}}
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-md bg-surface-container-lowest p-1">
                            <img
                                src="{{ asset('images/logo-umn.svg') }}"
                                alt="Logo Universitas Muslim Nusantara"
                                width="48"
                                height="48"
                                class="h-full w-full object-cover"
                            >
                        </span>
                        <div>
                            <p class="font-display text-headline-sm font-semibold text-on-primary">Universitas Muslim Nusantara</p>
                            <p class="font-label text-label-sm uppercase tracking-[0.14em] text-accent">Banjarmasin, Kalimantan Selatan</p>
                        </div>
                    </div>
                    <p class="mt-5 max-w-md font-body text-body-md leading-relaxed text-surface-container-low">
                        Universitas Muslim Nusantara adalah perguruan tinggi berbasis keagamaan yang berkomitmen
                        memadukan keunggulan akademik, pengabdian masyarakat, dan nilai-nilai keislaman untuk
                        melahirkan generasi cendekiawan yang berakhlak mulia.
                    </p>
                    <p class="mt-4 font-display text-title-md italic text-accent">
                        “Unggul dalam Ilmu, Kokoh dalam Nilai Keagamaan”
                    </p>
                </div>

                {{-- Tautan Cepat --}}
                <nav class="lg:col-span-3" aria-label="Tautan cepat">
                    <h2 class="font-display text-headline-sm font-semibold text-on-primary">Tautan Cepat</h2>
                    <span class="mt-2 block h-0.5 w-10 rounded-full bg-accent" aria-hidden="true"></span>
                    <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 lg:grid-cols-1">
                        @foreach ($navItems as $item)
                            <li>
                                <a
                                    href="{{ $item['url'] }}"
                                    class="rounded-sm font-body text-body-md text-surface-container-low transition-colors hover:text-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                >
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                {{-- Kontak & Lokasi --}}
                <div class="lg:col-span-4">
                    <h2 class="font-display text-headline-sm font-semibold text-on-primary">Kontak & Lokasi</h2>
                    <span class="mt-2 block h-0.5 w-10 rounded-full bg-accent" aria-hidden="true"></span>
                    <ul class="mt-4 space-y-3 font-body text-body-md text-surface-container-low">
                        <li class="flex items-start gap-3">
                            <x-icon name="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-accent" />
                            <span>Kampus Universitas Muslim Nusantara,<br>Banjarmasin, Kalimantan Selatan</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-icon name="envelope" class="mt-0.5 h-5 w-5 shrink-0 text-accent" />
                            <a
                                href="mailto:info@umn-banjarmasin.example"
                                class="break-all rounded-sm transition-colors hover:text-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                            >
                                info@umn-banjarmasin.example
                            </a>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-icon name="phone" class="mt-0.5 h-5 w-5 shrink-0 text-accent" />
                            <a
                                href="tel:05110000000"
                                class="rounded-sm transition-colors hover:text-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                            >
                                (0511) 000-0000
                            </a>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-icon name="sparkles" class="mt-0.5 h-5 w-5 shrink-0 text-accent" />
                            <a
                                href="https://instagram.com/umn.banjarmasin"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="rounded-sm transition-colors hover:text-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                            >
                                @umn.banjarmasin
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="relative border-t border-on-primary/15">
            <div class="page-container flex flex-col gap-2 py-5 text-center font-body text-body-md text-surface-container-low sm:flex-row sm:items-center sm:justify-between sm:text-left">
                <p>&copy; {{ date('Y') }} Universitas Muslim Nusantara. Seluruh hak cipta dilindungi.</p>
                <p class="font-label text-label-sm uppercase tracking-[0.12em] text-accent">Portal Resmi UMN</p>
            </div>
        </div>
    </footer>
</body>
</html>
