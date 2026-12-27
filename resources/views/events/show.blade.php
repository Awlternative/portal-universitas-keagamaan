@extends('layouts.app')

@section('title', $event['title'])
@section('meta_description', $event['excerpt'])

@section('content')
    {{-- ================= BREADCRUMB ================= --}}
    <div class="border-b border-outline-variant bg-surface-container-low">
        <div class="page-container py-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-1.5 font-body text-body-md text-on-surface-variant">
                    <li>
                        <a
                            href="{{ route('home') }}"
                            class="rounded-sm transition-colors hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            Beranda
                        </a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li>
                        <a
                            href="{{ route('events.index') }}"
                            class="rounded-sm transition-colors hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            Agenda Kajian
                        </a>
                    </li>
                    <li aria-hidden="true" class="hidden md:block">/</li>
                    <li aria-current="page" class="hidden max-w-[16rem] truncate font-label text-label-md text-primary md:block">
                        {{ $event['title'] }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- ================= DETAIL AGENDA ================= --}}
    <article class="bg-surface py-8 md:py-12">
        <div class="page-container">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-10">
                {{-- Poster --}}
                <div class="lg:col-span-7">
                    <div class="overflow-hidden rounded-md border border-outline-variant bg-surface-container-low">
                        @if ($event['poster_url'])
                            <img
                                src="{{ $event['poster_url'] }}"
                                alt="Poster {{ $event['title'] }}"
                                width="800"
                                height="500"
                                class="aspect-[16/10] w-full object-cover"
                            >
                        @else
                            <div class="flex aspect-[16/10] w-full items-center justify-center bg-primary">
                                <x-icon name="calendar-days" class="h-16 w-16 text-accent" />
                            </div>
                        @endif
                    </div>

                    <p class="mt-3 font-body text-body-md text-on-surface-variant">
                        Poster Agenda {{ $event['title'] }} — {{ $event['category_label'] }}
                    </p>
                </div>

                {{-- Ringkasan & Panel Informasi --}}
                <div class="lg:col-span-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-badge-category :category="$event['category']" />
                        <x-badge-status :status="$event['status']" />
                    </div>

                    <h1 class="mt-4 font-display text-[26px] font-semibold leading-[32px] tracking-[-0.25px] text-on-surface md:text-display-md md:leading-[42px]">
                        {{ $event['title'] }}
                    </h1>

                    <p class="mt-4 font-body text-body-lg text-on-surface-variant">
                        {{ $event['excerpt'] }}
                    </p>

                    @if ($event['status'] === 'dibatalkan')
                        <div class="mt-5 flex items-start gap-3 rounded-md border border-status-cancelled-text/20 bg-status-cancelled-bg p-4 text-status-cancelled-text" role="note">
                            <x-icon name="exclamation-triangle" class="mt-0.5 h-5 w-5 shrink-0" />
                            <p class="font-body text-body-md">
                                Agenda ini telah <strong>dibatalkan</strong>. Silakan pantau informasi terbaru atau pilih
                                agenda lain yang tersedia.
                            </p>
                        </div>
                    @elseif ($event['status'] === 'selesai')
                        <div class="mt-5 flex items-start gap-3 rounded-md border border-status-completed-text/20 bg-status-completed-bg p-4 text-status-completed-text" role="note">
                            <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" />
                            <p class="font-body text-body-md">
                                Agenda ini telah <strong>selesai</strong> dilaksanakan. Dokumentasi kegiatan dapat
                                diperoleh melalui pusat informasi kampus.
                            </p>
                        </div>
                    @endif

                    <dl class="mt-6 divide-y divide-outline-variant rounded-md border border-outline-variant bg-surface-container-lowest">
                        <div class="flex items-start gap-3 p-4">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                <x-icon name="microphone" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Penceramah</dt>
                                <dd class="mt-0.5 font-label text-label-lg text-on-surface">{{ $event['speaker'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                <x-icon name="calendar-days" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Tanggal</dt>
                                <dd class="mt-0.5 font-label text-label-lg text-on-surface">{{ $event['date_day_label'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                <x-icon name="clock" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Waktu</dt>
                                <dd class="mt-0.5 font-label text-label-lg text-on-surface">{{ $event['time_label'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                <x-icon name="map-pin" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Lokasi</dt>
                                <dd class="mt-0.5 font-label text-label-lg text-on-surface">{{ $event['location'] }}</dd>
                            </div>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Deskripsi Lengkap --}}
            <div class="mt-10 border-t border-outline-variant pt-8 md:mt-12 md:pt-10">
                <div class="max-w-prose">
                    <h2 class="font-display text-headline-md font-semibold text-on-surface">Deskripsi Kegiatan</h2>
                    <span class="mt-2 block h-0.5 w-12 rounded-full bg-accent" aria-hidden="true"></span>

                    <div class="mt-5 space-y-4 font-body text-body-lg leading-[28px] text-on-surface">
                        @foreach (preg_split('/\n\s*\n/', trim($event['description'])) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a
                        href="{{ route('events.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Kembali ke Daftar Agenda</span>
                    </a>
                    <a
                        href="{{ route('events.index', ['status' => 'terjadwal']) }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded border border-outline-variant bg-surface-container-lowest px-gutter-lg py-3 font-label text-label-lg text-primary transition-colors hover:border-primary hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <span>Lihat Agenda Terjadwal</span>
                    </a>
                </div>
            </div>
        </div>
    </article>
@endsection
