{{-- Isi form artikel. $item = Article|null, $fid = prefix id unik --}}
<div class="row g-3">
    <div class="col-lg-8">
        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-pen"></i> Tulisan</h6>
            <p class="adm-section-desc">Judul yang jelas dan isi yang lengkap membuat artikel mudah ditemukan di Google.</p>
            <div class="mb-3">
                <label class="form-label" for="{{ $fid }}_title">Judul Artikel <span class="req">*</span></label>
                <input type="text" class="form-control form-control-lg" name="title" id="{{ $fid }}_title" value="{{ $item?->title }}" required maxlength="255"
                    placeholder="mis. Makna Hari Raya Galungan bagi Umat Hindu">
            </div>
            <label class="form-label" for="{{ $fid }}_content">Isi Artikel <span class="req">*</span></label>
            <textarea class="form-control elm1" name="content" id="{{ $fid }}_content">{{ $item?->content }}</textarea>
        </div>

        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-search-alt"></i> SEO Google <span class="badge bg-primary ms-1">disarankan</span></h6>
            <p class="adm-section-desc">Ikuti saran berwarna merah/kuning agar artikel lebih mudah muncul di Google.</p>
            @include('partials.seo-panel', [
                'seoId' => 'article_seo_' . $fid,
                'names' => ['slug' => 'slug'],
                'values' => [
                    'focus' => $item?->focus_keyword,
                    'title' => $item?->meta_title,
                    'desc' => $item?->meta_description,
                    'slug' => $item?->slug,
                ],
                'titleSource' => 'input[name=title]',
                'editorId' => $fid . '_content',
                'baseUrl' => url('articles') . '/',
                'minWords' => 300,
                'imageSources' => $item ? 'input[name=featured_image],.js-current-img' : 'input[name=featured_image]',
            ])
        </div>
    </div>
    <div class="col-lg-4">
        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-show"></i> Status</h6>
            <p class="adm-section-desc">Artikel draf tidak tampil di website.</p>
            <select class="form-select" name="is_published" id="{{ $fid }}_status">
                <option value="1" @selected(!$item || $item->is_published)>Terbitkan</option>
                <option value="0" @selected($item && !$item->is_published)>Simpan sebagai draf</option>
            </select>
        </div>
        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-folder"></i> Kategori <span class="req text-danger">*</span></h6>
            <p class="adm-section-desc">Belum ada? Tambah di menu <a href="{{ url('admin/category-article') }}">Kategori Artikel</a>.</p>
            <select class="form-select" name="category_id" id="{{ $fid }}_category" required>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected($item && $c->id == $item->category_id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-image"></i> Gambar Utama @unless ($item)<span class="req text-danger">*</span>@endunless</h6>
            <p class="adm-section-desc">Tampil di daftar artikel & saat dibagikan. Ideal mendatar (16:9), maks 2MB.</p>
            @if ($item?->featured_image)
                <img src="{{ url('storage/' . $item->featured_image) }}" class="img-fluid rounded border mb-2 js-current-img" alt="Gambar saat ini">
            @endif
            <label class="adm-upload d-block">
                <img class="adm-upload-preview" alt="Preview gambar">
                <i class="bx bx-image-add"></i>
                <p><b>Klik untuk pilih gambar</b>{{ $item ? ' baru (opsional)' : '' }}<br><span class="adm-upload-name"></span></p>
                <input type="file" name="featured_image" accept="image/*" @unless ($item) required @endunless>
            </label>
        </div>
        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-hash"></i> Tags</h6>
            <p class="adm-section-desc">Kata kunci, pisahkan dengan koma.</p>
            <input type="text" class="form-control" name="meta_keywords" id="{{ $fid }}_tags" value="{{ $item?->meta_keywords }}" placeholder="mis. galungan, hari raya, bali">
        </div>
    </div>
</div>
