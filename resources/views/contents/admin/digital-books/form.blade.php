@extends('layouts.admin')
@php
    $isEdit = $book->exists;
    $val = fn ($f, $d = null) => old($f, $book->{$f} ?? $d);
    $inv = fn ($f) => $errors->has($f) ? ' is-invalid' : '';
    $maxUpload = ini_get('upload_max_filesize');
@endphp
@section('title', $isEdit ? 'Edit Buku Digital' : 'Tambah Buku Digital')
@section('content')
    <div class="adm-page-head">
        <div>
            <a href="{{ url('admin/digital-books') }}" class="small text-decoration-none"><i class="bx bx-arrow-back"></i> Kembali ke Buku Digital</a>
            <h1 class="mt-1">{{ $isEdit ? 'Edit Buku Digital' : 'Tambah Buku Digital' }}</h1>
            <p>Kolom bertanda <span class="text-danger">*</span> wajib diisi. File PDF disimpan privat — hanya pembeli yang bisa membukanya.</p>
        </div>
        @if ($isEdit)
            <div class="adm-page-actions">
                <a href="{{ route('digital.show', $book) }}" target="_blank" rel="noopener" class="btn btn-light"><i class="bx bx-link-external"></i> Lihat di website</a>
            </div>
        @endif
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" style="border-radius:14px">
            <b>Data belum tersimpan:</b>
            <ul class="mb-0 mt-1 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $isEdit ? url('admin/digital-books/' . $book->id) : url('admin/digital-books') }}" method="POST" enctype="multipart/form-data" id="dbForm">
        @csrf
        @if ($isEdit) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="adm-section">
                    <h6 class="adm-section-title"><i class="bx bx-book"></i> Informasi Buku</h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="title">Judul <span class="req">*</span></label>
                            <input type="text" class="form-control{{ $inv('title') }}" name="title" id="title" required minlength="3" maxlength="255" value="{{ $val('title') }}" placeholder="mis. Bhagavad Gita Edisi Digital">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="author">Pengarang <span class="opt">(opsional)</span></label>
                            <input type="text" class="form-control{{ $inv('author') }}" name="author" id="author" maxlength="255" value="{{ $val('author') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="category_id">Kategori <span class="opt">(opsional)</span></label>
                            <select class="form-select{{ $inv('category_id') }}" name="category_id" id="category_id">
                                <option value="">— Tanpa kategori —</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}" @selected((string) $val('category_id') === (string) $c->id)>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="page_count">Jumlah Halaman <span class="opt">(opsional)</span></label>
                            <div class="input-group">
                                <input type="number" min="1" max="20000" class="form-control{{ $inv('page_count') }}" name="page_count" id="page_count" value="{{ $val('page_count') }}" placeholder="otomatis bila kosong">
                                <span class="input-group-text">halaman</span>
                            </div>
                            <span class="adm-help">Dipakai untuk progres baca pembeli. Terisi otomatis dari PDF jika dikosongkan.</span>
                        </div>
                    </div>
                </div>

                <div class="adm-section">
                    <h6 class="adm-section-title"><i class="bx bx-purchase-tag-alt"></i> Harga</h6>
                    <p class="adm-section-desc">Angka saja tanpa titik. Isi <b>0</b> untuk buku gratis (langsung masuk koleksi tanpa bayar).</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="price">Harga Normal <span class="req">*</span></label>
                            <div class="input-group"><span class="input-group-text">Rp</span>
                                <input type="number" min="0" max="99999999" class="form-control{{ $inv('price') }}" name="price" id="price" required value="{{ old('price', $book->exists ? (int) $book->price : null) }}" placeholder="mis. 45000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="promo_price">Harga Promo <span class="opt">(opsional)</span></label>
                            <div class="input-group"><span class="input-group-text">Rp</span>
                                <input type="number" min="0" class="form-control{{ $inv('promo_price') }}" name="promo_price" id="promo_price" value="{{ old('promo_price', $book->promo_price > 0 ? (int) $book->promo_price : null) }}" placeholder="Kosongkan bila tidak diskon">
                            </div>
                        </div>
                        <div class="col-12"><div class="adm-price-preview" id="pricePreview"></div></div>
                    </div>
                </div>

                <div class="adm-section">
                    <h6 class="adm-section-title"><i class="bx bx-detail"></i> Deskripsi</h6>
                    <textarea class="form-control elm1" name="description" id="description" rows="10">{{ $val('description') }}</textarea>
                </div>

                <div class="adm-section">
                    <h6 class="adm-section-title"><i class="bx bx-search-alt"></i> SEO <span class="opt">(opsional)</span></h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="slug">Slug URL</label>
                            <div class="input-group"><span class="input-group-text small">/buku-digital/</span>
                                <input type="text" class="form-control{{ $inv('slug') }}" name="slug" id="slug" maxlength="255" value="{{ $val('slug') }}" placeholder="otomatis dari judul">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="meta_title">Judul SEO</label>
                            <input type="text" class="form-control" name="meta_title" id="meta_title" maxlength="255" value="{{ $val('meta_title') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="meta_description">Deskripsi SEO</label>
                            <textarea class="form-control" name="meta_description" id="meta_description" rows="2" maxlength="500">{{ $val('meta_description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-section">
                    <h6 class="adm-section-title"><i class="bx bx-file"></i> File Buku (PDF) @unless ($isEdit)<span class="req">*</span>@endunless</h6>
                    <p class="adm-section-desc">Format PDF, maks 100MB (batas server: {{ $maxUpload }}).</p>
                    @if ($isEdit && $book->file_path)
                        <div class="alert alert-light border small py-2 mb-2"><i class="bx bxs-file-pdf text-danger"></i> <b>{{ \Illuminate\Support\Str::limit($book->file_name ?: 'buku.pdf', 40) }}</b> · {{ $book->file_size_label }}</div>
                    @endif
                    <label class="adm-upload d-block{{ $errors->has('file') ? ' border-danger' : '' }}">
                        <i class="bx bxs-file-pdf"></i>
                        <p><b>Klik untuk pilih PDF</b>{{ $isEdit ? ' baru (opsional)' : '' }}<br><span class="adm-upload-name"></span></p>
                        <input type="file" name="file" id="file" accept="application/pdf,.pdf" @unless ($isEdit) required @endunless>
                    </label>
                </div>

                <div class="adm-section">
                    <h6 class="adm-section-title"><i class="bx bx-lock-alt"></i> Izin Unduh</h6>
                    <p class="adm-section-desc">Atur apakah pembeli boleh menyimpan file PDF.</p>
                    @php $dl = (string) old('is_downloadable', $book->is_downloadable ? '1' : '0'); @endphp
                    <div class="d-flex flex-column gap-2">
                        <label class="border rounded-3 p-2 d-flex gap-2 align-items-start" style="cursor:pointer">
                            <input type="radio" class="form-check-input mt-1" name="is_downloadable" value="0" @checked($dl === '0')>
                            <span><b>Baca online saja</b><br><small class="text-muted">Pembeli hanya bisa membaca di website. Tidak ada tombol unduh & cetak.</small></span>
                        </label>
                        <label class="border rounded-3 p-2 d-flex gap-2 align-items-start" style="cursor:pointer">
                            <input type="radio" class="form-check-input mt-1" name="is_downloadable" value="1" @checked($dl === '1')>
                            <span><b>Boleh diunduh</b><br><small class="text-muted">Pembeli bisa membaca online dan mengunduh file PDF.</small></span>
                        </label>
                    </div>
                </div>

                <div class="adm-section">
                    <h6 class="adm-section-title"><i class="bx bx-show"></i> Status</h6>
                    <select class="form-select" name="is_active" id="is_active">
                        <option value="1" @selected((string) old('is_active', $book->is_active ? '1' : '0') === '1')>Tampilkan di toko</option>
                        <option value="0" @selected((string) old('is_active', $book->is_active ? '1' : '0') === '0')>Sembunyikan</option>
                    </select>
                    <span class="adm-help">Buku yang disembunyikan tetap bisa dibaca oleh pembeli yang sudah memilikinya.</span>
                </div>

                <div class="adm-section">
                    <h6 class="adm-section-title"><i class="bx bx-image"></i> Sampul @unless ($isEdit)<span class="req">*</span>@endunless</h6>
                    <p class="adm-section-desc">JPG / PNG / WEBP, maks 2MB. Disarankan tegak (3:4).</p>
                    @if ($isEdit && $book->cover)
                        <div class="text-center mb-2"><img src="{{ $book->cover_url }}" alt="Sampul saat ini" class="rounded border" style="max-height:180px;max-width:100%"></div>
                    @endif
                    <label class="adm-upload d-block{{ $errors->has('cover') ? ' border-danger' : '' }}">
                        <img class="adm-upload-preview" alt="Preview sampul">
                        <i class="bx bx-image-add"></i>
                        <p><b>Klik untuk pilih foto</b>{{ $isEdit ? ' baru (opsional)' : '' }}<br><span class="adm-upload-name"></span></p>
                        <input type="file" name="cover" id="cover" accept="image/jpeg,image/png,image/webp" @unless ($isEdit) required @endunless>
                    </label>
                </div>
            </div>
        </div>

        <div class="adm-savebar">
            <small class="d-none d-md-inline" id="upInfo"><i class="bx bx-info-circle"></i> File besar butuh waktu untuk diunggah, jangan tutup halaman.</small>
            <div class="d-flex flex-wrap gap-2 ms-auto">
                <a href="{{ url('admin/digital-books') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary" id="dbSubmit"><i class="bx bx-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Buku Digital' }}</button>
            </div>
        </div>
    </form>
@endsection

@section('js')
    <script src="{{ url('assets/libs/tinymce/tinymce.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        (function () {
            tinymce.init({ selector: 'textarea.elm1', height: 340, menubar: false, branding: false,
                plugins: 'advlist autolink link lists charmap preview searchreplace wordcount code fullscreen paste',
                toolbar: 'undo redo | styleselect | bold italic underline | bullist numlist | alignleft aligncenter | link | removeformat code' });

            var rupiah = function (v) { return 'Rp' + (parseInt(v, 10) || 0).toLocaleString('id-ID'); };
            var price = document.getElementById('price'), promo = document.getElementById('promo_price'), out = document.getElementById('pricePreview');
            function upd() {
                var p = parseInt(price.value, 10), d = parseInt(promo.value, 10) || 0;
                promo.setCustomValidity('');
                if (isNaN(p)) { out.innerHTML = 'Isi harga untuk melihat tampilan di website.'; return; }
                if (p === 0) { out.innerHTML = 'Tampil di website: <b class="text-success">Gratis</b>'; return; }
                if (d > 0 && d < p) out.innerHTML = 'Tampil: <b>' + rupiah(d) + '</b> <s>' + rupiah(p) + '</s> · diskon <b>' + Math.round((p - d) / p * 100) + '%</b>';
                else if (d >= p) { out.innerHTML = '<span class="text-danger">Harga promo harus lebih kecil dari harga normal.</span>'; promo.setCustomValidity('Harga promo harus lebih kecil dari harga normal.'); }
                else out.innerHTML = 'Tampil di website: <b>' + rupiah(p) + '</b>';
            }
            price.addEventListener('input', upd); promo.addEventListener('input', upd); upd();

            // Cek PDF & isi jumlah halaman otomatis
            var file = document.getElementById('file'), pc = document.getElementById('page_count');
            file.addEventListener('change', function () {
                var f = file.files[0];
                file.setCustomValidity('');
                if (!f) return;
                if (f.type !== 'application/pdf' && !/\.pdf$/i.test(f.name)) file.setCustomValidity('File harus berformat PDF.');
                else if (f.size > 100 * 1048576) file.setCustomValidity('Ukuran PDF maksimal 100MB. File ini ' + (f.size / 1048576).toFixed(1) + 'MB.');
                if (file.validationMessage) { Swal.fire({ icon: 'warning', title: 'File belum sesuai', text: file.validationMessage }); return; }
                if (window.pdfjsLib && !pc.value) {
                    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                    f.arrayBuffer().then(function (buf) { return pdfjsLib.getDocument({ data: buf }).promise; })
                        .then(function (d) { if (!pc.value) pc.value = d.numPages; })
                        .catch(function () { Swal.fire({ icon: 'warning', title: 'PDF tidak terbaca', text: 'File PDF ini sepertinya rusak atau terkunci password. Pembeli mungkin tidak bisa membukanya.' }); });
                }
            });

            var form = document.getElementById('dbForm');
            form.addEventListener('submit', function (e) {
                if (form.dataset.sending) { e.preventDefault(); return; }
                if (window.tinymce) tinymce.triggerSave();
                form.dataset.sending = '1';
                var b = document.getElementById('dbSubmit');
                b.disabled = true;
                b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengunggah & menyimpan...';
            });
        })();
    </script>
@endsection
