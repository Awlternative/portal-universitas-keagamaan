@extends('layouts.admin')

@section('title', 'Tambah Berita')
@section('page_title', 'Tambah Berita')
@section('page_subtitle', 'Tambahkan artikel atau kabar kampus baru')

@section('content')
    <div class="mx-auto max-w-4xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.news._form', ['submitLabel' => 'Simpan Berita'])
        </form>
    </div>
@endsection
