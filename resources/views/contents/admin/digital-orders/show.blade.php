@extends('layouts.admin')
@php
    use App\Models\DigitalOrder; use App\Models\DigitalBook;
    $wa = preg_replace('/\D/', '', (string) $order->customer?->phone);
    if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
@endphp
@section('title', 'Pesanan ' . $order->invoice)
@section('content')
    <div class="adm-page-head">
        <div>
            <a href="{{ url('admin/digital-orders') }}" class="small text-decoration-none"><i class="bx bx-arrow-back"></i> Kembali ke Pesanan</a>
            <h1 class="mt-1">{{ $order->invoice }} <span class="badge bg-{{ $order->statusColor() }} align-middle" style="font-size:.8rem">{{ $order->statusLabel() }}</span></h1>
            <p>Dibuat {{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="adm-card-head"><h2><i class="bx bx-receipt text-primary"></i> Rincian</h2></div>
                    <table class="table align-middle mb-0">
                        @foreach ($order->items as $it)
                            <tr>
                                <td style="width:52px"><img src="{{ $it->book?->cover_url ?? url('assets/images/logo.jpg') }}" alt="" style="width:40px;height:54px;object-fit:cover;border-radius:6px"></td>
                                <td>{{ $it->title }}</td>
                                <td class="text-end">{{ $it->price ? DigitalBook::rupiah($it->price) : 'Gratis' }}</td>
                            </tr>
                        @endforeach
                        <tr><th colspan="2" class="text-end">Total</th><th class="text-end fs-5">{{ DigitalBook::rupiah($order->total) }}</th></tr>
                    </table>
                    @if ($order->customer_note)
                        <div class="alert alert-light border small mt-3 mb-0"><b>Catatan pembeli:</b> {{ $order->customer_note }}</div>
                    @endif
                    @if ($order->admin_note)
                        <div class="alert alert-light border small mt-2 mb-0"><b>Catatan admin:</b> {{ $order->admin_note }}</div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="adm-card-head"><h2><i class="bx bx-user text-primary"></i> Pembeli</h2></div>
                    @if ($order->customer)
                        <p class="mb-1"><b>{{ $order->customer->name }}</b></p>
                        <p class="mb-1 text-muted">{{ $order->customer->email }}{{ $order->customer->phone ? ' · ' . $order->customer->phone : '' }}</p>
                        <div class="d-flex gap-2 mt-2">
                            <a href="{{ route('admin.customers.show', $order->customer) }}" class="btn btn-light btn-sm"><i class="bx bx-user"></i> Lihat pembeli</a>
                            @if ($wa)
                                <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo ' . $order->customer->name . ', terkait pesanan buku digital ' . $order->invoice . ' di Buku Wawasan Hindu...') }}" target="_blank" rel="noopener" class="btn btn-success btn-sm"><i class="bx bxl-whatsapp"></i> WhatsApp</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="adm-card-head"><h2><i class="bx bxl-whatsapp text-success"></i> Konfirmasi Pembayaran</h2></div>
                    @if ($order->wa_confirmed_at)
                        <div class="d-flex gap-3 align-items-center p-3 rounded-3 mb-2" style="background:#dcfce7;color:#14532d">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0" style="width:42px;height:42px;background:#16a34a;font-size:1.3rem"><i class="bx bx-check"></i></span>
                            <div>
                                <b>Pembeli sudah konfirmasi via WhatsApp</b><br>
                                <small>{{ $order->wa_confirmed_at->translatedFormat('d M Y, H:i') }} ({{ $order->wa_confirmed_at->diffForHumans() }}){{ $order->wa_confirm_count > 1 ? ' · dikirim ' . $order->wa_confirm_count . 'x' : '' }}</small>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">Cek chat WhatsApp toko dengan no. pesanan <b>{{ $order->invoice }}</b> dan pastikan dana <b>{{ DigitalBook::rupiah($order->total) }}</b> sudah masuk sebelum menerima.</p>
                    @else
                        <div class="adm-empty"><i class="bx bx-time-five"></i>Pembeli belum mengirim konfirmasi pembayaran via WhatsApp.</div>
                    @endif
                    @if ($order->payment_proof)
                        <hr>
                        <p class="small text-muted mb-2">Bukti transfer (unggahan lama) atas nama <b class="text-dark">{{ $order->payer_name ?: '-' }}</b></p>
                        <a href="{{ route('admin.digital-orders.proof', $order) }}" target="_blank" rel="noopener" class="btn btn-light w-100"><i class="bx bx-image"></i> Lihat bukti transfer</a>
                    @endif
                </div>
            </div>

            @if ($order->status !== DigitalOrder::PAID)
                <div class="card">
                    <div class="card-body">
                        <div class="adm-card-head"><h2><i class="bx bx-check-shield text-primary"></i> Verifikasi</h2></div>
                        <form action="{{ route('admin.digital-orders.approve', $order) }}" method="POST" class="mb-3" data-approve>
                            @csrf
                            <input type="text" name="admin_note" class="form-control mb-2" maxlength="500" placeholder="Catatan (opsional)">
                            <button type="submit" class="btn btn-success w-100"><i class="bx bx-check"></i> Terima Pembayaran &amp; Berikan Akses Buku</button>
                        </form>
                        @if ($order->status !== DigitalOrder::CANCELLED)
                            <form action="{{ route('admin.digital-orders.reject', $order) }}" method="POST">
                                @csrf
                                <textarea name="admin_note" class="form-control mb-2" rows="2" maxlength="500" required placeholder="Alasan penolakan, mis. nominal kurang / bukti tidak jelas"></textarea>
                                <button type="submit" class="btn btn-soft-danger w-100"><i class="bx bx-x"></i> Tolak Pembayaran</button>
                            </form>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-success" style="border-radius:14px"><i class="bx bx-check-circle"></i> Lunas {{ $order->paid_at?->translatedFormat('d M Y, H:i') }}. Buku sudah ada di koleksi pembeli.</div>
            @endif
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.querySelectorAll('form[data-approve]').forEach(function (f) {
            f.addEventListener('submit', function (e) {
                if (f.dataset.ok) return;
                e.preventDefault();
                Swal.fire({ icon: 'question', title: 'Terima pembayaran?', text: 'Pastikan dana sudah masuk ke rekening. Buku akan langsung bisa dibaca pembeli.', showCancelButton: true, confirmButtonText: 'Ya, terima', cancelButtonText: 'Batal', confirmButtonColor: '#16a34a', reverseButtons: true })
                    .then(function (r) { if (r.isConfirmed) { f.dataset.ok = 1; f.submit(); } });
            });
        });
    </script>
@endsection
