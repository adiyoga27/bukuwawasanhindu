{{--
    Halaman kategori (dipakai Kategori Buku & Kategori Artikel)
    $heading, $intro, $baseUrl, $countField, $countLabel, $publicPrefix (opsional), $itemLabel
--}}
<div class="adm-page-head">
    <div>
        <h1>{{ $heading }}</h1>
        <p>{{ $intro }}</p>
    </div>
    <div class="adm-page-actions">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFormModal">
            <i class="bx bx-plus"></i> Tambah Kategori
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover w-100 js-datatable">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Jumlah {{ $itemLabel }}</th>
                    <th>Status</th>
                    <th class="text-end" data-orderable="false">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($datas as $item)
                    <tr>
                        <td>
                            <b>{{ $item->name }}</b>
                            <br><small class="text-muted">/{{ $item->slug }}</small>
                        </td>
                        <td data-order="{{ $item->{$countField} }}">{{ $item->{$countField} }} {{ strtolower($itemLabel) }}</td>
                        <td>
                            @if ($item->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="adm-actions">
                                @if (!empty($publicPrefix))
                                    <a href="{{ url($publicPrefix . $item->slug) }}" target="_blank" rel="noopener" class="btn btn-light btn-icon" title="Lihat di website"><i class="bx bx-link-external"></i></a>
                                @endif
                                <button type="button" class="btn btn-soft-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editFormModal{{ $item->id }}">
                                    <i class="bx bx-edit-alt"></i> Edit
                                </button>
                                <form action="{{ url($baseUrl . '/' . $item->id) }}" method="POST" class="d-inline"
                                    data-confirm="Kategori &quot;{{ $item->name }}&quot; akan dihapus.{{ $item->{$countField} ? ' Ada ' . $item->{$countField} . ' ' . strtolower($itemLabel) . ' di kategori ini.' : '' }}">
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
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ $item ? url($baseUrl . '/' . $item->id) : url($baseUrl) }}" method="POST" class="modal-content">
                @csrf
                @if ($item)
                    @method('PUT')
                @endif
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $mid }}Label">{{ $item ? 'Edit Kategori' : 'Tambah Kategori' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="{{ $mid }}_name">Nama Kategori <span class="req">*</span></label>
                        <input type="text" class="form-control" name="name" id="{{ $mid }}_name" value="{{ $item?->name }}" required maxlength="255"
                            placeholder="mis. Upakara & Banten">
                        <span class="adm-help">Alamat (URL) kategori dibuat otomatis dari nama.</span>
                    </div>
                    <div>
                        <label class="form-label" for="{{ $mid }}_active">Status</label>
                        <select class="form-select" name="is_active" id="{{ $mid }}_active">
                            <option value="1" @selected(!$item || $item->is_active)>Aktif</option>
                            <option value="0" @selected($item && !$item->is_active)>Tidak Aktif</option>
                        </select>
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
