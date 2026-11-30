@extends('layouts.account')
@section('title', 'Buku Saya')
@section('content')
    <div class="u-head">
        <h1>Buku Saya</h1>
        <p>{{ $books->total() ? $books->total() . ' buku. Tekan tombol hijau untuk membaca.' : 'Buku yang sudah dibeli akan muncul di sini.' }}</p>
    </div>

    @if ($books->total() > 6 || $q !== '')
        <form class="u-search" method="GET" action="{{ route('account.library') }}" role="search">
            <i class="fas fa-search"></i>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul buku..." aria-label="Cari judul buku">
        </form>
    @endif

    @if ($books->isEmpty())
        <div class="u-card u-empty">
            <div class="u-empty-ic"><i class="fas fa-book"></i></div>
            @if ($q !== '')
                <h2>Buku tidak ditemukan</h2>
                <p>Tidak ada buku dengan judul “{{ $q }}”.</p>
                <a href="{{ route('account.library') }}" class="u-btn u-btn-outline u-btn-lg">Tampilkan semua buku</a>
            @else
                <h2>Belum ada buku</h2>
                <p>Setelah pembayaran dicek admin, buku otomatis muncul di sini.</p>
                <a href="{{ route('digital.index') }}" class="u-btn u-btn-primary u-btn-lg"><i class="fas fa-store"></i> Beli Buku Digital</a>
            @endif
        </div>
    @else
        <div class="u-books">
            @foreach ($books as $b)
                @include('contents.account._book', ['b' => $b])
            @endforeach
        </div>
        @if ($books->hasPages())
            <div class="u-pages">
                @foreach (range(1, $books->lastPage()) as $n)
                    @if ($n == $books->currentPage())<span class="on">{{ $n }}</span>@else<a href="{{ $books->url($n) }}">{{ $n }}</a>@endif
                @endforeach
            </div>
        @endif
        <div class="u-section">
            <a href="{{ route('digital.index') }}" class="u-btn u-btn-outline u-btn-block"><i class="fas fa-plus"></i> Beli buku lainnya</a>
        </div>
    @endif
@endsection
