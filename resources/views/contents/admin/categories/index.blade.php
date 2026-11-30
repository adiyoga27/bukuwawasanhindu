@extends('layouts.admin')
@section('title', 'Kategori Buku')
@section('content')
    @include('contents.admin.partials.category-page', [
        'heading' => 'Kategori Buku',
        'intro' => 'Kelompokkan buku agar pembeli mudah mencari. Kategori tampil di homepage dan halaman katalog.',
        'baseUrl' => 'admin/categories',
        'countField' => 'products_count',
        'itemLabel' => 'Buku',
        'publicPrefix' => 'categories/',
    ])
@endsection
