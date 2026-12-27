@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna')
@section('page_subtitle', 'Daftarkan akun Admin atau Editor baru')

@section('content')
    <div class="mx-auto max-w-3xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            @include('admin.users._form', ['submitLabel' => 'Simpan Pengguna', 'isUpdate' => false])
        </form>
    </div>
@endsection
