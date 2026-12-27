@extends('layouts.app')

@section('title', 'Fasilitas')
@section('meta_description', 'Fasilitas kampus Universitas Muslim Nusantara (UMN), Banjarmasin — masjid kampus, perpustakaan, laboratorium, asrama mahasiswa, aula, klinik, dan ruang kegiatan mahasiswa.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'Sarana Kampus',
        'currentLabel' => 'Fasilitas',
        'title' => 'Fasilitas Kampus',
        'description' => 'Lingkungan belajar yang nyaman dan lengkap untuk mendukung kegiatan akademik, spiritual, kesehatan, dan kemahasiswaan di Universitas Muslim Nusantara.',
    ])

    @include('partials.module-tabs')

    {{-- ================= DAFTAR FASILITAS ================= --}}
    <section class="bg-surface py-8 md:py-10" aria-label="Daftar fasilitas kampus">
        <div class="page-container">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-body text-body-md text-on-surface-variant" aria-live="polite">
                    <span class="font-label text-label-lg text-on-surface">{{ $facilities->total() }} fasilitas kampus</span>
                    tersedia
                </p>
                <p class="inline-flex items-center gap-1.5 font-body text-body-md text-on-surface-variant">
                    <x-icon name="map-pin" class="h-4 w-4 text-secondary" />
                    Tersebar di lingkungan kampus UMN, Banjarmasin
                </p>
            </div>

            @if ($facilities->isEmpty())
                <div class="mt-8 rounded-md border border-outline-variant bg-surface-container-lowest px-6 py-12 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-surface-container-low text-primary">
                        <x-icon name="building-library" class="h-7 w-7" />
                    </span>
                    <h2 class="mt-4 font-display text-headline-md font-semibold text-on-surface">Belum ada fasilitas</h2>
                    <p class="mx-auto mt-2 max-w-md font-body text-body-md text-on-surface-variant">
                        Informasi fasilitas kampus akan segera ditampilkan pada halaman ini.
                    </p>
                </div>
            @else
                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($facilities as $facility)
                        <article class="group flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest transition-colors hover:border-primary">
                            <div class="aspect-[16/10] w-full overflow-hidden bg-surface-container-low">
                                @if ($facility['image_url'])
                                    <img
                                        src="{{ $facility['image_url'] }}"
                                        alt="Fasilitas {{ $facility['name'] }} Universitas Muslim Nusantara"
                                        width="800"
                                        height="500"
                                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-primary">
                                        <x-icon name="building-library" class="h-10 w-10" />
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col gap-2 p-5 md:p-6">
                                <h2 class="font-display text-headline-sm font-semibold text-on-surface">
                                    <a
                                        href="{{ route('facilities.show', $facility['slug']) }}"
                                        class="rounded-sm transition-colors hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                    >
                                        {{ $facility['name'] }}
                                    </a>
                                </h2>

                                @if (! empty($facility['location']))
                                    <p class="inline-flex items-start gap-1.5 font-label text-label-md text-secondary">
                                        <x-icon name="map-pin" class="mt-px h-4 w-4 shrink-0" />
                                        <span>{{ $facility['location'] }}</span>
                                    </p>
                                @endif

                                <p class="font-body text-body-md text-on-surface-variant">{{ $facility['excerpt'] }}</p>

                                <a
                                    href="{{ route('facilities.show', $facility['slug']) }}"
                                    class="mt-auto inline-flex items-center gap-1.5 border-t border-outline-variant pt-4 font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                >
                                    Lihat Detail Fasilitas
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $facilities, 'itemLabel' => 'fasilitas'])
            @endif
        </div>
    </section>
@endsection
