@extends('layouts.admin')
@section('title', 'Artikel')
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>Artikel</h1>
            <p>Tulis artikel seputar ajaran & budaya Hindu untuk menarik pengunjung dari Google.</p>
        </div>
        <div class="adm-page-actions">
            <a href="{{ url('admin/category-article') }}" class="btn btn-light"><i class="bx bx-folder"></i> Kategori Artikel</a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFormModal">
                <i class="bx bx-plus"></i> Tulis Artikel
            </button>
        </div>
    </div>

    @if ($categories->isEmpty())
        <div class="adm-tip"><i class="bx bx-bulb"></i><div>Buat minimal satu <a href="{{ url('admin/category-article') }}">kategori artikel</a> terlebih dulu sebelum menulis artikel.</div></div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-hover w-100 js-datatable">
                <thead>
                    <tr>
                        <th>Artikel</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th class="text-end" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $item)
                        <tr>
                            <td>
                                <div class="adm-cell-media">
                                    @if ($item->featured_image)
                                        <img src="{{ url('storage/' . $item->featured_image) }}" class="wide" alt="" loading="lazy">
                                    @else
                                        <span class="adm-ph wide"><i class="bx bx-image"></i></span>
                                    @endif
                                    <div>
                                        <b>{{ $item->title }}</b>
                                        <small>{{ $item->created_at?->format('d M Y') }}{{ $item->user ? ' · ' . $item->user->name : '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->category?->name ?? '-' }}</td>
                            <td>
                                @if ($item->is_published)
                                    <span class="badge bg-success">Terbit</span>
                                @else
                                    <span class="badge bg-secondary">Draf</span>
                                @endif
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ url('articles/' . $item->slug) }}" target="_blank" rel="noopener" class="btn btn-light btn-icon" title="Lihat di website"><i class="bx bx-link-external"></i></a>
                                    <button type="button" class="btn btn-soft-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editFormModal{{ $item->id }}"><i class="bx bx-edit-alt"></i> Edit</button>
                                    <form action="{{ url('admin/articles/' . $item->id) }}" method="POST" class="d-inline" data-confirm="Artikel &quot;{{ $item->title }}&quot; akan dihapus permanen.">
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
        <div class="modal fade" id="{{ $mid }}" tabindex="-1" aria-labelledby="{{ $mid }}Label" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <form action="{{ $item ? url('admin/articles/' . $item->id) : url('admin/articles') }}" method="POST" enctype="multipart/form-data" class="modal-content js-article-form">
                    @csrf
                    @if ($item)
                        @method('PUT')
                    @endif
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title" id="{{ $mid }}Label">{{ $item ? 'Edit Artikel' : 'Tulis Artikel Baru' }}</h5>
                            <small class="text-muted">Kolom bertanda <span class="text-danger">*</span> wajib diisi.</small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body bg-soft">
                        @include('contents.admin.articles.form-fields', ['item' => $item, 'fid' => $item ? 'a' . $item->id : 'add'])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> {{ $item ? 'Simpan Perubahan' : 'Simpan Artikel' }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection

@section('js')
    <script src="{{ url('assets/libs/tinymce/tinymce.min.js') }}"></script>
    <script>
        tinymce.init({
            selector: 'textarea.elm1',
            height: 420,
            menubar: false,
            plugins: 'advlist autolink link image lists charmap preview anchor searchreplace wordcount visualblocks code fullscreen media table paste',
            toolbar: 'undo redo | styleselect | bold italic underline | bullist numlist blockquote | alignleft aligncenter alignright | link image | removeformat code fullscreen',
            branding: false,
            // Upload gambar ke server (paste / drag-drop / tombol Browse di dialog Image)
            images_upload_handler: function (blobInfo, success, failure) {
                uploadEditorImage(blobInfo.blob(), blobInfo.filename()).then(success).catch(failure);
            },
            automatic_uploads: true,
            image_title: true,
            file_picker_types: 'image',
            file_picker_callback: function (cb) {
                var input = document.createElement('input');
                input.type = 'file';
                input.accept = 'image/jpeg,image/png,image/webp,image/gif';
                input.onchange = function () {
                    var file = this.files[0];
                    if (!file) return;
                    uploadEditorImage(file, file.name)
                        .then(function (url) { cb(url, { title: file.name, alt: file.name }); })
                        .catch(function (msg) { Swal.fire({ icon: 'error', title: 'Upload gagal', text: msg }); });
                };
                input.click();
            },
        });
        function uploadEditorImage(blob, filename) {
            var fd = new FormData();
            fd.append('file', blob, filename);
            return fetch(@json(route('admin.upload-image')), { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' } })
                .catch(function () { throw 'Gagal mengunggah gambar.'; })
                .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) {
                    if (r.ok && j.location) return j.location;
                    var err = j.errors && j.errors.file ? j.errors.file[0] : (j.message || 'Gagal mengunggah gambar.');
                    throw err;
                }); });
        }
        // Editor ada di dalam modal Bootstrap: cegah modal "mencuri" fokus dari dialog TinyMCE,
        // kalau tidak, kolom di dialog Insert Image/Link tidak bisa diklik/diketik.
        document.addEventListener('focusin', function (e) {
            if (e.target.closest('.tox-tinymce, .tox-tinymce-aux, .moxman-window, .tam-assetmanager-root')) {
                e.stopImmediatePropagation();
            }
        }, true);
        // Isi editor wajib diisi (textarea asli disembunyikan TinyMCE)
        document.querySelectorAll('.js-article-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                tinymce.triggerSave();
                var ta = form.querySelector('textarea.elm1');
                if (!ta.value.replace(/<[^>]*>|&nbsp;|\s/g, '')) {
                    e.preventDefault();
                    Swal.fire({ icon: 'warning', title: 'Isi artikel masih kosong', text: 'Tulis isi artikel terlebih dahulu.' });
                    return;
                }
                var btn = form.querySelector('[type=submit]');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';
            });
        });
    </script>
@endsection
