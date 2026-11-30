@extends('layouts.admin')
@section('title', 'Daftar Buku')
@section('content')
    @php
        $rupiah = fn ($v) => 'Rp' . number_format((float) $v, 0, ',', '.');
        $countActive = $datas->where('is_active', true)->count();
        $countOut = $datas->filter(fn ($d) => ((int) $d->total_in - (int) $d->total_out) <= 0)->count();
    @endphp

    <div class="adm-page-head">
        <div>
            <h1>Daftar Buku</h1>
            <p>Kelola semua buku yang dijual di website. Klik <b>Edit</b> untuk mengubah data, ikon <i class="bx bx-images"></i> untuk mengatur foto galeri.</p>
        </div>
        <div class="adm-page-actions">
            <a href="{{ url('admin/categories') }}" class="btn btn-light"><i class="bx bx-purchase-tag"></i> Kategori</a>
            <a href="{{ url('admin/products/create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Tambah Buku
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-blue"><i class="bx bx-book-open"></i></span><div><b>{{ $datas->count() }}</b><small>Total buku</small></div></div></div>
        <div class="col-sm-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-green"><i class="bx bx-show"></i></span><div><b>{{ $countActive }}</b><small>Tampil di website</small></div></div></div>
        <div class="col-sm-4"><a href="{{ url('admin/stocks') }}" class="card adm-stat mb-0"><span class="adm-stat-icon tone-red"><i class="bx bx-package"></i></span><div><b>{{ $countOut }}</b><small>Stok habis &rarr; atur stok</small></div></a></div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <table class="table table-hover w-100" id="productTable">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $item)
                        @php
                            $final = $item->discount > 0 ? $item->discount : $item->price;
                            $hasPromo = $item->discount > 0 && $item->discount < $item->price;
                            $stock = (int) $item->total_in - (int) $item->total_out;
                        @endphp
                        <tr>
                            <td>
                                <div class="adm-cell-media">
                                    @if ($item->thumbnail)
                                        <img src="{{ url('storage/' . $item->thumbnail) }}" alt="" loading="lazy">
                                    @else
                                        <span class="adm-ph"><i class="bx bx-image"></i></span>
                                    @endif
                                    <div>
                                        <b>{{ $item->title }}</b>
                                        <small>{{ $item->author }} · ditambahkan {{ $item->created_at?->format('d M Y') }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->category?->name ?? '-' }}</td>
                            <td data-order="{{ $final }}">
                                <b>{{ $rupiah($final) }}</b>
                                @if ($hasPromo)
                                    <br><small class="text-muted text-decoration-line-through">{{ $rupiah($item->price) }}</small>
                                @endif
                            </td>
                            <td data-order="{{ $stock }}">
                                <a href="{{ url('admin/stocks/' . $item->id) }}" class="badge {{ $stock <= 0 ? 'bg-danger' : ($stock <= 5 ? 'bg-warning' : 'bg-success') }} text-decoration-none" title="Lihat & atur stok">
                                    {{ $stock <= 0 ? 'Habis' : $stock . ' pcs' }}
                                </a>
                            </td>
                            <td>
                                @if ($item->is_active)
                                    <span class="badge bg-success">Tampil</span>
                                @else
                                    <span class="badge bg-secondary">Disembunyikan</span>
                                @endif
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ url('product/' . $item->slug) }}" target="_blank" rel="noopener" class="btn btn-light btn-icon" title="Lihat di website"><i class="bx bx-link-external"></i></a>
                                    <a href="{{ url('admin/products/' . $item->id . '/edit#galeri') }}" class="btn btn-soft-success btn-icon" title="Galeri foto ({{ $item->galleries_count }})"><i class="bx bx-images"></i></a>
                                    <a href="{{ url('admin/products/' . $item->id . '/edit') }}" class="btn btn-soft-primary btn-sm"><i class="bx bx-edit-alt"></i> Edit</a>
                                    <form action="{{ url('admin/products/' . $item->id) }}" method="POST" class="d-inline"
                                        data-confirm="Buku &quot;{{ $item->title }}&quot; akan dihapus dari website.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-soft-danger btn-icon" title="Hapus"><i class="bx bx-trash"></i></button>
                                    </form>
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
        $(function () { admDataTable('#productTable', { order: [] }); });
    </script>
@endsection
