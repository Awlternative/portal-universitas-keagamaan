@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Khusus Admin — kelola akun Admin dan Editor portal')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="font-body text-body-md text-on-surface-variant">
            Total <strong class="font-label text-on-surface">{{ $users->total() }}</strong> pengguna terdaftar.
        </p>
        <a href="{{ route('admin.users.create') }}" class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90 sm:w-auto">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-5 rounded-md border border-outline-variant bg-surface-container-lowest p-4">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
            <div class="sm:col-span-6">
                <label for="q" class="mb-1 block font-label text-label-md text-on-surface">Cari Nama / Email</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Ketik nama atau email pengguna..." class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
            </div>
            <div class="sm:col-span-3">
                <label for="role" class="mb-1 block font-label text-label-md text-on-surface">Role</label>
                <select id="role" name="role" class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
                    <option value="">Semua</option>
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected($role === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-3">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded bg-primary px-4 py-2 font-label text-label-lg text-on-primary hover:bg-primary/90">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-4 py-2 font-label text-label-lg text-on-surface hover:bg-surface-container-low">Reset</a>
            </div>
        </div>
    </form>

    <div class="mt-5 overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
        @if ($users->isEmpty())
            <div class="px-5 py-12 text-center font-body text-body-md text-on-surface-variant">Belum ada pengguna yang sesuai.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low font-label text-label-sm uppercase tracking-[0.06em] text-on-surface-variant">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant font-body text-body-md">
                        @foreach ($users as $managedUser)
                            <tr class="hover:bg-surface">
                                <td class="px-4 py-3 font-label text-on-surface">
                                    {{ $managedUser->name }}
                                    @if (auth()->user()?->is($managedUser))
                                        <span class="ml-1.5 rounded-full bg-surface-container-low px-2 py-0.5 font-label text-[11px] text-primary">Akun Anda</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-on-surface-variant">{{ $managedUser->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 font-label text-label-md {{ $managedUser->isAdmin() ? 'bg-primary-container text-on-primary-container' : 'bg-secondary-container text-on-secondary-container' }}">
                                        {{ $managedUser->roleLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.users.edit', $managedUser) }}" class="inline-flex items-center gap-1 rounded border border-outline-variant px-2.5 py-1 font-label text-label-md text-primary hover:border-primary hover:bg-surface-container-low">
                                            <x-icon name="pencil-square" class="h-3.5 w-3.5" />
                                            Edit
                                        </a>
                                        @if (! auth()->user()?->is($managedUser))
                                            <button type="button" @click="openDelete(@js(route('admin.users.destroy', $managedUser)), @js($managedUser->name))" class="inline-flex items-center gap-1 rounded border border-status-cancelled-text/25 bg-status-cancelled-bg/60 px-2.5 py-1 font-label text-label-md text-status-cancelled-text hover:bg-status-cancelled-bg">
                                                <x-icon name="trash" class="h-3.5 w-3.5" />
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @include('partials.pagination', ['paginator' => $users, 'itemLabel' => 'pengguna'])
@endsection
