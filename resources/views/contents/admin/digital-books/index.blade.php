@extends('layouts.admin')
@section('title', 'Buku Digital')
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>Buku Digital</h1>
            <p>E-book (PDF) yang dijual di website. Pembeli membaca di halaman <b>Koleksi Saya</b> setelah pembayaran diverifikasi.</p>
        </div>
        <div class="adm-page-actions">
            <a href="{{ route('digital.index') }}" target="_blank" rel="noopener" class="btn btn-light"><i class="bx bx-link-external"></i> Lihat toko</a>
            <a href="{{ url('admin/digital-books/create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Tambah Buku Digital</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover w-100 js-datatable">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Harga</th>
                        <th>Akses</th>
                        <th>Pemilik</th>
                        <th>Status</th>
                        <th class="text-end" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $b)
                        <tr>
                            <td>
                                <div class="adm-cell-media" style="min-width:220px">
                                    <img src="{{ $b->cover_url }}" alt="" loading="lazy">
                                    <div><b>{{ $b->title }}</b><small>{{ $b->author ?: '-' }} · {{ $b->category?->name ?? 'Tanpa kategori' }} · {{ $b->file_size_label }}</small></div>
                                </div>
                            </td>
                            <td data-order="{{ $b->finalPrice() }}">
                                @if ($b->isFree())
                                    <span class="badge bg-success-subtle text-success">Gratis</span>
                                @else
                                    <b>{{ \App\Models\DigitalBook::rupiah($b->finalPrice()) }}</b>
                                    @if ($b->hasPromo())<br><small class="text-muted"><s>{{ \App\Models\DigitalBook::rupiah($b->price) }}</s></small>@endif
                                @endif
                            </td>
                            <td>
                                @if ($b->is_downloadable)
                                    <span class="badge bg-success-subtle text-success"><i class="bx bx-download"></i> Bisa diunduh</span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary"><i class="bx bx-lock-alt"></i> Baca online saja</span>
                                @endif
                            </td>
                            <td data-order="{{ $b->owners_count }}">{{ $b->owners_count }} orang</td>
                            <td>
                                @if ($b->is_active)
                                    <span class="badge bg-success">Tampil</span>
                                @else
                                    <span class="badge bg-secondary">Disembunyikan</span>
                                @endif
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ url('admin/digital-books/' . $b->id . '/edit') }}" class="btn btn-soft-primary btn-sm"><i class="bx bx-edit-alt"></i> Edit</a>
                                    <form action="{{ url('admin/digital-books/' . $b->id) }}" method="POST" class="d-inline" data-confirm="Buku digital &quot;{{ $b->title }}&quot; akan dihapus dari toko. Pembeli yang sudah memiliki tetap bisa membaca.">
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
