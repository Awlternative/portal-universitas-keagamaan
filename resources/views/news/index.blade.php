@extends('layouts.app')

@section('title', 'Berita')
@section('meta_description', 'Berita terbaru seputar kegiatan akademik, prestasi mahasiswa, kerja sama, dan pengabdian masyarakat Universitas Muslim Nusantara (UMN), Banjarmasin.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'Informasi Kampus',
        'currentLabel' => 'Berita',
        'title' => 'Berita Universitas',
        'description' => 'Ikuti kabar terkini seputar capaian akademik, prestasi mahasiswa, kerja sama, dan pengabdian civitas akademika Universitas Muslim Nusantara.',
    ])

    @include('partials.module-tabs')

    {{-- ================= FILTER & DAFTAR BERITA ================= --}}
    <section class="bg-surface py-8 md:py-10" aria-label="Daftar berita kampus">
        <div class="page-container">
            <div class="flex flex-col gap-4 border-b border-outline-variant pb-5 md:flex-row md:items-end md:justify-between">
                <nav aria-label="Filter kategori berita" class="min-w-0">
                    <p class="mb-2 font-label text-label-md uppercase tracking-[0.08em] text-on-surface-variant">Kategori Berita</p>
                    <ul class="flex flex-wrap gap-2">
                        <li>
                            <a
                                href="{{ route('news.index') }}"
                                @if ($category === '') aria-current="true" @endif
                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-label text-label-md transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary {{ $category === '' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary hover:text-primary' }}"
                            >
                                Semua
                            </a>
                        </li>
                        @foreach ($categories as $value => $label)
                            <li>
                                <a
                                    href="{{ route('news.index', ['category' => $value]) }}"
                                    @if ($category === $value) aria-current="true" @endif
                                    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-label text-label-md transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary {{ $category === $value ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary hover:text-primary' }}"
                                >
                                    {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <p class="shrink-0 font-body text-body-md text-on-surface-variant" aria-live="polite">
                    <span class="font-label text-label-lg text-on-surface">{{ $news->total() }} berita</span>
                    ditemukan
                </p>
            </div>

            @if ($news->isEmpty())
                <div class="mt-8 rounded-md border border-outline-variant bg-surface-container-lowest px-6 py-12 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-surface-container-low text-primary">
                        <x-icon name="newspaper" class="h-7 w-7" />
                    </span>
                    <h2 class="mt-4 font-display text-headline-md font-semibold text-on-surface">Berita tidak ditemukan</h2>
                    <p class="mx-auto mt-2 max-w-md font-body text-body-md text-on-surface-variant">
                        Belum ada berita pada kategori ini. Silakan pilih kategori lain atau lihat seluruh berita kampus.
                    </p>
                    <a
                        href="{{ route('news.index') }}"
                        class="mt-6 inline-flex items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        <span>Lihat Semua Berita</span>
                    </a>
                </div>
            @else
                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($news as $item)
                        <article class="group flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest transition-colors hover:border-primary">
                            <div class="aspect-[16/10] w-full overflow-hidden bg-surface-container-low">
                                @if ($item['thumbnail_url'])
                                    <img
                                        src="{{ $item['thumbnail_url'] }}"
                                        alt="Ilustrasi berita {{ $item['title'] }}"
                                        width="800"
                                        height="500"
                                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-primary">
                                        <x-icon name="newspaper" class="h-10 w-10" />
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col gap-2 p-5 md:p-6">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-md text-on-secondary-container">
                                        {{ $item['category_label'] }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-on-surface-variant">
                                        <x-icon name="calendar-days" class="h-3.5 w-3.5" />
                                        {{ $item['date_label'] }}
                                    </span>
                                </div>

                                <h2 class="font-display text-headline-sm font-semibold text-on-surface">
                                    <a
                                        href="{{ route('news.show', $item['slug']) }}"
                                        class="rounded-sm transition-colors hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                    >
                                        {{ $item['title'] }}
                                    </a>
                                </h2>

                                <p class="font-body text-body-md text-on-surface-variant">{{ $item['excerpt'] }}</p>

                                <a
                                    href="{{ route('news.show', $item['slug']) }}"
                                    class="mt-auto inline-flex items-center gap-1.5 border-t border-outline-variant pt-4 font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                >
                                    Baca Selengkapnya
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $news, 'itemLabel' => 'berita'])
            @endif
        </div>
    </section>
@endsection
