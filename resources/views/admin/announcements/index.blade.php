@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('page_title', 'Kelola Pengumuman')
@section('page_subtitle', 'Kelola pengumuman resmi kampus beserta status aktif dan rentang tanggal')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="font-body text-body-md text-on-surface-variant">
            Total <strong class="font-label text-on-surface">{{ $announcements->total() }}</strong> pengumuman tercatat.
        </p>
        <a
            href="{{ route('admin.announcements.create') }}"
            class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90 sm:w-auto"
        >
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah Pengumuman</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.announcements.index') }}" class="mt-5 rounded-md border border-outline-variant bg-surface-container-lowest p-4">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
            <div class="sm:col-span-6">
                <label for="q" class="mb-1 block font-label text-label-md text-on-surface">Cari Judul Pengumuman</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Ketik judul pengumuman..." class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
            </div>
            <div class="sm:col-span-3">
                <label for="status" class="mb-1 block font-label text-label-md text-on-surface">Status</label>
                <select id="status" name="status" class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
                    <option value="">Semua</option>
                    <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-3">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded bg-primary px-4 py-2 font-label text-label-lg text-on-primary hover:bg-primary/90">Filter</button>
                <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-4 py-2 font-label text-label-lg text-on-surface hover:bg-surface-container-low">Reset</a>
            </div>
        </div>
    </form>

    <div class="mt-5 overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
        @if ($announcements->isEmpty())
            <div class="px-5 py-12 text-center font-body text-body-md text-on-surface-variant">Belum ada data pengumuman.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low font-label text-label-sm uppercase tracking-[0.06em] text-on-surface-variant">
                        <tr>
                            <th class="px-4 py-3">Judul Pengumuman</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant font-body text-body-md">
                        @foreach ($announcements as $item)
                            <tr class="hover:bg-surface">
                                <td class="px-4 py-3">
                                    <p class="font-label text-on-surface">{{ $item->title }}</p>
                                    <p class="truncate font-mono text-mono-sm text-on-surface-variant">{{ $item->slug }}</p>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap font-mono text-mono-sm text-on-surface-variant">
                                    {{ $item->start_date?->format('d/m/Y') ?? '—' }} s.d. {{ $item->end_date?->format('d/m/Y') ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.announcements.toggle', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            title="Klik untuk ubah status aktif"
                                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-label text-label-md transition-colors {{ $item->is_active ? 'bg-status-scheduled-bg text-status-scheduled-text hover:opacity-85' : 'bg-status-completed-bg text-status-completed-text hover:opacity-85' }}"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.announcements.edit', $item) }}" class="inline-flex items-center gap-1 rounded border border-outline-variant px-2.5 py-1 font-label text-label-md text-primary hover:border-primary hover:bg-surface-container-low">
                                            <x-icon name="pencil-square" class="h-3.5 w-3.5" />
                                            Edit
                                        </a>
                                        <button type="button" @click="openDelete(@js(route('admin.announcements.destroy', $item)), @js($item->title))" class="inline-flex items-center gap-1 rounded border border-status-cancelled-text/25 bg-status-cancelled-bg/60 px-2.5 py-1 font-label text-label-md text-status-cancelled-text hover:bg-status-cancelled-bg">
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

    @include('partials.pagination', ['paginator' => $announcements, 'itemLabel' => 'pengumuman'])
@endsection
