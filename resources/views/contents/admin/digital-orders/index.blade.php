@extends('layouts.admin')
@php use App\Models\DigitalOrder; use App\Models\DigitalBook; @endphp
@section('title', 'Pesanan Buku Digital')
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>Pesanan Buku Digital</h1>
            <p>Cek konfirmasi WhatsApp & mutasi rekening, lalu klik <b>Terima</b> agar buku otomatis masuk ke koleksi pembeli.</p>
        </div>
        <div class="adm-page-actions">
            <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#payInfoModal"><i class="bx bx-credit-card"></i> Info Rekening</button>
        </div>
    </div>

    @if (blank($paymentInfo))
        <div class="alert alert-warning d-flex gap-2 align-items-center" style="border-radius:14px">
            <i class="bx bx-error fs-4"></i>
            <div>Info rekening pembayaran belum diisi. Pembeli tidak tahu harus transfer ke mana. <a href="#" data-bs-toggle="modal" data-bs-target="#payInfoModal"><b>Isi sekarang</b></a></div>
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3"><div class="card adm-stat mb-0 h-100"><span class="adm-stat-icon tone-violet"><i class="bx bx-time-five"></i></span><div><b>{{ $counts[DigitalOrder::WAITING] ?? 0 }}</b><small>Perlu diverifikasi</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="card adm-stat mb-0 h-100"><span class="adm-stat-icon tone-amber"><i class="bx bx-wallet"></i></span><div><b>{{ $counts[DigitalOrder::PENDING] ?? 0 }}</b><small>Belum bayar</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="card adm-stat mb-0 h-100"><span class="adm-stat-icon tone-green"><i class="bx bx-check-circle"></i></span><div><b>{{ $counts[DigitalOrder::PAID] ?? 0 }}</b><small>Lunas</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="card adm-stat mb-0 h-100"><span class="adm-stat-icon tone-blue"><i class="bx bx-money"></i></span><div><b>{{ DigitalBook::rupiah($revenue) }}</b><small>Total pendapatan</small></div></div></div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <a href="{{ url('admin/digital-orders') }}" class="btn btn-sm {{ $status ? 'btn-light' : 'btn-primary' }}">Semua</a>
                @foreach (DigitalOrder::STATUSES as $key => [$label, $color])
                    <a href="{{ url('admin/digital-orders?status=' . $key) }}" class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-light' }}">{{ $label }} <span class="badge bg-{{ $color }} ms-1">{{ $counts[$key] ?? 0 }}</span></a>
                @endforeach
            </div>
            <table class="table table-hover w-100 js-datatable">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-end" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $o)
                        <tr>
                            <td><b>{{ $o->invoice }}</b><br><small class="text-muted">{{ $o->items_count }} buku</small></td>
                            <td>{{ $o->customer?->name ?? '-' }}<br><small class="text-muted">{{ $o->customer?->email }}</small></td>
                            <td data-order="{{ $o->total }}">{{ $o->total ? DigitalBook::rupiah($o->total) : 'Gratis' }}</td>
                            <td><span class="badge bg-{{ $o->statusColor() }}">{{ $o->statusLabel() }}</span>
                                @if ($o->wa_confirmed_at && $o->status !== DigitalOrder::PAID)<br><small class="text-success"><i class="bx bxl-whatsapp"></i> Konfirmasi WA {{ $o->wa_confirmed_at->diffForHumans() }}</small>@endif</td>
                            <td data-order="{{ $o->created_at->timestamp }}">{{ $o->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end"><a href="{{ route('admin.digital-orders.show', $o) }}" class="btn btn-sm {{ $o->status === DigitalOrder::WAITING ? 'btn-primary' : 'btn-soft-primary' }}"><i class="bx bx-search-alt"></i> {{ $o->status === DigitalOrder::WAITING ? 'Verifikasi' : 'Detail' }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="payInfoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.digital-orders.payment-info') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Info Rekening Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">Ditampilkan ke pembeli di halaman pesanan. Tulis nama bank, nomor rekening, dan atas nama.</p>
                    <textarea name="payment_info" class="form-control" rows="7" maxlength="3000" placeholder="BCA 1234567890&#10;a.n. Buku Wawasan Hindu&#10;&#10;BRI 0987654321&#10;a.n. ...">{{ $paymentInfo }}</textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
