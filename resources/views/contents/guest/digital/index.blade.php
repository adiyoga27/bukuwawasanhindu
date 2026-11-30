@extends('layouts.guest')
@php
    use App\Models\DigitalBook;
    $siteName = 'Buku Wawasan Hindu';
    $sort = request('sort');
    $sorts = ['' => 'Terbaru', 'price_asc' => 'Harga termurah', 'price_desc' => 'Harga termahal', 'title' => 'Judul A–Z'];
    if (!array_key_exists((string) $sort, $sorts)) $sort = '';
    $qs = function (array $o = []) use ($keyword, $sort, $category) {
        $q = array_filter(array_merge(['kategori' => $category?->slug, 'search' => $keyword, 'sort' => $sort], $o), fn ($v) => $v !== null && $v !== '');
        return route('digital.index') . ($q ? '?' . http_build_query($q) : '');
    };
    $seoTitle = ($category ? 'Buku Digital ' . $category->name : 'Buku Digital Hindu (E-Book)') . ' | ' . $siteName;
    $seoDesc = 'Beli buku digital (e-book) Hindu: filsafat, upacara, wariga, kitab suci & budaya Bali. Bayar sekali, baca selamanya di HP, tablet, dan laptop.';
    $hasBooks = $books->isNotEmpty();
    $filtered = $keyword !== '' || $category;
    $steps = [
        ['fa-search', 'Pilih buku', 'Temukan e-book Hindu yang ingin Anda baca.'],
        ['fa-credit-card', 'Bayar & unggah bukti', 'Transfer, lalu unggah bukti di halaman pesanan.'],
        ['fa-book-reader', 'Langsung baca', 'Setelah diverifikasi, buku masuk ke Koleksi Saya.'],
    ];
    $faqs = [
        ['Bagaimana cara membaca buku digital?', 'Masuk ke akun Anda, buka menu Koleksi Saya, lalu ketuk sampul buku. Buku terbuka langsung di browser — tidak perlu aplikasi tambahan.'],
        ['Apakah buku bisa diunduh?', 'Tergantung bukunya. Buku berlabel "Baca online + unduh PDF" bisa diunduh; buku berlabel "Baca online" hanya bisa dibaca di website.'],
        ['Bisa dibaca di HP?', 'Bisa. Buku dapat dibaca di HP, tablet, maupun laptop dengan satu akun, dan otomatis melanjutkan dari halaman terakhir.'],
        ['Berapa lama verifikasi pembayaran?', 'Biasanya kurang dari 1x24 jam setelah bukti transfer diunggah. Anda bisa memantau statusnya di menu Pesanan.'],
    ];
@endphp

@section('css')
    @include('partials.seo-meta', [
        'seoTitle' => $seoTitle,
        'seoDescription' => $seoDesc,
        'seoKeywords' => 'buku digital Hindu, ebook Hindu, ebook Bali, buku Hindu PDF',
        'seoImage' => $books->first()?->cover_url ?? url('assets/images/logo.jpg'),
        'seoUrl' => $category ? route('digital.index', ['kategori' => $category->slug]) : route('digital.index'),
        'seoRobots' => $keyword !== '' ? 'noindex, follow' : null,
        'seoJsonLd' => [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]])->all(),
        ],
    ])
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ url('assets/css/store.css') }}?v={{ filemtime(public_path('assets/css/store.css')) }}">
@endsection

@section('content')
    @include('partials.store-flash')
    <div class="ds ds-list">
        {{-- ============ HERO ============ --}}
        <section class="ds-hero">
            <div class="container">
                <div class="ds-hero-grid">
                    <div class="ds-hero-text">
                        <ol class="ds-crumb">
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Koleksi Buku</li>
                            <li>Buku Digital</li>
                        </ol>
                        <span class="ds-eyebrow"><i class="fas fa-tablet-alt"></i> E-Book Hindu</span>
                        <h1>{!! $category ? 'Buku Digital <span>' . e($category->name) . '</span>' : 'Perpustakaan Hindu <span>di genggaman Anda</span>' !!}</h1>
                        <p>Bayar sekali, baca kapan saja. Buku tersimpan di akun Anda dan bisa dibaca di HP, tablet, maupun laptop.</p>
                        <form class="ds-search" method="GET" action="{{ route('digital.index') }}" role="search">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="search" name="search" value="{{ $keyword }}" placeholder="Cari judul atau pengarang..." aria-label="Cari buku digital">
                            @if ($category)<input type="hidden" name="kategori" value="{{ $category->slug }}">@endif
                            @if ($sort)<input type="hidden" name="sort" value="{{ $sort }}">@endif
                            <button type="submit"><span>Cari</span><i class="fas fa-arrow-right"></i></button>
                        </form>
                        <ul class="ds-perks">
                            <li><i class="fas fa-infinity"></i> Akses selamanya</li>
                            <li><i class="fas fa-mobile-alt"></i> Semua perangkat</li>
                            <li><i class="fas fa-bookmark"></i> Ingat halaman terakhir</li>
                        </ul>
                    </div>

                    <div class="ds-hero-art" aria-hidden="true">
                        <div class="ds-device">
                            <div class="ds-device-screen">
                                @if ($heroCovers->isNotEmpty())
                                    <img src="{{ $heroCovers->first()->cover_url }}" alt="">
                                @else
                                    <div class="ds-device-page">
                                        <span class="om">ॐ</span>
                                        <i></i><i></i><i class="s"></i><i></i><i class="s"></i><i></i><i></i><i class="s"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @foreach ($heroCovers->skip(1) as $i => $c)
                            <img class="ds-float ds-float-{{ $loop->index + 1 }}" src="{{ $c->cover_url }}" alt="">
                        @endforeach
                        @if ($heroCovers->count() < 2)
                            <div class="ds-chip-float ds-chip-a"><i class="fas fa-check-circle"></i> Bayar sekali</div>
                            <div class="ds-chip-float ds-chip-b"><i class="fas fa-book-open"></i> Baca di mana saja</div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <div class="container">
            {{-- ============ KATEGORI ============ --}}
            @if ($categories->isNotEmpty())
                <div class="ds-panel">
                    <nav class="ds-chips" aria-label="Kategori buku digital">
                        <a href="{{ $qs(['kategori' => null]) }}" class="ds-chip {{ $category ? '' : 'active' }}"><i class="fas fa-th-large"></i> Semua <small>{{ $totalBooks }}</small></a>
                        @foreach ($categories as $c)
                            <a href="{{ $qs(['kategori' => $c->slug]) }}" class="ds-chip {{ $category?->id === $c->id ? 'active' : '' }}">{{ $c->name }} <small>{{ $c->digital_books_count }}</small></a>
                        @endforeach
                    </nav>
                </div>
            @endif

            {{-- ============ DAFTAR BUKU ============ --}}
            @if ($hasBooks)
                <div class="ds-toolbar">
                    <div class="ds-count">
                        <b>{{ $books->total() }}</b> buku digital
                        @if ($keyword !== '')
                            <span class="ds-qpill">“{{ \Illuminate\Support\Str::limit($keyword, 24) }}” <a href="{{ $qs(['search' => null]) }}" aria-label="Hapus pencarian">&times;</a></span>
                        @endif
                    </div>
                    <form class="ds-sort" method="GET" action="{{ route('digital.index') }}">
                        @if ($keyword !== '')<input type="hidden" name="search" value="{{ $keyword }}">@endif
                        @if ($category)<input type="hidden" name="kategori" value="{{ $category->slug }}">@endif
                        <label for="dsSort" class="visually-hidden">Urutkan</label>
                        <i class="fas fa-sort-amount-down" aria-hidden="true"></i>
                        <select name="sort" id="dsSort" onchange="this.form.submit()">
                            @foreach ($sorts as $val => $label)
                                <option value="{{ $val }}" @selected($sort === (string) $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="ds-grid">
                    @foreach ($books as $b)
                        @include('contents.guest.digital._card', ['b' => $b, 'owned' => in_array($b->id, $ownedIds, true)])
                    @endforeach
                </div>

                @if ($books->hasPages())
                    <ul class="ds-pages">
                        <li>@if ($books->onFirstPage())<span class="off"><i class="fas fa-chevron-left"></i></span>@else<a href="{{ $books->previousPageUrl() }}" aria-label="Sebelumnya"><i class="fas fa-chevron-left"></i></a>@endif</li>
                        @foreach (range(1, $books->lastPage()) as $n)
                            @if ($n == 1 || $n == $books->lastPage() || abs($n - $books->currentPage()) <= 1)
                                <li>@if ($n == $books->currentPage())<span class="on">{{ $n }}</span>@else<a href="{{ $books->url($n) }}">{{ $n }}</a>@endif</li>
                            @elseif (abs($n - $books->currentPage()) == 2)
                                <li><span class="gap">…</span></li>
                            @endif
                        @endforeach
                        <li>@if ($books->hasMorePages())<a href="{{ $books->nextPageUrl() }}" aria-label="Berikutnya"><i class="fas fa-chevron-right"></i></a>@else<span class="off"><i class="fas fa-chevron-right"></i></span>@endif</li>
                    </ul>
                @endif
            @else
                <div class="ds-soon">
                    <div class="ds-soon-ic"><i class="fas {{ $filtered ? 'fa-search' : 'fa-hourglass-half' }}"></i></div>
                    <div class="ds-soon-text">
                        @if ($filtered)
                            <h2>Buku digital belum ditemukan</h2>
                            <p>{{ $keyword !== '' ? 'Tidak ada e-book yang cocok dengan “' . \Illuminate\Support\Str::limit($keyword, 30) . '”.' : 'Belum ada e-book di kategori ini.' }} Coba kata kunci lain atau lihat semua buku digital.</p>
                        @else
                            <h2>Koleksi e-book segera hadir</h2>
                            <p>Kami sedang menyiapkan buku-buku digital pilihan. Sementara itu, Anda bisa membuat akun lebih dulu atau melihat koleksi buku cetak kami.</p>
                        @endif
                    </div>
                    <div class="ds-soon-actions">
                        @if ($filtered)
                            <a href="{{ route('digital.index') }}" class="ds-btn ds-btn-primary">Semua buku digital</a>
                        @elseif (!($currentCustomer ?? null))
                            <a href="{{ route('customer.register') }}" class="ds-btn ds-btn-gold"><i class="fas fa-user-plus"></i> Buat akun gratis</a>
                        @endif
                        <a href="{{ url('book') }}" class="ds-btn ds-btn-outline"><i class="fas fa-book"></i> Lihat buku cetak</a>
                    </div>
                </div>

                @if ($printBooks->isNotEmpty())
                    <div class="ds-sec-head">
                        <h2 class="ds-section-title">Buku cetak terbaru</h2>
                        <a href="{{ url('book') }}">Lihat semua <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="ds-grid">
                        @foreach ($printBooks as $p)
                            @php $promo = $p->discount > 0 && $p->discount < $p->price; @endphp
                            <a href="{{ url('product/' . $p->slug) }}" class="ds-card ds-card-print">
                                <span class="ds-cover">
                                    <span class="ds-tag ds-tag-ebook"><i class="fas fa-book"></i> Cetak</span>
                                    <img src="{{ $p->thumbnail ? url('storage/' . $p->thumbnail) : url('assets/images/logo.jpg') }}" alt="Sampul {{ $p->title }}" width="300" height="400" loading="lazy" decoding="async">
                                </span>
                                <div class="ds-body">
                                    <h3>{{ $p->title }}</h3>
                                    <span class="ds-meta">{{ $p->author ? 'oleh ' . $p->author : '' }}</span>
                                    <span class="ds-price"><b>{{ DigitalBook::rupiah($promo ? $p->discount : $p->price) }}</b>@if ($promo)<s>{{ DigitalBook::rupiah($p->price) }}</s>@endif</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            @endif

            {{-- ============ CARA KERJA ============ --}}
            <section class="ds-how" aria-labelledby="howTitle">
                <h2 class="ds-section-title" id="howTitle">Cara membeli buku digital</h2>
                <ol class="ds-steps">
                    @foreach ($steps as $i => [$icon, $title, $desc])
                        <li>
                            <span class="ds-step-ic"><i class="fas {{ $icon }}"></i><em>{{ $i + 1 }}</em></span>
                            <b>{{ $title }}</b>
                            <span>{{ $desc }}</span>
                        </li>
                    @endforeach
                </ol>
            </section>

            {{-- ============ FAQ ============ --}}
            <section class="ds-faq-wrap" aria-labelledby="faqTitle">
                <div class="ds-faq-intro">
                    <h2 class="ds-section-title" id="faqTitle">Pertanyaan umum</h2>
                    <p>Masih ada yang ingin ditanyakan? Tim kami siap membantu.</p>
                    @php $wa = preg_replace('/\D/', '', (string) ($configs?->phone ?? '')); @endphp
                    @if ($wa)
                        <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo, saya ingin bertanya tentang buku digital.') }}" target="_blank" rel="noopener" class="ds-btn ds-btn-wa"><i class="fab fa-whatsapp"></i> Tanya via WhatsApp</a>
                    @endif
                </div>
                <div class="ds-faq">
                    @foreach ($faqs as [$q, $a])
                        <details @if ($loop->first) open @endif>
                            <summary>{{ $q }}<i class="fas fa-plus"></i></summary>
                            <p>{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
