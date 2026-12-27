@extends('layouts.app')

@section('title', 'Program Studi '.$program['name'])
@section('meta_description', 'Program Studi '.$program['name'].' ('.$program['degree'].') '.$program['faculty'].' Universitas Muslim Nusantara — '.$program['excerpt'])

@section('content')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Program Studi', 'url' => route('programs.index')],
        ['label' => $program['name']],
    ]])

    {{-- ================= DETAIL PROGRAM STUDI ================= --}}
    <article class="bg-surface py-8 md:py-12">
        <div class="page-container">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-10">
                {{-- Gambar --}}
                <div class="lg:col-span-7">
                    <div class="overflow-hidden rounded-md border border-outline-variant bg-surface-container-low">
                        @if ($program['image_url'])
                            <img
                                src="{{ $program['image_url'] }}"
                                alt="Ilustrasi Program Studi {{ $program['name'] }} Universitas Muslim Nusantara"
                                width="800"
                                height="500"
                                class="aspect-[16/10] w-full object-cover"
                            >
                        @else
                            <div class="flex aspect-[16/10] w-full items-center justify-center bg-primary">
                                <x-icon :name="$program['icon'] ?? 'academic-cap'" class="h-16 w-16 text-accent" />
                            </div>
                        @endif
                    </div>

                    <p class="mt-3 font-body text-body-md text-on-surface-variant">
                        Gambar Program Studi {{ $program['name'] }} — {{ $program['faculty'] }}
                    </p>
                </div>

                {{-- Ringkasan & Panel Informasi --}}
                <div class="lg:col-span-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full bg-primary-container px-2.5 py-1 font-label text-label-md text-on-primary-container">
                            Jenjang {{ $program['degree'] }}
                        </span>
                        @if (! empty($program['accreditation']))
                            <span class="inline-flex rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-md text-on-secondary-container">
                                Akreditasi {{ $program['accreditation'] }}
                            </span>
                        @endif
                    </div>

                    <h1 class="mt-4 font-display text-[26px] font-semibold leading-[32px] tracking-[-0.25px] text-on-surface md:text-display-md md:leading-[42px]">
                        {{ $program['name'] }}
                    </h1>

                    <p class="mt-2 inline-flex items-start gap-1.5 font-label text-label-lg text-secondary">
                        <x-icon name="building-library" class="mt-0.5 h-5 w-5 shrink-0" />
                        <span>{{ $program['faculty'] }}</span>
                    </p>

                    <p class="mt-4 font-body text-body-lg text-on-surface-variant">
                        {{ $program['excerpt'] }}
                    </p>

                    <dl class="mt-6 divide-y divide-outline-variant rounded-md border border-outline-variant bg-surface-container-lowest">
                        <div class="flex items-start gap-3 p-4">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                <x-icon name="building-library" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Fakultas</dt>
                                <dd class="mt-0.5 font-label text-label-lg text-on-surface">{{ $program['faculty'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                <x-icon name="academic-cap" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Jenjang &amp; Gelar</dt>
                                <dd class="mt-0.5 font-label text-label-lg text-on-surface">{{ $program['degree'] }} — {{ $program['degree_title'] }}</dd>
                            </div>
                        </div>

                        @if (! empty($program['duration']))
                            <div class="flex items-start gap-3 p-4">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                    <x-icon name="clock" class="h-5 w-5" />
                                </span>
                                <div class="min-w-0">
                                    <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Masa Studi</dt>
                                    <dd class="mt-0.5 font-label text-label-lg text-on-surface">{{ $program['duration'] }}</dd>
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start gap-3 p-4">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                <x-icon name="shield-check" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Akreditasi</dt>
                                <dd class="mt-0.5 font-label text-label-lg text-on-surface">{{ $program['accreditation'] ?? 'Dalam proses' }}</dd>
                            </div>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Profil & Prospek Karier --}}
            <div class="mt-10 border-t border-outline-variant pt-8 md:mt-12 md:pt-10">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-10">
                    <div class="{{ ! empty($program['prospects']) ? 'lg:col-span-7' : 'lg:col-span-12' }}">
                        <h2 class="font-display text-headline-md font-semibold text-on-surface">Profil Program Studi</h2>
                        <span class="mt-2 block h-0.5 w-12 rounded-full bg-accent" aria-hidden="true"></span>

                        <div class="mt-5 max-w-prose space-y-4 font-body text-body-lg leading-[28px] text-on-surface">
                            @foreach (preg_split('/\n\s*\n/', trim($program['description'])) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>

                    @if (! empty($program['prospects']))
                        <div class="lg:col-span-5">
                            <div class="rounded-md border border-outline-variant bg-surface-container-low p-5 md:p-6">
                                <h2 class="flex items-center gap-2 font-display text-headline-sm font-semibold text-on-surface">
                                    <x-icon name="briefcase" class="h-5 w-5 text-primary" />
                                    Prospek Karier Lulusan
                                </h2>
                                <p class="mt-1.5 font-body text-body-md text-on-surface-variant">
                                    Pilihan bidang karier yang dapat ditekuni setelah menyelesaikan studi.
                                </p>

                                <ul class="mt-4 space-y-3">
                                    @foreach ($program['prospects'] as $prospect)
                                        <li class="flex items-start gap-2.5">
                                            <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                                            <span class="font-body text-body-md text-on-surface">{{ $prospect }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a
                        href="{{ route('programs.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Kembali ke Daftar Program Studi</span>
                    </a>
                    <a
                        href="{{ route('facilities.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded border border-outline-variant bg-surface-container-lowest px-gutter-lg py-3 font-label text-label-lg text-primary transition-colors hover:border-primary hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <span>Lihat Fasilitas Kampus</span>
                    </a>
                </div>
            </div>
        </div>
    </article>
@endsection
