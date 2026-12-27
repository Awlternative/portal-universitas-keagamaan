@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Ringkasan data konten Portal Universitas Muslim Nusantara')

@section('content')
    @php
        $cards = [
            ['label' => 'Agenda Kajian', 'value' => $stats['events'], 'icon' => 'calendar-days', 'route' => 'admin.events.index', 'desc' => 'Modul khusus keagamaan'],
            ['label' => 'Berita', 'value' => $stats['news'], 'icon' => 'newspaper', 'route' => 'admin.news.index', 'desc' => 'Artikel & kabar kampus'],
            ['label' => 'Pengumuman', 'value' => $stats['announcements'], 'icon' => 'megaphone', 'route' => 'admin.announcements.index', 'desc' => 'Informasi resmi kampus'],
        ];

        if (auth()->user()?->isAdmin()) {
            $cards[] = ['label' => 'Program Studi', 'value' => $stats['programs'], 'icon' => 'academic-cap', 'route' => 'admin.programs.index', 'desc' => 'Data akademik & prodi'];
            $cards[] = ['label' => 'Fasilitas', 'value' => $stats['facilities'], 'icon' => 'building-library', 'route' => 'admin.facilities.index', 'desc' => 'Sarana & prasarana'];
            $cards[] = ['label' => 'Pengguna', 'value' => $stats['users'], 'icon' => 'users', 'route' => 'admin.users.index', 'desc' => 'Akun admin & editor'];
        } else {
            $cards[] = ['label' => 'Program Studi', 'value' => $stats['programs'], 'icon' => 'academic-cap', 'route' => null, 'desc' => 'Dikelola oleh Admin'];
            $cards[] = ['label' => 'Fasilitas', 'value' => $stats['facilities'], 'icon' => 'building-library', 'route' => null, 'desc' => 'Dikelola oleh Admin'];
        }
    @endphp

    {{-- Kartu Statistik --}}
    <section aria-label="Statistik konten" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($cards as $card)
            <article class="flex flex-col rounded-md border border-outline-variant bg-surface-container-lowest p-5 transition-colors hover:border-primary">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-label text-label-md uppercase tracking-[0.08em] text-on-surface-variant">{{ $card['label'] }}</p>
                        <p class="mt-2 font-display text-display-md font-bold text-primary">{{ $card['value'] }}</p>
                    </div>
                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-surface-container-low text-primary">
                        <x-icon :name="$card['icon']" class="h-6 w-6" />
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-outline-variant pt-3">
                    <span class="font-body text-body-md text-on-surface-variant">{{ $card['desc'] }}</span>
                    @if ($card['route'])
                        <a href="{{ route($card['route']) }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-secondary">
                            Kelola
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    @endif
                </div>
            </article>
        @endforeach
    </section>

    {{-- Jadwal Kajian Terdekat --}}
    <section class="mt-8 rounded-md border border-outline-variant bg-surface-container-lowest" aria-labelledby="upcoming-events-heading">
        <div class="flex flex-col gap-3 border-b border-outline-variant px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 id="upcoming-events-heading" class="font-display text-headline-sm font-semibold text-on-surface">
                    Jadwal Kajian Terdekat
                </h2>
                <p class="font-body text-body-md text-on-surface-variant">5 agenda berstatus terjadwal paling dekat.</p>
            </div>
            <a
                href="{{ route('admin.events.create') }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-4 py-2 font-label text-label-lg text-on-primary hover:bg-primary/90 sm:w-auto"
            >
                <x-icon name="plus" class="h-4 w-4" />
                <span>Tambah Agenda</span>
            </a>
        </div>

        @if ($upcomingEvents->isEmpty())
            <div class="px-5 py-10 text-center font-body text-body-md text-on-surface-variant">
                Belum ada agenda kajian berstatus terjadwal.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low font-label text-label-sm uppercase tracking-[0.06em] text-on-surface-variant">
                        <tr>
                            <th class="px-5 py-3">Judul Agenda</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Penceramah</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant font-body text-body-md">
                        @foreach ($upcomingEvents as $event)
                            <tr class="hover:bg-surface">
                                <td class="px-5 py-3.5 font-label text-on-surface">{{ $event->title }}</td>
                                <td class="px-4 py-3.5"><x-badge-category :category="$event->category" /></td>
                                <td class="px-4 py-3.5 text-on-surface-variant">{{ $event->speaker }}</td>
                                <td class="px-4 py-3.5 font-mono text-mono-sm text-on-surface-variant whitespace-nowrap">
                                    {{ $event->event_date?->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3.5"><x-badge-status :status="$event->status" /></td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a
                                        href="{{ route('admin.events.edit', $event) }}"
                                        class="inline-flex items-center gap-1 rounded border border-outline-variant px-2.5 py-1 font-label text-label-md text-primary hover:border-primary hover:bg-surface-container-low"
                                    >
                                        <x-icon name="pencil-square" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
