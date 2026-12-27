<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak — Universitas Muslim Nusantara</title>
    <meta name="theme-color" content="#0F4C3A">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-umn.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=PT+Sans:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap"
        rel="stylesheet"
    >
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface px-4 py-12 font-body text-body-md text-on-surface antialiased">
    <div class="w-full max-w-lg rounded-lg border border-outline-variant bg-surface-container-lowest p-8 text-center">
        <span class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-full bg-status-cancelled-bg text-status-cancelled-text">
            <x-icon name="shield-check" class="h-8 w-8" />
        </span>

        <p class="mt-4 font-mono text-mono-sm font-medium uppercase tracking-[0.16em] text-error">HTTP 403 Forbidden</p>
        <h1 class="mt-2 font-display text-display-md font-semibold text-on-surface">Akses Ditolak</h1>
        <p class="mt-3 font-body text-body-lg text-on-surface-variant">
            {{ $exception?->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini. Fitur ini hanya dapat diakses oleh Administrator.' }}
        </p>

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            @auth
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90"
                >
                    <x-icon name="squares-2x2" class="h-4 w-4" />
                    <span>Kembali ke Dashboard</span>
                </a>
            @endauth
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2 rounded border border-outline-variant bg-surface-container-lowest px-gutter-lg py-2.5 font-label text-label-lg text-primary hover:border-primary hover:bg-surface-container-low"
            >
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Portal Publik</span>
            </a>
        </div>
    </div>
</body>
</html>
