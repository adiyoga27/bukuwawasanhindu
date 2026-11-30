@extends('layouts.admin')
@section('title', 'Kutipan')
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>Kutipan Tulisan</h1>
            <p>Kutipan berstatus <b>Aktif</b> tampil bergantian di homepage, diurutkan dari angka urutan terkecil.</p>
        </div>
        <div class="adm-page-actions">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-light"><i class="bx bx-link-external"></i> Lihat di homepage</a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addQuoteModal">
                <i class="bx bx-plus"></i> Tambah Kutipan
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
                    <table class="table table-hover w-100 js-datatable">
                        <thead>
                            <tr>
                                <th>Urutan</th>
                                <th>Kutipan</th>
                                <th>Penulis</th>
                                <th>Sumber</th>
                                <th>Status</th>
                                <th class="text-end" data-orderable="false">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($datas as $item)
                                <tr>
                                    <td>{{ $item->sort_order }}</td>
                                    <td style="white-space: normal; min-width: 280px;">“{{ \Illuminate\Support\Str::limit($item->content, 140) }}”</td>
                                    <td>{{ $item->author ?: '-' }}</td>
                                    <td>{{ $item->source ?: '-' }}</td>
                                    <td>
                                        @if ($item->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="adm-actions">
                                            <button type="button" class="btn btn-soft-primary btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#editQuoteModal{{ $item->id }}">
                                                <i class="bx bx-edit-alt"></i> Edit
                                            </button>
                                            <form action="{{ url('admin/quotes/' . $item->id) }}" method="POST" class="d-inline"
                                                data-confirm="Kutipan ini akan dihapus.">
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

    {{-- Modal tambah --}}
    @include('contents.admin.quotes.form-modal', [
        'modalId' => 'addQuoteModal',
        'title' => 'Tambah Kutipan',
        'action' => url('admin/quotes'),
        'quote' => null,
    ])

    {{-- Modal edit (di luar tabel agar tidak terganggu datatable) --}}
    @foreach ($datas as $item)
        @include('contents.admin.quotes.form-modal', [
            'modalId' => 'editQuoteModal' . $item->id,
            'title' => 'Edit Kutipan',
            'action' => url('admin/quotes/' . $item->id),
            'quote' => $item,
        ])
    @endforeach
@endsection

@section('js')
    <script>
        // Penghitung karakter isi kutipan
        document.querySelectorAll('.quote-content').forEach(function (ta) {
            var counter = document.getElementById(ta.id + '_count');
            var update = function () { counter.textContent = ta.value.length + ' / 1000 karakter'; };
            ta.addEventListener('input', update);
            update();
        });
    </script>
@endsection
