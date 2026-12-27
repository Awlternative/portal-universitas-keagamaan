@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita')
@section('page_subtitle', $article->title)

@section('content')
    <div class="mx-auto max-w-4xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.news.update', $article) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.news._form', ['submitLabel' => 'Perbarui Berita'])
        </form>
    </div>
@endsection
