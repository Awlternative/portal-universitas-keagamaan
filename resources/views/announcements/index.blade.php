@extends('layouts.app')

@section('title', 'Pengumuman')
@section('meta_description', 'Pengumuman resmi aktif dari Universitas Muslim Nusantara (UMN), Banjarmasin — jadwal akademik, pendaftaran, beasiswa, dan informasi kampus terbaru.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'Informasi Resmi',
        'currentLabel' => 'Pengumuman',
        'title' => 'Pengumuman Kampus',
        'description' => 'Informasi resmi yang sedang aktif dan berlaku bagi mahasiswa, calon mahasiswa, serta civitas akademika Universitas Muslim Nusantara.',
    ])

    @include('partials.module-tabs')

    {{-- ================= DAFTAR PENGUMUMAN AKTIF ================= --}}
    <section class="bg-surface py-8 md:py-10" aria-label="Daftar pengumuman aktif">
        <div class="page-container">
            <div class="flex items-start gap-3 rounded-md border border-primary/20 bg-primary-container/60 p-4">
                <x-icon name="information-circle" class="mt-0.5 h-5 w-5 shrink-0 text-primary" />
                <p class="font-body text-body-md text-on-primary-container">
                    Halaman ini hanya menampilkan pengumuman resmi yang berstatus aktif dan masih berlaku hari ini.
                    Pengumuman yang telah berakhir atau dinonaktifkan tidak ditampilkan.
                </p>
            </div>

            <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-body text-body-md text-on-surface-variant" aria-live="polite">
                    <span class="font-label text-label-lg text-on-surface">{{ $announcements->total() }} pengumuman aktif</span>
                    ditemukan
                </p>
                <p class="inline-flex items-center gap-1.5 font-body text-body-md text-on-surface-variant">
                    <x-icon name="sparkles" class="h-4 w-4 text-secondary" />
                    Diurutkan dari pengumuman terbaru
                </p>
            </div>

            @if ($announcements->isEmpty())
                <div class="mt-8 rounded-md border border-outline-variant bg-surface-container-lowest px-6 py-12 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-surface-container-low text-primary">
                        <x-icon name="megaphone" class="h-7 w-7" />
                    </span>
                    <h2 class="mt-4 font-display text-headline-md font-semibold text-on-surface">Belum ada pengumuman aktif</h2>
                    <p class="mx-auto mt-2 max-w-md font-body text-body-md text-on-surface-variant">
                        Saat ini belum terdapat pengumuman resmi yang sedang berlaku. Silakan periksa kembali halaman ini
                        beberapa waktu ke depan.
                    </p>
                    <a
                        href="{{ route('home') }}"
                        class="mt-6 inline-flex items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            @else
                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($announcements as $item)
                        <article class="flex h-full flex-col gap-3 rounded-md border border-outline-variant bg-surface-container-lowest p-5 transition-colors hover:border-primary md:p-6">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span role="status" class="inline-flex items-center gap-1.5 rounded-full border border-primary bg-status-scheduled-bg px-2.5 py-1 font-label text-label-md text-status-scheduled-text">
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current" aria-hidden="true"></span>
                                    Aktif
                                </span>
                                <span class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-on-surface-variant">
                                    <x-icon name="calendar-days" class="h-3.5 w-3.5" />
                                    {{ $item['valid_until_label'] }}
                                </span>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                    <x-icon name="megaphone" class="h-5 w-5" />
                                </span>
                                <div class="min-w-0">
                                    <h2 class="font-display text-headline-sm font-semibold text-on-surface">
                                        <a
                                            href="{{ route('announcements.show', $item['slug']) }}"
                                            class="rounded-sm transition-colors hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                        >
                                            {{ $item['title'] }}
                                        </a>
                                    </h2>
                                    <p class="mt-1 font-label text-label-md text-secondary">
                                        Periode: {{ $item['date_range_label'] }}
                                    </p>
                                </div>
                            </div>

                            <p class="font-body text-body-md text-on-surface-variant">{{ $item['excerpt'] }}</p>

                            <a
                                href="{{ route('announcements.show', $item['slug']) }}"
                                class="mt-auto inline-flex items-center gap-1.5 border-t border-outline-variant pt-4 font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                            >
                                Lihat Detail Pengumuman
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </article>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $announcements, 'itemLabel' => 'pengumuman'])
            @endif
        </div>
    </section>
@endsection
