@extends('layouts.guest')
@php use App\Models\DigitalBook; @endphp

@section('css')
    <title>Keranjang Buku Digital | Buku Wawasan Hindu</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ url('assets/css/store.css') }}?v={{ filemtime(public_path('assets/css/store.css')) }}">
@endsection

@section('content')
    @include('partials.store-flash')
    <div class="ds">
        <div class="container ds-detail">
            <a href="{{ route('digital.index') }}" class="ds-back"><i class="fas fa-arrow-left"></i> Lanjut belanja buku digital</a>
            <h1 class="mb-4">Keranjang Buku Digital</h1>

            @if ($books->isEmpty())
                <div class="ds-empty">
                    <div class="ds-empty-icon"><i class="fas fa-shopping-bag"></i></div>
                    <h2>Keranjang masih kosong</h2>
                    <p>Pilih buku digital yang ingin Anda baca, lalu tambahkan ke keranjang.</p>
                    <a href="{{ route('digital.index') }}" class="ds-btn ds-btn-primary" style="flex:0 0 auto">Lihat buku digital</a>
                </div>
            @else
                <div class="row g-4">
                    <div class="col-lg-7 col-xl-8">
                        @foreach ($books as $b)
                            @php $own = in_array($b->id, $ownedIds, true); @endphp
                            <div class="ds-cart-item {{ $own ? 'owned' : '' }}">
                                <img src="{{ $b->cover_url }}" alt="" loading="lazy">
                                <div class="info">
                                    <h3><a href="{{ route('digital.show', $b) }}">{{ $b->title }}</a></h3>
                                    <div class="meta">
                                        {{ $b->author ?: 'E-Book' }} ·
                                        {{ $b->is_downloadable ? 'Baca online + unduh' : 'Baca online' }}
                                    </div>
                                    @if ($own)
                                        <div class="meta text-success"><i class="fas fa-check"></i> Sudah Anda miliki — tidak ditagih</div>
                                    @endif
                                </div>
                                <div class="price">{{ $b->isFree() ? 'Gratis' : DigitalBook::rupiah($b->finalPrice()) }}</div>
                                <form action="{{ route('digital.cart.remove', $b) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rm" aria-label="Hapus {{ $b->title }}" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <div class="col-lg-5 col-xl-4">
                        <div class="ds-summary">
                            <h2>Ringkasan</h2>
                            <div class="ds-sum-row"><span>Jumlah buku</span><span>{{ $books->count() - count(array_intersect($books->pluck('id')->all(), $ownedIds)) }}</span></div>
                            <div class="ds-sum-total"><span>Total</span><b>{{ $total ? DigitalBook::rupiah($total) : 'Gratis' }}</b></div>

                            @if ($currentCustomer)
                                <form action="{{ route('digital.checkout') }}" method="POST" id="checkoutForm">
                                    @csrf
                                    <label class="form-label small text-muted" for="customer_note">Catatan (opsional)</label>
                                    <textarea name="customer_note" id="customer_note" class="form-control mb-3" rows="2" maxlength="500" placeholder="Catatan untuk admin..." style="border-radius:12px"></textarea>
                                    <button type="submit" class="ds-btn ds-btn-gold ds-btn-lg w-100"><i class="fas fa-lock"></i> {{ $total ? 'Buat Pesanan' : 'Ambil ke Koleksi' }}</button>
                                </form>
                                <p class="ds-buy-note"><i class="fas fa-info-circle"></i><span>{{ $total ? 'Setelah pesanan dibuat, Anda akan mendapat info rekening untuk transfer & mengunggah bukti bayar.' : 'Buku gratis langsung masuk ke koleksi Anda.' }}</span></p>
                            @else
                                <a href="{{ route('customer.login', ['next' => 'keranjang']) }}" class="ds-btn ds-btn-gold ds-btn-lg w-100"><i class="fas fa-sign-in-alt"></i> Masuk untuk Checkout</a>
                                <p class="text-center small text-muted mt-3 mb-0">Belum punya akun? <a href="{{ route('customer.register', ['next' => 'keranjang']) }}" class="fw-semibold">Daftar gratis</a></p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('js')
    <script>
        (function () {
            var f = document.getElementById('checkoutForm');
            if (f) f.addEventListener('submit', function () { var b = f.querySelector('button[type=submit]'); b.disabled = true; b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...'; });
        })();
    </script>
@endsection
