@extends('layouts.guest')
@php
    $all = collect($groups)->pluck('items')->flatten(1)->all();
    $wa = preg_replace('/\D/', '', (string) ($configs?->phone ?? ''));
@endphp
@section('css')
    @include('partials.seo-meta', [
        'seoTitle' => 'FAQ – Pertanyaan Umum | Buku Wawasan Hindu',
        'seoDescription' => 'Jawaban pertanyaan umum seputar pembelian buku Hindu cetak & digital, pembayaran, pengiriman, dan akun di Buku Wawasan Hindu.',
        'seoUrl' => url('faq'),
        'seoJsonLd' => \App\Models\Faq::jsonLd($all),
    ])
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <style>
        .fq { --fq-primary: #4f6cec; --fq-dark: #121f5a; --fq-muted: #6b7280; --fq-line: #e8ebf3; --fq-soft: #eef2ff; background: #fafbff; padding-bottom: 3.5rem; }
        .fq a { text-decoration: none; }
        .fq-hero { color: #fff; text-align: center; padding: 2.6rem 0 4.2rem; background: radial-gradient(circle at 85% 0%, rgba(255, 209, 102, .3), transparent 40%), radial-gradient(circle at 0% 100%, rgba(79, 108, 236, .55), transparent 45%), linear-gradient(135deg, #0b1440, #121f5a 50%, #2b3fa8); }
        .fq-eyebrow { display: inline-flex; align-items: center; gap: .45rem; padding: .32rem .85rem; border-radius: 50px; background: rgba(255, 209, 102, .15); border: 1px solid rgba(255, 209, 102, .3); color: #ffd166; font-size: .78rem; font-weight: 600; margin-bottom: .9rem; }
        .fq-hero h1 { font-size: clamp(1.8rem, 5vw, 2.6rem); font-weight: 800; letter-spacing: -.02em; margin: 0 0 .6rem; color: #fff; }
        .fq-hero p { color: rgba(255, 255, 255, .78); max-width: 560px; margin: 0 auto; }

        .fq-nav { position: relative; z-index: 2; display: flex; justify-content: center; flex-wrap: wrap; gap: .5rem; margin: -1.6rem auto 2rem; }
        .fq-nav a { display: inline-flex; align-items: center; gap: .5rem; padding: .7rem 1.1rem; border-radius: 50px; background: #fff; color: var(--fq-dark); font-weight: 600; font-size: .9rem; box-shadow: 0 10px 26px rgba(18, 31, 90, .1); transition: transform .2s; }
        .fq-nav a:hover { transform: translateY(-2px); color: var(--fq-primary); }
        .fq-nav i { color: var(--fq-primary); }

        .fq-wrap { max-width: 860px; margin: 0 auto; }
        .fq-group { margin-bottom: 2rem; scroll-margin-top: 90px; }
        .fq-group h2 { display: flex; align-items: center; gap: .6rem; font-size: 1.2rem; font-weight: 800; color: var(--fq-dark); margin: 0 0 .9rem; }
        .fq-group h2 span { width: 36px; height: 36px; border-radius: 11px; background: var(--fq-soft); color: var(--fq-primary); display: inline-flex; align-items: center; justify-content: center; font-size: .95rem; }
        .fq-list { display: grid; gap: .6rem; }
        .fq-list details { background: #fff; border: 1px solid var(--fq-line); border-radius: 16px; transition: border-color .2s, box-shadow .2s; }
        .fq-list details[open] { border-color: rgba(79, 108, 236, .35); box-shadow: 0 8px 22px rgba(18, 31, 90, .06); }
        .fq-list summary { list-style: none; cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.15rem; font-weight: 600; color: var(--fq-dark); }
        .fq-list summary::-webkit-details-marker { display: none; }
        .fq-list summary i { flex: 0 0 auto; width: 28px; height: 28px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; background: var(--fq-soft); color: var(--fq-primary); font-size: .75rem; transition: transform .2s; }
        .fq-list details[open] summary i { transform: rotate(45deg); }
        .fq-list p { margin: 0; padding: 0 1.15rem 1.1rem; color: #4b5266; line-height: 1.7; }

        .fq-cta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.4rem 1.5rem; border-radius: 20px; background: linear-gradient(135deg, #121f5a, #2b3fa8); color: #fff; }
        .fq-cta b { display: block; font-size: 1.1rem; }
        .fq-cta span { color: rgba(255, 255, 255, .75); font-size: .92rem; }
        .fq-cta a { display: inline-flex; align-items: center; gap: .5rem; padding: .75rem 1.3rem; border-radius: 50px; background: #22c55e; color: #fff; font-weight: 700; }
    </style>
@endsection
@section('content')
    <div class="fq">
        <section class="fq-hero">
            <div class="container">
                <span class="fq-eyebrow"><i class="fas fa-question-circle"></i> Pusat Bantuan</span>
                <h1>Pertanyaan Umum</h1>
                <p>Jawaban singkat seputar pembelian buku cetak & digital, pembayaran, dan akun.</p>
            </div>
        </section>

        <div class="container">
            <nav class="fq-nav" aria-label="Kategori FAQ">
                @foreach ($groups as $key => $g)
                    <a href="#{{ $key }}"><i class="fas {{ $g['icon'] }}"></i> {{ $g['title'] }}</a>
                @endforeach
            </nav>

            <div class="fq-wrap">
                @foreach ($groups as $key => $g)
                    <section class="fq-group" id="{{ $key }}">
                        <h2><span><i class="fas {{ $g['icon'] }}"></i></span> {{ $g['title'] }}</h2>
                        <div class="fq-list">
                            @foreach ($g['items'] as [$q, $a])
                                <details>
                                    <summary>{{ $q }}<i class="fas fa-plus"></i></summary>
                                    <p>{!! nl2br(e($a)) !!}</p>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endforeach

                <div class="fq-cta">
                    <div><b>Belum menemukan jawabannya?</b><span>Tim kami siap membantu lewat WhatsApp.</span></div>
                    @if ($wa)
                        <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo admin Buku Wawasan Hindu, saya ingin bertanya.') }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Tanya Admin</a>
                    @else
                        <a href="{{ url('contact') }}"><i class="fas fa-envelope"></i> Hubungi Kami</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
