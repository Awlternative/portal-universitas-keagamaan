@extends('layouts.admin')

@section('title', 'Kelola Agenda Kajian')
@section('page_title', 'Kelola Agenda Kajian')
@section('page_subtitle', 'Modul khusus jadwal kajian, seminar, peringatan, dan kegiatan keagamaan')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="font-body text-body-md text-on-surface-variant">
            Total <strong class="font-label text-on-surface">{{ $events->total() }}</strong> agenda kajian tercatat.
        </p>
        <a
            href="{{ route('admin.events.create') }}"
            class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90 sm:w-auto"
        >
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah Agenda Kajian</span>
        </a>
    </div>

    {{-- Pencarian & Filter --}}
    <form
        method="GET"
        action="{{ route('admin.events.index') }}"
        class="mt-5 rounded-md border border-outline-variant bg-surface-container-lowest p-4"
    >
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <div class="sm:col-span-2 lg:col-span-5">
                <label for="q" class="mb-1 block font-label text-label-md text-on-surface">Cari Judul / Penceramah</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Ketik judul atau nama penceramah..."
                    class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
            </div>
            <div class="lg:col-span-2">
                <label for="category" class="mb-1 block font-label text-label-md text-on-surface">Kategori</label>
                <select
                    id="category"
                    name="category"
                    class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
                    <option value="">Semua</option>
                    @foreach ($categories as $value => $label)
                        <option value="{{ $value }}" @selected($category === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="status" class="mb-1 block font-label text-label-md text-on-surface">Status</label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
                    <option value="">Semua</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-2 lg:col-span-3">
                <button
                    type="submit"
                    class="inline-flex flex-1 items-center justify-center rounded bg-primary px-4 py-2 font-label text-label-lg text-on-primary hover:bg-primary/90"
                >
                    Filter
                </button>
                <a
                    href="{{ route('admin.events.index') }}"
                    class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-4 py-2 font-label text-label-lg text-on-surface hover:bg-surface-container-low"
                >
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Tabel Responsif --}}
    <div class="mt-5 overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
        @if ($events->isEmpty())
            <div class="px-5 py-12 text-center font-body text-body-md text-on-surface-variant">
                Belum ada data agenda kajian yang sesuai filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low font-label text-label-sm uppercase tracking-[0.06em] text-on-surface-variant">
                        <tr>
                            <th class="px-4 py-3">Agenda</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Penceramah</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant font-body text-body-md">
                        @foreach ($events as $event)
                            <tr class="hover:bg-surface">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        @if ($event->posterUrl())
                                            <img
                                                src="{{ $event->posterUrl() }}"
                                                alt="Poster {{ $event->title }}"
                                                class="h-10 w-16 shrink-0 rounded border border-outline-variant object-cover"
                                            >
                                        @else
                                            <span class="inline-flex h-10 w-16 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                                <x-icon name="photo" class="h-5 w-5" />
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-label text-on-surface">{{ $event->title }}</p>
                                            <p class="truncate font-mono text-mono-sm text-on-surface-variant">{{ $event->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3"><x-badge-category :category="$event->category" /></td>
                                <td class="px-4 py-3 text-on-surface-variant">{{ $event->speaker }}</td>
                                <td class="px-4 py-3 whitespace-nowrap font-mono text-mono-sm text-on-surface-variant">
                                    {{ $event->event_date?->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3"><x-badge-status :status="$event->status" /></td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a
                                            href="{{ route('events.show', $event->slug) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            title="Lihat di portal publik"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary"
                                        >
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <a
                                            href="{{ route('admin.events.edit', $event) }}"
                                            class="inline-flex items-center gap-1 rounded border border-outline-variant px-2.5 py-1 font-label text-label-md text-primary hover:border-primary hover:bg-surface-container-low"
                                        >
                                            <x-icon name="pencil-square" class="h-3.5 w-3.5" />
                                            Edit
                                        </a>
                                        <button
                                            type="button"
                                            @click="openDelete(@js(route('admin.events.destroy', $event)), @js($event->title))"
                                            class="inline-flex items-center gap-1 rounded border border-status-cancelled-text/25 bg-status-cancelled-bg/60 px-2.5 py-1 font-label text-label-md text-status-cancelled-text hover:bg-status-cancelled-bg"
                                        >
                                            <x-icon name="trash" class="h-3.5 w-3.5" />
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @include('partials.pagination', ['paginator' => $events, 'itemLabel' => 'agenda'])
@endsection
