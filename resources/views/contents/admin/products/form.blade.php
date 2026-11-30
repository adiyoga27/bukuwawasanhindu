@extends('layouts.admin')
@php $isEdit = $product->exists; @endphp
@section('title', $isEdit ? 'Edit Buku' : 'Tambah Buku')
@section('content')
    <div class="adm-page-head">
        <div>
            <a href="{{ url('admin/products') }}" class="small text-decoration-none"><i class="bx bx-arrow-back"></i> Kembali ke Daftar Buku</a>
            <h1 class="mt-1">{{ $isEdit ? 'Edit Buku' : 'Tambah Buku Baru' }}</h1>
            <p>
                @if ($isEdit)
                    Ubah data <b>{{ $product->title }}</b>, lalu klik <b>Simpan Perubahan</b> di bawah.
                @else
                    Isi data buku dari atas ke bawah, lalu klik <b>Simpan Buku</b>. Kolom bertanda <span class="text-danger">*</span> wajib diisi.
                @endif
            </p>
        </div>
        @if ($isEdit)
            <div class="adm-page-actions">
                <a href="{{ url('product/' . $product->slug) }}" target="_blank" rel="noopener" class="btn btn-light"><i class="bx bx-link-external"></i> Lihat di website</a>
                <a href="{{ url('admin/stocks/' . $product->id) }}" class="btn btn-light"><i class="bx bx-package"></i> Atur stok</a>
                <a href="#galeri" class="btn btn-light"><i class="bx bx-images"></i> Galeri ({{ $product->galleries->count() }})</a>
            </div>
        @endif
    </div>

    @if ($errors->any())
        <div class="alert alert-danger d-flex gap-2" role="alert" style="border-radius:14px" id="formErrors">
            <i class="bx bx-error-circle fs-4"></i>
            <div>
                <b>Data belum tersimpan. Ada {{ $errors->count() }} isian yang perlu diperbaiki:</b>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ $isEdit ? url('admin/products/' . $product->id) : url('admin/products') }}" method="POST" enctype="multipart/form-data" id="productForm">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="after" id="afterInput" value="">

        @include('contents.admin.products.form-fields', ['product' => $product, 'isEdit' => $isEdit])

        <div class="adm-savebar">
            <small class="d-none d-md-inline"><i class="bx bx-info-circle"></i> Periksa kembali data sebelum menyimpan.</small>
            <div class="d-flex flex-wrap gap-2 ms-auto">
                <a href="{{ url('admin/products') }}" class="btn btn-light">Batal</a>
                @unless ($isEdit)
                    <button type="submit" class="btn btn-soft-primary js-submit" data-after="new"><i class="bx bx-plus"></i> Simpan &amp; Tambah Lagi</button>
                @endunless
                <button type="submit" class="btn btn-primary js-submit" data-after=""><i class="bx bx-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Buku' }}</button>
            </div>
        </div>
    </form>

    @if ($isEdit)
    <div class="card mt-4" id="galeri">
        <div class="card-body">
            <div class="adm-card-head">
                <h2><i class="bx bx-images text-primary"></i> Galeri Foto</h2>
                <small class="text-muted">{{ $product->galleries->count() }} foto</small>
            </div>
            @if ($isEdit)
                <p class="text-muted small">Foto tambahan tampil di halaman detail buku. JPG / PNG / WEBP, maks 5MB per foto, maks 10 foto sekali unggah.</p>
                <form action="{{ route('product.gallery.store') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-center mb-3" id="galleryForm">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="col-md">
                        <input type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple required id="galleryInput">
                    </div>
                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-success w-100" id="galleryBtn"><i class="bx bx-upload"></i> Unggah Foto</button>
                    </div>
                </form>
                @if ($product->galleries->isEmpty())
                    <div class="adm-empty"><i class="bx bx-image"></i>Belum ada foto galeri.</div>
                @else
                    <div class="row g-3">
                        @foreach ($product->galleries as $g)
                            <div class="col-6 col-sm-4 col-lg-2">
                                <div class="border rounded-3 overflow-hidden position-relative bg-light">
                                    <a href="{{ url('storage/' . $g->image_path) }}" target="_blank" rel="noopener">
                                        <img src="{{ url('storage/' . $g->image_path) }}" alt="Foto galeri" class="w-100" style="aspect-ratio:1;object-fit:cover" loading="lazy">
                                    </a>
                                    <form action="{{ route('product.gallery.destroy') }}" method="POST" class="position-absolute top-0 end-0 m-1" data-confirm="Foto ini akan dihapus dari galeri.">
                                        @csrf
                                        <input type="hidden" name="image_id" value="{{ $g->id }}">
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus foto"><i class="bx bx-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
    @endif
@endsection

@section('js')
    <script src="{{ url('assets/libs/tinymce/tinymce.min.js') }}"></script>
    <script>
        (function () {
            var form = document.getElementById('productForm');
            var dirty = false;
            var markDirty = function () { dirty = true; };

            tinymce.init({
                selector: 'textarea.elm1',
                height: 380,
                menubar: false,
                plugins: 'advlist autolink link image lists charmap preview anchor searchreplace wordcount visualblocks code fullscreen media table paste',
                toolbar: 'undo redo | styleselect | bold italic underline | bullist numlist | alignleft aligncenter alignright | link image | removeformat code fullscreen',
                branding: false,
                setup: function (ed) {
                    ed.on('change keyup', function () { markDirty(); if (window.SeoAnalyzer) SeoAnalyzer.refresh(); });
                }
            });

            // ---------- Preview harga ----------
            var group = form.querySelector('.js-price-group');
            var rupiah = function (v) { return 'Rp' + (parseInt(v, 10) || 0).toLocaleString('id-ID'); };
            function updatePrice() {
                var price = parseInt(group.querySelector('.js-price').value, 10) || 0;
                var promoEl = group.querySelector('.js-promo');
                var promo = parseInt(promoEl.value, 10) || 0;
                var out = group.querySelector('.js-price-preview');
                promoEl.setCustomValidity('');
                if (!price) { out.innerHTML = 'Isi harga untuk melihat tampilan di website.'; return; }
                if (promo > 0 && promo < price) {
                    out.innerHTML = 'Tampil di website: <b>' + rupiah(promo) + '</b> <s>' + rupiah(price) + '</s> · diskon <b>' + Math.round((price - promo) / price * 100) + '%</b>';
                } else if (promo >= price) {
                    out.innerHTML = '<span class="text-danger">Harga promo harus lebih kecil dari harga normal.</span>';
                    promoEl.setCustomValidity('Harga promo harus lebih kecil dari harga normal.');
                } else {
                    out.innerHTML = 'Tampil di website: <b>' + rupiah(price) + '</b>';
                }
            }
            group.addEventListener('input', updatePrice);
            updatePrice();

            // ---------- Cek ukuran & format sampul sebelum dikirim ----------
            var thumb = document.getElementById('thumbnail');
            thumb.addEventListener('change', function () {
                var f = thumb.files[0];
                thumb.setCustomValidity('');
                if (!f) return;
                if (['image/jpeg', 'image/png', 'image/webp'].indexOf(f.type) === -1) {
                    thumb.setCustomValidity('Format foto harus JPG, PNG, atau WEBP.');
                } else if (f.size > 2 * 1024 * 1024) {
                    thumb.setCustomValidity('Ukuran foto maksimal 2MB. File ini ' + (f.size / 1048576).toFixed(1) + 'MB.');
                }
                if (thumb.validationMessage) {
                    Swal.fire({ icon: 'warning', title: 'Foto belum sesuai', text: thumb.validationMessage, confirmButtonText: 'Pilih foto lain' });
                }
            });

            // ---------- Kirim form ----------
            form.addEventListener('input', markDirty);
            form.addEventListener('change', markDirty);
            form.addEventListener('submit', function (e) {
                if (form.dataset.sending) { e.preventDefault(); return; }
                if (window.tinymce) tinymce.triggerSave();
                var btn = e.submitter;
                document.getElementById('afterInput').value = btn && btn.dataset.after ? btn.dataset.after : '';
                form.dataset.sending = '1';
                dirty = false;
                form.querySelectorAll('.js-submit').forEach(function (b) { b.disabled = true; });
                if (btn) btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';
            });
            // Browser menolak kirim (kolom wajib kosong, dll.) -> beri tahu dengan jelas
            form.addEventListener('invalid', function (e) {
                if (form.dataset.warned) return;
                form.dataset.warned = '1';
                setTimeout(function () { delete form.dataset.warned; }, 500);
                var label = form.querySelector('label[for="' + e.target.id + '"]');
                Swal.fire({ icon: 'warning', title: 'Data belum lengkap', text: (label ? label.textContent.replace('*', '').trim() + ': ' : '') + e.target.validationMessage, confirmButtonText: 'Perbaiki' });
            }, true);

            // Peringatan bila keluar halaman sebelum menyimpan
            window.addEventListener('beforeunload', function (e) {
                if (dirty) { e.preventDefault(); e.returnValue = ''; }
            });

            // ---------- Galeri saat tambah buku ----------
            var gNew = document.getElementById('galleryCreateInput');
            if (gNew) {
                var gPrev = document.getElementById('galleryCreatePreview');
                gNew.addEventListener('change', function () {
                    var files = Array.prototype.slice.call(gNew.files);
                    var bad = files.filter(function (f) { return f.size > 5 * 1024 * 1024 || ['image/jpeg', 'image/png', 'image/webp'].indexOf(f.type) === -1; });
                    gNew.setCustomValidity('');
                    if (files.length > 10) gNew.setCustomValidity('Maksimal 10 foto galeri. Anda memilih ' + files.length + ' foto.');
                    else if (bad.length) gNew.setCustomValidity(bad.length + ' foto galeri bukan JPG/PNG/WEBP atau lebih dari 5MB.');
                    else {
                        // batas server 50MB per kiriman (termasuk sampul)
                        var total = files.reduce(function (s, f) { return s + f.size; }, 0) + (thumb.files[0] ? thumb.files[0].size : 0);
                        if (total > 45 * 1024 * 1024) gNew.setCustomValidity('Total ukuran foto terlalu besar (' + (total / 1048576).toFixed(1) + 'MB, maks 45MB). Kurangi jumlah foto; sisanya bisa ditambah lewat Edit.');
                    }
                    if (gNew.validationMessage) Swal.fire({ icon: 'warning', title: 'Foto galeri belum sesuai', text: gNew.validationMessage, confirmButtonText: 'Pilih ulang' });
                    gPrev.innerHTML = '';
                    files.forEach(function (f) {
                        var col = document.createElement('div');
                        col.className = 'col-4';
                        var img = document.createElement('img');
                        img.className = 'w-100 rounded-3 border';
                        img.style.cssText = 'aspect-ratio:1;object-fit:cover';
                        img.alt = f.name;
                        img.src = URL.createObjectURL(f);
                        img.onload = function () { URL.revokeObjectURL(img.src); };
                        col.appendChild(img);
                        gPrev.appendChild(col);
                    });
                });
            }

            // ---------- Unggah galeri ----------
            var gForm = document.getElementById('galleryForm');
            if (gForm) {
                gForm.addEventListener('submit', function (e) {
                    var files = document.getElementById('galleryInput').files;
                    var bad = Array.prototype.filter.call(files, function (f) { return f.size > 5 * 1024 * 1024 || ['image/jpeg', 'image/png', 'image/webp'].indexOf(f.type) === -1; });
                    if (files.length > 10 || bad.length) {
                        e.preventDefault();
                        Swal.fire({ icon: 'warning', title: 'Foto belum sesuai', text: files.length > 10 ? 'Maksimal 10 foto sekali unggah.' : bad.length + ' file bukan JPG/PNG/WEBP atau lebih dari 5MB.' });
                        return;
                    }
                    if (dirty && !confirm('Perubahan data buku di atas belum disimpan dan akan hilang. Lanjut unggah foto?')) { e.preventDefault(); return; }
                    dirty = false;
                    var b = document.getElementById('galleryBtn');
                    b.disabled = true;
                    b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengunggah...';
                });
            }

            var errBox = document.getElementById('formErrors');
            if (errBox) errBox.scrollIntoView({ block: 'start' });
        })();
    </script>
@endsection
