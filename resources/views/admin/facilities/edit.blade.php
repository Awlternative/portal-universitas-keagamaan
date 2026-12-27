@extends('layouts.admin')

@section('title', 'Edit Fasilitas')
@section('page_title', 'Edit Fasilitas')
@section('page_subtitle', $facility->name)

@section('content')
    <div class="mx-auto max-w-4xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.facilities._form', ['submitLabel' => 'Perbarui Fasilitas'])
        </form>
    </div>
@endsection
