@extends('layouts.app')

@section('title', 'Program Studi')
@section('meta_description', 'Daftar program studi Universitas Muslim Nusantara (UMN), Banjarmasin — lengkap dengan fakultas, jenjang, dan akreditasi program.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'Pendidikan',
        'currentLabel' => 'Program Studi',
        'title' => 'Program Studi Universitas',
        'description' => 'Pilih program studi yang sesuai dengan cita-cita Anda. Setiap program dirancang memadukan kompetensi akademik, keterampilan praktis, dan nilai-nilai keislaman.',
    ])

    @include('partials.module-tabs')

    {{-- ================= DAFTAR PROGRAM STUDI ================= --}}
    <section class="bg-surface py-8 md:py-10" aria-label="Daftar program studi">
        <div class="page-container">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-body text-body-md text-on-surface-variant" aria-live="polite">
                    <span class="font-label text-label-lg text-on-surface">{{ $programs->total() }} program studi</span>
                    tersedia
                </p>
                <p class="inline-flex items-center gap-1.5 font-body text-body-md text-on-surface-variant">
                    <x-icon name="academic-cap" class="h-4 w-4 text-secondary" />
                    Jenjang Diploma Tiga &amp; Sarjana
                </p>
            </div>

            @if ($programs->isEmpty())
                <div class="mt-8 rounded-md border border-outline-variant bg-surface-container-lowest px-6 py-12 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-surface-container-low text-primary">
                        <x-icon name="academic-cap" class="h-7 w-7" />
                    </span>
                    <h2 class="mt-4 font-display text-headline-md font-semibold text-on-surface">Belum ada program studi</h2>
                    <p class="mx-auto mt-2 max-w-md font-body text-body-md text-on-surface-variant">
                        Informasi program studi akan segera ditampilkan pada halaman ini.
                    </p>
                </div>
            @else
                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        <article class="group flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest transition-colors hover:border-primary">
                            <div class="aspect-[16/10] w-full overflow-hidden bg-surface-container-low">
                                @if ($program['image_url'])
                                    <img
                                        src="{{ $program['image_url'] }}"
                                        alt="Ilustrasi Program Studi {{ $program['name'] }} Universitas Muslim Nusantara"
                                        width="800"
                                        height="500"
                                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-primary">
                                        <x-icon :name="$program['icon'] ?? 'academic-cap'" class="h-10 w-10" />
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col gap-2 p-5 md:p-6">
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="inline-flex rounded-full bg-primary-container px-2.5 py-1 font-label text-label-md text-on-primary-container">
                                        {{ $program['degree'] }}
                                    </span>
                                    @if (! empty($program['accreditation']))
                                        <span class="inline-flex rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-md text-on-secondary-container">
                                            Akreditasi {{ $program['accreditation'] }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="mt-1 font-display text-headline-sm font-semibold text-on-surface">
                                    <a
                                        href="{{ route('programs.show', $program['slug']) }}"
                                        class="rounded-sm transition-colors hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                    >
                                        {{ $program['name'] }}
                                    </a>
                                </h2>

                                <p class="inline-flex items-start gap-1.5 font-label text-label-md text-secondary">
                                    <x-icon name="building-library" class="mt-px h-4 w-4 shrink-0" />
                                    <span>{{ $program['faculty'] }}</span>
                                </p>

                                <p class="font-body text-body-md text-on-surface-variant">{{ $program['excerpt'] }}</p>

                                <a
                                    href="{{ route('programs.show', $program['slug']) }}"
                                    class="mt-auto inline-flex items-center gap-1.5 border-t border-outline-variant pt-4 font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                >
                                    Lihat Detail Program
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $programs, 'itemLabel' => 'program studi'])
            @endif
        </div>
    </section>
@endsection
