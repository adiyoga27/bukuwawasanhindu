@extends('layouts.admin')
@php use App\Models\DigitalBook; @endphp
@section('title', $customer->name)
@section('content')
    <div class="adm-page-head">
        <div>
            <a href="{{ route('admin.users.index', ['tab' => 'customer']) }}" class="small text-decoration-none"><i class="bx bx-arrow-back"></i> Kembali ke Kelola Pengguna</a>
            <h1 class="mt-1">{{ $customer->name }} @unless ($customer->is_active)<span class="badge bg-danger align-middle" style="font-size:.75rem">Nonaktif</span>@endunless</h1>
            <p>{{ $customer->email }}{{ $customer->phone ? ' · ' . $customer->phone : '' }} · terdaftar {{ $customer->created_at->translatedFormat('d M Y') }}{{ $customer->last_login_at ? ' · login terakhir ' . $customer->last_login_at->diffForHumans() : '' }}</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="adm-card-head"><h2><i class="bx bx-book-open text-primary"></i> Koleksi Buku</h2><small class="text-muted">{{ $customer->books->count() }} buku</small></div>
                    @if ($customer->books->isEmpty())
                        <div class="adm-empty"><i class="bx bx-book"></i>Belum memiliki buku digital.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                @foreach ($customer->books as $b)
                                    <tr>
                                        <td style="width:48px"><img src="{{ $b->cover_url }}" alt="" style="width:36px;height:48px;object-fit:cover;border-radius:6px"></td>
                                        <td><b>{{ $b->title }}</b>{!! $b->trashed() ? ' <span class="badge bg-secondary">dihapus dari toko</span>' : '' !!}<br>
                                            <small class="text-muted">Dimiliki sejak {{ $b->pivot->created_at?->format('d/m/Y') }}{{ $b->pivot->last_page ? ' · terakhir baca hlm. ' . $b->pivot->last_page : '' }}</small></td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.customers.revoke', [$customer, $b->id]) }}" method="POST" data-confirm="Akses buku &quot;{{ $b->title }}&quot; akan dicabut dari pelanggan ini.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-soft-danger btn-sm" title="Cabut akses"><i class="bx bx-x"></i> Cabut</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="adm-card-head"><h2><i class="bx bx-receipt text-primary"></i> Pesanan</h2></div>
                    @if ($customer->orders->isEmpty())
                        <div class="adm-empty"><i class="bx bx-receipt"></i>Belum ada pesanan.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                @foreach ($customer->orders as $o)
                                    <tr>
                                        <td><a href="{{ route('admin.digital-orders.show', $o) }}"><b>{{ $o->invoice }}</b></a><br><small class="text-muted">{{ $o->created_at->format('d/m/Y H:i') }} · {{ $o->items_count }} buku</small></td>
                                        <td>{{ DigitalBook::rupiah($o->total) }}</td>
                                        <td class="text-end"><span class="badge bg-{{ $o->statusColor() }}">{{ $o->statusLabel() }}</span></td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="adm-card-head"><h2><i class="bx bx-gift text-primary"></i> Beri Akses Buku</h2></div>
                    <p class="small text-muted">Untuk pembayaran di luar website (mis. via WhatsApp) atau hadiah.</p>
                    @if ($available->isEmpty())
                        <div class="small text-muted">Pelanggan sudah memiliki semua buku digital.</div>
                    @else
                        <form action="{{ route('admin.customers.grant', $customer) }}" method="POST">
                            @csrf
                            <select name="digital_book_id" class="form-select mb-2" required>
                                <option value="">— Pilih buku —</option>
                                @foreach ($available as $b)
                                    <option value="{{ $b->id }}">{{ $b->title }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary w-100"><i class="bx bx-plus"></i> Tambahkan ke Koleksi</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <div class="adm-card-head"><h2><i class="bx bx-key text-primary"></i> Reset Password</h2></div>
                    <p class="small text-muted">Bila pembeli lupa password. Beritahukan password baru lewat WhatsApp.</p>
                    <form action="{{ route('admin.customers.password', $customer) }}" method="POST">
                        @csrf
                        <div class="input-group mb-2">
                            <input type="text" name="password" id="newPass" class="form-control" minlength="8" required placeholder="Password baru (min. 8)">
                            <button type="button" class="btn btn-light" id="genPass" title="Buat acak"><i class="bx bx-shuffle"></i></button>
                        </div>
                        <button type="submit" class="btn btn-warning w-100"><i class="bx bx-key"></i> Simpan Password Baru</button>
                    </form>
                </div>
            </div>

            <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST">
                @csrf
                <button type="submit" class="btn {{ $customer->is_active ? 'btn-soft-danger' : 'btn-success' }} w-100">
                    <i class="bx {{ $customer->is_active ? 'bx-block' : 'bx-check' }}"></i> {{ $customer->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                </button>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.getElementById('genPass').addEventListener('click', function () {
            var c = 'abcdefghjkmnpqrstuvwxyz23456789', s = '';
            var a = new Uint32Array(10); crypto.getRandomValues(a);
            for (var i = 0; i < 10; i++) s += c[a[i] % c.length];
            document.getElementById('newPass').value = s;
        });
    </script>
@endsection
