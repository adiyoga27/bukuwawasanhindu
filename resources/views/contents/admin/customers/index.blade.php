@extends('layouts.admin')
@section('title', 'Pelanggan')
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>Pelanggan Buku Digital</h1>
            <p>Akun pembeli yang mendaftar di website. Anda bisa memberi akses buku manual, reset password, atau menonaktifkan akun.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover w-100 js-datatable">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Koleksi</th>
                        <th>Pesanan</th>
                        <th>Terdaftar</th>
                        <th class="text-end" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $c)
                        <tr>
                            <td>
                                <div class="adm-cell-media">
                                    <span class="adm-ph round">{{ $c->initial }}</span>
                                    <div><b>{{ $c->name }}</b><small>{!! $c->is_active ? '<span class="text-success">Aktif</span>' : '<span class="text-danger">Nonaktif</span>' !!}</small></div>
                                </div>
                            </td>
                            <td>{{ $c->email }}<br><small class="text-muted">{{ $c->phone ?: '-' }}</small></td>
                            <td data-order="{{ $c->books_count }}">{{ $c->books_count }} buku</td>
                            <td data-order="{{ $c->orders_count }}">{{ $c->orders_count }}</td>
                            <td data-order="{{ $c->created_at->timestamp }}">{{ $c->created_at->format('d/m/Y') }}</td>
                            <td class="text-end"><a href="{{ route('admin.customers.show', $c) }}" class="btn btn-soft-primary btn-sm"><i class="bx bx-user"></i> Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
