{{-- Kartu pesanan dengan langkah berikutnya yang jelas --}}
@php
    use App\Models\DigitalOrder;
    $o->loadMissing('items');
    [$nextIcon, $nextText, $nextClass] = match ($o->status) {
        DigitalOrder::PENDING => ['fa-hand-point-right', 'Silakan transfer, lalu kirim konfirmasi lewat WhatsApp.', 'u-alert-warn'],
        DigitalOrder::WAITING => ['fa-hourglass-half', 'Pembayaran sedang dicek admin. Mohon ditunggu.', 'u-alert-info'],
        DigitalOrder::REJECTED => ['fa-exclamation-circle', 'Pembayaran perlu dicek ulang. Buka untuk melihat keterangan.', 'u-alert-bad'],
        DigitalOrder::PAID => ['fa-check-circle', 'Selesai. Buku sudah ada di Buku Saya.', 'u-alert-ok'],
        default => ['fa-ban', 'Pesanan dibatalkan.', ''],
    };
@endphp
<article class="u-card u-order">
    <div class="u-order-top">
        <div>
            <b>Pesanan {{ $o->invoice }}</b>
            <small>{{ $o->created_at->translatedFormat('d F Y') }}</small>
        </div>
        <span class="u-order-total">{{ $o->total ? \App\Models\DigitalBook::rupiah($o->total) : 'Gratis' }}</span>
    </div>
    <ul class="u-order-books">
        @foreach ($o->items->take(3) as $it)
            <li>{{ $it->title }}</li>
        @endforeach
        @if ($o->items->count() > 3)<li>dan {{ $o->items->count() - 3 }} buku lainnya</li>@endif
    </ul>
    <div class="u-order-next {{ $nextClass }}" style="border-width:0">
        <i class="fas {{ $nextIcon }}"></i><span><b class="d-inline">{{ $o->statusLabel() }}.</b> {{ $nextText }}</span>
    </div>
    @if (in_array($o->status, [DigitalOrder::PENDING, DigitalOrder::REJECTED], true))
        <a href="{{ route('account.orders.show', $o) }}" class="u-btn u-btn-primary u-btn-block"><i class="fas fa-wallet"></i> Bayar Sekarang</a>
    @elseif ($o->status === DigitalOrder::PAID)
        <a href="{{ route('account.library') }}" class="u-btn u-btn-green u-btn-block"><i class="fas fa-book-open"></i> Baca Buku</a>
    @else
        <a href="{{ route('account.orders.show', $o) }}" class="u-btn u-btn-outline u-btn-block">Lihat Detail</a>
    @endif
</article>
