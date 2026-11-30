@extends('layouts.account')
@php
    use App\Models\DigitalOrder;
    $last = $recent->first();
    $lastPage = (int) ($last?->pivot->last_page ?? 0);
    $toPay = $openOrders->whereIn('status', [DigitalOrder::PENDING, DigitalOrder::REJECTED]);
    $checking = $openOrders->where('status', DigitalOrder::WAITING);
    $hour = (int) now()->format('G');
    $salam = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp
@section('title', 'Beranda')
@section('content')
    <section class="u-hello">
        <small>Om Swastyastu 🙏 {{ $salam }},</small>
        <h1>{{ $currentCustomer->name }}</h1>
    </section>

    {{-- Ajakan pasang aplikasi (muncul otomatis bila HP mendukung) --}}
    <div class="u-install" id="installBox" role="region" aria-label="Pasang aplikasi">
        <img src="{{ url('assets/app/icon-192.png') }}" alt="">
        <div class="u-install-text"><b>Pasang di layar HP</b><span id="installHint">Buka buku lebih cepat, seperti aplikasi.</span></div>
        <button type="button" class="u-btn u-btn-gold" id="installBtn">Pasang</button>
        <button type="button" class="u-install-x" id="installX" aria-label="Tutup">&times;</button>
    </div>

    {{-- Pesanan yang perlu dibayar --}}
    @foreach ($toPay as $o)
        <div class="u-alert {{ $o->status === DigitalOrder::REJECTED ? 'u-alert-bad' : 'u-alert-warn' }}">
            <i class="fas {{ $o->status === DigitalOrder::REJECTED ? 'fa-exclamation-circle' : 'fa-wallet' }}"></i>
            <div class="flex-grow-1">
                <b>{{ $o->status === DigitalOrder::REJECTED ? 'Pembayaran perlu dicek ulang' : 'Pesanan menunggu pembayaran' }}</b>
                <p>No. {{ $o->invoice }} · {{ \App\Models\DigitalBook::rupiah($o->total) }}</p>
                <a href="{{ route('account.orders.show', $o) }}" class="u-btn u-btn-primary u-btn-block"><i class="fas fa-arrow-right"></i> Lihat cara bayar</a>
            </div>
        </div>
    @endforeach
    @if ($checking->isNotEmpty())
        <div class="u-alert u-alert-info">
            <i class="fas fa-hourglass-half"></i>
            <div>
                <b>Pembayaran sedang dicek admin</b>
                <p class="mb-0">{{ $checking->count() }} pesanan. Buku akan otomatis muncul di <b>Buku Saya</b> setelah selesai dicek.</p>
            </div>
        </div>
    @endif

    {{-- Lanjut membaca --}}
    @if ($last)
        <section class="u-section mt-0">
            <h2 class="u-section-title">{{ $lastPage > 1 ? 'Lanjutkan membaca' : 'Buku terbaru Anda' }}</h2>
            <div class="u-card u-continue">
                <img src="{{ $last->cover_url }}" alt="Sampul {{ $last->title }}">
                <div class="u-continue-body">
                    <div class="u-continue-label">{{ $lastPage > 1 ? 'Terakhir dibaca' : 'Siap dibaca' }}</div>
                    <h2>{{ $last->title }}</h2>
                    <p>{{ $lastPage > 1 ? 'Sampai halaman ' . $lastPage . ($last->page_count ? ' dari ' . $last->page_count : '') : 'Belum dibuka' }}</p>
                    <a href="{{ route('account.read', $last) }}" class="u-btn u-btn-green u-btn-block"><i class="fas fa-book-open"></i> {{ $lastPage > 1 ? 'Lanjut Baca' : 'Mulai Baca' }}</a>
                </div>
            </div>
        </section>
    @endif

    {{-- Menu besar --}}
    <section class="u-section">
        <h2 class="u-section-title">Mau apa hari ini?</h2>
        <div class="u-tiles">
            <a href="{{ route('account.library') }}" class="u-tile">
                <span class="u-tile-ic c-green"><i class="fas fa-book-reader"></i></span>
                <b>Buku Saya</b><small>{{ $bookCount ? $bookCount . ' buku siap dibaca' : 'Belum ada buku' }}</small>
            </a>
            <a href="{{ route('digital.index') }}" class="u-tile">
                <span class="u-tile-ic c-blue"><i class="fas fa-store"></i></span>
                <b>Beli Buku</b><small>Lihat buku digital</small>
            </a>
            <a href="{{ route('account.orders') }}" class="u-tile">
                <span class="u-tile-ic c-gold"><i class="fas fa-receipt"></i></span>
                <b>Pesanan Saya</b><small>{{ $orderCount ? $orderCount . ' pesanan' : 'Belum ada pesanan' }}</small>
            </a>
            <a href="{{ $shopWa ? 'https://wa.me/' . $shopWa . '?text=' . rawurlencode('Halo admin, saya ' . $currentCustomer->name . '. Saya butuh bantuan.') : url('contact') }}" target="_blank" rel="noopener" class="u-tile">
                <span class="u-tile-ic c-wa"><i class="fab fa-whatsapp"></i></span>
                <b>Tanya Admin</b><small>Lewat WhatsApp</small>
            </a>
        </div>
    </section>

    @if (!$last)
        <section class="u-section">
            <div class="u-card u-empty">
                <div class="u-empty-ic"><i class="fas fa-book"></i></div>
                <h2>Belum ada buku</h2>
                <p>Buku yang Anda beli akan muncul di sini dan bisa langsung dibaca dari HP.</p>
                <a href="{{ route('digital.index') }}" class="u-btn u-btn-primary u-btn-lg"><i class="fas fa-store"></i> Lihat Buku Digital</a>
            </div>
        </section>
    @endif

    {{-- Panduan singkat --}}
    <section class="u-section">
        <h2 class="u-section-title">Cara membaca buku</h2>
        <div class="u-card u-card-pad">
            <ol class="m-0 ps-3" style="display:grid;gap:.55rem;font-size:1.02rem">
                <li>Tekan menu <b>Buku Saya</b> di bawah layar.</li>
                <li>Pilih buku, lalu tekan tombol hijau <b>Baca</b>.</li>
                <li>Geser layar ke atas untuk pindah halaman. Halaman terakhir otomatis diingat.</li>
            </ol>
        </div>
    </section>
@endsection

@section('js')
    <script>
        (function () {
            var box = document.getElementById('installBox'), btn = document.getElementById('installBtn'), hint = document.getElementById('installHint');
            var standalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone;
            var dismissed = localStorage.getItem('bwh-install-x');
            if (standalone || dismissed) return;
            var deferred = null;
            window.addEventListener('beforeinstallprompt', function (e) { e.preventDefault(); deferred = e; box.classList.add('show'); });
            // iPhone/iPad: tidak ada tombol otomatis, beri petunjuk
            if (/iphone|ipad|ipod/i.test(navigator.userAgent)) {
                hint.innerHTML = 'Tekan tombol <b>Bagikan</b> <i class="fas fa-arrow-up-from-bracket"></i> di Safari, lalu pilih <b>Tambah ke Layar Utama</b>.';
                btn.style.display = 'none';
                box.classList.add('show');
            }
            btn.addEventListener('click', function () {
                if (!deferred) return;
                deferred.prompt();
                deferred.userChoice.finally(function () { box.classList.remove('show'); deferred = null; });
            });
            document.getElementById('installX').addEventListener('click', function () { localStorage.setItem('bwh-install-x', '1'); box.classList.remove('show'); });
        })();
    </script>
@endsection
