@extends('layouts.admin')
@section('title', 'Atur Stok')
@section('content')
    @php
        $totalIn = (int) $stocks->sum('in');
        $totalOut = (int) $stocks->sum('out');
        $current = $totalIn - $totalOut;
    @endphp

    <div class="adm-page-head">
        <div>
            <a href="{{ url('admin/stocks') }}" class="small text-decoration-none"><i class="bx bx-arrow-back"></i> Kembali ke daftar stok</a>
            <h1 class="mt-1">{{ $product->title }}</h1>
            <p>Riwayat keluar-masuk stok buku ini. Setiap perubahan tercatat dan tidak bisa dihapus.</p>
        </div>
        <div class="adm-page-actions">
            <button class="btn btn-soft-danger" data-bs-toggle="modal" data-bs-target="#stockModal" data-type="out"><i class="bx bx-minus"></i> Stok Keluar</button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#stockModal" data-type="in"><i class="bx bx-plus"></i> Stok Masuk</button>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-green"><i class="bx bx-down-arrow-alt"></i></span><div><b>{{ $totalIn }}</b><small>Total masuk</small></div></div></div>
        <div class="col-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-red"><i class="bx bx-up-arrow-alt"></i></span><div><b>{{ $totalOut }}</b><small>Total keluar</small></div></div></div>
        <div class="col-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon {{ $current <= 0 ? 'tone-red' : 'tone-blue' }}"><i class="bx bx-package"></i></span><div><b>{{ $current }}</b><small>Stok sekarang</small></div></div></div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <div class="adm-card-head"><h2>Riwayat Stok</h2></div>
            <table class="table table-hover w-100" id="historyTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>No. Referensi</th>
                        <th>Sisa Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stocks as $stock)
                        <tr>
                            <td data-order="{{ $stock->created_at?->timestamp }}">{{ $stock->created_at?->format('d M Y, H:i') }}</td>
                            <td>
                                @if ($stock->in > 0)
                                    <span class="badge bg-success">Masuk</span>
                                @else
                                    <span class="badge bg-danger">Keluar</span>
                                @endif
                            </td>
                            <td class="fw-semibold {{ $stock->in > 0 ? 'text-success' : 'text-danger' }}">{{ $stock->in > 0 ? '+' . $stock->in : '−' . $stock->out }}</td>
                            <td class="adm-wrap">{{ $stock->description ?: '-' }}</td>
                            <td>{{ $stock->reference ?: '-' }}</td>
                            <td class="fw-bold">{{ $stock->balance }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="stockModal" tabindex="-1" aria-labelledby="stockModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('stocks.store') }}" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="stockModalLabel">Catat Perubahan Stok</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="adm-price-preview mb-3">Stok sekarang: <b>{{ $current }} pcs</b> → setelah disimpan: <b id="stockAfter">{{ $current }}</b> pcs</div>
                    <label class="form-label">Jenis <span class="req">*</span></label>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="adjustment_type" id="typeIn" value="in" checked>
                            <label class="btn btn-light w-100" for="typeIn"><i class="bx bx-plus text-success"></i> Stok Masuk</label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="adjustment_type" id="typeOut" value="out">
                            <label class="btn btn-light w-100" for="typeOut"><i class="bx bx-minus text-danger"></i> Stok Keluar</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="quantity">Jumlah <span class="req">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" required placeholder="mis. 10">
                            <span class="input-group-text">pcs</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="stockDesc">Keterangan <span class="opt">(opsional)</span></label>
                        <input type="text" class="form-control" id="stockDesc" name="description" list="stockReasons" placeholder="mis. Restock dari percetakan">
                        <datalist id="stockReasons">
                            <option value="Restock dari percetakan"></option>
                            <option value="Terjual via WhatsApp"></option>
                            <option value="Terjual via Shopee"></option>
                            <option value="Terjual via Tokopedia"></option>
                            <option value="Terjual via Lazada"></option>
                            <option value="Terjual via TikTok Shop"></option>
                            <option value="Buku rusak"></option>
                            <option value="Penyesuaian stok opname"></option>
                        </datalist>
                    </div>
                    <div>
                        <label class="form-label" for="stockRef">No. Referensi <span class="opt">(opsional)</span></label>
                        <input type="text" class="form-control" id="stockRef" name="reference" placeholder="mis. nomor nota / invoice">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(function () {
            admDataTable('#historyTable', { order: [[0, 'desc']] });
            var current = {{ $current }};
            var $after = $('#stockAfter');
            function recalc() {
                var q = parseInt($('#quantity').val(), 10) || 0;
                var type = $('input[name=adjustment_type]:checked').val();
                var after = type === 'in' ? current + q : current - q;
                $after.text(after).toggleClass('text-danger', after < 0);
            }
            $('#quantity, input[name=adjustment_type]').on('input change', recalc);
            $('#stockModal').on('show.bs.modal', function (e) {
                var type = $(e.relatedTarget).data('type') || 'in';
                $('#' + (type === 'in' ? 'typeIn' : 'typeOut')).prop('checked', true);
                recalc();
            }).on('shown.bs.modal', function () { $('#quantity').trigger('focus'); });
        });
    </script>
@endsection
