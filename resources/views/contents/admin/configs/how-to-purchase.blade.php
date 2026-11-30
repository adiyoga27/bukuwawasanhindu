@extends('layouts.admin')
@section('title', 'Halaman Cara Pembelian')
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>Halaman Cara Pembelian</h1>
            <p>Langkah-langkah memesan buku agar pembeli tidak bingung. Tampil di menu "Cara Pembelian".</p>
        </div>
        <div class="adm-page-actions">
            <a href="{{ url('how-to-purchase') }}" target="_blank" rel="noopener" class="btn btn-light"><i class="bx bx-link-external"></i> Lihat halaman</a>
        </div>
    </div>

    <form action="{{ url('admin/configs/how-to-purchase') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-body">
                <div class="adm-tip"><i class="bx bx-bulb"></i><div>Gunakan <b>judul (Heading)</b> dan <b>daftar bernomor</b> agar mudah dibaca. Gambar bisa ditambahkan lewat tombol <i class="bx bx-image"></i> di toolbar.</div></div>
                <textarea class="form-control elm1" name="how_to_purchase">{{ $configs?->how_to_purchase }}</textarea>
            </div>
        </div>
        <div class="adm-savebar">
            <small><i class="bx bx-info-circle"></i> Perubahan langsung tampil di website setelah disimpan.</small>
            <button type="submit" class="btn btn-primary btn-lg"><i class="bx bx-save"></i> Simpan Halaman</button>
        </div>
    </form>
@endsection

@section('js')
    <script src="{{ url('assets/libs/tinymce/tinymce.min.js') }}"></script>
    <script>
        tinymce.init({
            selector: 'textarea.elm1',
            height: 620,
            menubar: false,
            plugins: 'advlist autolink link image lists charmap preview anchor searchreplace wordcount visualblocks code fullscreen media table paste',
            toolbar: 'undo redo | styleselect | bold italic underline | bullist numlist blockquote | alignleft aligncenter alignright | link image media table | removeformat code fullscreen',
            branding: false,
            images_upload_handler: function (blobInfo, success, failure) {
                var fd = new FormData();
                fd.append('file', blobInfo.blob(), blobInfo.filename());
                fetch(@json(route('admin.upload-image')), { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' } })
                    .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                    .then(function (res) { res.ok && res.j.location ? success(res.j.location) : failure(res.j.message || 'Gagal mengunggah gambar.'); })
                    .catch(function () { failure('Gagal mengunggah gambar.'); });
            },
            automatic_uploads: true,
            file_picker_types: 'image',
            file_picker_callback: function (cb) {
                var input = document.createElement('input');
                input.type = 'file';
                input.accept = 'image/*';
                input.onchange = function () {
                    var file = this.files[0];
                    var reader = new FileReader();
                    reader.onload = function () { cb(reader.result, { title: file.name }); };
                    reader.readAsDataURL(file);
                };
                input.click();
            }
        });
    </script>
@endsection
