@extends('layouts.guest')
@php
    $siteName = 'Buku Wawasan Hindu';
    $page = $books->currentPage();
    $baseUrl = $category ? url('categories/' . $category->slug) : url('book');
    $sort = request('sort');
    $sorts = [
        '' => 'Terbaru',
        'promo' => 'Promo / Diskon',
        'price_asc' => 'Harga termurah',
        'price_desc' => 'Harga termahal',
        'rating' => 'Rating tertinggi',
        'title' => 'Judul A–Z',
    ];
    if (!array_key_exists((string) $sort, $sorts)) $sort = '';
    // URL dengan query yang dipertahankan (search & sort), tanpa page
    $qs = function (array $override = []) use ($keyword, $sort) {
        $q = array_filter(array_merge(['search' => $keyword, 'sort' => $sort], $override), fn ($v) => $v !== null && $v !== '');
        return $q ? '?' . http_build_query($q) : '';
    };
    $rupiah = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');
    $bookImg = fn ($b) => $b->thumbnail ? url('storage/' . $b->thumbnail) : url('assets/images/logo.jpg');
    $waNumber = preg_replace('/\D/', '', $configs?->phone ?: '6287762225026');

    if ($category) {
        $heading = 'Buku ' . $category->name;
        $intro = 'Koleksi buku Hindu kategori ' . $category->name . ' pilihan kami. Pesan mudah via WhatsApp atau marketplace favorit Anda.';
        $seoTitle = 'Buku ' . $category->name . ' | Toko Buku Hindu Online - ' . $siteName;
        $seoDesc = 'Jual buku ' . $category->name . ' – ' . $books->total() . ' judul pilihan seputar agama Hindu & budaya Bali. Pesan mudah via WhatsApp, Shopee, Tokopedia, Lazada & TikTok Shop.';
    } else {
        $heading = 'Koleksi Buku Hindu';
        $intro = 'Temukan buku filsafat, upacara, wariga, kitab suci, hingga budaya Bali. Cari judul atau pilih kategori di bawah.';
        $seoTitle = 'Koleksi Buku Hindu Lengkap | ' . $siteName;
        $seoDesc = 'Jelajahi ' . $totalBooks . '+ judul buku Hindu: filsafat, upacara yadnya, wariga, puja mantra, lontar & budaya Bali. Pesan mudah via WhatsApp & marketplace.';
    }
    if ($page > 1) $seoTitle = $heading . ' – Halaman ' . $page . ' | ' . $siteName;
    $canonical = $baseUrl . ($page > 1 ? '?page=' . $page : '');

    $crumbs = [['Beranda', url('/')], ['Koleksi Buku', url('book')]];
    if ($category) $crumbs[] = [$category->name, $baseUrl];
@endphp

@section('css')
    @include('partials.seo-meta', [
        'seoTitle' => $seoTitle,
        'seoDescription' => $seoDesc,
        'seoKeywords' => 'buku Hindu' . ($category ? ', buku ' . $category->name : '') . ', toko buku Hindu, beli buku Hindu online, buku agama Hindu, buku Bali',
        'seoImage' => $books->first() ? $bookImg($books->first()) : url('assets/images/logo.jpg'),
        'seoUrl' => $canonical,
        'seoType' => 'website',
        // hasil pencarian tidak perlu diindeks Google (konten duplikat)
        'seoRobots' => $keyword !== '' ? 'noindex, follow' : null,
        'seoJsonLd' => [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    'name' => $heading,
                    'description' => $seoDesc,
                    'url' => $canonical,
                    'inLanguage' => 'id-ID',
                    'isPartOf' => ['@type' => 'WebSite', 'name' => $siteName, 'url' => url('/')],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]])->all(),
                ],
                [
                    '@type' => 'ItemList',
                    'numberOfItems' => $books->count(),
                    'itemListElement' => $books->values()->map(fn ($b, $i) => ['@type' => 'ListItem', 'position' => $books->firstItem() + $i, 'url' => url('product/' . $b->slug), 'name' => $b->title])->all(),
                ],
            ],
        ],
    ])
    @if ($books->previousPageUrl())
        <link rel="prev" href="{{ $books->previousPageUrl() }}">
    @endif
    @if ($books->nextPageUrl())
        <link rel="next" href="{{ $books->nextPageUrl() }}">
    @endif
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">

    <style>
        .bk { --bk-primary: var(--primary, #4f6cec); --bk-dark: var(--secondary, #121f5a); --bk-text: #1f2433; --bk-muted: #6b7280; --bk-line: #e8ebf3; --bk-soft: #f4f6fc; --bk-shadow: 0 12px 36px rgba(18, 31, 90, .09); color: var(--bk-text); background: #fafbff; }

        /* Hero */
        .bk-hero { position: relative; padding: 3.2rem 0 5.2rem; color: #fff; background: radial-gradient(circle at 85% 10%, rgba(255, 209, 102, .22), transparent 40%), radial-gradient(circle at 5% 100%, rgba(79, 108, 236, .55), transparent 45%), linear-gradient(135deg, #0d1847 0%, #121f5a 45%, #2b3fa8 100%); overflow: hidden; }
        .bk-hero::before { content: ''; position: absolute; inset: 0; background-image: radial-gradient(rgba(255, 255, 255, .08) 1px, transparent 1px); background-size: 22px 22px; mask-image: linear-gradient(to bottom, #000 30%, transparent); }
        .bk-hero .container { position: relative; }
        .bk-crumb { display: flex; flex-wrap: wrap; gap: .4rem; list-style: none; padding: 0; margin: 0 0 1rem; font-size: .84rem; }
        .bk-crumb li { color: rgba(255, 255, 255, .6); }
        .bk-crumb li + li::before { content: '›'; margin-right: .4rem; }
        .bk-crumb a { color: rgba(255, 255, 255, .85); text-decoration: none; }
        .bk-crumb a:hover { color: #ffd166; }
        .bk-hero h1 { font-size: clamp(1.9rem, 4vw, 2.9rem); font-weight: 800; letter-spacing: -.02em; margin: 0 0 .6rem; }
        .bk-hero p { color: rgba(255, 255, 255, .8); max-width: 620px; margin: 0; }
        .bk-search { display: flex; align-items: center; gap: .4rem; background: #fff; border-radius: 60px; padding: .4rem; max-width: 620px; margin-top: 1.6rem; box-shadow: 0 18px 40px rgba(0, 0, 0, .25); }
        .bk-search > i { color: var(--bk-muted); margin-left: 1rem; }
        .bk-search input { flex: 1; border: none; outline: none; padding: .65rem .4rem; min-width: 0; background: transparent; color: var(--bk-text); }
        .bk-search button { border: none; border-radius: 50px; padding: .7rem 1.5rem; font-weight: 600; color: var(--bk-dark); background: linear-gradient(135deg, #ffd166, #ffb347); }
        .bk-search button:hover { filter: brightness(1.05); }

        /* Sidebar kategori */
        .bk-side { position: sticky; top: 96px; margin-top: -2.6rem; z-index: 2; display: flex; flex-direction: column; gap: 1rem; }
        .bk-side-box { background: #fff; border-radius: 20px; box-shadow: var(--bk-shadow); padding: 1.1rem; }
        .bk-side-title { font-size: .95rem; font-weight: 700; color: var(--bk-dark); margin: .2rem .4rem .8rem; display: flex; align-items: center; gap: .5rem; }
        .bk-side-title i { color: var(--bk-primary); }
        .bk-cats { display: flex; flex-direction: column; gap: .2rem; max-height: calc(100vh - 360px); min-height: 220px; overflow-y: auto; scrollbar-width: thin; padding-right: .15rem; }
        .bk-cat { display: flex; align-items: center; justify-content: space-between; gap: .5rem; padding: .6rem .75rem; border-radius: 12px; color: var(--bk-text); font-size: .9rem; font-weight: 500; text-decoration: none; transition: .18s; }
        .bk-cat span { display: flex; align-items: center; gap: .6rem; min-width: 0; }
        .bk-cat span i { width: 16px; text-align: center; font-size: .78rem; color: #b5bdd3; transition: .18s; }
        .bk-cat small { flex: 0 0 auto; font-size: .72rem; color: var(--bk-muted); background: var(--bk-soft); border-radius: 50px; padding: .1rem .5rem; }
        .bk-cat:hover { background: var(--bk-soft); color: var(--bk-primary); }
        .bk-cat:hover span i { color: var(--bk-primary); }
        .bk-cat.active { background: var(--bk-primary); color: #fff; box-shadow: 0 6px 16px rgba(79, 108, 236, .28); }
        .bk-cat.active span i { color: #fff; }
        .bk-cat.active small { background: rgba(255, 255, 255, .22); color: #fff; }
        .bk-side-help { text-align: center; background: linear-gradient(160deg, #fffaf0, #fff1d6); }
        .bk-side-help > i { width: 46px; height: 46px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.4rem; color: #fff; background: linear-gradient(135deg, #25d366, #128c7e); margin-bottom: .6rem; }
        .bk-side-help h2 { font-size: 1rem; font-weight: 700; color: #3b2a12; margin: 0 0 .25rem; }
        .bk-side-help p { font-size: .84rem; color: #7a5c24; margin: 0 0 .85rem; }
        .bk-side-help a { display: block; padding: .6rem; border-radius: 12px; font-weight: 600; font-size: .88rem; color: #fff; background: linear-gradient(135deg, #25d366, #128c7e); text-decoration: none; }
        .bk-side-help a:hover { filter: brightness(1.05); }
        @media (min-width: 992px) { .bk-toolbar { margin-top: 1.25rem; } }

        /* Bar kategori (HP) */
        .bk-bar { margin-top: -2.6rem; position: relative; z-index: 2; }
        .bk-bar-box { background: #fff; border-radius: 20px; box-shadow: var(--bk-shadow); padding: .9rem; }
        .bk-chips { display: flex; gap: .5rem; overflow-x: auto; scrollbar-width: thin; padding-bottom: .15rem; scroll-snap-type: x proximity; }
        .bk-chip { flex: 0 0 auto; scroll-snap-align: start; display: inline-flex; align-items: center; gap: .45rem; padding: .5rem .95rem; border-radius: 50px; border: 1px solid var(--bk-line); background: #fff; color: var(--bk-text); font-size: .88rem; font-weight: 500; text-decoration: none; transition: .2s; white-space: nowrap; }
        .bk-chip small { font-size: .72rem; color: var(--bk-muted); background: var(--bk-soft); border-radius: 50px; padding: .05rem .45rem; }
        .bk-chip:hover { border-color: var(--bk-primary); color: var(--bk-primary); }
        .bk-chip.active { background: var(--bk-primary); border-color: var(--bk-primary); color: #fff; box-shadow: 0 6px 16px rgba(79, 108, 236, .3); }
        .bk-chip.active small { background: rgba(255, 255, 255, .22); color: #fff; }

        /* Toolbar */
        .bk-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; margin: 1.75rem 0 1.25rem; }
        .bk-count { color: var(--bk-muted); font-size: .92rem; }
        .bk-count b { color: var(--bk-text); }
        .bk-pill { display: inline-flex; align-items: center; gap: .35rem; margin-left: .4rem; padding: .2rem .4rem .2rem .7rem; border-radius: 50px; background: rgba(79, 108, 236, .1); color: var(--bk-primary); font-size: .82rem; font-weight: 500; }
        .bk-pill a { display: inline-flex; width: 20px; height: 20px; border-radius: 50%; align-items: center; justify-content: center; background: rgba(79, 108, 236, .18); color: var(--bk-primary); text-decoration: none; font-size: .8rem; }
        .bk-sort { display: flex; align-items: center; gap: .5rem; }
        .bk-sort label { font-size: .88rem; color: var(--bk-muted); white-space: nowrap; margin: 0; }
        .bk-sort select { border: 1px solid var(--bk-line); border-radius: 12px; padding: .5rem 2.2rem .5rem .9rem; font-size: .9rem; background-color: #fff; min-width: 190px; cursor: pointer; }
        .bk-sort select:focus { border-color: var(--bk-primary); box-shadow: 0 0 0 .2rem rgba(79, 108, 236, .15); }

        /* Kartu buku */
        .bk-book { display: flex; flex-direction: column; height: 100%; background: #fff; border: 1px solid var(--bk-line); border-radius: 18px; overflow: hidden; transition: .3s; }
        .bk-book:hover { transform: translateY(-6px); box-shadow: var(--bk-shadow); }
        .bk-book-img { position: relative; display: block; aspect-ratio: 3 / 4; background: var(--bk-soft); overflow: hidden; }
        .bk-book-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
        .bk-book:hover .bk-book-img img { transform: scale(1.06); }
        .bk-ribbon { position: absolute; top: 10px; left: 10px; z-index: 1; background: linear-gradient(135deg, #ff5f6d, #ff2e4d); color: #fff; font-size: .72rem; font-weight: 700; padding: .25rem .6rem; border-radius: 50px; }
        .bk-quick { position: absolute; left: 10px; right: 10px; bottom: 10px; z-index: 1; text-align: center; background: rgba(255, 255, 255, .94); color: var(--bk-dark); font-size: .8rem; font-weight: 600; padding: .5rem; border-radius: 12px; opacity: 0; transform: translateY(8px); transition: .25s; }
        .bk-book:hover .bk-quick { opacity: 1; transform: none; }
        .bk-book-body { padding: 1rem 1rem 1.1rem; display: flex; flex-direction: column; flex: 1; }
        .bk-book-cat { font-size: .7rem; font-weight: 600; color: var(--bk-primary); text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-decoration: none; }
        .bk-book h2 { font-size: .97rem; font-weight: 600; line-height: 1.35; margin: 0 0 .25rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.65em; }
        .bk-book h2 a { color: var(--bk-text); text-decoration: none; }
        .bk-book h2 a:hover { color: var(--bk-primary); }
        .bk-book-meta { font-size: .78rem; color: var(--bk-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .bk-stars { color: #ffb400; font-size: .72rem; margin-top: .45rem; }
        .bk-stars span { color: var(--bk-muted); margin-left: .25rem; }
        .bk-price { margin: .55rem 0 .9rem; display: flex; align-items: baseline; flex-wrap: wrap; gap: .4rem; }
        .bk-price b { font-size: 1.06rem; color: var(--bk-dark); }
        .bk-price s { font-size: .78rem; color: var(--bk-muted); }
        .bk-actions { margin-top: auto; display: flex; gap: .45rem; }
        .bk-btn-wa { flex: 1; display: flex; align-items: center; justify-content: center; gap: .4rem; border: none; border-radius: 12px; padding: .6rem .5rem; font-weight: 600; font-size: .85rem; color: #fff; background: linear-gradient(135deg, #25d366, #128c7e); transition: .25s; }
        .bk-btn-wa:hover { filter: brightness(1.05); box-shadow: 0 8px 18px rgba(37, 211, 102, .3); }
        .bk-btn-detail { flex: 0 0 auto; width: 42px; display: flex; align-items: center; justify-content: center; border-radius: 12px; border: 1px solid var(--bk-line); color: var(--bk-dark); text-decoration: none; transition: .2s; }
        .bk-btn-detail:hover { border-color: var(--bk-primary); color: var(--bk-primary); }

        /* Kosong */
        .bk-empty { text-align: center; padding: 3.5rem 1.5rem; background: #fff; border: 1px dashed #d5dbea; border-radius: 20px; }
        .bk-empty-icon { width: 76px; height: 76px; margin: 0 auto 1rem; border-radius: 22px; background: var(--bk-soft); color: var(--bk-primary); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }
        .bk-empty h2 { font-size: 1.3rem; font-weight: 700; color: var(--bk-dark); }
        .bk-empty p { color: var(--bk-muted); max-width: 460px; margin: .4rem auto 1.25rem; }

        /* Pagination */
        .bk-pages { display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: .4rem; margin: 2.5rem 0 .5rem; list-style: none; padding: 0; }
        .bk-pages a, .bk-pages span { min-width: 42px; height: 42px; padding: 0 .8rem; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; border: 1px solid var(--bk-line); background: #fff; color: var(--bk-text); font-weight: 500; text-decoration: none; transition: .2s; }
        .bk-pages a:hover { border-color: var(--bk-primary); color: var(--bk-primary); }
        .bk-pages .on { background: var(--bk-primary); border-color: var(--bk-primary); color: #fff; }
        .bk-pages .off { opacity: .45; }
        .bk-pages .gap { border: none; background: none; min-width: 20px; padding: 0; }
        .bk-pages-info { text-align: center; color: var(--bk-muted); font-size: .85rem; }

        /* CTA bantuan */
        .bk-help { margin-top: 3.5rem; border-radius: 24px; padding: 2rem; background: linear-gradient(135deg, #fffaf0, #fff1d6); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem; }
        .bk-help h2 { font-size: 1.3rem; font-weight: 700; color: #3b2a12; margin: 0 0 .25rem; }
        .bk-help p { margin: 0; color: #7a5c24; }
        .bk-help a { display: inline-flex; align-items: center; gap: .5rem; padding: .8rem 1.4rem; border-radius: 50px; font-weight: 600; color: #fff; background: linear-gradient(135deg, #25d366, #128c7e); text-decoration: none; box-shadow: 0 10px 22px rgba(37, 211, 102, .3); }

        @media (max-width: 575.98px) {
            .bk-hero { padding: 2.4rem 0 4.6rem; }
            .bk-search button { padding: .65rem 1rem; }
            .bk-sort, .bk-sort select { width: 100%; min-width: 0; }
            .bk-book-body { padding: .8rem .8rem .9rem; }
            .bk-book h2 { font-size: .9rem; }
            .bk-btn-wa span { display: none; }
            .bk-help { padding: 1.5rem; }
        }
        @media (prefers-reduced-motion: reduce) { .bk-book, .bk-book-img img, .bk-quick { transition: none; } }
    </style>
@endsection

@section('content')
    <div class="bk">
        <section class="bk-hero">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="bk-crumb">
                        @foreach ($crumbs as $i => [$label, $href])
                            <li>
                                @if ($i < count($crumbs) - 1)
                                    <a href="{{ $href }}">{{ $label }}</a>
                                @else
                                    <span aria-current="page">{{ $label }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
                <h1>{{ $heading }}</h1>
                <p>{{ $intro }}</p>
                <form class="bk-search" method="GET" action="{{ $baseUrl }}" role="search">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input type="search" name="search" value="{{ $keyword }}" aria-label="Cari buku"
                        placeholder="{{ $category ? 'Cari di kategori ' . $category->name . '...' : 'Cari judul, pengarang, atau topik...' }}">
                    @if ($sort)
                        <input type="hidden" name="sort" value="{{ $sort }}">
                    @endif
                    <button type="submit">Cari</button>
                </form>
            </div>
        </section>

        <div class="container pb-5">
            <div class="row g-4">
                {{-- Sidebar kategori (desktop) --}}
                <aside class="col-lg-3 d-none d-lg-block">
                    <div class="bk-side">
                        <div class="bk-side-box">
                            <h2 class="bk-side-title"><i class="fas fa-layer-group"></i> Kategori Buku</h2>
                            <nav class="bk-cats" aria-label="Kategori buku" id="bkCats">
                                <a href="{{ url('book') . $qs() }}" class="bk-cat {{ $category ? '' : 'active' }}" @if (!$category) aria-current="page" @endif>
                                    <span><i class="fas fa-th-large"></i> Semua Buku</span><small>{{ $totalBooks }}</small>
                                </a>
                                @foreach ($categories as $c)
                                    @continue($c->products_count === 0 && $category?->id !== $c->id)
                                    <a href="{{ url('categories/' . $c->slug) . $qs() }}" class="bk-cat {{ $category?->id === $c->id ? 'active' : '' }}" @if ($category?->id === $c->id) aria-current="page" @endif>
                                        <span><i class="fas fa-bookmark"></i> {{ $c->name }}</span><small>{{ $c->products_count }}</small>
                                    </a>
                                @endforeach
                            </nav>
                        </div>
                        <div class="bk-side-box bk-side-help">
                            <i class="fab fa-whatsapp"></i>
                            <h2>Butuh bantuan?</h2>
                            <p>Tidak menemukan buku yang dicari? Kami bantu carikan.</p>
                            <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo, saya ingin bertanya tentang buku.') }}" target="_blank" rel="noopener">Chat WhatsApp</a>
                        </div>
                    </div>
                </aside>

                <div class="col-lg-9">
                    {{-- Kategori versi HP/tablet: chip geser --}}
                    <div class="bk-bar d-lg-none">
                        <div class="bk-bar-box">
                    <nav class="bk-chips" aria-label="Kategori buku" id="bkChips">
                            <a href="{{ url('book') . $qs() }}" class="bk-chip {{ $category ? '' : 'active' }}">
                                <i class="fas fa-th-large"></i> Semua <small>{{ $totalBooks }}</small>
                            </a>
                            @foreach ($categories as $c)
                                @continue($c->products_count === 0 && $category?->id !== $c->id)
                                <a href="{{ url('categories/' . $c->slug) . $qs() }}" class="bk-chip {{ $category?->id === $c->id ? 'active' : '' }}">
                                    {{ $c->name }} <small>{{ $c->products_count }}</small>
                                </a>
                            @endforeach
                        </nav>
                        </div>
                    </div>

            <div class="bk-toolbar">
                <div class="bk-count">
                    @if ($books->total())
                        Menampilkan <b>{{ $books->firstItem() }}–{{ $books->lastItem() }}</b> dari <b>{{ $books->total() }}</b> buku
                    @else
                        <b>0</b> buku ditemukan
                    @endif
                    @if ($keyword !== '')
                        <span class="bk-pill">“{{ \Illuminate\Support\Str::limit($keyword, 30) }}”
                            <a href="{{ $baseUrl . $qs(['search' => null]) }}" aria-label="Hapus pencarian">&times;</a></span>
                    @endif
                </div>
                <form class="bk-sort" method="GET" action="{{ $baseUrl }}" id="bkSort">
                    @if ($keyword !== '')
                        <input type="hidden" name="search" value="{{ $keyword }}">
                    @endif
                    <label for="bkSortSelect"><i class="fas fa-sort-amount-down"></i> Urutkan</label>
                    <select class="form-select" name="sort" id="bkSortSelect">
                        @foreach ($sorts as $val => $label)
                            <option value="{{ $val }}" @selected($sort === (string) $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <noscript><button type="submit" class="btn btn-primary btn-sm">OK</button></noscript>
                </form>
            </div>

            @if ($books->isEmpty())
                <div class="bk-empty">
                    <div class="bk-empty-icon"><i class="fas fa-book-open"></i></div>
                    @if ($keyword !== '')
                        <h2>Buku “{{ \Illuminate\Support\Str::limit($keyword, 40) }}” belum ditemukan</h2>
                        <p>Coba kata kunci lain yang lebih umum, cek ejaan, atau tanyakan langsung ke kami. Siapa tahu bukunya tersedia.</p>
                    @else
                        <h2>Belum ada buku di kategori ini</h2>
                        <p>Koleksi untuk kategori ini sedang kami siapkan. Lihat kategori lain atau tanyakan ke kami.</p>
                    @endif
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ url('book') }}" class="btn btn-primary rounded-pill px-4"><i class="fas fa-th-large me-1"></i> Lihat semua buku</a>
                        <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo, saya mencari buku ' . ($keyword ?: ($category?->name ?? ''))) }}" target="_blank" rel="noopener" class="btn btn-outline-success rounded-pill px-4"><i class="fab fa-whatsapp me-1"></i> Tanya via WhatsApp</a>
                    </div>
                </div>
            @else
                <div class="row g-3 g-md-4">
                    @foreach ($books as $b)
                        @php
                            $disc = $b->discount > 0 && $b->discount < $b->price;
                            $final = $disc ? $b->discount : $b->price;
                            $rating = (float) ($b->rating ?? 0);
                        @endphp
                        <div class="col-6 col-md-4 col-xxl-3">
                            <article class="bk-book">
                                <a href="{{ url('product/' . $b->slug) }}" class="bk-book-img" tabindex="-1" aria-hidden="true">
                                    @if ($disc)
                                        <span class="bk-ribbon">-{{ round((($b->price - $b->discount) / $b->price) * 100) }}%</span>
                                    @endif
                                    <img src="{{ $bookImg($b) }}" alt="Sampul buku {{ $b->title }}" width="300" height="400"
                                        @if ($loop->index >= 4) loading="lazy" @endif decoding="async">
                                    <span class="bk-quick">Lihat detail buku</span>
                                </a>
                                <div class="bk-book-body">
                                    @if ($b->category && !$category)
                                        <a href="{{ url('categories/' . $b->category->slug) }}" class="bk-book-cat">{{ $b->category->name }}</a>
                                    @endif
                                    <h2><a href="{{ url('product/' . $b->slug) }}">{{ $b->title }}</a></h2>
                                    <div class="bk-book-meta">
                                        {{ $b->author ? 'oleh ' . $b->author : '' }}{{ $b->author && $b->page_count ? ' · ' : '' }}{{ $b->page_count ? $b->page_count . ' hlm' : '' }}
                                    </div>
                                    <div class="bk-stars" aria-label="Rating {{ $rating }} dari 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="{{ $rating >= $i ? 'fas fa-star' : ($rating >= $i - 0.5 ? 'fas fa-star-half-alt' : 'far fa-star') }}"></i>
                                        @endfor
                                        <span>{{ number_format($rating, 1, ',', '.') }}</span>
                                    </div>
                                    <div class="bk-price">
                                        <b>{{ $rupiah($final) }}</b>
                                        @if ($disc)
                                            <s>{{ $rupiah($b->price) }}</s>
                                        @endif
                                    </div>
                                    <div class="bk-actions">
                                        <button type="button" class="bk-btn-wa js-wa-order" data-book-title="{{ $b->title }}" data-price="{{ $final }}" aria-label="Beli {{ $b->title }} via WhatsApp">
                                            <i class="fab fa-whatsapp"></i> <span>Beli</span>
                                        </button>
                                        <a href="{{ url('product/' . $b->slug) }}" class="bk-btn-detail" title="Detail buku" aria-label="Detail {{ $b->title }}"><i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                @if ($books->hasPages())
                    @php
                        $last = $books->lastPage();
                        $window = collect([1, $last])->merge(range(max(1, $page - 1), min($last, $page + 1)))->unique()->sort()->values();
                    @endphp
                    <nav aria-label="Halaman daftar buku">
                        <ul class="bk-pages">
                            <li>
                                @if ($books->onFirstPage())
                                    <span class="off" aria-hidden="true"><i class="fas fa-chevron-left"></i></span>
                                @else
                                    <a href="{{ $books->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"><i class="fas fa-chevron-left"></i></a>
                                @endif
                            </li>
                            @foreach ($window as $i => $n)
                                @if ($i > 0 && $n - $window[$i - 1] > 1)
                                    <li><span class="gap">…</span></li>
                                @endif
                                <li>
                                    @if ($n == $page)
                                        <span class="on" aria-current="page">{{ $n }}</span>
                                    @else
                                        <a href="{{ $books->url($n) }}">{{ $n }}</a>
                                    @endif
                                </li>
                            @endforeach
                            <li>
                                @if ($books->hasMorePages())
                                    <a href="{{ $books->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><i class="fas fa-chevron-right"></i></a>
                                @else
                                    <span class="off" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                                @endif
                            </li>
                        </ul>
                    </nav>
                    <div class="bk-pages-info">Halaman {{ $page }} dari {{ $last }}</div>
                @endif
            @endif
                </div>
            </div>

            <section class="bk-help d-lg-none">
                <div>
                    <h2>Tidak menemukan buku yang dicari?</h2>
                    <p>Tanyakan ke kami lewat WhatsApp. Kami bantu carikan buku yang tepat untuk Anda.</p>
                </div>
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo, saya ingin bertanya tentang buku.') }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Chat WhatsApp</a>
            </section>
        </div>
    </div>
@endsection

@section('js')
    <script>
        (function () {
            // Urutkan otomatis saat pilihan diganti
            var sel = document.getElementById('bkSortSelect');
            if (sel) sel.addEventListener('change', function () { sel.form.submit(); });

            // Geser chip kategori aktif agar terlihat (di HP)
            var chips = document.getElementById('bkChips');
            var active = chips && chips.querySelector('.bk-chip.active');
            if (active && active.offsetLeft > chips.clientWidth - 80) chips.scrollLeft = active.offsetLeft - 16;

            var cats = document.getElementById('bkCats');
            var activeCat = cats && cats.querySelector('.bk-cat.active');
            if (activeCat && activeCat.offsetTop > cats.clientHeight - 40) cats.scrollTop = activeCat.offsetTop - cats.clientHeight / 2;

            // Pesan via WhatsApp
            var WA_NUMBER = @json($waNumber);
            document.querySelectorAll('.js-wa-order').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var price = parseInt(btn.dataset.price, 10) || 0;
                    var msg = 'Halo, saya tertarik dengan buku "' + btn.dataset.bookTitle + '" seharga Rp' + price.toLocaleString('id-ID') + '. Apakah masih tersedia?';
                    window.open('https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(msg), '_blank');
                });
            });
        })();
    </script>
@endsection
