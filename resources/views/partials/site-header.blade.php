{{--
    Header website (publik). Desktop ≥992px: menu horizontal + dropdown kartu.
    HP & tablet: tombol menu membuka drawer dari kanan.
--}}
@php
    $cust = $currentCustomer ?? null;
    $cartCount = $digitalCartCount ?? 0;
    $isKoleksi = request()->is('book', 'product/*', 'categories/*', 'buku-digital', 'buku-digital/*');
    $isInfo = request()->is('about', 'how-to-purchase', 'testimoni', 'faq', 'contact');
    $koleksi = [
        ['url' => url('book'), 'on' => request()->is('book', 'product/*', 'categories/*'), 'icon' => 'fa-book', 'tone' => 'blue', 'label' => 'Buku Hindu', 'desc' => 'Buku cetak, dikirim ke alamat Anda'],
        ['url' => route('digital.index'), 'on' => request()->is('buku-digital', 'buku-digital/*'), 'icon' => 'fa-tablet-alt', 'tone' => 'gold', 'label' => 'Buku Digital', 'desc' => 'E-book, langsung baca di HP & laptop', 'tag' => 'Baru'],
    ];
    $info = [
        ['url' => url('about'), 'on' => request()->is('about'), 'icon' => 'fa-info-circle', 'label' => 'Tentang Kami'],
        ['url' => url('how-to-purchase'), 'on' => request()->is('how-to-purchase'), 'icon' => 'fa-shopping-cart', 'label' => 'Cara Pembelian'],
        ['url' => url('testimoni'), 'on' => request()->is('testimoni'), 'icon' => 'fa-comment-dots', 'label' => 'Testimoni'],
        ['url' => url('faq'), 'on' => request()->is('faq'), 'icon' => 'fa-question-circle', 'label' => 'FAQ'],
        ['url' => url('contact'), 'on' => request()->is('contact'), 'icon' => 'fa-phone-alt', 'label' => 'Kontak Kami'],
    ];
    $markets = array_values(array_filter([
        ['url' => $configs?->shopee, 'logo' => 'shopee.svg', 'label' => 'Shopee'],
        ['url' => $configs?->tokopedia, 'logo' => 'tokopedia.svg', 'label' => 'Tokopedia'],
        ['url' => $configs?->lazada, 'logo' => 'lazada.webp', 'label' => 'Lazada'],
        ['url' => $configs?->tiktokshop, 'logo' => 'tiktok.webp', 'label' => 'TikTok Shop'],
    ], fn ($m) => filled($m['url'])));
    $wa = preg_replace('/\D/', '', (string) ($configs?->phone ?? ''));
@endphp
<header class="sh" id="sh">
    <div class="container sh-bar">
        <a href="{{ url('/') }}" class="sh-brand" aria-label="Buku Wawasan Hindu - Beranda">
            <span class="sh-logo"><i class="fas fa-book-open"></i></span>
            <span class="sh-brand-t">Buku Wawasan<b>Hindu</b></span>
        </a>

        {{-- Menu desktop --}}
        <nav class="sh-nav" aria-label="Menu utama">
            <a href="{{ url('/') }}" class="sh-link {{ request()->is('/') ? 'on' : '' }}">Beranda</a>

            <div class="sh-dd">
                <button type="button" class="sh-link {{ $isKoleksi ? 'on' : '' }}" aria-expanded="false" aria-haspopup="true">Koleksi Buku <i class="fas fa-chevron-down"></i></button>
                <div class="sh-menu sh-menu-cards">
                    @foreach ($koleksi as $k)
                        <a href="{{ $k['url'] }}" class="sh-card {{ $k['on'] ? 'on' : '' }}">
                            <span class="sh-ic t-{{ $k['tone'] }}"><i class="fas {{ $k['icon'] }}"></i></span>
                            <span><b>{{ $k['label'] }} @isset($k['tag'])<em>{{ $k['tag'] }}</em>@endisset</b><small>{{ $k['desc'] }}</small></span>
                        </a>
                    @endforeach
                </div>
            </div>

            <a href="{{ url('articles') }}" class="sh-link {{ request()->is('articles', 'articles/*') ? 'on' : '' }}">Artikel</a>

            @if ($markets)
                <div class="sh-dd">
                    <button type="button" class="sh-link" aria-expanded="false" aria-haspopup="true">Marketplace <i class="fas fa-chevron-down"></i></button>
                    <div class="sh-menu">
                        @foreach ($markets as $m)
                            <a href="{{ $m['url'] }}" target="_blank" rel="noopener" class="sh-item">
                                <img src="{{ url('assets/images/' . $m['logo']) }}" alt="" width="20" height="20"> {{ $m['label'] }}
                                <i class="fas fa-external-link-alt sh-ext"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="sh-dd">
                <button type="button" class="sh-link {{ $isInfo ? 'on' : '' }}" aria-expanded="false" aria-haspopup="true">Informasi <i class="fas fa-chevron-down"></i></button>
                <div class="sh-menu">
                    @foreach ($info as $i)
                        <a href="{{ $i['url'] }}" class="sh-item {{ $i['on'] ? 'on' : '' }}"><i class="fas {{ $i['icon'] }}"></i> {{ $i['label'] }}</a>
                    @endforeach
                </div>
            </div>
        </nav>

        <div class="sh-actions">
            @if ($cartCount > 0)
                <a href="{{ route('digital.cart') }}" class="sh-icon" aria-label="Keranjang ({{ $cartCount }})" title="Keranjang">
                    <i class="fas fa-shopping-bag"></i><span class="sh-badge">{{ $cartCount }}</span>
                </a>
            @endif

            @if ($cust)
                <div class="sh-dd sh-dd-end">
                    <button type="button" class="sh-user" aria-expanded="false" aria-haspopup="true" aria-label="Menu akun">
                        <span class="sh-avatar">@if ($cust->avatar)<img src="{{ $cust->avatar }}" alt="" referrerpolicy="no-referrer">@else{{ $cust->initial }}@endif</span>
                        <span class="sh-user-name">{{ $cust->first_name }}</span>
                        <i class="fas fa-chevron-down sh-user-name"></i>
                    </button>
                    <div class="sh-menu">
                        <div class="sh-who"><b>{{ $cust->name }}</b><small>{{ $cust->email }}</small></div>
                        <a href="{{ route('account.dashboard') }}" class="sh-item"><i class="fas fa-th-large"></i> Akun Saya</a>
                        <a href="{{ route('account.library') }}" class="sh-item"><i class="fas fa-book-reader"></i> Koleksi Buku Saya</a>
                        <a href="{{ route('account.orders') }}" class="sh-item"><i class="fas fa-receipt"></i> Pesanan</a>
                        <form action="{{ route('customer.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="sh-item sh-danger"><i class="fas fa-sign-out-alt"></i> Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('customer.login') }}" class="sh-login"><i class="far fa-user"></i><span>Masuk</span></a>
            @endif

            <button type="button" class="sh-burger" id="shBurger" aria-label="Buka menu" aria-controls="shDrawer" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

{{-- Drawer HP & tablet --}}
<div class="sh-backdrop" id="shBackdrop" hidden></div>
<aside class="sh-drawer" id="shDrawer" aria-label="Menu" aria-hidden="true">
    <div class="sh-dr-head">
        <a href="{{ url('/') }}" class="sh-brand">
            <span class="sh-logo"><i class="fas fa-book-open"></i></span>
            <span class="sh-brand-t">Buku Wawasan<b>Hindu</b></span>
        </a>
        <button type="button" class="sh-close" id="shClose" aria-label="Tutup menu"><i class="fas fa-times"></i></button>
    </div>

    <div class="sh-dr-body">
        @if ($cust)
            <div class="sh-dr-account">
                <span class="sh-avatar">@if ($cust->avatar)<img src="{{ $cust->avatar }}" alt="" referrerpolicy="no-referrer">@else{{ $cust->initial }}@endif</span>
                <div><b>{{ $cust->name }}</b><small>{{ $cust->email }}</small></div>
            </div>
            <div class="sh-dr-quick">
                <a href="{{ route('account.library') }}"><i class="fas fa-book-reader"></i>Koleksi</a>
                <a href="{{ route('account.orders') }}"><i class="fas fa-receipt"></i>Pesanan</a>
                <a href="{{ route('account.dashboard') }}"><i class="fas fa-th-large"></i>Akun</a>
            </div>
        @else
            <div class="sh-dr-auth">
                <a href="{{ route('customer.login') }}" class="sh-btn sh-btn-primary">Masuk</a>
                <a href="{{ route('customer.register') }}" class="sh-btn sh-btn-light">Daftar</a>
            </div>
        @endif

        <nav aria-label="Menu utama">
            <a href="{{ url('/') }}" class="sh-dr-link {{ request()->is('/') ? 'on' : '' }}"><i class="fas fa-home"></i> Beranda</a>

            <div class="sh-dr-label">Koleksi Buku</div>
            @foreach ($koleksi as $k)
                <a href="{{ $k['url'] }}" class="sh-card {{ $k['on'] ? 'on' : '' }}">
                    <span class="sh-ic t-{{ $k['tone'] }}"><i class="fas {{ $k['icon'] }}"></i></span>
                    <span><b>{{ $k['label'] }} @isset($k['tag'])<em>{{ $k['tag'] }}</em>@endisset</b><small>{{ $k['desc'] }}</small></span>
                </a>
            @endforeach
            @if ($cartCount > 0)
                <a href="{{ route('digital.cart') }}" class="sh-dr-link"><i class="fas fa-shopping-bag"></i> Keranjang <span class="sh-pill">{{ $cartCount }}</span></a>
            @endif

            <div class="sh-dr-label">Jelajahi</div>
            <a href="{{ url('articles') }}" class="sh-dr-link {{ request()->is('articles', 'articles/*') ? 'on' : '' }}"><i class="fas fa-newspaper"></i> Artikel</a>
            @foreach ($info as $i)
                <a href="{{ $i['url'] }}" class="sh-dr-link {{ $i['on'] ? 'on' : '' }}"><i class="fas {{ $i['icon'] }}"></i> {{ $i['label'] }}</a>
            @endforeach

            @if ($markets)
                <div class="sh-dr-label">Belanja di Marketplace</div>
                <div class="sh-dr-markets">
                    @foreach ($markets as $m)
                        <a href="{{ $m['url'] }}" target="_blank" rel="noopener"><img src="{{ url('assets/images/' . $m['logo']) }}" alt="" width="22" height="22">{{ $m['label'] }}</a>
                    @endforeach
                </div>
            @endif
        </nav>
    </div>

    <div class="sh-dr-foot">
        @if ($cust)
            <form action="{{ route('customer.logout') }}" method="POST">
                @csrf
                <button type="submit" class="sh-btn sh-btn-light w-100"><i class="fas fa-sign-out-alt"></i> Keluar</button>
            </form>
        @elseif ($wa)
            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="sh-btn sh-btn-wa w-100"><i class="fab fa-whatsapp"></i> Chat WhatsApp</a>
        @endif
    </div>
</aside>

<script>
    (function () {
        var header = document.getElementById('sh'), drawer = document.getElementById('shDrawer'), backdrop = document.getElementById('shBackdrop'), burger = document.getElementById('shBurger');
        var dds = header.querySelectorAll('.sh-dd');

        function closeAll(except) { dds.forEach(function (d) { if (d !== except) { d.classList.remove('open'); d.querySelector('button').setAttribute('aria-expanded', 'false'); } }); }
        dds.forEach(function (d) {
            var btn = d.querySelector('button');
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = !d.classList.contains('open');
                closeAll(d);
                d.classList.toggle('open', open);
                btn.setAttribute('aria-expanded', open);
            });
        });
        document.addEventListener('click', function (e) { if (!e.target.closest('.sh-dd')) closeAll(); });

        function setDrawer(open) {
            drawer.classList.toggle('open', open);
            drawer.setAttribute('aria-hidden', !open);
            burger.setAttribute('aria-expanded', open);
            document.documentElement.classList.toggle('sh-lock', open);
            if (open) { backdrop.hidden = false; requestAnimationFrame(function () { backdrop.classList.add('show'); }); }
            else { backdrop.classList.remove('show'); setTimeout(function () { if (!drawer.classList.contains('open')) backdrop.hidden = true; }, 250); }
        }
        burger.addEventListener('click', function () { setDrawer(true); });
        document.getElementById('shClose').addEventListener('click', function () { setDrawer(false); });
        backdrop.addEventListener('click', function () { setDrawer(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeAll(); setDrawer(false); } });
        window.addEventListener('resize', function () { if (window.innerWidth >= 992 && drawer.classList.contains('open')) setDrawer(false); });

        window.addEventListener('scroll', function () { header.classList.toggle('scrolled', window.scrollY > 6); }, { passive: true });
    })();
</script>
