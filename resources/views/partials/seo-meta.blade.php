{{--
    Meta tag SEO untuk halaman publik.
    Parameter: $seoTitle, $seoDescription, $seoKeywords (opsional), $seoImage (URL absolut, opsional),
               $seoUrl (canonical), $seoType ('website'|'product'|'article'), $seoJsonLd (array, opsional)
--}}
@php
    $seoSiteName = 'Buku Wawasan Hindu';
    $seoDescription = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($seoDescription ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    $seoUrl = $seoUrl ?? url()->current();
    $seoType = $seoType ?? 'website';
@endphp
    <title>{{ $seoTitle }}</title>
    <meta name="title" content="{{ $seoTitle }}">
    <meta name="description" content="{{ $seoDescription }}">
    @if (!empty($seoKeywords))
        <meta name="keywords" content="{{ $seoKeywords }}">
    @endif
    <meta name="author" content="{{ $seoSiteName }}">
    <meta name="robots" content="{{ $seoRobots ?? 'index, follow, max-image-preview:large' }}">
    <meta name="language" content="id">
    <link rel="canonical" href="{{ $seoUrl }}">

    {{-- Open Graph / Facebook / WhatsApp --}}
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $seoSiteName }}">
    <meta property="og:type" content="{{ $seoType === 'article' ? 'article' : ($seoType === 'product' ? 'product' : 'website') }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    @if (!empty($seoImage))
        <meta property="og:image" content="{{ $seoImage }}">
        <meta property="og:image:alt" content="{{ $seoTitle }}">
    @endif

    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $seoUrl }}">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    @if (!empty($seoImage))
        <meta name="twitter:image" content="{{ $seoImage }}">
    @endif

    @if (!empty($seoJsonLd))
        <script type="application/ld+json">{!! json_encode($seoJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @endif
