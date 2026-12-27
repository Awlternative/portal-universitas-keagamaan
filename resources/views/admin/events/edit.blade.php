@extends('layouts.admin')

@section('title', 'Edit Agenda Kajian')
@section('page_title', 'Edit Agenda Kajian')
@section('page_subtitle', $event->title)

@section('content')
    <div class="mx-auto max-w-4xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.events._form', ['submitLabel' => 'Perbarui Agenda'])
        </form>
    </div>
@endsection
