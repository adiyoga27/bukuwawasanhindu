@extends('layouts.admin')
@section('title', 'Testimoni')
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>Testimoni</h1>
            <p>Ulasan dari pembeli. Testimoni terbaru tampil di homepage dan halaman Testimoni untuk meningkatkan kepercayaan.</p>
        </div>
        <div class="adm-page-actions">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFormModal">
                <i class="bx bx-plus"></i> Tambah Testimoni
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover w-100 js-datatable">
                <thead>
                    <tr>
                        <th>Pemberi Testimoni</th>
                        <th>Ulasan</th>
                        <th>Rating</th>
                        <th class="text-end" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $item)
                        <tr>
                            <td>
                                <div class="adm-cell-media" style="min-width:180px">
                                    @if ($item->photo)
                                        <img src="{{ url('storage/' . $item->photo) }}" class="round" alt="" loading="lazy">
                                    @else
                                        <span class="adm-ph round">{{ mb_strtoupper(mb_substr($item->name, 0, 1)) }}</span>
                                    @endif
                                    <div><b>{{ $item->name }}</b><small>{{ $item->role ?: '-' }}</small></div>
                                </div>
                            </td>
                            <td class="adm-wrap">{{ \Illuminate\Support\Str::limit($item->message, 140) }}</td>
                            <td data-order="{{ $item->rating }}">
                                <span class="adm-rating">@for ($i = 1; $i <= 5; $i++)<i class="bx {{ $i <= $item->rating ? 'bxs-star' : 'bx-star' }}"></i>@endfor</span>
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <button type="button" class="btn btn-soft-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editFormModal{{ $item->id }}"><i class="bx bx-edit-alt"></i> Edit</button>
                                    <form action="{{ url('admin/testimonies/' . $item->id) }}" method="POST" class="d-inline" data-confirm="Testimoni dari &quot;{{ $item->name }}&quot; akan dihapus.">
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

    @foreach (array_merge([null], $datas->all()) as $item)
        @php $mid = $item ? 'editFormModal' . $item->id : 'addFormModal'; @endphp
        <div class="modal fade" id="{{ $mid }}" tabindex="-1" aria-labelledby="{{ $mid }}Label" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <form action="{{ $item ? url('admin/testimonies/' . $item->id) : url('admin/testimonies') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                    @csrf
                    @if ($item)
                        @method('PUT')
                    @endif
                    <div class="modal-header">
                        <h5 class="modal-title" id="{{ $mid }}Label">{{ $item ? 'Edit Testimoni' : 'Tambah Testimoni' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="{{ $mid }}_name">Nama <span class="req">*</span></label>
                                        <input type="text" class="form-control" name="name" id="{{ $mid }}_name" value="{{ $item?->name }}" required maxlength="255" placeholder="mis. Made Sudarsana">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="{{ $mid }}_role">Keterangan <span class="opt">(opsional)</span></label>
                                        <input type="text" class="form-control" name="role" id="{{ $mid }}_role" value="{{ $item?->role }}" maxlength="255" placeholder="mis. Pemangku, Denpasar">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="{{ $mid }}_message">Isi Testimoni <span class="req">*</span></label>
                                        <textarea class="form-control" name="message" id="{{ $mid }}_message" rows="5" required placeholder="Tulis ulasan pembeli...">{{ $item?->message }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="{{ $mid }}_rating">Rating <span class="req">*</span></label>
                                        <select class="form-select" name="rating" id="{{ $mid }}_rating" required>
                                            @for ($r = 5; $r >= 1; $r--)
                                                <option value="{{ $r }}" @selected(($item?->rating ?? 5) == $r)>{{ str_repeat('★', $r) . str_repeat('☆', 5 - $r) }} ({{ $r }} bintang)</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Foto <span class="opt">(opsional)</span></label>
                                @if ($item?->photo)
                                    <img src="{{ url('storage/' . $item->photo) }}" class="img-fluid rounded border mb-2" alt="Foto saat ini" style="max-height:140px">
                                @endif
                                <label class="adm-upload d-block">
                                    <img class="adm-upload-preview" alt="Preview foto">
                                    <i class="bx bx-user-circle"></i>
                                    <p><b>Pilih foto</b><br>maks 2MB<br><span class="adm-upload-name"></span></p>
                                    <input type="file" name="photo" accept="image/*">
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
