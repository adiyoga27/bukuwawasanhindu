@extends('layouts.guest')
@section('css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $bookUrl = url('product/' . $book->slug);
        $bookImage = $book->thumbnail ? url('storage/' . $book->thumbnail) : url('assets/images/logo.jpg');
        $bookDesc = $book->meta_description ?: \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($book->description), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), 160, '...');
        $bookKeywords = collect([$book->focus_keyword, $book->keyword, 'Buku Wawasan Hindu'])
            ->filter()->flatMap(fn ($k) => explode(',', $k))->map(fn ($k) => trim($k))->filter()->unique()->implode(', ');
        $bookPrice = $book->discount > 0 ? $book->discount : $book->price;
    @endphp
    @include('partials.seo-meta', [
        'seoTitle' => $book->meta_title ?: $book->title . ' | Buku Wawasan Hindu',
        'seoDescription' => $bookDesc,
        'seoKeywords' => $bookKeywords,
        'seoImage' => $bookImage,
        'seoUrl' => $bookUrl,
        'seoType' => 'product',
        'seoJsonLd' => [
            '@context' => 'https://schema.org',
            '@graph' => [
                array_filter([
                    '@type' => 'Book',
                    'name' => $book->title,
                    'url' => $bookUrl,
                    'image' => $bookImage,
                    'description' => $bookDesc,
                    'author' => $book->author ? ['@type' => 'Person', 'name' => $book->author] : null,
                    'genre' => $book->category?->name,
                    'numberOfPages' => $book->page_count ?: null,
                    'inLanguage' => 'id-ID',
                ]),
                array_filter([
                    '@type' => 'Product',
                    'name' => $book->title,
                    'url' => $bookUrl,
                    'image' => $bookImage,
                    'description' => $bookDesc,
                    'category' => $book->category?->name,
                    'brand' => ['@type' => 'Brand', 'name' => 'Buku Wawasan Hindu'],
                    'offers' => [
                        '@type' => 'Offer',
                        'url' => $bookUrl,
                        'priceCurrency' => 'IDR',
                        'price' => (float) $bookPrice,
                        'availability' => $book->is_active ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                        'seller' => ['@type' => 'Organization', 'name' => 'Buku Wawasan Hindu'],
                    ],
                ]),
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => array_values(array_filter([
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Buku', 'item' => url('book')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $book->title, 'item' => $bookUrl],
                    ])),
                ],
            ],
        ],
    ])

    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <style>
        .pd {
            --pd-primary: var(--primary, #4f6cec);
            --pd-dark: var(--secondary, #121f5a);
            --pd-accent: var(--accent, #ffd166);
            --pd-text: #1f2433;
            --pd-muted: #6b7280;
            --pd-line: #e8ebf3;
            --pd-soft: #f4f6fc;
            --pd-radius: 18px;
            --pd-shadow: 0 10px 35px rgba(18, 31, 90, .08);
            color: var(--pd-text);
            padding-bottom: 3rem;
        }

        /* Breadcrumb + search */
        .pd-top { display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; justify-content: space-between; padding: 1.5rem 0 1.25rem; }
        .pd-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem; font-size: .85rem; color: var(--pd-muted); margin: 0; padding: 0; list-style: none; }
        .pd-crumb a { color: var(--pd-muted); text-decoration: none; }
        .pd-crumb a:hover { color: var(--pd-primary); }
        .pd-crumb li + li::before { content: '\f105'; font-family: 'Font Awesome 6 Free'; font-weight: 900; margin-right: .4rem; font-size: .7rem; opacity: .6; }
        .pd-crumb li:last-child { color: var(--pd-text); font-weight: 500; max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .pd-search { position: relative; flex: 0 1 340px; }
        .pd-search input { width: 100%; border: 1px solid var(--pd-line); border-radius: 50px; padding: .6rem 1rem .6rem 2.5rem; font-size: .9rem; background: #fff; transition: var(--transition, .3s); }
        .pd-search input:focus { outline: none; border-color: var(--pd-primary); box-shadow: 0 0 0 4px rgba(79, 108, 236, .12); }
        .pd-search i { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--pd-muted); font-size: .85rem; }

        /* Card shell */
        .pd-card { background: #fff; border-radius: var(--pd-radius); box-shadow: var(--pd-shadow); border: 1px solid var(--pd-line); }
        .pd-main { padding: 1.75rem; }

        /* Gallery */
        .pd-gallery { position: sticky; top: 90px; }
        .pd-stage { position: relative; aspect-ratio: 3 / 4; border-radius: 16px; overflow: hidden; background: radial-gradient(circle at 30% 20%, #eef2ff, #f7f8fc 60%); display: flex; align-items: center; justify-content: center; cursor: zoom-in; }
        .pd-stage img { width: 100%; height: 100%; object-fit: contain; padding: 1.25rem; transition: opacity .25s ease, transform .4s ease; filter: drop-shadow(0 14px 22px rgba(18, 31, 90, .18)); }
        .pd-stage:hover img { transform: scale(1.03); }
        .pd-stage img.is-fading { opacity: 0; }
        .pd-ribbon { position: absolute; top: 14px; left: 14px; background: linear-gradient(135deg, #ff5f6d, #ff2e4d); color: #fff; font-weight: 700; font-size: .8rem; padding: .35rem .75rem; border-radius: 50px; box-shadow: 0 6px 14px rgba(255, 46, 77, .35); z-index: 2; }
        .pd-nav { position: absolute; top: 50%; transform: translateY(-50%); width: 38px; height: 38px; border-radius: 50%; border: none; background: rgba(255, 255, 255, .92); color: var(--pd-dark); box-shadow: 0 4px 12px rgba(0, 0, 0, .12); display: flex; align-items: center; justify-content: center; opacity: 0; transition: .25s; z-index: 2; }
        .pd-nav.prev { left: 12px; } .pd-nav.next { right: 12px; }
        .pd-stage:hover .pd-nav { opacity: 1; }
        .pd-counter { position: absolute; bottom: 12px; right: 12px; background: rgba(18, 31, 90, .75); color: #fff; font-size: .72rem; padding: .2rem .6rem; border-radius: 50px; z-index: 2; }
        .pd-thumbs { display: flex; gap: .6rem; margin-top: .9rem; overflow-x: auto; padding-bottom: .25rem; scrollbar-width: thin; }
        .pd-thumb { flex: 0 0 68px; height: 84px; border-radius: 12px; border: 2px solid transparent; background: var(--pd-soft); padding: 4px; cursor: pointer; transition: .2s; }
        .pd-thumb img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }
        .pd-thumb:hover { border-color: rgba(79, 108, 236, .4); }
        .pd-thumb.active { border-color: var(--pd-primary); box-shadow: 0 4px 12px rgba(79, 108, 236, .25); }

        /* Info */
        .pd-chip { display: inline-flex; align-items: center; gap: .4rem; font-size: .78rem; font-weight: 600; padding: .3rem .8rem; border-radius: 50px; background: rgba(79, 108, 236, .1); color: var(--pd-primary); text-decoration: none; }
        .pd-chip:hover { background: rgba(79, 108, 236, .18); color: var(--pd-primary); }
        .pd-title { font-size: clamp(1.5rem, 2.6vw, 2.15rem); font-weight: 700; line-height: 1.25; margin: .8rem 0 .5rem; color: var(--pd-dark); }
        .pd-author { color: var(--pd-muted); font-size: .95rem; margin-bottom: 1rem; }
        .pd-author strong { color: var(--pd-text); font-weight: 600; }
        .pd-meta-row { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem 1.25rem; padding-bottom: 1.25rem; border-bottom: 1px dashed var(--pd-line); }
        .pd-stars { color: #ffb400; font-size: .9rem; letter-spacing: 1px; }
        .pd-stars span { color: var(--pd-text); font-weight: 600; margin-left: .35rem; letter-spacing: 0; }
        .pd-stock { display: inline-flex; align-items: center; gap: .4rem; font-size: .82rem; font-weight: 600; padding: .25rem .7rem; border-radius: 50px; }
        .pd-stock::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: currentColor; }
        .pd-stock.in { color: #138a4b; background: #e6f7ee; }
        .pd-stock.low { color: #b26a00; background: #fff4e0; }
        .pd-stock.out { color: #c62828; background: #fdecec; }

        .pd-price { margin: 1.4rem 0; padding: 1.1rem 1.25rem; border-radius: 16px; background: linear-gradient(135deg, rgba(79, 108, 236, .08), rgba(255, 209, 102, .15)); }
        .pd-price-now { font-size: clamp(1.7rem, 3vw, 2.2rem); font-weight: 800; color: var(--pd-dark); line-height: 1; }
        .pd-price-old { color: var(--pd-muted); text-decoration: line-through; font-size: 1rem; }
        .pd-save { display: inline-block; font-size: .78rem; font-weight: 700; color: #c62828; background: #fff; border-radius: 50px; padding: .2rem .65rem; box-shadow: 0 2px 8px rgba(198, 40, 40, .12); }

        .pd-specs { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: .75rem; margin-bottom: 1.5rem; }
        .pd-spec { display: flex; align-items: center; gap: .7rem; padding: .75rem .9rem; border: 1px solid var(--pd-line); border-radius: 14px; background: #fff; }
        .pd-spec i { width: 36px; height: 36px; flex: 0 0 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: var(--pd-soft); color: var(--pd-primary); }
        .pd-spec small { display: block; color: var(--pd-muted); font-size: .72rem; line-height: 1.2; }
        .pd-spec b { display: block; font-size: .88rem; font-weight: 600; line-height: 1.3; overflow-wrap: anywhere; }

        .pd-cta { display: flex; align-items: center; justify-content: center; gap: .6rem; width: 100%; border: none; border-radius: 14px; padding: .95rem 1rem; font-weight: 600; font-size: 1rem; color: #fff; background: linear-gradient(135deg, #25d366, #128c7e); box-shadow: 0 10px 22px rgba(37, 211, 102, .3); transition: .25s; }
        .pd-cta:hover { transform: translateY(-2px); box-shadow: 0 14px 28px rgba(37, 211, 102, .38); color: #fff; }
        .pd-section-label { font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--pd-muted); margin: 1.4rem 0 .7rem; }
        .pd-markets { display: grid; grid-template-columns: repeat(2, 1fr); gap: .6rem; }
        .pd-market { display: flex; align-items: center; gap: .6rem; padding: .65rem .8rem; border: 1px solid var(--pd-line); border-radius: 12px; text-decoration: none; color: var(--pd-text); font-weight: 500; font-size: .88rem; background: #fff; transition: .2s; }
        .pd-market img { width: 28px; height: 28px; object-fit: contain; }
        .pd-market i { margin-left: auto; font-size: .7rem; color: var(--pd-muted); transition: .2s; }
        .pd-market:hover { border-color: var(--pd-primary); color: var(--pd-primary); transform: translateY(-2px); box-shadow: 0 6px 16px rgba(79, 108, 236, .12); }
        .pd-market:hover i { color: var(--pd-primary); transform: translateX(2px); }

        .pd-share { display: flex; align-items: center; gap: .5rem; margin-top: 1.4rem; font-size: .85rem; color: var(--pd-muted); }
        .pd-share a, .pd-share button { width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--pd-line); background: #fff; color: var(--pd-dark); display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: .2s; }
        .pd-share a:hover, .pd-share button:hover { background: var(--pd-primary); border-color: var(--pd-primary); color: #fff; }

        /* Description */
        .pd-desc { padding: 1.75rem; margin-top: 1.5rem; }
        .pd-desc h2.pd-h { font-size: 1.2rem; font-weight: 700; color: var(--pd-dark); margin-bottom: 1rem; display: flex; align-items: center; gap: .6rem; }
        .pd-h::before { content: ''; width: 5px; height: 22px; border-radius: 4px; background: linear-gradient(var(--pd-primary), var(--pd-accent)); }
        .pd-prose { line-height: 1.85; color: #374151; position: relative; overflow: hidden; transition: max-height .4s ease; overflow-wrap: anywhere; }
        .pd-prose img { max-width: 100%; height: auto; border-radius: 12px; }
        .pd-prose table { width: 100%; }
        .pd-prose.is-collapsed { max-height: 360px; }
        .pd-prose.is-collapsed::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 110px; background: linear-gradient(rgba(255, 255, 255, 0), #fff); }
        .pd-more { border: none; background: var(--pd-soft); color: var(--pd-primary); font-weight: 600; font-size: .88rem; border-radius: 50px; padding: .5rem 1.2rem; margin-top: .75rem; }
        .pd-tags { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px dashed var(--pd-line); }
        .pd-tag { font-size: .8rem; padding: .3rem .8rem; border-radius: 50px; background: var(--pd-soft); color: var(--pd-muted); text-decoration: none; }
        .pd-tag:hover { background: rgba(79, 108, 236, .12); color: var(--pd-primary); }

        /* Related */
        .pd-related { margin-top: 3rem; }
        .pd-related-head { display: flex; align-items: end; justify-content: space-between; margin-bottom: 1.25rem; }
        .pd-related-head h2 { font-size: 1.35rem; font-weight: 700; color: var(--pd-dark); margin: 0; }
        .pd-related-head a { font-size: .88rem; color: var(--pd-primary); text-decoration: none; font-weight: 600; }
        .pd-rcard { display: block; height: 100%; text-decoration: none; color: inherit; background: #fff; border: 1px solid var(--pd-line); border-radius: 16px; overflow: hidden; transition: .3s; }
        .pd-rcard:hover { transform: translateY(-6px); box-shadow: var(--pd-shadow); color: inherit; }
        .pd-rimg { aspect-ratio: 3 / 4; background: var(--pd-soft); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
        .pd-rimg img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
        .pd-rcard:hover .pd-rimg img { transform: scale(1.06); }
        .pd-rimg .pd-ribbon { top: 10px; left: 10px; font-size: .7rem; padding: .25rem .6rem; }
        .pd-rbody { padding: .9rem 1rem 1.1rem; }
        .pd-rtitle { font-size: .95rem; font-weight: 600; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.6em; margin-bottom: .25rem; }
        .pd-rauthor { font-size: .78rem; color: var(--pd-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .pd-rprice { margin-top: .6rem; display: flex; align-items: baseline; gap: .45rem; flex-wrap: wrap; }
        .pd-rprice b { color: var(--pd-dark); font-size: 1rem; }
        .pd-rprice s { color: var(--pd-muted); font-size: .78rem; }

        /* Lightbox */
        .pd-lightbox .modal-content { background: transparent; border: none; }
        .pd-lightbox img { max-height: 85vh; object-fit: contain; border-radius: 12px; }

        /* Mobile sticky bar */
        .pd-sticky { position: fixed; left: 0; right: 0; bottom: 0; z-index: 1030; background: rgba(255, 255, 255, .96); backdrop-filter: blur(10px); border-top: 1px solid var(--pd-line); padding: .7rem 1rem calc(.7rem + env(safe-area-inset-bottom)); display: none; align-items: center; gap: .9rem; box-shadow: 0 -6px 20px rgba(0, 0, 0, .06); transform: translateY(100%); transition: transform .3s; }
        .pd-sticky.show { transform: translateY(0); }
        .pd-sticky .pd-cta { padding: .7rem 1rem; font-size: .92rem; width: auto; flex: 1; }
        .pd-sticky-price small { display: block; font-size: .7rem; color: var(--pd-muted); line-height: 1; }
        .pd-sticky-price b { font-size: 1.1rem; color: var(--pd-dark); }

        @media (max-width: 991.98px) {
            .pd-gallery { position: static; margin-bottom: 1.5rem; }
            .pd-sticky { display: flex; }
            .pd { padding-bottom: 6rem; }
            .whatsapp-float { bottom: 90px !important; }
        }
        @media (max-width: 575.98px) {
            .pd-main, .pd-desc { padding: 1.15rem; }
            .pd-search { flex-basis: 100%; }
            .pd-markets { grid-template-columns: 1fr; }
            .pd-nav { opacity: 1; width: 32px; height: 32px; }
        }
    </style>
@endsection

@section('content')
    @php
        $images = collect([$book->thumbnail])
            ->merge($book->galleries->pluck('image_path'))
            ->filter()
            ->map(fn ($path) => Storage::url($path))
            ->values();
        if ($images->isEmpty()) {
            $images = collect([url('assets/images/logo.jpg')]);
        }

        $finalPrice = $book->discount > 0 ? $book->discount : $book->price;
        $hasDiscount = $book->discount > 0 && $book->discount < $book->price && $book->price > 0;
        $discountPct = $hasDiscount ? round((($book->price - $book->discount) / $book->price) * 100) : 0;
        $saving = $hasDiscount ? $book->price - $book->discount : 0;

        $stock = (int) $book->getCountStock();
        $stockState = $stock <= 0 ? 'out' : ($stock <= 5 ? 'low' : 'in');
        $stockLabel = $stock <= 0 ? 'Stok habis' : ($stock <= 5 ? 'Sisa ' . $stock . ' pcs' : 'Stok tersedia · ' . $stock . ' pcs');

        $rating = max(0, min(5, (float) $book->rating));
        $tags = collect(explode(',', (string) $book->keyword))->map(fn ($t) => trim($t))->filter()->unique();

        $markets = collect([
            ['url' => $book->shopee, 'name' => 'Shopee', 'logo' => 'shopee.svg'],
            ['url' => $book->tokopedia, 'name' => 'Tokopedia', 'logo' => 'tokopedia.svg'],
            ['url' => $book->lazada, 'name' => 'Lazada', 'logo' => 'lazada.webp'],
            ['url' => $book->tiktokshop, 'name' => 'TikTok Shop', 'logo' => 'tiktok.webp'],
        ])->filter(fn ($m) => is_string($m['url']) && preg_match('#^https?://#i', trim($m['url'])));

        $shareUrl = url('product/' . $book->slug);
        $rupiah = fn ($v) => 'Rp' . number_format((float) $v, 0, ',', '.');
    @endphp

    <div class="pd">
        <div class="container">
            <div class="pd-top">
                <ol class="pd-crumb" aria-label="breadcrumb">
                    <li><a href="{{ url('/') }}"><i class="fas fa-home"></i> Beranda</a></li>
                    <li><a href="{{ url('book') }}">Buku</a></li>
                    @if ($book->category)
                        <li><a href="{{ url('categories/' . $book->category->slug) }}">{{ $book->category->name }}</a></li>
                    @endif
                    <li aria-current="page">{{ $book->title }}</li>
                </ol>
                <form action="{{ url('book') }}" method="GET" class="pd-search" role="search">
                    <i class="fas fa-search"></i>
                    <input type="search" name="search" placeholder="Cari buku Hindu..." value="{{ request('search') }}" aria-label="Cari buku">
                </form>
            </div>

            <div class="pd-card pd-main">
                <div class="row g-4 g-xl-5">
                    {{-- Gallery --}}
                    <div class="col-lg-5">
                        <div class="pd-gallery">
                            <div class="pd-stage" id="pdStage">
                                @if ($hasDiscount)
                                    <span class="pd-ribbon">-{{ $discountPct }}%</span>
                                @endif
                                <img src="{{ $images[0] }}" alt="{{ $book->title }}" id="pdMainImg" fetchpriority="high">
                                @if ($images->count() > 1)
                                    <button type="button" class="pd-nav prev" data-dir="-1" aria-label="Gambar sebelumnya"><i class="fas fa-chevron-left"></i></button>
                                    <button type="button" class="pd-nav next" data-dir="1" aria-label="Gambar berikutnya"><i class="fas fa-chevron-right"></i></button>
                                    <span class="pd-counter"><span id="pdIdx">1</span> / {{ $images->count() }}</span>
                                @endif
                            </div>
                            @if ($images->count() > 1)
                                <div class="pd-thumbs">
                                    @foreach ($images as $i => $img)
                                        <button type="button" class="pd-thumb {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}" aria-label="Lihat gambar {{ $i + 1 }}">
                                            <img src="{{ $img }}" alt="{{ $book->title }} - gambar {{ $i + 1 }}" loading="lazy">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Info --}}
                    <div class="col-lg-7">
                        @if ($book->category)
                            <a href="{{ url('categories/' . $book->category->slug) }}" class="pd-chip"><i class="fas fa-bookmark"></i> {{ $book->category->name }}</a>
                        @endif
                        <h1 class="pd-title">{{ $book->title }}</h1>
                        <p class="pd-author"><i class="fas fa-feather-alt me-1"></i> oleh <strong>{{ $book->author }}</strong></p>

                        <div class="pd-meta-row">
                            <div class="pd-stars" aria-label="Rating {{ $rating }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($rating >= $i)
                                        <i class="fas fa-star"></i>
                                    @elseif ($rating >= $i - 0.5)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                                <span>{{ rtrim(rtrim(number_format($rating, 1, ',', '.'), '0'), ',') }}</span>
                            </div>
                            <span class="pd-stock {{ $stockState }}">{{ $stockLabel }}</span>
                        </div>

                        <div class="pd-price">
                            <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3">
                                <span class="pd-price-now">{{ $rupiah($finalPrice) }}</span>
                                @if ($hasDiscount)
                                    <span class="pd-price-old">{{ $rupiah($book->price) }}</span>
                                    <span class="pd-save">Hemat {{ $rupiah($saving) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="pd-specs">
                            <div class="pd-spec"><i class="fas fa-user-edit"></i><div><small>Pengarang</small><b>{{ $book->author }}</b></div></div>
                            @if ($book->page_count)
                                <div class="pd-spec"><i class="fas fa-file-alt"></i><div><small>Tebal Halaman</small><b>{{ number_format($book->page_count, 0, ',', '.') }} halaman</b></div></div>
                            @endif
                            @if ($book->category)
                                <div class="pd-spec"><i class="fas fa-layer-group"></i><div><small>Kategori</small><b>{{ $book->category->name }}</b></div></div>
                            @endif
                            <div class="pd-spec"><i class="fas fa-box-open"></i><div><small>Stok</small><b>{{ $stock > 0 ? $stock . ' pcs' : 'Habis' }}</b></div></div>
                        </div>

                        <button type="button" class="pd-cta" id="add-to-whatsapp"
                            data-book-id="{{ $book->id }}"
                            data-book-title="{{ $book->title }}"
                            data-price="{{ $finalPrice }}">
                            <i class="fab fa-whatsapp fa-lg"></i> Pesan via WhatsApp
                        </button>

                        @if ($markets->isNotEmpty())
                            <div class="pd-section-label">Atau beli di marketplace</div>
                            <div class="pd-markets">
                                @foreach ($markets as $m)
                                    <a href="{{ $m['url'] }}" target="_blank" rel="noopener nofollow" class="pd-market">
                                        <img src="{{ url('assets/images/' . $m['logo']) }}" alt="{{ $m['name'] }}" loading="lazy">
                                        <span>{{ $m['name'] }}</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <div class="pd-share">
                            <span class="me-1">Bagikan:</span>
                            <a href="https://wa.me/?text={{ urlencode($book->title . ' - ' . $shareUrl) }}" target="_blank" rel="noopener" aria-label="Bagikan ke WhatsApp"><i class="fab fa-whatsapp"></i></a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="Bagikan ke Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($book->title) }}" target="_blank" rel="noopener" aria-label="Bagikan ke X"><i class="fab fa-twitter"></i></a>
                            <button type="button" id="pdCopy" data-url="{{ $shareUrl }}" aria-label="Salin link"><i class="fas fa-link"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="pd-card pd-desc">
                <h2 class="pd-h">Deskripsi Buku</h2>
                <div class="pd-prose" id="pdProse">{!! $book->description !!}</div>
                <button type="button" class="pd-more d-none" id="pdMore">Baca selengkapnya <i class="fas fa-chevron-down ms-1"></i></button>

                @if ($tags->isNotEmpty())
                    <div class="pd-tags">
                        @foreach ($tags as $tag)
                            <a href="{{ url('book') }}?search={{ urlencode($tag) }}" class="pd-tag">#{{ $tag }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Related --}}
            @if ($relatedBooks->isNotEmpty())
                <section class="pd-related">
                    <div class="pd-related-head">
                        <h2>Buku Lainnya</h2>
                        <a href="{{ $book->category ? url('categories/' . $book->category->slug) : url('book') }}">Lihat semua <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                    <div class="row g-3 g-md-4">
                        @foreach ($relatedBooks as $rb)
                            @php
                                $rbFinal = $rb->discount > 0 ? $rb->discount : $rb->price;
                                $rbDisc = $rb->discount > 0 && $rb->discount < $rb->price && $rb->price > 0;
                            @endphp
                            <div class="col-6 col-md-4">
                                <a href="{{ url('product/' . $rb->slug) }}" class="pd-rcard">
                                    <div class="pd-rimg">
                                        @if ($rbDisc)
                                            <span class="pd-ribbon">-{{ round((($rb->price - $rb->discount) / $rb->price) * 100) }}%</span>
                                        @endif
                                        <img src="{{ $rb->thumbnail ? Storage::url($rb->thumbnail) : url('assets/images/logo.jpg') }}" alt="{{ $rb->title }}" loading="lazy">
                                    </div>
                                    <div class="pd-rbody">
                                        <div class="pd-rtitle">{{ $rb->title }}</div>
                                        <div class="pd-rauthor">{{ $rb->author }}</div>
                                        <div class="pd-rprice">
                                            <b>{{ $rupiah($rbFinal) }}</b>
                                            @if ($rbDisc)
                                                <s>{{ $rupiah($rb->price) }}</s>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>

    {{-- Lightbox --}}
    <div class="modal fade pd-lightbox" id="pdLightbox" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <button type="button" class="btn-close btn-close-white ms-auto mb-2" data-bs-dismiss="modal" aria-label="Tutup"></button>
                <img src="" alt="{{ $book->title }}" id="pdLightboxImg" class="w-100">
            </div>
        </div>
    </div>

    {{-- Mobile sticky bar --}}
    <div class="pd-sticky" id="pdSticky">
        <div class="pd-sticky-price">
            <small>Harga</small>
            <b>{{ $rupiah($finalPrice) }}</b>
        </div>
        <button type="button" class="pd-cta" id="pdStickyWa"><i class="fab fa-whatsapp"></i> Pesan Sekarang</button>
    </div>
@endsection

@section('js')
    <script>
        (function () {
            var images = @json($images->values());
            var current = 0;
            var mainImg = document.getElementById('pdMainImg');
            var stage = document.getElementById('pdStage');
            var thumbs = document.querySelectorAll('.pd-thumb');
            var idx = document.getElementById('pdIdx');

            function show(i) {
                if (!images.length) return;
                current = (i + images.length) % images.length;
                mainImg.classList.add('is-fading');
                setTimeout(function () {
                    mainImg.src = images[current];
                    mainImg.classList.remove('is-fading');
                }, 150);
                thumbs.forEach(function (t, n) { t.classList.toggle('active', n === current); });
                if (idx) idx.textContent = current + 1;
                if (thumbs[current] && thumbs[current].scrollIntoView) thumbs[current].scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
            }

            thumbs.forEach(function (t) {
                t.addEventListener('click', function () { show(parseInt(t.dataset.index, 10)); });
            });
            document.querySelectorAll('.pd-nav').forEach(function (b) {
                b.addEventListener('click', function (e) { e.stopPropagation(); show(current + parseInt(b.dataset.dir, 10)); });
            });

            // Swipe di HP
            var startX = null;
            stage.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
            stage.addEventListener('touchend', function (e) {
                if (startX === null || images.length < 2) return;
                var dx = e.changedTouches[0].clientX - startX;
                if (Math.abs(dx) > 40) show(current + (dx < 0 ? 1 : -1));
                startX = null;
            });

            // Lightbox / zoom
            stage.addEventListener('click', function () {
                if (!window.bootstrap) return;
                document.getElementById('pdLightboxImg').src = images[current];
                bootstrap.Modal.getOrCreateInstance(document.getElementById('pdLightbox')).show();
            });

            // Deskripsi: baca selengkapnya
            var prose = document.getElementById('pdProse');
            var more = document.getElementById('pdMore');
            if (prose.scrollHeight > 460) {
                prose.classList.add('is-collapsed');
                more.classList.remove('d-none');
                more.addEventListener('click', function () {
                    var collapsed = prose.classList.toggle('is-collapsed');
                    more.innerHTML = collapsed
                        ? 'Baca selengkapnya <i class="fas fa-chevron-down ms-1"></i>'
                        : 'Tutup <i class="fas fa-chevron-up ms-1"></i>';
                    if (collapsed) prose.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            }

            // Salin link
            var copyBtn = document.getElementById('pdCopy');
            copyBtn.addEventListener('click', function () {
                var url = copyBtn.dataset.url;
                var done = function () {
                    copyBtn.innerHTML = '<i class="fas fa-check"></i>';
                    setTimeout(function () { copyBtn.innerHTML = '<i class="fas fa-link"></i>'; }, 1500);
                };
                if (navigator.clipboard) navigator.clipboard.writeText(url).then(done);
                else { window.prompt('Salin link:', url); }
            });

            // Sticky bar HP: tampil setelah tombol utama terlewati
            var sticky = document.getElementById('pdSticky');
            var mainCta = document.getElementById('add-to-whatsapp');
            document.getElementById('pdStickyWa').addEventListener('click', function () { mainCta.click(); });
            if ('IntersectionObserver' in window) {
                new IntersectionObserver(function (entries) {
                    sticky.classList.toggle('show', !entries[0].isIntersecting && entries[0].boundingClientRect.top < 0);
                }).observe(mainCta);
            } else {
                sticky.classList.add('show');
            }
        })();
    </script>
@endsection
