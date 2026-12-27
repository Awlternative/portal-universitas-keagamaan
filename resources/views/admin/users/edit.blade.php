@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna')
@section('page_subtitle', $managedUser->email)

@section('content')
    <div class="mx-auto max-w-3xl rounded-md border border-outline-variant bg-surface-container-lowest p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.users.update', $managedUser) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['submitLabel' => 'Perbarui Pengguna', 'isUpdate' => true])
        </form>
    </div>
@endsection
