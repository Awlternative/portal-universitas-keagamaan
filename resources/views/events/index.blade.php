@extends('layouts.app')

@section('title', 'Agenda Kajian')
@section('meta_description', 'Jadwal Agenda Kajian, seminar, peringatan, dan kegiatan keislaman di Universitas Muslim Nusantara (UMN), Banjarmasin. Filter berdasarkan kategori, status, dan kata kunci.')

@section('content')
    {{-- ================= HEADER HALAMAN ================= --}}
    <section class="relative overflow-hidden border-b border-outline-variant bg-surface-container-low">
        <div class="pattern-arches pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
        <div class="page-container relative py-8 md:py-12">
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
                    <li aria-current="page" class="font-label text-label-md text-primary">Agenda Kajian</li>
                </ol>
            </nav>

            <div class="mt-5 max-w-3xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md uppercase tracking-[0.12em] text-secondary">
                    <span class="h-1.5 w-1.5 rotate-45 bg-accent" aria-hidden="true"></span>
                    Modul Keagamaan
                </p>
                <h1 class="mt-4 font-display text-[26px] font-semibold leading-[32px] text-on-surface md:text-display-md">
                    Agenda Kajian &amp; Jadwal Kegiatan
                </h1>
                <p class="mt-3 font-body text-body-lg text-on-surface-variant">
                    Ikuti kajian rutin, seminar, peringatan hari besar Islam, dan kegiatan kemahasiswaan civitas
                    akademika Universitas Muslim Nusantara.
                </p>
            </div>
        </div>
    </section>

    {{-- ================= FILTER & DAFTAR AGENDA ================= --}}
    <section class="bg-surface py-8 md:py-10" aria-label="Daftar agenda kajian">
        <div class="page-container">
            <form
                method="GET"
                action="{{ route('events.index') }}"
                x-data="{}"
                role="search"
                aria-label="Cari dan filter agenda kajian"
                class="rounded-md border border-outline-variant bg-surface-container-lowest p-4 md:p-6"
            >
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                    {{-- Pencarian --}}
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label for="search" class="mb-1.5 block font-label text-label-md text-on-surface">Cari Agenda</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline">
                                <x-icon name="magnifying-glass" class="h-4 w-4" />
                            </span>
                            <input
                                id="search"
                                name="search"
                                type="search"
                                value="{{ $search }}"
                                placeholder="Cari judul kajian atau penceramah..."
                                autocomplete="off"
                                class="w-full rounded border border-outline-variant bg-surface-container-lowest py-2.5 pl-10 pr-3 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                            >
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div class="lg:col-span-3">
                        <label for="category" class="mb-1.5 block font-label text-label-md text-on-surface">Kategori</label>
                        <select
                            id="category"
                            name="category"
                            x-on:change="$el.form.requestSubmit()"
                            class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                        >
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected($category === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="lg:col-span-2">
                        <label for="status" class="mb-1.5 block font-label text-label-md text-on-surface">Status</label>
                        <select
                            id="status"
                            name="status"
                            x-on:change="$el.form.requestSubmit()"
                            class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                        >
                            <option value="">Semua Status</option>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-col gap-2 sm:col-span-2 sm:flex-row lg:col-span-3">
                        <button
                            type="submit"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            <x-icon name="magnifying-glass" class="h-4 w-4" />
                            <span>Terapkan</span>
                        </button>
                        <a
                            href="{{ route('events.index') }}"
                            class="inline-flex items-center justify-center gap-2 rounded border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors hover:border-primary hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            <span>Reset</span>
                        </a>
                    </div>
                </div>

                @if ($search !== '' || $category !== '' || $status !== '')
                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-outline-variant pt-4">
                        <span class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Filter aktif:</span>

                        @if ($search !== '')
                            <span class="inline-flex max-w-full items-center rounded-full bg-surface-container-low px-2.5 py-1 font-body text-body-md text-primary">
                                <span class="break-words">Pencarian: &ldquo;{{ $search }}&rdquo;</span>
                            </span>
                        @endif

                        @if ($category !== '')
                            <span class="inline-flex items-center rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-md text-on-secondary-container">
                                Kategori: {{ $categories[$category] }}
                            </span>
                        @endif

                        @if ($status !== '')
                            <span class="inline-flex items-center rounded-full bg-surface-container-low px-2.5 py-1 font-label text-label-md text-primary">
                                Status: {{ $statuses[$status] }}
                            </span>
                        @endif
                    </div>
                @endif
            </form>

            {{-- Ringkasan Hasil --}}
            <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-body text-body-md text-on-surface-variant" aria-live="polite">
                    <span class="font-label text-label-lg text-on-surface">{{ $events->total() }} agenda</span>
                    ditemukan
                    @if ($search !== '' || $category !== '' || $status !== '')
                        <span>· sesuai filter</span>
                    @endif
                </p>
                <p class="inline-flex items-center gap-1.5 font-body text-body-md text-on-surface-variant">
                    <x-icon name="sparkles" class="h-4 w-4 text-secondary" />
                    Urutan: agenda terjadwal terdekat
                </p>
            </div>

            {{-- Daftar Kartu Agenda --}}
            @if ($events->isEmpty())
                <div class="mt-8 rounded-md border border-outline-variant bg-surface-container-lowest px-6 py-12 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-surface-container-low text-primary">
                        <x-icon name="magnifying-glass" class="h-7 w-7" />
                    </span>
                    <h2 class="mt-4 font-display text-headline-md font-semibold text-on-surface">Agenda tidak ditemukan</h2>
                    <p class="mx-auto mt-2 max-w-md font-body text-body-md text-on-surface-variant">
                        Tidak ada agenda yang sesuai dengan pencarian atau filter Anda. Coba gunakan kata kunci lain
                        atau reset filter untuk melihat seluruh agenda.
                    </p>
                    <a
                        href="{{ route('events.index') }}"
                        class="mt-6 inline-flex items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        <span>Reset Filter</span>
                    </a>
                </div>
            @else
                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($events as $event)
                        <x-event-card :event="$event" />
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $events])
            @endif
        </div>
    </section>
@endsection
