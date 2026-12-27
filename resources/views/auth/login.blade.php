<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — Universitas Muslim Nusantara</title>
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
<body class="relative flex min-h-screen flex-col items-center justify-center overflow-x-clip bg-surface-container-low px-4 py-10 font-body text-body-md text-on-surface antialiased">
    <div class="pattern-arches pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>

    <div class="relative w-full max-w-md rounded-lg border border-outline-variant bg-surface-container-lowest p-6 shadow-sm sm:p-8">
        <div class="text-center">
            <a href="{{ route('home') }}" class="mx-auto inline-flex h-16 w-16 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest p-1.5">
                <img
                    src="{{ asset('images/logo-umn.svg') }}"
                    alt="Logo Universitas Muslim Nusantara"
                    width="64"
                    height="64"
                    class="h-full w-full object-cover"
                >
            </a>
            <p class="mt-4 font-label text-label-sm uppercase tracking-[0.14em] text-secondary">Universitas Muslim Nusantara</p>
            <h1 class="mt-1 font-display text-headline-lg font-semibold text-primary">Portal Administrasi UMN</h1>
            <p class="mt-2 font-body text-body-md text-on-surface-variant">
                Silakan masuk menggunakan akun admin atau editor untuk mengelola konten portal.
            </p>
        </div>

        @if (session('status'))
            <div role="status" class="mt-5 flex items-start gap-2.5 rounded-md border border-primary/20 bg-status-scheduled-bg px-4 py-3 text-status-scheduled-text">
                <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" />
                <p class="font-body text-body-md">{{ session('status') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mt-5 flex items-start gap-2.5 rounded-md border border-status-cancelled-text/25 bg-status-cancelled-bg px-4 py-3 text-status-cancelled-text">
                <x-icon name="exclamation-triangle" class="mt-0.5 h-5 w-5 shrink-0" />
                <ul class="space-y-1 font-body text-body-md">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="mb-1.5 block font-label text-label-md text-on-surface">Email</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline">
                        <x-icon name="envelope" class="h-4 w-4" />
                    </span>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="nama@umn-banjarmasin.example"
                        autocomplete="email"
                        required
                        class="w-full rounded border bg-surface py-2.5 pl-10 pr-3 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }}"
                    >
                </div>
            </div>

            <div>
                <label for="password" class="mb-1.5 block font-label text-label-md text-on-surface">Kata Sandi</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline">
                        <x-icon name="lock-closed" class="h-4 w-4" />
                    </span>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                        class="w-full rounded border bg-surface py-2.5 pl-10 pr-3 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }}"
                    >
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    @checked(old('remember'))
                    class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary"
                >
                <label for="remember" class="font-body text-body-md text-on-surface-variant">Ingat sesi saya</label>
            </div>

            <button
                type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                <x-icon name="login" class="h-5 w-5" />
                <span>Masuk</span>
            </button>
        </form>

        <div class="mt-6 border-t border-outline-variant pt-5 text-center">
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-1.5 font-label text-label-md text-primary transition-colors hover:text-secondary"
            >
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Kembali ke Portal Publik</span>
            </a>
        </div>
    </div>
</body>
</html>
