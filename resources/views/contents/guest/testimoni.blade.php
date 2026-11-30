@extends('layouts.guest')
@php
    $page = $testimonies->currentPage();
    $wa = preg_replace('/\D/', '', (string) ($configs?->phone ?? ''));
@endphp
@section('css')
    @include('partials.seo-meta', [
        'seoTitle' => 'Testimoni Pembeli' . ($page > 1 ? ' – Halaman ' . $page : '') . ' | Buku Wawasan Hindu',
        'seoDescription' => 'Ulasan dan pengalaman ' . $stats['total'] . ' pembeli Buku Wawasan Hindu' . ($stats['avg'] ? ' dengan rating rata-rata ' . $stats['avg'] . '/5' : '') . '.',
        'seoUrl' => url('testimoni') . ($page > 1 ? '?page=' . $page : ''),
    ])
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <style>
        .ts { --ts-primary: #4f6cec; --ts-dark: #121f5a; --ts-text: #1f2433; --ts-muted: #6b7280; --ts-line: #e8ebf3; --ts-soft: #f4f6fc; background: #fafbff; padding-bottom: 3rem; }
        .ts a { text-decoration: none; }

        .ts-hero { position: relative; overflow: hidden; color: #fff; padding: 2.6rem 0 4.6rem; text-align: center; background: radial-gradient(circle at 85% 0%, rgba(255, 209, 102, .3), transparent 40%), radial-gradient(circle at 0% 100%, rgba(79, 108, 236, .55), transparent 45%), linear-gradient(135deg, #0b1440, #121f5a 50%, #2b3fa8); }
        .ts-hero::before { content: '\201C'; position: absolute; left: 50%; top: -40px; transform: translateX(-50%); font-family: Georgia, serif; font-size: 16rem; line-height: 1; color: rgba(255, 255, 255, .06); pointer-events: none; }
        .ts-hero .container { position: relative; }
        .ts-eyebrow { display: inline-flex; align-items: center; gap: .45rem; padding: .32rem .85rem; border-radius: 50px; background: rgba(255, 209, 102, .15); border: 1px solid rgba(255, 209, 102, .3); color: #ffd166; font-size: .78rem; font-weight: 600; margin-bottom: .9rem; }
        .ts-hero h1 { font-size: clamp(1.8rem, 5vw, 2.8rem); font-weight: 800; letter-spacing: -.02em; margin: 0 0 .6rem; color: #fff; }
        .ts-hero p { color: rgba(255, 255, 255, .78); max-width: 560px; margin: 0 auto; font-size: clamp(.92rem, 2.2vw, 1.05rem); }

        .ts-stats { position: relative; z-index: 2; margin: -2.6rem auto 2rem; max-width: 720px; display: grid; grid-template-columns: repeat(3, 1fr); background: #fff; border-radius: 20px; box-shadow: 0 14px 36px rgba(18, 31, 90, .1); overflow: hidden; }
        .ts-stat { padding: 1.1rem .6rem; text-align: center; }
        .ts-stat + .ts-stat { border-left: 1px solid var(--ts-line); }
        .ts-stat b { display: block; font-size: clamp(1.25rem, 4vw, 1.7rem); font-weight: 800; color: var(--ts-dark); line-height: 1.1; }
        .ts-stat span { font-size: .78rem; color: var(--ts-muted); }
        .ts-stat .stars { color: #ffb400; font-size: .72rem; display: block; margin-top: .2rem; }

        .ts-grid { display: grid; grid-template-columns: 1fr; gap: 1rem; }
        @media (min-width: 768px) { .ts-grid { grid-template-columns: repeat(2, 1fr); gap: 1.25rem; } }
        @media (min-width: 1200px) { .ts-grid { grid-template-columns: repeat(3, 1fr); } }
        .ts-card { position: relative; display: flex; flex-direction: column; background: #fff; border: 1px solid var(--ts-line); border-radius: 20px; padding: 1.4rem 1.4rem 1.25rem; transition: transform .25s, box-shadow .25s; margin: 0; }
        .ts-card:hover { transform: translateY(-4px); box-shadow: 0 16px 36px rgba(18, 31, 90, .09); }
        .ts-card::before { content: '\201C'; position: absolute; top: .4rem; right: 1.1rem; font-family: Georgia, serif; font-size: 4.5rem; line-height: 1; color: rgba(79, 108, 236, .12); }
        .ts-stars { color: #ffb400; font-size: .85rem; margin-bottom: .8rem; letter-spacing: .05em; }
        .ts-msg { color: #3d4459; font-size: .95rem; line-height: 1.7; margin: 0 0 1.2rem; flex: 1; overflow-wrap: anywhere; }
        .ts-msg.clamp { display: -webkit-box; -webkit-line-clamp: 6; -webkit-box-orient: vertical; overflow: hidden; }
        .ts-more { border: none; background: none; padding: 0; margin: -.8rem 0 1.1rem; color: var(--ts-primary); font-size: .85rem; font-weight: 600; align-self: flex-start; }
        .ts-who { display: flex; align-items: center; gap: .8rem; padding-top: 1rem; border-top: 1px dashed var(--ts-line); }
        .ts-avatar { width: 46px; height: 46px; border-radius: 50%; object-fit: cover; flex: 0 0 auto; border: 2px solid #fff; box-shadow: 0 0 0 2px rgba(255, 209, 102, .7); }
        .ts-initial { display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.05rem; color: var(--ts-dark); background: linear-gradient(135deg, #ffe39f, #ffd166); }
        .ts-who b { display: block; font-size: .95rem; color: var(--ts-dark); line-height: 1.3; }
        .ts-who small { color: var(--ts-muted); font-size: .8rem; }

        .ts-empty { text-align: center; padding: 3rem 1rem; background: #fff; border: 1px dashed #d5dbea; border-radius: 20px; color: var(--ts-muted); }

        .ts-pages { display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: .4rem; list-style: none; padding: 0; margin: 2.2rem 0 .4rem; }
        .ts-pages a, .ts-pages span { min-width: 42px; height: 42px; padding: 0 .8rem; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; border: 1px solid var(--ts-line); background: #fff; color: var(--ts-text); font-weight: 500; transition: .2s; }
        .ts-pages a:hover { border-color: var(--ts-primary); color: var(--ts-primary); }
        .ts-pages .on { background: var(--ts-primary); border-color: var(--ts-primary); color: #fff; }
        .ts-pages .off { opacity: .45; }
        .ts-pages .gap { border: none; background: none; min-width: 16px; padding: 0; }
        .ts-pages-info { text-align: center; color: var(--ts-muted); font-size: .85rem; }

        .ts-cta { margin-top: 3rem; border-radius: 24px; padding: 1.6rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; background: linear-gradient(135deg, #fffaf0, #fff1d6); }
        .ts-cta h2 { font-size: 1.25rem; font-weight: 700; color: #3b2a12; margin: 0 0 .25rem; }
        .ts-cta p { margin: 0; color: #7a5c24; font-size: .92rem; }
        .ts-cta-btns { display: flex; flex-wrap: wrap; gap: .5rem; }
        .ts-btn { display: inline-flex; align-items: center; gap: .5rem; padding: .75rem 1.25rem; border-radius: 50px; font-weight: 600; font-size: .9rem; }
        .ts-btn-dark { background: var(--ts-dark); color: #fff; }
        .ts-btn-wa { background: linear-gradient(135deg, #25d366, #128c7e); color: #fff; }
        .ts-btn:hover { color: #fff; filter: brightness(1.08); }
        .ts-extra { margin-top: 2.5rem; background: #fff; border: 1px solid var(--ts-line); border-radius: 20px; padding: 1.5rem; }
        .ts-extra img { max-width: 100%; height: auto; }

        @media (max-width: 575.98px) {
            .ts-hero { padding: 2rem 0 4.2rem; }
            .ts-stats { border-radius: 16px; }
            .ts-stat { padding: .9rem .3rem; }
            .ts-card { padding: 1.2rem 1.15rem 1.1rem; }
            .ts-pages a, .ts-pages span { min-width: 38px; height: 38px; padding: 0 .6rem; }
            .ts-cta { padding: 1.3rem; }
            .ts-cta-btns, .ts-btn { width: 100%; justify-content: center; }
            .ts-extra { padding: 1.1rem; }
        }
        @media (prefers-reduced-motion: reduce) { .ts-card { transition: none; } }
    </style>
@endsection

@section('content')
    <div class="ts">
        <section class="ts-hero">
            <div class="container">
                <span class="ts-eyebrow"><i class="fas fa-heart"></i> Testimoni</span>
                <h1>Apa kata mereka?</h1>
                <p>Pengalaman para pembaca yang sudah berbelanja buku di Buku Wawasan Hindu.</p>
            </div>
        </section>

        <div class="container">
            <div class="ts-stats">
                <div class="ts-stat"><b>{{ $stats['total'] }}</b><span>Ulasan</span></div>
                <div class="ts-stat">
                    <b>{{ number_format($stats['avg'], 1, ',', '.') }}</b>
                    <span>Rating rata-rata</span>
                    <span class="stars" aria-hidden="true">@for ($i = 1; $i <= 5; $i++)<i class="{{ $stats['avg'] >= $i ? 'fas fa-star' : ($stats['avg'] >= $i - 0.5 ? 'fas fa-star-half-alt' : 'far fa-star') }}"></i>@endfor</span>
                </div>
                <div class="ts-stat"><b><i class="fas fa-shield-alt" style="font-size:.85em;color:#16a34a"></i></b><span>Toko terpercaya</span></div>
            </div>

            @if ($testimonies->isEmpty())
                <div class="ts-empty"><i class="far fa-comment-dots fa-2x mb-2"></i><p class="mb-0">Belum ada testimoni.</p></div>
            @else
                <div class="ts-grid">
                    @foreach ($testimonies as $t)
                        @php $r = (float) $t->rating; $long = mb_strlen((string) $t->message) > 260; @endphp
                        <figure class="ts-card">
                            <div class="ts-stars" aria-label="Rating {{ $r }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)<i class="{{ $r >= $i ? 'fas fa-star' : ($r >= $i - 0.5 ? 'fas fa-star-half-alt' : 'far fa-star') }}"></i>@endfor
                            </div>
                            <blockquote class="ts-msg {{ $long ? 'clamp' : '' }}">{{ $t->message }}</blockquote>
                            @if ($long)
                                <button type="button" class="ts-more" onclick="var m=this.previousElementSibling;m.classList.toggle('clamp');this.textContent=m.classList.contains('clamp')?'Baca selengkapnya':'Tutup'">Baca selengkapnya</button>
                            @endif
                            <figcaption class="ts-who">
                                @if ($t->photo)
                                    <img src="{{ url('storage/' . $t->photo) }}" class="ts-avatar" alt="Foto {{ $t->name }}" width="46" height="46" loading="lazy" decoding="async">
                                @else
                                    <span class="ts-avatar ts-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($t->name, 0, 1)) }}</span>
                                @endif
                                <span><b>{{ $t->name }}</b>@if ($t->role)<small>{{ $t->role }}</small>@endif</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>

                @if ($testimonies->hasPages())
                    @php
                        $last = $testimonies->lastPage();
                        $window = collect([1, $last])->merge(range(max(1, $page - 1), min($last, $page + 1)))->unique()->sort()->values();
                    @endphp
                    <nav aria-label="Halaman testimoni">
                        <ul class="ts-pages">
                            <li>@if ($testimonies->onFirstPage())<span class="off" aria-hidden="true"><i class="fas fa-chevron-left"></i></span>@else<a href="{{ $testimonies->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya"><i class="fas fa-chevron-left"></i></a>@endif</li>
                            @foreach ($window as $i => $n)
                                @if ($i > 0 && $n - $window[$i - 1] > 1)<li><span class="gap">…</span></li>@endif
                                <li>@if ($n == $page)<span class="on" aria-current="page">{{ $n }}</span>@else<a href="{{ $testimonies->url($n) }}">{{ $n }}</a>@endif</li>
                            @endforeach
                            <li>@if ($testimonies->hasMorePages())<a href="{{ $testimonies->nextPageUrl() }}" rel="next" aria-label="Berikutnya"><i class="fas fa-chevron-right"></i></a>@else<span class="off" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>@endif</li>
                        </ul>
                    </nav>
                    <p class="ts-pages-info">Menampilkan {{ $testimonies->firstItem() }}–{{ $testimonies->lastItem() }} dari {{ $testimonies->total() }} testimoni</p>
                @endif
            @endif

            <div class="ts-cta">
                <div>
                    <h2>Ingin merasakan pengalaman yang sama?</h2>
                    <p>Temukan buku Hindu pilihan, cetak maupun digital.</p>
                </div>
                <div class="ts-cta-btns">
                    <a href="{{ url('book') }}" class="ts-btn ts-btn-dark"><i class="fas fa-book"></i> Lihat koleksi buku</a>
                    @if ($wa)
                        <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="ts-btn ts-btn-wa"><i class="fab fa-whatsapp"></i> Chat WhatsApp</a>
                    @endif
                </div>
            </div>

            @if (filled(strip_tags((string) $configs?->how_to_purchase)))
                <section class="ts-extra">
                    {!! $configs->how_to_purchase !!}
                </section>
            @endif
        </div>
    </div>
@endsection
