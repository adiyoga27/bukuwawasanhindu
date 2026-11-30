@extends('layouts.account')
@section('title', 'Pesanan Saya')
@section('content')
    <div class="u-head">
        <h1>Pesanan Saya</h1>
        <p>Daftar pembelian buku digital Anda.</p>
    </div>

    @if ($orders->isEmpty())
        <div class="u-card u-empty">
            <div class="u-empty-ic"><i class="fas fa-receipt"></i></div>
            <h2>Belum ada pesanan</h2>
            <p>Pesanan buku digital Anda akan tampil di sini.</p>
            <a href="{{ route('digital.index') }}" class="u-btn u-btn-primary u-btn-lg"><i class="fas fa-store"></i> Beli Buku Digital</a>
        </div>
    @else
        <div class="u-orders">
            @foreach ($orders as $o)
                @include('contents.account._order-row', ['o' => $o])
            @endforeach
        </div>
        @if ($orders->hasPages())
            <div class="u-pages">
                @foreach (range(1, $orders->lastPage()) as $n)
                    @if ($n == $orders->currentPage())<span class="on">{{ $n }}</span>@else<a href="{{ $orders->url($n) }}">{{ $n }}</a>@endif
                @endforeach
            </div>
        @endif
    @endif
@endsection
