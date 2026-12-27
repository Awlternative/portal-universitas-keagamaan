@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')
@section('page_title', 'Tambah Pengumuman')
@section('page_subtitle', 'Publikasikan pengumuman resmi baru untuk civitas akademika')

@section('content')
    <div class="mx-auto max-w-4xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.announcements.store') }}">
            @csrf
            @include('admin.announcements._form', ['submitLabel' => 'Simpan Pengumuman'])
        </form>
    </div>
@endsection
