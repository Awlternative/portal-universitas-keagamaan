@extends('layouts.admin')

@section('title', 'Kelola Fasilitas')
@section('page_title', 'Kelola Fasilitas Kampus')
@section('page_subtitle', 'Khusus Admin — kelola daftar fasilitas dan foto sarana kampus')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="font-body text-body-md text-on-surface-variant">
            Total <strong class="font-label text-on-surface">{{ $facilities->total() }}</strong> fasilitas tercatat.
        </p>
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90 sm:w-auto">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah Fasilitas</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.facilities.index') }}" class="mt-5 rounded-md border border-outline-variant bg-surface-container-lowest p-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="q" class="mb-1 block font-label text-label-md text-on-surface">Cari Nama Fasilitas</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Ketik nama fasilitas..." class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex items-center justify-center rounded bg-primary px-4 py-2 font-label text-label-lg text-on-primary hover:bg-primary/90">Cari</button>
                <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-4 py-2 font-label text-label-lg text-on-surface hover:bg-surface-container-low">Reset</a>
            </div>
        </div>
    </form>

    <div class="mt-5 overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
        @if ($facilities->isEmpty())
            <div class="px-5 py-12 text-center font-body text-body-md text-on-surface-variant">Belum ada data fasilitas.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low font-label text-label-sm uppercase tracking-[0.06em] text-on-surface-variant">
                        <tr>
                            <th class="px-4 py-3">Fasilitas</th>
                            <th class="px-4 py-3">Slug</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant font-body text-body-md">
                        @foreach ($facilities as $facility)
                            <tr class="hover:bg-surface">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        @if ($facility->imageUrl())
                                            <img src="{{ $facility->imageUrl() }}" alt="Fasilitas {{ $facility->name }}" class="h-10 w-16 shrink-0 rounded border border-outline-variant object-cover">
                                        @else
                                            <span class="inline-flex h-10 w-16 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                                <x-icon name="building-library" class="h-5 w-5" />
                                            </span>
                                        @endif
                                        <span class="font-label text-on-surface">{{ $facility->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-mono text-mono-sm text-on-surface-variant">{{ $facility->slug }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('facilities.show', $facility->slug) }}" target="_blank" rel="noopener noreferrer" title="Lihat di portal publik" class="inline-flex h-8 w-8 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex items-center gap-1 rounded border border-outline-variant px-2.5 py-1 font-label text-label-md text-primary hover:border-primary hover:bg-surface-container-low">
                                            <x-icon name="pencil-square" class="h-3.5 w-3.5" />
                                            Edit
                                        </a>
                                        <button type="button" @click="openDelete(@js(route('admin.facilities.destroy', $facility)), @js($facility->name))" class="inline-flex items-center gap-1 rounded border border-status-cancelled-text/25 bg-status-cancelled-bg/60 px-2.5 py-1 font-label text-label-md text-status-cancelled-text hover:bg-status-cancelled-bg">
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

    @include('partials.pagination', ['paginator' => $facilities, 'itemLabel' => 'fasilitas'])
@endsection
