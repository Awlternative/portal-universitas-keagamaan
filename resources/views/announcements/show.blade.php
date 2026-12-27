@extends('layouts.app')

@section('title', $announcement['title'])
@section('meta_description', $announcement['excerpt'])

@section('content')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index')],
        ['label' => $announcement['title']],
    ]])

    {{-- ================= DETAIL PENGUMUMAN ================= --}}
    <article class="bg-surface py-8 md:py-12">
        <div class="page-container">
            <div class="mx-auto max-w-3xl">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span role="status" class="inline-flex items-center gap-1.5 rounded-full border border-primary bg-status-scheduled-bg px-2.5 py-1 font-label text-label-md text-status-scheduled-text">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current" aria-hidden="true"></span>
                        Aktif
                    </span>
                    <span class="font-body text-body-md text-on-surface-variant">{{ $announcement['valid_until_label'] }}</span>
                </div>

                <h1 class="mt-4 font-display text-[26px] font-semibold leading-[32px] tracking-[-0.25px] text-on-surface md:text-display-md md:leading-[42px]">
                    {{ $announcement['title'] }}</h1>

                <p class="mt-4 font-body text-body-lg text-on-surface-variant">
                    {{ $announcement['excerpt'] }}
                </p>

                {{-- Panel Informasi Periode --}}
                <dl class="mt-6 grid grid-cols-1 divide-y divide-outline-variant overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                    <div class="p-4">
                        <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Status</dt>
                        <dd class="mt-1.5 font-label text-label-lg text-primary">Aktif</dd>
                    </div>
                    <div class="p-4">
                        <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Tanggal Mulai</dt>
                        <dd class="mt-1.5 font-label text-label-lg text-on-surface">{{ $announcement['start_date_label'] }}</dd>
                    </div>
                    <div class="p-4">
                        <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Tanggal Berakhir</dt>
                        <dd class="mt-1.5 font-label text-label-lg text-on-surface">{{ $announcement['end_date_label'] }}</dd>
                    </div>
                </dl>

                <div class="mt-8 max-w-prose space-y-4 font-body text-body-lg leading-[28px] text-on-surface">
                    @foreach (preg_split('/\n\s*\n/', trim($announcement['content'])) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-8 flex items-start gap-3 rounded-md border border-outline-variant bg-surface-container-low p-4" role="note">
                    <x-icon name="information-circle" class="mt-0.5 h-5 w-5 shrink-0 text-primary" />
                    <p class="font-body text-body-md text-on-surface-variant">
                        Pengumuman ini berlaku pada periode
                        <strong class="font-label text-label-lg text-on-surface">{{ $announcement['date_range_label'] }}</strong>.
                        Pastikan Anda memeriksa kembali informasi terbaru melalui portal resmi kampus.
                    </p>
                </div>

                <div class="mt-8 flex flex-col gap-3 border-t border-outline-variant pt-6 sm:flex-row">
                    <a
                        href="{{ route('announcements.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Kembali ke Daftar Pengumuman</span>
                    </a>
                    <a
                        href="{{ route('news.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded border border-outline-variant bg-surface-container-lowest px-gutter-lg py-3 font-label text-label-lg text-primary transition-colors hover:border-primary hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <span>Lihat Berita Kampus</span>
                    </a>
                </div>
            </div>
        </div>
    </article>
@endsection
