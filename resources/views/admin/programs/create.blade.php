@extends('layouts.admin')

@section('title', 'Tambah Program Studi')
@section('page_title', 'Tambah Program Studi')
@section('page_subtitle', 'Tambahkan data program studi baru')

@section('content')
    <div class="mx-auto max-w-4xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.programs.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.programs._form', ['submitLabel' => 'Simpan Program Studi'])
        </form>
    </div>
@endsection
