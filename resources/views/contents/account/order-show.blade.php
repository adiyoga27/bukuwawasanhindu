@extends('layouts.account')
@php
    use App\Models\DigitalBook;
    use App\Models\DigitalOrder;
    $st = $order->status;
    $sent = (bool) $order->wa_confirmed_at;
    // Tahapan: 1 dibuat · 2 transfer · 3 konfirmasi WA · 4 verifikasi admin · 5 siap dibaca
    $step = match (true) {
        $st === DigitalOrder::PAID => 5,
        $st === DigitalOrder::WAITING => 4,
        $st === DigitalOrder::PENDING, $st === DigitalOrder::REJECTED => 2,
        default => 0,
    };
    $steps = [['fa-file-invoice', 'Dibuat'], ['fa-money-bill-wave', 'Transfer'], ['fa-whatsapp', 'Konfirmasi'], ['fa-search', 'Verifikasi'], ['fa-book-open', 'Siap baca']];
@endphp
@section('title', 'Pesanan ' . $order->invoice)
@section('back', route('account.orders'))
@section('css')
    <style>
        .u-steps { gap: .2rem; }
        .u-step { font-size: .7rem; }
        .u-step i.fa-whatsapp { font-family: 'Font Awesome 6 Brands'; font-weight: 400; }
        @media (min-width: 576px) { .u-step { font-size: .78rem; } }
        .wa-card { border: 1px solid #bbf7d0; background: linear-gradient(180deg, #f0fdf4, #fff 60%); }
        .wa-btn { display: flex; align-items: center; justify-content: center; gap: .6rem; width: 100%; min-height: 54px; border: none; border-radius: 16px; padding: .85rem 1rem; font-weight: 800; font-size: 1rem; color: #fff; background: linear-gradient(135deg, #25d366, #128c7e); box-shadow: 0 10px 22px rgba(37, 211, 102, .3); font-family: inherit; cursor: pointer; transition: filter .2s, transform .2s; }
        .wa-btn:hover { filter: brightness(1.05); transform: translateY(-1px); }
        .wa-btn i { font-size: 1.3rem; }
        .wa-btn.light { background: #fff; color: #15803d !important; border: 1.5px solid #86efac; box-shadow: none; font-size: 1rem; padding: .75rem 1rem; }
        .wa-list { list-style: none; padding: 0; margin: 0 0 1rem; display: grid; gap: .6rem; font-size: .92rem; color: #1f2937; }
        .wa-list li { display: flex; gap: .6rem; align-items: flex-start; }
        .wa-list li span { flex: 0 0 28px; height: 28px; border-radius: 50%; background: #dcfce7; color: #15803d; font-size: .9rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
        .wa-sent { display: flex; gap: .75rem; align-items: center; padding: .85rem 1rem; border-radius: 14px; background: #dcfce7; color: #14532d; margin-bottom: .9rem; }
        .wa-sent .ic { position: relative; flex: 0 0 42px; height: 42px; border-radius: 50%; background: #16a34a; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; }
        .wa-sent .ic::after { content: ''; position: absolute; inset: -4px; border-radius: 50%; border: 2px solid #16a34a; opacity: .35; animation: waPulse 2s ease-out infinite; }
        .wa-sent b { display: block; font-size: 1.05rem; }
        .wa-sent small { color: #166534; font-size: .92rem; }
        @keyframes waPulse { from { transform: scale(.85); opacity: .6; } to { transform: scale(1.35); opacity: 0; } }
        @media (prefers-reduced-motion: reduce) { .wa-sent .ic::after { animation: none; } }
    </style>
@endsection
@section('content')
    <div class="u-head d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1>Pesanan {{ $order->invoice }}</h1>
            <p>Dibuat {{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
        </div>
        <span class="u-badge u-badge-{{ $order->statusColor() }} mt-2"><i class="fas {{ $order->statusIcon() }}"></i> {{ $order->statusLabel() }}</span>
    </div>

    @if ($step)
        <div class="u-steps" aria-label="Tahapan pesanan">
            @foreach ($steps as $i => [$icon, $label])
                @php $n = $i + 1; @endphp
                <div class="u-step {{ $n < $step || $step === 5 ? 'done' : ($n === $step ? 'now' : '') }}">
                    <i class="{{ $n < $step || $step === 5 ? 'fas fa-check' : ($icon === 'fa-whatsapp' ? 'fab fa-whatsapp' : 'fas ' . $icon) }}"></i>{{ $label }}
                </div>
            @endforeach
        </div>
    @endif

    <div class="row g-3 g-lg-4">
        <div class="col-lg-7 order-2 order-lg-1">
            @if ($st === DigitalOrder::PAID)
                <div class="u-note success"><i class="fas fa-check-circle mt-1"></i><span>Pembayaran sudah diverifikasi{{ $order->paid_at ? ' pada ' . $order->paid_at->translatedFormat('d M Y, H:i') : '' }}. Buku sudah ada di <a href="{{ route('account.library') }}"><b>Buku Saya</b></a>.</span></div>
            @elseif ($st === DigitalOrder::REJECTED)
                <div class="u-note danger"><i class="fas fa-times-circle mt-1"></i><span><b>Pembayaran belum dapat diverifikasi.</b> {{ $order->admin_note ? 'Catatan admin: ' . $order->admin_note . '.' : '' }} Silakan konfirmasi ulang via WhatsApp.</span></div>
            @elseif ($st === DigitalOrder::CANCELLED)
                <div class="u-note danger"><i class="fas fa-ban mt-1"></i><span>Pesanan ini sudah dibatalkan.</span></div>
            @endif

            <div class="u-card u-card-pad mb-3">
                <h2 class="u-card-title">Buku dalam pesanan</h2>
                <ul class="u-items">
                    @foreach ($order->items as $it)
                        <li>
                            <img src="{{ $it->book?->cover_url ?? url('assets/images/logo.jpg') }}" alt="" loading="lazy">
                            <span class="t">{{ $it->title }}</span>
                            @if ($st === DigitalOrder::PAID && $it->book)
                                <a href="{{ route('account.read', $it->book) }}" class="u-btn u-btn-primary u-btn-sm"><i class="fas fa-book-open"></i> Baca</a>
                            @else
                                <span class="p">{{ $it->price ? DigitalBook::rupiah($it->price) : 'Gratis' }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <div class="u-total"><span class="text-muted">Total</span><b>{{ $order->total ? DigitalBook::rupiah($order->total) : 'Gratis' }}</b></div>
                @if ($order->customer_note)
                    <p class="small text-muted mt-3 mb-0"><i class="far fa-comment"></i> Catatan Anda: {{ $order->customer_note }}</p>
                @endif
            </div>

            @if ($order->canCancel())
                <form action="{{ route('account.orders.cancel', $order) }}" method="POST" data-confirm="Batalkan pesanan {{ $order->invoice }}?">
                    @csrf
                    <button type="submit" class="u-btn u-btn-danger u-btn-block"><i class="fas fa-times"></i> Batalkan Pesanan</button>
                </form>
            @endif
        </div>

        <div class="col-lg-5 order-1 order-lg-2">
            @if ($order->canConfirm())
                {{-- Langkah 1: transfer --}}
                <div class="u-card u-card-pad mb-3">
                    <h2 class="u-card-title">1. Transfer pembayaran</h2>
                    <div class="u-amount">
                        <span><small>Jumlah yang ditransfer</small><b>{{ DigitalBook::rupiah($order->total) }}</b></span>
                        <button type="button" class="u-btn u-btn-outline u-btn-sm" data-copy="{{ $order->total }}"><i class="far fa-copy"></i> Salin angka</button>
                    </div>
                    @if (filled($configs?->payment_info))
                        <div class="u-pay">{{ $configs->payment_info }}</div>
                    @else
                        <div class="u-pay">Nomor rekening akan diinformasikan admin melalui WhatsApp setelah Anda menekan tombol konfirmasi di bawah.</div>
                    @endif
                </div>

                {{-- Langkah 2: konfirmasi WhatsApp --}}
                <div class="u-card u-card-pad mb-3 wa-card" id="konfirmasi">
                    <h2 class="u-card-title">2. Konfirmasi via WhatsApp</h2>

                    @if ($sent && $st === DigitalOrder::WAITING)
                        <div class="wa-sent" role="status">
                            <span class="ic"><i class="fas fa-check"></i></span>
                            <div>
                                <b>Konfirmasi sudah dikirim</b>
                                <small>{{ $order->wa_confirmed_at->translatedFormat('d M Y, H:i') }} · {{ $order->wa_confirmed_at->diffForHumans() }}. Admin sedang memverifikasi, biasanya kurang dari 1x24 jam.</small>
                            </div>
                        </div>
                        <p class="text-muted mb-2">WhatsApp belum terkirim atau lupa melampirkan bukti transfer? Kirim ulang:</p>
                    @else
                        <ul class="wa-list">
                            <li><span>1</span> Tekan tombol di bawah, WhatsApp admin terbuka dengan pesan otomatis berisi nomor pesanan Anda.</li>
                            <li><span>2</span> Lampirkan <b>foto / screenshot bukti transfer</b> di chat tersebut, lalu kirim.</li>
                            <li><span>3</span> Setelah diverifikasi admin, buku otomatis masuk ke <b>Buku Saya</b>.</li>
                        </ul>
                    @endif

                    <form action="{{ route('account.orders.confirm-wa', $order) }}" method="POST" target="_blank" id="waForm">
                        @csrf
                        <button type="submit" class="wa-btn {{ $sent && $st === DigitalOrder::WAITING ? 'light' : '' }}">
                            <i class="fab fa-whatsapp"></i>
                            {{ $sent && $st === DigitalOrder::WAITING ? 'Kirim ulang konfirmasi' : 'Konfirmasi via WhatsApp' }}
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('js')
    <script>
        (function () {
            document.querySelectorAll('[data-copy]').forEach(function (b) {
                b.addEventListener('click', function () {
                    var done = function () { b.innerHTML = '<i class="fas fa-check"></i> Tersalin'; setTimeout(function () { b.innerHTML = '<i class="far fa-copy"></i> Salin angka'; }, 1800); };
                    if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.copy).then(done); else done();
                });
            });
            // WhatsApp dibuka di tab/aplikasi baru; halaman ini dimuat ulang agar penanda "sudah dikirim" tampil
            var f = document.getElementById('waForm');
            if (f) {
                f.addEventListener('submit', function () {
                    setTimeout(function () { f.removeAttribute('data-sending'); location.reload(); }, 1500);
                });
            }
        })();
    </script>
@endsection
