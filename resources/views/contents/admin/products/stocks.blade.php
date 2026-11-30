@extends('layouts.admin')
@section('title', 'Stok Buku')
@section('content')
    @php
        $rows = $products->map(fn ($p) => tap($p, fn ($p) => $p->current_stock = (int) $p->total_in - (int) $p->total_out));
        $out = $rows->where('current_stock', '<=', 0)->count();
        $low = $rows->filter(fn ($p) => $p->current_stock > 0 && $p->current_stock <= 5)->count();
    @endphp

    <div class="adm-page-head">
        <div>
            <h1>Stok Buku</h1>
            <p>Pantau jumlah stok setiap buku. Klik <b>Atur Stok</b> untuk mencatat buku masuk (restock) atau keluar (terjual/rusak).</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-blue"><i class="bx bx-book-open"></i></span><div><b>{{ $rows->count() }}</b><small>Judul buku</small></div></div></div>
        <div class="col-sm-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-amber"><i class="bx bx-error"></i></span><div><b>{{ $low }}</b><small>Stok menipis (≤ 5)</small></div></div></div>
        <div class="col-sm-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-red"><i class="bx bx-package"></i></span><div><b>{{ $out }}</b><small>Stok habis</small></div></div></div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <table class="table table-hover w-100" id="stockTable">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Total Masuk</th>
                        <th>Total Keluar</th>
                        <th>Stok Sekarang</th>
                        <th class="text-end" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $product)
                        <tr>
                            <td>
                                <div class="adm-cell-media">
                                    @if ($product->thumbnail)
                                        <img src="{{ url('storage/' . $product->thumbnail) }}" alt="" loading="lazy">
                                    @else
                                        <span class="adm-ph"><i class="bx bx-image"></i></span>
                                    @endif
                                    <div><b>{{ $product->title }}</b><small>{{ $product->category?->name }}</small></div>
                                </div>
                            </td>
                            <td class="text-success fw-semibold">+{{ (int) $product->total_in }}</td>
                            <td class="text-danger fw-semibold">−{{ (int) $product->total_out }}</td>
                            <td data-order="{{ $product->current_stock }}">
                                <span class="badge {{ $product->current_stock <= 0 ? 'bg-danger' : ($product->current_stock <= 5 ? 'bg-warning' : 'bg-success') }}" style="font-size:.8rem">
                                    {{ $product->current_stock <= 0 ? 'Habis' : $product->current_stock . ' pcs' }}
                                </span>
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ url('admin/stocks/' . $product->id) }}" class="btn btn-soft-primary btn-sm"><i class="bx bx-slider-alt"></i> Atur Stok</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(function () { admDataTable('#stockTable', { order: [[3, 'asc']] }); });
    </script>
@endsection
