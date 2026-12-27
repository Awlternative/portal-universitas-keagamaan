@extends('layouts.admin')

@section('title', 'Tambah Fasilitas')
@section('page_title', 'Tambah Fasilitas')
@section('page_subtitle', 'Tambahkan data fasilitas kampus baru')

@section('content')
    <div class="mx-auto max-w-4xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.facilities._form', ['submitLabel' => 'Simpan Fasilitas'])
        </form>
    </div>
@endsection
