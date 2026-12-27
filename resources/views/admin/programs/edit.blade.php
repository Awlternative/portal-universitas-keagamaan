@extends('layouts.admin')

@section('title', 'Edit Program Studi')
@section('page_title', 'Edit Program Studi')
@section('page_subtitle', $program->name)

@section('content')
    <div class="mx-auto max-w-4xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.programs.update', $program) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.programs._form', ['submitLabel' => 'Perbarui Program Studi'])
        </form>
    </div>
@endsection
