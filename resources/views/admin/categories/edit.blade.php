{{-- FILE: resources/views/admin/categories/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')
@section('page-subtitle', $category->name)

@section('content')
@include('admin.categories.create')
@endsection

{{--
    NOTE: Form di create.blade.php sudah handle edit karena menggunakan:
    isset($category) ? route('update') : route('store')
    dan isset($category) ? @method('PUT') : (nothing)
    serta value="{{ old('field', $category->field ?? '') }}"

    Jika ingin file terpisah, salin seluruh isi create.blade.php ke sini.
--}}
