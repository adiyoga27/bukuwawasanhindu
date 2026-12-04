@extends('layouts/guest')
@section('css')
    @php
        $siteName = 'Buku Wawasan Hindu';
        $homeDefaultTitle = 'Buku Wawasan Hindu | Toko Buku Hindu Online Terpercaya';
        $homeDefaultDesc = 'Toko buku Hindu online terpercaya: kitab suci, filsafat, upacara, wariga, hingga budaya Bali. Belanja mudah via WhatsApp, Shopee, Tokopedia, Lazada & TikTok Shop.';
        $homeDefaultKeywords = 'buku Hindu, toko buku Hindu, literatur Hindu, filsafat Hindu, budaya Bali, upakara, wariga, kitab suci Hindu, agama Hindu';
        $homeImage = $configs?->seo_og_image ? url('storage/' . $configs->seo_og_image) : url('assets/images/logo.jpg');
        $homeSameAs = array_values(array_filter([$configs?->facebook, $configs?->instagram, $configs?->youtube, $configs?->tiktok], fn ($v) => $v && str_starts_with($v, 'http')));
        $bookImg = fn ($b) => $b->thumbnail ? url('storage/' . $b->thumbnail) : url('assets/images/logo.jpg');
    @endphp
    @include('partials.seo-meta', [
        'seoTitle' => $configs?->seo_meta_title ?: $homeDefaultTitle,
        'seoDescription' => $configs?->seo_meta_description ?: $homeDefaultDesc,
        'seoKeywords' => $configs?->seo_meta_keywords ?: $homeDefaultKeywords,
        'seoImage' => $homeImage,
        'seoUrl' => url('/'),
        'seoType' => 'website',
        'seoJsonLd' => [
            '@context' => 'https://schema.org',
            '@graph' => array_values(array_filter([
                array_filter([
                    '@type' => 'Organization',
                    '@id' => url('/') . '#organization',
                    'name' => $configs?->app_name ?: $siteName,
                    'url' => url('/'),
                    'logo' => url('assets/images/logo.jpg'),
                    'email' => $configs?->email,
                    'telephone' => $configs?->phone,
                    'address' => $configs?->address ? ['@type' => 'PostalAddress', 'streetAddress' => $configs->address, 'addressCountry' => 'ID'] : null,
                    'sameAs' => $homeSameAs ?: null,
                ]),
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'name' => $siteName,
                    'url' => url('/'),
                    'inLanguage' => 'id-ID',
                    'publisher' => ['@id' => url('/') . '#organization'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => ['@type' => 'EntryPoint', 'urlTemplate' => url('book') . '?search={search_term_string}'],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                $books->isNotEmpty() ? [
                    '@type' => 'ItemList',
                    'name' => 'Buku Hindu Terbaru',
                    'itemListElement' => $books->values()->map(fn ($b, $i) => [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'url' => url('product/' . $b->slug),
                        'name' => $b->title,
                    ])->all(),
                ] : null,
            ])),
        ],
    ])
    <meta name="theme-color" content="#121f5a">
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    @if ($featuredBooks->isNotEmpty())
        <link rel="preload" as="image" href="{{ $bookImg($featuredBooks->first()) }}">
    @endif

    <style>
        .hm {
            --hm-primary: var(--primary, #4f6cec);
            --hm-dark: var(--secondary, #121f5a);
            --hm-accent: var(--accent, #ffd166);
            --hm-text: #1f2433;
            --hm-muted: #6b7280;
            --hm-line: #e8ebf3;
            --hm-soft: #f4f6fc;
            --hm-shadow: 0 12px 36px rgba(18, 31, 90, .09);
            color: var(--hm-text);
            overflow-x: hidden;
        }
        .hm section { padding: 4.5rem 0; }
        .hm-eyebrow { display: inline-flex; align-items: center; gap: .45rem; font-size: .78rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--hm-primary); background: rgba(79, 108, 236, .1); padding: .35rem .85rem; border-radius: 50px; }
        .hm-head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 1rem; margin-bottom: 2rem; }
        .hm-head h2 { font-size: clamp(1.45rem, 2.6vw, 2rem); font-weight: 700; color: var(--hm-dark); margin: .6rem 0 0; }
        .hm-head p { color: var(--hm-muted); margin: .35rem 0 0; max-width: 560px; }
        .hm-link { color: var(--hm-primary); font-weight: 600; text-decoration: none; font-size: .92rem; white-space: nowrap; }
        .hm-link:hover { color: var(--hm-dark); }
        .hm-link i { transition: transform .2s; }
        .hm-link:hover i { transform: translateX(3px); }

        /* ---------- Hero ---------- */
        .hm-hero { position: relative; padding: 4.5rem 0 5rem !important; color: #fff; background: radial-gradient(circle at 85% 15%, rgba(255, 209, 102, .22), transparent 40%), radial-gradient(circle at 10% 90%, rgba(79, 108, 236, .55), transparent 45%), linear-gradient(135deg, #0d1847 0%, #121f5a 45%, #2b3fa8 100%); overflow: hidden; }
        .hm-hero::before { content: ''; position: absolute; inset: 0; background-image: radial-gradient(rgba(255, 255, 255, .08) 1px, transparent 1px); background-size: 22px 22px; mask-image: linear-gradient(to bottom, #000 30%, transparent); }
        .hm-hero .container { position: relative; z-index: 1; }
        .hm-hero .hm-eyebrow { color: var(--hm-accent); background: rgba(255, 209, 102, .14); }
        .hm-hero h1 { font-size: clamp(2rem, 4.6vw, 3.4rem); font-weight: 800; line-height: 1.12; margin: 1.1rem 0 1rem; letter-spacing: -.02em; }
        .hm-hero h1 span { background: linear-gradient(90deg, #ffd166, #ffb347); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hm-hero .lead { color: rgba(255, 255, 255, .82); font-size: 1.08rem; max-width: 540px; }
        .hm-search { display: flex; align-items: center; gap: .4rem; background: #fff; border-radius: 60px; padding: .4rem; max-width: 540px; margin-top: 1.75rem; box-shadow: 0 18px 40px rgba(0, 0, 0, .25); }
        .hm-search i { color: var(--hm-muted); margin-left: 1rem; }
        .hm-search input { flex: 1; border: none; outline: none; padding: .65rem .5rem; font-size: .98rem; min-width: 0; background: transparent; }
        .hm-search button { border: none; border-radius: 50px; padding: .7rem 1.5rem; font-weight: 600; color: var(--hm-dark); background: linear-gradient(135deg, #ffd166, #ffb347); transition: .25s; }
        .hm-search button:hover { filter: brightness(1.05); transform: translateY(-1px); }
        .hm-quick { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.1rem; font-size: .85rem; align-items: center; }
        .hm-quick span { color: rgba(255, 255, 255, .6); }
        .hm-quick a { color: #fff; text-decoration: none; padding: .3rem .8rem; border-radius: 50px; border: 1px solid rgba(255, 255, 255, .25); transition: .2s; }
        .hm-quick a:hover { background: rgba(255, 255, 255, .12); border-color: rgba(255, 255, 255, .5); }
        .hm-stats { display: flex; gap: 2.25rem; margin-top: 2.25rem; }
        .hm-stats b { display: block; font-size: 1.7rem; font-weight: 800; line-height: 1; }
        .hm-stats small { color: rgba(255, 255, 255, .65); font-size: .8rem; }
        .hm-fan { position: relative; height: 430px; }
        .hm-fan a { position: absolute; width: 215px; aspect-ratio: 3 / 4; border-radius: 16px; overflow: hidden; box-shadow: 0 25px 50px rgba(0, 0, 0, .4); transition: transform .4s ease; background: #fff; }
        .hm-fan img { width: 100%; height: 100%; object-fit: cover; }
        .hm-fan a:nth-child(1) { left: 50%; top: 20px; transform: translateX(-50%); z-index: 3; }
        .hm-fan a:nth-child(2) { left: 6%; top: 75px; transform: rotate(-10deg); z-index: 2; }
        .hm-fan a:nth-child(3) { right: 6%; top: 75px; transform: rotate(10deg); z-index: 1; }
        .hm-fan a:nth-child(1):hover { transform: translateX(-50%) translateY(-8px); }
        .hm-fan a:nth-child(2):hover { transform: rotate(-6deg) translateY(-8px); }
        .hm-fan a:nth-child(3):hover { transform: rotate(6deg) translateY(-8px); }
        .hm-float { position: absolute; z-index: 4; background: rgba(255, 255, 255, .96); color: var(--hm-text); border-radius: 14px; padding: .6rem .9rem; font-size: .8rem; box-shadow: 0 12px 30px rgba(0, 0, 0, .2); display: flex; align-items: center; gap: .6rem; animation: hmFloat 4s ease-in-out infinite; }
        .hm-float i { width: 32px; height: 32px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .hm-float.f1 { left: 0; bottom: 40px; } .hm-float.f1 i { background: #e6f7ee; color: #138a4b; }
        .hm-float.f2 { right: 0; top: 10px; animation-delay: -2s; } .hm-float.f2 i { background: #fff4e0; color: #f4a100; }
        @keyframes hmFloat { 50% { transform: translateY(-8px); } }

        /* ---------- Categories ---------- */
        .hm-cats { padding: 0 !important; margin-top: -2.25rem; position: relative; z-index: 2; }
        .hm-cats-box { background: #fff; border-radius: 20px; box-shadow: var(--hm-shadow); padding: 1.1rem; display: flex; gap: .75rem; overflow-x: auto; scrollbar-width: thin; }
        .hm-cat { flex: 0 0 auto; display: flex; align-items: center; gap: .7rem; padding: .65rem 1rem .65rem .65rem; border-radius: 14px; border: 1px solid var(--hm-line); text-decoration: none; color: var(--hm-text); transition: .2s; }
        .hm-cat i { width: 38px; height: 38px; border-radius: 11px; background: var(--hm-soft); color: var(--hm-primary); display: flex; align-items: center; justify-content: center; transition: .2s; }
        .hm-cat b { display: block; font-size: .88rem; font-weight: 600; white-space: nowrap; }
        .hm-cat small { color: var(--hm-muted); font-size: .74rem; }
        .hm-cat:hover { border-color: var(--hm-primary); color: var(--hm-primary); transform: translateY(-2px); }
        .hm-cat:hover i { background: var(--hm-primary); color: #fff; }

        /* ---------- Book cards ---------- */
        .hm-book { display: flex; flex-direction: column; height: 100%; background: #fff; border: 1px solid var(--hm-line); border-radius: 18px; overflow: hidden; transition: .3s; }
        .hm-book:hover { transform: translateY(-6px); box-shadow: var(--hm-shadow); }
        .hm-book-img { position: relative; display: block; aspect-ratio: 3 / 4; background: var(--hm-soft); overflow: hidden; }
        .hm-book-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
        .hm-book:hover .hm-book-img img { transform: scale(1.06); }
        .hm-ribbon { position: absolute; top: 10px; left: 10px; z-index: 1; background: linear-gradient(135deg, #ff5f6d, #ff2e4d); color: #fff; font-size: .72rem; font-weight: 700; padding: .25rem .6rem; border-radius: 50px; }
        .hm-book-body { padding: 1rem 1rem 1.1rem; display: flex; flex-direction: column; flex: 1; }
        .hm-book-cat { font-size: .72rem; font-weight: 600; color: var(--hm-primary); text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .hm-book h3 { font-size: .98rem; font-weight: 600; line-height: 1.35; margin: 0 0 .25rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.65em; }
        .hm-book h3 a { color: var(--hm-text); text-decoration: none; }
        .hm-book h3 a:hover { color: var(--hm-primary); }
        .hm-book-author { font-size: .8rem; color: var(--hm-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .hm-stars { color: #ffb400; font-size: .74rem; margin-top: .45rem; }
        .hm-stars span { color: var(--hm-muted); margin-left: .25rem; }
        .hm-price { margin: .55rem 0 .9rem; display: flex; align-items: baseline; flex-wrap: wrap; gap: .4rem; }
        .hm-price b { font-size: 1.08rem; color: var(--hm-dark); }
        .hm-price s { font-size: .78rem; color: var(--hm-muted); }
        .hm-btn-wa { margin-top: auto; display: flex; align-items: center; justify-content: center; gap: .45rem; width: 100%; border: none; border-radius: 12px; padding: .62rem; font-weight: 600; font-size: .88rem; color: #fff; background: linear-gradient(135deg, #25d366, #128c7e); transition: .25s; }
        .hm-btn-wa:hover { filter: brightness(1.05); box-shadow: 0 8px 18px rgba(37, 211, 102, .3); }

        /* ---------- Quotes ---------- */
        .hm-quotes { background: linear-gradient(180deg, #fffaf0 0%, #fff4dc 100%); position: relative; overflow: hidden; }
        .hm-quotes::before { content: '\201C'; position: absolute; top: -60px; left: 4%; font-family: Georgia, serif; font-size: 22rem; line-height: 1; color: rgba(255, 179, 71, .16); pointer-events: none; }
        .hm-quote-wrap { position: relative; max-width: 860px; margin: 0 auto; text-align: center; }
        /* Semua kutipan ditumpuk di sel grid yang sama -> tinggi = kutipan terpanjang, tombol tidak loncat */
        .hm-quote-stage { display: grid; align-items: center; touch-action: pan-y; }
        .hm-quote { grid-area: 1 / 1; margin: 0; opacity: 0; visibility: hidden; transform: translateY(12px); transition: opacity .5s ease, transform .5s ease, visibility .5s; display: flex; flex-direction: column; justify-content: center; padding: 0 .25rem; }
        .hm-quote.active { opacity: 1; visibility: visible; transform: none; }
        .hm-quote p { font-family: Georgia, 'Times New Roman', serif; font-size: clamp(1.1rem, 2.6vw, 1.85rem); line-height: 1.55; color: #3b2a12; font-style: italic; margin: 0 0 1.2rem; overflow-wrap: anywhere; }
        .hm-quote footer { all: unset; display: block; font-size: .95rem; color: #8a6a2f; }
        .hm-quote cite { font-style: normal; font-weight: 700; color: #5c4214; }
        .hm-quote-ctrl { display: flex; align-items: center; justify-content: center; gap: .9rem; margin: 1.75rem auto 0; max-width: 100%; }
        .hm-qbtn { flex: 0 0 auto; width: 46px; height: 46px; padding: 0; border-radius: 50%; border: 1px solid rgba(138, 106, 47, .28); background: #fff; color: #8a6a2f; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; box-shadow: 0 6px 16px rgba(138, 106, 47, .12); transition: background .2s, color .2s, border-color .2s, transform .2s; }
        .hm-qbtn:hover, .hm-qbtn:focus-visible { background: #ffb347; color: #fff; border-color: #ffb347; transform: translateY(-2px); outline: none; }
        .hm-qbtn:active { transform: scale(.94); }
        .hm-dots { display: flex; align-items: center; flex-wrap: wrap; justify-content: center; gap: .4rem; min-width: 0; }
        .hm-dots button { width: 9px; height: 9px; padding: 0; border-radius: 50px; border: none; background: rgba(138, 106, 47, .25); transition: width .3s, background .3s; }
        .hm-dots button.active { width: 26px; background: #ffb347; }
        .hm-qcount { display: none; min-width: 64px; text-align: center; font-size: .9rem; font-weight: 600; color: #8a6a2f; font-variant-numeric: tabular-nums; }
        .hm-qcount b { color: #5c4214; }
        .hm-qprogress { height: 3px; max-width: 220px; margin: 1rem auto 0; border-radius: 3px; background: rgba(138, 106, 47, .15); overflow: hidden; }
        .hm-qprogress span { display: block; height: 100%; width: 0; background: #ffb347; }
        .hm-qprogress span.run { width: 100%; transition: width 7s linear; }
        /* HP: titik diganti penghitung "3 / 10", tombol di kiri-kanan */
        @media (max-width: 575.98px) {
            .hm-quote-wrap { padding: 0 .25rem; }
            .hm-quote-ctrl { justify-content: space-between; max-width: 280px; }
            .hm-dots { display: none; }
            .hm-qcount { display: block; }
            .hm-qbtn { width: 44px; height: 44px; }
        }
        @media (min-width: 576px) { .hm-quote-ctrl.many .hm-dots { display: none; } .hm-quote-ctrl.many .hm-qcount { display: block; } }
        @media (prefers-reduced-motion: reduce) { .hm-quote, .hm-qprogress span.run { transition: none; } }

        /* ---------- Features ---------- */
        .hm-features { padding: 3.5rem 0 !important; }
        .hm-feat { display: flex; gap: 1rem; align-items: flex-start; padding: 1.4rem; border-radius: 18px; background: #fff; border: 1px solid var(--hm-line); height: 100%; transition: .25s; }
        .hm-feat:hover { box-shadow: var(--hm-shadow); transform: translateY(-3px); }
        .hm-feat i { flex: 0 0 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; color: #fff; background: linear-gradient(135deg, var(--hm-primary), var(--hm-dark)); }
        .hm-feat h3 { font-size: 1rem; font-weight: 600; margin: 0 0 .25rem; }
        .hm-feat p { font-size: .85rem; color: var(--hm-muted); margin: 0; }

        /* ---------- Articles ---------- */
        .hm-articles { background: var(--hm-soft); }
        .hm-art { display: flex; flex-direction: column; height: 100%; background: #fff; border-radius: 18px; overflow: hidden; border: 1px solid var(--hm-line); transition: .3s; text-decoration: none; color: inherit; }
        .hm-art:hover { transform: translateY(-6px); box-shadow: var(--hm-shadow); color: inherit; }
        .hm-art-img { position: relative; aspect-ratio: 16 / 9; background: #e9ecf5; overflow: hidden; }
        .hm-art-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
        .hm-art:hover .hm-art-img img { transform: scale(1.05); }
        .hm-art-img span { position: absolute; left: 12px; top: 12px; background: rgba(255, 255, 255, .95); color: var(--hm-primary); font-size: .72rem; font-weight: 600; padding: .25rem .7rem; border-radius: 50px; }
        .hm-art-body { padding: 1.2rem 1.25rem 1.35rem; display: flex; flex-direction: column; flex: 1; }
        .hm-art-body time { font-size: .78rem; color: var(--hm-muted); }
        .hm-art-body h3 { font-size: 1.05rem; font-weight: 600; line-height: 1.4; margin: .45rem 0 .5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .hm-art-body p { font-size: .87rem; color: var(--hm-muted); margin: 0 0 1rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .hm-art-body .hm-link { margin-top: auto; }

        /* ---------- Testimonials ---------- */
        .hm-testi { background: #fff; border: 1px solid var(--hm-line); border-radius: 18px; padding: 1.5rem; height: 100%; display: flex; flex-direction: column; }
        .hm-testi p { color: #374151; font-size: .92rem; line-height: 1.7; flex: 1; margin: .75rem 0 1.25rem; display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical; overflow: hidden; }
        .hm-testi-user { display: flex; align-items: center; gap: .75rem; }
        .hm-testi-user img, .hm-testi-user .av { width: 44px; height: 44px; border-radius: 50%; object-fit: cover; flex: 0 0 44px; }
        .hm-testi-user .av { background: linear-gradient(135deg, var(--hm-primary), var(--hm-dark)); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; }
        .hm-testi-user b { display: block; font-size: .9rem; }
        .hm-testi-user small { color: var(--hm-muted); font-size: .78rem; }

        /* ---------- About / CTA ---------- */
        .hm-about { border-radius: 26px; padding: 3rem; color: #fff; background: radial-gradient(circle at 90% 10%, rgba(255, 209, 102, .25), transparent 40%), linear-gradient(135deg, #121f5a, #2b3fa8); box-shadow: 0 25px 60px rgba(18, 31, 90, .25); }
        .hm-about h2 { font-size: clamp(1.4rem, 2.6vw, 1.9rem); font-weight: 700; margin-bottom: 1rem; }
        .hm-about p { color: rgba(255, 255, 255, .82); line-height: 1.8; }
        .hm-about .hm-mk { display: inline-flex; align-items: center; gap: .55rem; padding: .6rem 1rem; border-radius: 12px; background: #fff; color: var(--hm-text); text-decoration: none; font-weight: 600; font-size: .88rem; transition: .2s; }
        .hm-about .hm-mk img { width: 22px; height: 22px; object-fit: contain; }
        .hm-about .hm-mk:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(0, 0, 0, .2); }

        /* ---------- Reveal on scroll ---------- */
        .hm-reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .hm-reveal.in { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) { .hm-reveal { opacity: 1; transform: none; } .hm-float { animation: none; } }

        @media (max-width: 991.98px) {
            .hm-hero { padding: 3rem 0 4.5rem !important; text-align: left; }
            .hm-about { padding: 2rem 1.5rem; }
        }
        @media (max-width: 575.98px) {
            .hm section { padding: 3.25rem 0; }
            .hm-search button { padding: .65rem 1rem; }
            .hm-search button span { display: none; }
            .hm-stats { gap: 1.5rem; }
            .hm-stats b { font-size: 1.35rem; }
            .hm-book-body { padding: .8rem; }
            .hm-book h3 { font-size: .9rem; }
            .hm-btn-wa { font-size: .8rem; }
        }
    </style>
@endsection

@section('content')
    @php
        $rupiah = fn ($v) => 'Rp' . number_format((float) $v, 0, ',', '.');
        $topCategories = $categories->sortByDesc('products_count')->take(4);
        $catIcons = ['fa-book', 'fa-om', 'fa-dharmachakra', 'fa-praying-hands', 'fa-scroll', 'fa-feather-alt', 'fa-sun', 'fa-leaf'];
    @endphp

    <div class="hm">
        {{-- ================= HERO ================= --}}
        <section class="hm-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <span class="hm-eyebrow"><i class="fas fa-om"></i> Toko Buku Hindu Online</span>
                        <h1>Jelajahi <span>Wawasan Hindu</span> Lewat Buku Pilihan</h1>
                        <p class="lead">Koleksi buku Hindu lengkap: kitab suci, filsafat, upakara, wariga, hingga budaya Bali.
                            Sebuah buku, sejuta pencerahan.</p>

                        <form action="{{ url('book') }}" method="GET" class="hm-search" role="search">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <label for="hmSearch" class="visually-hidden">Cari buku</label>
                            <input type="search" id="hmSearch" name="search" placeholder="Cari judul buku Hindu..." value="{{ request('search') }}">
                            <button type="submit"><i class="fas fa-arrow-right d-sm-none"></i><span>Cari Buku</span></button>
                        </form>

                        @if ($topCategories->isNotEmpty())
                            <div class="hm-quick">
                                <span>Populer:</span>
                                @foreach ($topCategories as $c)
                                    <a href="{{ url('categories/' . $c->slug) }}">{{ $c->name }}</a>
                                @endforeach
                            </div>
                        @endif

                        <div class="hm-stats">
                            <div><b>{{ $stats['books'] }}+</b><small>Judul buku</small></div>
                            <div><b>{{ $stats['categories'] }}</b><small>Kategori</small></div>
                            <div><b>4</b><small>Marketplace resmi</small></div>
                        </div>
                    </div>

                    @if ($featuredBooks->isNotEmpty())
                        <div class="col-lg-6 d-none d-md-block">
                            <div class="hm-fan">
                                @foreach ($featuredBooks as $fb)
                                    <a href="{{ url('product/' . $fb->slug) }}" title="{{ $fb->title }}">
                                        <img src="{{ $bookImg($fb) }}" alt="Sampul buku {{ $fb->title }}" width="215" height="287"
                                            @if ($loop->first) fetchpriority="high" @endif>
                                    </a>
                                @endforeach
                                <div class="hm-float f1"><i class="fas fa-shield-alt"></i><div><b>100% Original</b><br><small>Buku asli penerbit</small></div></div>
                                <div class="hm-float f2"><i class="fas fa-star"></i><div><b>Terbaru</b><br><small>Koleksi terus bertambah</small></div></div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- ================= CATEGORIES ================= --}}
        @if ($categories->isNotEmpty())
            <section class="hm-cats" aria-label="Kategori buku">
                <div class="container">
                    <nav class="hm-cats-box">
                        @foreach ($categories as $c)
                            <a href="{{ url('categories/' . $c->slug) }}" class="hm-cat">
                                <i class="fas {{ $catIcons[$loop->index % count($catIcons)] }}" aria-hidden="true"></i>
                                <span><b>{{ $c->name }}</b><small>{{ $c->products_count }} buku</small></span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </section>
        @endif

        {{-- ================= LATEST BOOKS ================= --}}
        <section>
            <div class="container">
                <div class="hm-head hm-reveal">
                    <div>
                        <span class="hm-eyebrow"><i class="fas fa-book-open"></i> Koleksi</span>
                        <h2>Buku Hindu Terbaru</h2>
                        <p>Judul-judul terbaru pilihan untuk memperdalam ajaran dan tradisi Hindu.</p>
                    </div>
                    <a href="{{ url('book') }}" class="hm-link">Lihat semua buku <i class="fas fa-arrow-right ms-1"></i></a>
                </div>

                <div class="row g-3 g-md-4">
                    @forelse ($books as $b)
                        @php
                            $final = $b->discount > 0 ? $b->discount : $b->price;
                            $disc = $b->discount > 0 && $b->discount < $b->price && $b->price > 0;
                            $rating = max(0, min(5, (float) $b->rating));
                        @endphp
                        <div class="col-6 col-md-4 col-lg-3 hm-reveal">
                            <article class="hm-book">
                                <a href="{{ url('product/' . $b->slug) }}" class="hm-book-img" tabindex="-1" aria-hidden="true">
                                    @if ($disc)
                                        <span class="hm-ribbon">-{{ round((($b->price - $b->discount) / $b->price) * 100) }}%</span>
                                    @endif
                                    <img src="{{ $bookImg($b) }}" alt="Sampul buku {{ $b->title }}" loading="lazy" width="300" height="400">
                                </a>
                                <div class="hm-book-body">
                                    @if ($b->category)
                                        <div class="hm-book-cat">{{ $b->category->name }}</div>
                                    @endif
                                    <h3><a href="{{ url('product/' . $b->slug) }}">{{ $b->title }}</a></h3>
                                    <div class="hm-book-author">oleh {{ $b->author }}</div>
                                    <div class="hm-stars" aria-label="Rating {{ $rating }} dari 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="{{ $rating >= $i ? 'fas fa-star' : ($rating >= $i - 0.5 ? 'fas fa-star-half-alt' : 'far fa-star') }}"></i>
                                        @endfor
                                        <span>{{ number_format($rating, 1, ',', '.') }}</span>
                                    </div>
                                    <div class="hm-price">
                                        <b>{{ $rupiah($final) }}</b>
                                        @if ($disc)
                                            <s>{{ $rupiah($b->price) }}</s>
                                        @endif
                                    </div>
                                    <button type="button" class="hm-btn-wa js-wa-order" data-book-title="{{ $b->title }}" data-price="{{ $final }}">
                                        <i class="fab fa-whatsapp"></i> Beli Sekarang
                                    </button>
                                </div>
                            </article>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada buku.</p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ================= QUOTES ================= --}}
        @if ($quotes->isNotEmpty())
            <section class="hm-quotes" aria-labelledby="hmQuotesTitle">
                <div class="container">
                    <div class="hm-quote-wrap hm-reveal">
                        <span class="hm-eyebrow" style="color:#b7791f;background:rgba(255,179,71,.18)"><i class="fas fa-quote-left"></i> Kutipan</span>
                        <h2 id="hmQuotesTitle" class="visually-hidden">Kutipan Tulisan</h2>
                        <div class="hm-quote-stage mt-4" id="hmQuoteStage">
                            @foreach ($quotes as $q)
                                <blockquote class="hm-quote {{ $loop->first ? 'active' : '' }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                                    <p>“{{ $q->content }}”</p>
                                    @if ($q->author || $q->source)
                                        <footer>— @if ($q->author)<cite>{{ $q->author }}</cite>@endif{{ $q->author && $q->source ? ', ' : '' }}{{ $q->source }}</footer>
                                    @endif
                                </blockquote>
                            @endforeach
                        </div>
                        @if ($quotes->count() > 1)
                            <div class="hm-quote-ctrl {{ $quotes->count() > 8 ? 'many' : '' }}">
                                <button type="button" class="hm-qbtn" data-dir="-1" aria-label="Kutipan sebelumnya"><i class="fas fa-chevron-left"></i></button>
                                <div class="hm-dots">
                                    @foreach ($quotes as $q)
                                        <button type="button" class="{{ $loop->first ? 'active' : '' }}" data-index="{{ $loop->index }}" aria-label="Kutipan {{ $loop->iteration }}"></button>
                                    @endforeach
                                </div>
                                <div class="hm-qcount" aria-live="polite"><b id="hmQNow">1</b> / {{ $quotes->count() }}</div>
                                <button type="button" class="hm-qbtn" data-dir="1" aria-label="Kutipan berikutnya"><i class="fas fa-chevron-right"></i></button>
                            </div>
                            <div class="hm-qprogress" aria-hidden="true"><span id="hmQBar"></span></div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{-- ================= FEATURES ================= --}}
        <section class="hm-features">
            <div class="container">
                <h2 class="visually-hidden">Kenapa belanja di Buku Wawasan Hindu</h2>
                <div class="row g-3 g-md-4">
                    <div class="col-sm-6 col-lg-3 hm-reveal"><div class="hm-feat"><i class="fas fa-certificate"></i><div><h3>Buku Original</h3><p>Langsung dari penulis & penerbit terpercaya.</p></div></div></div>
                    <div class="col-sm-6 col-lg-3 hm-reveal"><div class="hm-feat"><i class="fas fa-shipping-fast"></i><div><h3>Kirim ke Seluruh Indonesia</h3><p>Dikemas aman dan dikirim cepat.</p></div></div></div>
                    <div class="col-sm-6 col-lg-3 hm-reveal"><div class="hm-feat"><i class="fas fa-store"></i><div><h3>Marketplace Resmi</h3><p>Shopee, Tokopedia, Lazada & TikTok Shop.</p></div></div></div>
                    <div class="col-sm-6 col-lg-3 hm-reveal"><div class="hm-feat"><i class="fab fa-whatsapp"></i><div><h3>Tanya via WhatsApp</h3><p>Bantu pilihkan buku yang sesuai kebutuhan.</p></div></div></div>
                </div>
            </div>
        </section>

        {{-- ================= ARTICLES ================= --}}
        @if ($articles->isNotEmpty())
            <section class="hm-articles">
                <div class="container">
                    <div class="hm-head hm-reveal">
                        <div>
                            <span class="hm-eyebrow"><i class="fas fa-pen-nib"></i> Artikel</span>
                            <h2>Artikel & Wawasan Terbaru</h2>
                            <p>Bacaan ringan seputar ajaran, upacara, dan kehidupan Hindu sehari-hari.</p>
                        </div>
                        <a href="{{ url('articles') }}" class="hm-link">Semua artikel <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                    <div class="row g-4">
                        @foreach ($articles as $art)
                            <div class="col-md-6 col-lg-4 hm-reveal">
                                <a href="{{ url('articles/' . $art->slug) }}" class="hm-art">
                                    <div class="hm-art-img">
                                        <img src="{{ $art->featured_image ? url('storage/' . $art->featured_image) : url('assets/images/logo.jpg') }}"
                                            alt="{{ $art->title }}" loading="lazy" width="400" height="225">
                                        @if ($art->category)
                                            <span>{{ $art->category->name }}</span>
                                        @endif
                                    </div>
                                    <div class="hm-art-body">
                                        <time datetime="{{ $art->created_at->toDateString() }}"><i class="far fa-calendar-alt me-1"></i> {{ $art->created_at->locale('id')->translatedFormat('d F Y') }}</time>
                                        <h3>{{ $art->title }}</h3>
                                        <p>{{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($art->content), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 140) }}</p>
                                        <span class="hm-link">Baca selengkapnya <i class="fas fa-arrow-right ms-1"></i></span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- ================= TESTIMONIALS ================= --}}
        @if ($testimonies->isNotEmpty())
            <section>
                <div class="container">
                    <div class="hm-head hm-reveal">
                        <div>
                            <span class="hm-eyebrow"><i class="fas fa-heart"></i> Testimoni</span>
                            <h2>Kata Pembaca Kami</h2>
                        </div>
                        <a href="{{ url('testimoni') }}" class="hm-link">Semua testimoni <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                    <div class="row g-4">
                        @foreach ($testimonies->take(3) as $t)
                            <div class="col-md-4 hm-reveal">
                                <figure class="hm-testi m-0">
                                    <div class="hm-stars m-0" aria-label="Rating {{ $t->rating }} dari 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="{{ $t->rating >= $i ? 'fas' : 'far' }} fa-star"></i>
                                        @endfor
                                    </div>
                                    <blockquote class="m-0"><p>{{ $t->message }}</p></blockquote>
                                    <figcaption class="hm-testi-user">
                                        @if ($t->photo)
                                            <img src="{{ url('storage/' . $t->photo) }}" alt="Foto {{ $t->name }}" loading="lazy" width="44" height="44">
                                        @else
                                            <span class="av">{{ mb_strtoupper(mb_substr($t->name, 0, 1)) }}</span>
                                        @endif
                                        <span><b>{{ $t->name }}</b>@if ($t->role)<small>{{ $t->role }}</small>@endif</span>
                                    </figcaption>
                                </figure>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- ================= ABOUT / CTA (konten SEO) ================= --}}
        <section class="pt-0">
            <div class="container">
                <div class="hm-about hm-reveal">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <h2>Toko Buku Hindu Online Terpercaya</h2>
                            <p class="mb-0">
                                <strong>Buku Wawasan Hindu</strong> menghadirkan buku-buku Hindu berkualitas untuk umat, pemangku,
                                pelajar, dan siapa saja yang ingin mendalami dharma. Mulai dari kitab suci dan tafsirnya, panduan
                                upakara dan banten, wariga dan dewasa ayu, hingga filsafat, sejarah, dan budaya Hindu Bali serta
                                Nusantara. Pesan dengan mudah melalui WhatsApp atau marketplace favorit Anda.
                            </p>
                        </div>
                        <div class="col-lg-5">
                            <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                                @if ($configs?->shopee)
                                    <a href="{{ $configs->shopee }}" target="_blank" rel="noopener" class="hm-mk"><img src="{{ url('assets/images/shopee.svg') }}" alt="" width="22" height="22"> Shopee</a>
                                @endif
                                @if ($configs?->tokopedia)
                                    <a href="{{ $configs->tokopedia }}" target="_blank" rel="noopener" class="hm-mk"><img src="{{ url('assets/images/tokopedia.svg') }}" alt="" width="22" height="22"> Tokopedia</a>
                                @endif
                                @if ($configs?->lazada)
                                    <a href="{{ $configs->lazada }}" target="_blank" rel="noopener" class="hm-mk"><img src="{{ url('assets/images/lazada.webp') }}" alt="" width="22" height="22"> Lazada</a>
                                @endif
                                @if ($configs?->tiktokshop)
                                    <a href="{{ $configs->tiktokshop }}" target="_blank" rel="noopener" class="hm-mk"><img src="{{ url('assets/images/tiktok.webp') }}" alt="" width="22" height="22"> TikTok Shop</a>
                                @endif
                                <a href="{{ url('book') }}" class="hm-mk" style="background:var(--hm-accent)"><i class="fas fa-book-open"></i> Lihat Katalog</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('js')
    <script>
        (function () {
            // Order via WhatsApp
            var WA_NUMBER = '6287762225026';
            document.querySelectorAll('.js-wa-order').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var title = btn.dataset.bookTitle;
                    var price = parseInt(btn.dataset.price, 10) || 0;
                    var msg = 'Halo, saya tertarik dengan buku "' + title + '" seharga Rp' + price.toLocaleString('id-ID') + '. Apakah masih tersedia?';
                    window.open('https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(msg), '_blank');
                });
            });

            // Slider kutipan
            var stage = document.getElementById('hmQuoteStage');
            if (stage) {
                var quotes = stage.querySelectorAll('.hm-quote');
                var dots = document.querySelectorAll('.hm-dots button');
                var nowEl = document.getElementById('hmQNow'), bar = document.getElementById('hmQBar');
                var cur = 0, timer = null;
                var restartBar = function () { if (!bar) return; bar.classList.remove('run'); void bar.offsetWidth; if (timer) bar.classList.add('run'); };
                var go = function (i) {
                    cur = (i + quotes.length) % quotes.length;
                    quotes.forEach(function (q, n) { q.classList.toggle('active', n === cur); q.setAttribute('aria-hidden', n === cur ? 'false' : 'true'); });
                    dots.forEach(function (d, n) { d.classList.toggle('active', n === cur); });
                    if (nowEl) nowEl.textContent = cur + 1;
                    restartBar();
                };
                var stop = function () { if (timer) clearInterval(timer); timer = null; if (bar) bar.classList.remove('run'); };
                var start = function () { if (quotes.length > 1) { stop(); timer = setInterval(function () { go(cur + 1); }, 7000); restartBar(); } };
                document.querySelectorAll('.hm-quote-ctrl .hm-qbtn').forEach(function (b) {
                    b.addEventListener('click', function () { go(cur + parseInt(b.dataset.dir, 10)); start(); });
                });
                dots.forEach(function (d) { d.addEventListener('click', function () { go(parseInt(d.dataset.index, 10)); start(); }); });
                stage.parentNode.addEventListener('mouseenter', stop);
                stage.parentNode.addEventListener('mouseleave', start);
                var sx = null;
                stage.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
                stage.addEventListener('touchend', function (e) {
                    if (sx === null) return;
                    var dx = e.changedTouches[0].clientX - sx;
                    if (Math.abs(dx) > 40) { go(cur + (dx < 0 ? 1 : -1)); start(); }
                    sx = null;
                });
                start();
            }

            // Animasi muncul saat scroll
            var items = document.querySelectorAll('.hm-reveal');
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
                    });
                }, { rootMargin: '0px 0px -40px 0px' });
                items.forEach(function (el) { io.observe(el); });
            } else {
                items.forEach(function (el) { el.classList.add('in'); });
            }
        })();
    </script>
@endsection
