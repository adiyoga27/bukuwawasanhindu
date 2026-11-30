@extends('layouts.admin')
@section('title', 'Kategori Artikel')
@section('content')
    @include('contents.admin.partials.category-page', [
        'heading' => 'Kategori Artikel',
        'intro' => 'Kelompokkan artikel berdasarkan topik, mis. Upacara, Filsafat, atau Tips.',
        'baseUrl' => 'admin/category-article',
        'countField' => 'articles_count',
        'itemLabel' => 'Artikel',
    ])
@endsection
