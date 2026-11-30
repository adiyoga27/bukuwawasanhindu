@extends('layouts.guest')
@php
    use App\Models\DigitalBook;
    $inCart = \App\Support\DigitalCart::has($book->id);
    $desc = $book->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $book->description)), 155);
    $desc = $desc ?: 'Buku digital ' . $book->title . ' – baca online di HP, tablet, dan laptop.';
@endphp

@section('css')
    @include('partials.seo-meta', [
        'seoTitle' => ($book->meta_title ?: $book->title . ' (Buku Digital)') . ' | Buku Wawasan Hindu',
        'seoDescription' => $desc,
        'seoImage' => $book->cover_url,
        'seoUrl' => route('digital.show', $book),
        'seoType' => 'product',
        'seoJsonLd' => array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Book',
            'name' => $book->title,
            'author' => $book->author ? ['@type' => 'Person', 'name' => $book->author] : null,
            'bookFormat' => 'https://schema.org/EBook',
            'numberOfPages' => $book->page_count,
            'image' => $book->cover_url,
            'url' => route('digital.show', $book),
            'offers' => ['@type' => 'Offer', 'price' => $book->finalPrice(), 'priceCurrency' => 'IDR', 'availability' => 'https://schema.org/InStock', 'url' => route('digital.show', $book)],
        ]),
    ])
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ url('assets/css/store.css') }}?v={{ filemtime(public_path('assets/css/store.css')) }}">
@endsection

@section('content')
    @include('partials.store-flash')
    <div class="ds">
        <div class="container ds-detail">
            <a href="{{ route('digital.index') }}" class="ds-back"><i class="fas fa-arrow-left"></i> Semua buku digital</a>
            <div class="row g-4 g-lg-5">
                <div class="col-md-5 col-lg-4">
                    <div class="ds-detail-cover">
                        <div class="ds-cover">
                            <span class="ds-tag ds-tag-ebook"><i class="fas fa-tablet-alt"></i> E-Book</span>
                            @if ($book->discountPercent())<span class="ds-tag ds-tag-off">-{{ $book->discountPercent() }}%</span>@endif
                            <img src="{{ $book->cover_url }}" alt="Sampul {{ $book->title }}" width="400" height="533">
                        </div>
                    </div>
                </div>
                <div class="col-md-7 col-lg-8">
                    @if ($book->category)
                        <div class="ds-cat">{{ $book->category->name }}</div>
                    @endif
                    <h1>{{ $book->title }}</h1>
                    @if ($book->author)
                        <div class="ds-author">oleh <b>{{ $book->author }}</b></div>
                    @endif
                    <div class="ds-specs">
                        <span class="ds-spec"><i class="fas fa-file-pdf"></i> PDF</span>
                        @if ($book->page_count)<span class="ds-spec"><i class="fas fa-file-alt"></i> {{ $book->page_count }} halaman</span>@endif
                        @if ($book->file_size)<span class="ds-spec"><i class="fas fa-hdd"></i> {{ $book->file_size_label }}</span>@endif
                        @if ($book->is_downloadable)
                            <span class="ds-spec ok"><i class="fas fa-download"></i> Bisa diunduh</span>
                        @else
                            <span class="ds-spec lock"><i class="fas fa-lock"></i> Khusus baca online</span>
                        @endif
                    </div>

                    <div class="ds-buy">
                        @if ($owned)
                            <p class="mb-3"><i class="fas fa-check-circle text-success"></i> Buku ini sudah ada di koleksi Anda.</p>
                            <div class="ds-buy-actions">
                                <a href="{{ route('account.read', $book) }}" class="ds-btn ds-btn-success ds-btn-lg"><i class="fas fa-book-reader"></i> Baca Sekarang</a>
                                @if ($book->is_downloadable)
                                    <a href="{{ route('account.download', $book) }}" class="ds-btn ds-btn-outline ds-btn-lg"><i class="fas fa-download"></i> Unduh PDF</a>
                                @endif
                            </div>
                        @else
                            <div class="ds-buy-price">
                                @if ($book->isFree())
                                    <b class="text-success">Gratis</b>
                                @else
                                    <b>{{ DigitalBook::rupiah($book->finalPrice()) }}</b>
                                    @if ($book->hasPromo())
                                        <s>{{ DigitalBook::rupiah($book->price) }}</s>
                                        <span class="off">Hemat {{ $book->discountPercent() }}%</span>
                                    @endif
                                @endif
                            </div>
                            <div class="ds-buy-actions">
                                <form action="{{ route('digital.cart.add', $book) }}" method="POST" class="d-flex">
                                    @csrf
                                    <input type="hidden" name="buy_now" value="1">
                                    <button type="submit" class="ds-btn ds-btn-primary ds-btn-lg w-100"><i class="fas fa-bolt"></i> {{ $book->isFree() ? 'Ambil Gratis' : 'Beli Sekarang' }}</button>
                                </form>
                                @if ($inCart)
                                    <a href="{{ route('digital.cart') }}" class="ds-btn ds-btn-outline ds-btn-lg"><i class="fas fa-shopping-bag"></i> Lihat Keranjang</a>
                                @else
                                    <form action="{{ route('digital.cart.add', $book) }}" method="POST" class="d-flex">
                                        @csrf
                                        <button type="submit" class="ds-btn ds-btn-outline ds-btn-lg w-100"><i class="fas fa-cart-plus"></i> Tambah ke Keranjang</button>
                                    </form>
                                @endif
                            </div>
                            <p class="ds-buy-note"><i class="fas fa-info-circle"></i>
                                <span>Setelah pembayaran diverifikasi, buku otomatis masuk ke menu <b>Koleksi Saya</b>.
                                    {{ $book->is_downloadable ? 'Anda bisa membaca online maupun mengunduh file PDF-nya.' : 'Buku ini dibaca langsung di website (tidak bisa diunduh).' }}</span></p>
                        @endif
                    </div>

                    <div class="ds-benefits">
                        <div class="ds-benefit"><i class="fas fa-infinity"></i><div><b>Akses selamanya</b>Sekali beli, tersimpan di akun.</div></div>
                        <div class="ds-benefit"><i class="fas fa-mobile-alt"></i><div><b>Semua perangkat</b>HP, tablet, dan laptop.</div></div>
                        <div class="ds-benefit"><i class="fas fa-bookmark"></i><div><b>Ingat halaman</b>Lanjut baca dari halaman terakhir.</div></div>
                    </div>

                    @if (filled(strip_tags((string) $book->description)))
                        <div class="ds-desc">
                            <h2 class="ds-h">Tentang buku ini</h2>
                            {!! $book->description !!}
                        </div>
                    @endif
                </div>
            </div>

            @if ($related->isNotEmpty())
                <h2 class="ds-section-title">Buku digital lainnya</h2>
                <div class="row g-3 g-md-4">
                    @foreach ($related as $b)
                        <div class="col-6 col-md-4 col-lg-3">
                            @include('contents.guest.digital._card', ['b' => $b, 'owned' => false])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
