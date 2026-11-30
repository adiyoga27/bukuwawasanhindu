@php
    $c = $currentCustomer;
    $openCount = $c ? $c->orders()->whereIn('status', ['pending', 'rejected'])->count() : 0;
    $pageTitle = trim($__env->yieldContent('title')) ?: 'Akun Saya';
    $back = trim($__env->yieldContent('back'));
    $helpUrl = $shopWa ? 'https://wa.me/' . $shopWa . '?text=' . rawurlencode('Halo admin Buku Wawasan Hindu, saya ' . $c->name . ' (' . $c->email . '). Saya butuh bantuan.') : url('contact');
    $nav = [
        ['account.dashboard', 'fa-home', 'Beranda', ['akun']],
        ['account.library', 'fa-book-reader', 'Buku Saya', ['akun/koleksi*', 'akun/baca*']],
        ['account.orders', 'fa-receipt', 'Pesanan', ['akun/pesanan*']],
        ['account.profile', 'fa-user-circle', 'Akun', ['akun/profil*']],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#f5f6fb">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Buku Hindu">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>{{ $pageTitle }} · Buku Wawasan Hindu</title>
    <link rel="manifest" href="{{ url('assets/app/akun-manifest.json') }}">
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ url('assets/app/icon-180.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ url('assets/css/account.css') }}?v={{ filemtime(public_path('assets/css/account.css')) }}">
    @yield('css')
</head>

<body class="u">
    {{-- Menu samping (laptop) --}}
    <aside class="u-side" aria-label="Menu akun">
        <a href="{{ route('account.dashboard') }}" class="u-brand">
            <img src="{{ url('assets/app/icon-192.png') }}" alt="">
            <span>Buku Wawasan Hindu<small>Akun {{ $c->first_name }}</small></span>
        </a>
        <nav class="u-nav">
            @foreach ($nav as [$route, $icon, $label, $match])
                <a href="{{ route($route) }}" class="{{ request()->is(...$match) ? 'active' : '' }}">
                    <i class="fas {{ $icon }}"></i> {{ $label === 'Akun' ? 'Akun Saya' : $label }}
                    @if ($route === 'account.orders' && $openCount)<span class="u-count">{{ $openCount }}</span>@endif
                </a>
            @endforeach
            <a href="{{ route('digital.index') }}"><i class="fas fa-store"></i> Beli Buku Baru</a>
            @if ($digitalCartCount)
                <a href="{{ route('digital.cart') }}"><i class="fas fa-shopping-basket"></i> Keranjang <span class="u-count">{{ $digitalCartCount }}</span></a>
            @endif
            <div class="u-nav-sep"></div>
            <a href="{{ $helpUrl }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp" style="color:#1fa855"></i> Bantuan WhatsApp</a>
            <a href="{{ url('/') }}"><i class="fas fa-globe"></i> Ke Website</a>
            <form action="{{ route('customer.logout') }}" method="POST" data-confirm="Yakin ingin keluar dari akun?">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Keluar</button>
            </form>
        </nav>
    </aside>

    <div class="u-main">
        <header class="u-top">
            @if ($back)
                <a href="{{ $back }}" class="u-top-back" aria-label="Kembali"><i class="fas fa-arrow-left"></i> Kembali</a>
                <div class="u-top-title">{{ $pageTitle }}</div>
            @else
                <a href="{{ route('account.dashboard') }}" class="u-top-brand"><img src="{{ url('assets/app/icon-192.png') }}" alt=""> {{ $pageTitle === 'Beranda' ? 'Buku Wawasan Hindu' : $pageTitle }}</a>
                <div class="u-top-title d-none">{{ $pageTitle }}</div>
            @endif
            <a href="{{ $helpUrl }}" target="_blank" rel="noopener" class="u-top-help" aria-label="Bantuan lewat WhatsApp"><i class="fab fa-whatsapp"></i> <span>Bantuan</span></a>
        </header>

        <main class="u-content">
            @yield('content')
        </main>
    </div>

    {{-- Menu bawah (HP & tablet) --}}
    <nav class="u-bottom" aria-label="Menu utama">
        @foreach ($nav as [$route, $icon, $label, $match])
            <a href="{{ route($route) }}" class="{{ request()->is(...$match) ? 'active' : '' }}" @if (request()->is(...$match)) aria-current="page" @endif>
                <i class="fas {{ $icon }}"></i>{{ $label }}
                @if ($route === 'account.orders' && $openCount)<span class="u-count">{{ $openCount }}</span>@endif
            </a>
        @endforeach
    </nav>

    @foreach (['success' => 'fa-check-circle', 'error' => 'fa-exclamation-circle', 'info' => 'fa-info-circle'] as $type => $icon)
        @if (session($type))
            <div class="u-flash {{ $type }}" role="status" data-flash>
                <i class="fas {{ $icon }}"></i><span>{{ session($type) }}</span>
                <button type="button" aria-label="Tutup pesan" onclick="this.parentNode.remove()">&times;</button>
            </div>
        @endif
    @endforeach

    <script>
        (function () {
            // Pesan singkat hilang sendiri setelah 7 detik (cukup waktu untuk dibaca)
            setTimeout(function () { document.querySelectorAll('[data-flash]').forEach(function (el) { el.style.transition = 'opacity .4s'; el.style.opacity = 0; setTimeout(function () { el.remove(); }, 400); }); }, 7000);

            // Konfirmasi & cegah klik ganda
            document.addEventListener('submit', function (e) {
                var f = e.target, b = e.submitter;
                if (f.dataset.confirm && !confirm(f.dataset.confirm)) { e.preventDefault(); return; }
                if (f.dataset.sending) { e.preventDefault(); return; }
                f.dataset.sending = '1';
                if (b && b.classList.contains('u-btn')) { b.disabled = true; b.dataset.label = b.innerHTML; b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mohon tunggu...'; }
            });

            // Lihat / sembunyikan password
            document.querySelectorAll('[data-toggle-pass]').forEach(function (b) {
                b.addEventListener('click', function () {
                    var i = document.getElementById(b.dataset.togglePass), show = i.type === 'password';
                    i.type = show ? 'text' : 'password';
                    b.textContent = show ? 'Tutup' : 'Lihat';
                });
            });

            // Bisa dipasang sebagai aplikasi di HP
            if ('serviceWorker' in navigator) navigator.serviceWorker.register(@json(url('sw-akun.js'))).catch(function () {});
        })();
    </script>
    @yield('js')
</body>

</html>
