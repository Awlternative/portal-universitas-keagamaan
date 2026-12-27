@extends('layouts.admin')

@section('title', 'Tambah Agenda Kajian')
@section('page_title', 'Tambah Agenda Kajian')
@section('page_subtitle', 'Lengkapi formulir di bawah untuk menambahkan jadwal kajian baru')

@section('content')
    <div class="mx-auto max-w-4xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.events._form', ['submitLabel' => 'Simpan Agenda'])
        </form>
    </div>
@endsection
