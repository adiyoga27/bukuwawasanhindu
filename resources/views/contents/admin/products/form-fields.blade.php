{{--
    Isi form buku (halaman Tambah & Edit).
    $product : App\Models\Product (baru atau yang diedit)
    $isEdit  : bool
--}}
@php
    $val = fn ($f, $default = null) => old($f, $product->{$f} ?? $default);
    $inv = fn ($f) => $errors->has($f) ? ' is-invalid' : '';
    $isUrl = fn ($v) => is_string($v) && preg_match('#^https?://#i', trim($v));
@endphp
<div class="row g-3">
    <div class="col-lg-8">
        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-book"></i> Informasi Buku</h6>
            <p class="adm-section-desc">Data utama yang tampil di halaman buku. Kolom bertanda <span class="req">*</span> wajib diisi.</p>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="title">Judul Buku <span class="req">*</span></label>
                    <input type="text" class="form-control{{ $inv('title') }}" name="title" id="title" required minlength="3" maxlength="255"
                        value="{{ $val('title') }}" placeholder="mis. Buku Wariga Dewasa Praktis" autofocus>
                    @error('title')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="author">Pengarang <span class="req">*</span></label>
                    <input type="text" class="form-control{{ $inv('author') }}" name="author" id="author" required minlength="2" maxlength="255"
                        value="{{ $val('author') }}" placeholder="Nama penulis buku">
                    @error('author')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="category_id">Kategori <span class="req">*</span></label>
                    <select class="form-select{{ $inv('category_id') }}" name="category_id" id="category_id" required>
                        <option value="" disabled @selected(!$val('category_id'))>— Pilih kategori —</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected((string) $val('category_id') === (string) $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @if ($categories->isEmpty())
                        <span class="adm-help text-danger">Belum ada kategori. <a href="{{ url('admin/categories') }}">Buat kategori dulu</a>.</span>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="page_count">Tebal Halaman <span class="opt">(opsional)</span></label>
                    <div class="input-group">
                        <input type="number" min="1" max="20000" step="1" class="form-control{{ $inv('page_count') }}" name="page_count" id="page_count"
                            value="{{ $val('page_count') }}" placeholder="mis. 120">
                        <span class="input-group-text">halaman</span>
                    </div>
                    @error('page_count')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="rating">Rating Bintang <span class="req">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bx bxs-star text-warning"></i></span>
                        <input type="number" step="0.1" min="0" max="5" class="form-control{{ $inv('rating') }}" name="rating" id="rating"
                            required value="{{ $val('rating', 5) + 0 }}" placeholder="0 – 5">
                    </div>
                    @error('rating')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <span class="adm-help">Nilai 0 sampai 5, boleh desimal (mis. 4.5).</span>
                </div>
            </div>
        </div>

        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-purchase-tag-alt"></i> Harga</h6>
            <p class="adm-section-desc">Cukup angka tanpa titik/koma. Contoh: 95000</p>
            <div class="row g-3 js-price-group">
                <div class="col-md-6">
                    <label class="form-label" for="price">Harga Normal <span class="req">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" min="0" max="99999999" step="1" class="form-control js-price{{ $inv('price') }}" name="price" id="price" required
                            value="{{ old('price', $product->price !== null ? (int) $product->price : null) }}" placeholder="mis. 120000">
                    </div>
                    @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="discount">Harga Promo <span class="opt">(opsional)</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" min="0" step="1" class="form-control js-promo{{ $inv('discount') }}" name="discount" id="discount"
                            value="{{ old('discount', $product->discount > 0 ? (int) $product->discount : null) }}" placeholder="Kosongkan bila tidak diskon">
                    </div>
                    @error('discount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <span class="adm-help">Harga setelah diskon. Harga normal akan tampil dicoret.</span>
                </div>
                <div class="col-12">
                    <div class="adm-price-preview js-price-preview">Isi harga untuk melihat tampilan di website.</div>
                </div>
            </div>
        </div>

        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-detail"></i> Deskripsi Buku</h6>
            <p class="adm-section-desc">Jelaskan isi buku, manfaat, dan untuk siapa buku ini. Minimal 150 kata agar bagus di Google.</p>
            <textarea class="form-control elm1{{ $inv('description') }}" name="description" id="description" rows="10">{{ $val('description') }}</textarea>
            @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-search-alt"></i> SEO Google <span class="badge bg-primary ms-1">disarankan</span></h6>
            <p class="adm-section-desc">Bantu buku ini muncul di pencarian Google. Ikuti saran berwarna merah/kuning di bawah.</p>
            @include('partials.seo-panel', [
                'seoId' => 'product_seo',
                'names' => ['slug' => 'slug'],
                'values' => [
                    'focus' => $val('focus_keyword'),
                    'title' => $val('meta_title'),
                    'desc' => $val('meta_description'),
                    'slug' => $val('slug'),
                ],
                'titleSource' => '#title',
                'editorId' => 'description',
                'baseUrl' => url('product') . '/',
                'minWords' => 150,
                'imageSources' => '#thumbnail,#current_thumbnail',
            ])
            @foreach (['slug', 'meta_title', 'meta_description', 'focus_keyword'] as $f)
                @error($f)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            @endforeach
        </div>
    </div>

    <div class="col-lg-4">
        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-show"></i> Status</h6>
            <p class="adm-section-desc">Buku yang disembunyikan tidak tampil di website.</p>
            <select class="form-select{{ $inv('is_active') }}" name="is_active" id="is_active">
                <option value="1" @selected((string) old('is_active', $product->is_active ? '1' : '0') === '1')>Tampilkan di website</option>
                <option value="0" @selected((string) old('is_active', $product->is_active ? '1' : '0') === '0')>Sembunyikan</option>
            </select>
            @error('is_active')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-image"></i> Foto Sampul @unless ($isEdit)<span class="req">*</span>@endunless</h6>
            <p class="adm-section-desc">JPG / PNG / WEBP, maks 2MB, minimal 150×150 px. Disarankan tegak (3:4).</p>
            @if ($isEdit && $product->thumbnail)
                <div class="text-center mb-2">
                    <img src="{{ url('storage/' . $product->thumbnail) }}" id="current_thumbnail" alt="Sampul saat ini" class="rounded border" style="max-height:200px;max-width:100%">
                    <div class="adm-help">Sampul saat ini</div>
                </div>
            @endif
            <label class="adm-upload d-block{{ $errors->has('thumbnail') ? ' border-danger' : '' }}">
                <img class="adm-upload-preview" alt="Preview sampul">
                <i class="bx bx-image-add"></i>
                <p><b>Klik untuk pilih foto</b>{{ $isEdit ? ' baru (opsional)' : '' }}<br><span class="adm-upload-name"></span></p>
                <input type="file" name="thumbnail" id="thumbnail" accept="image/jpeg,image/png,image/webp" @unless ($isEdit) required @endunless>
            </label>
            @error('thumbnail')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            @if ($errors->any() && !$errors->has('thumbnail') && !$isEdit)
                <span class="adm-help text-warning"><i class="bx bx-info-circle"></i> Demi keamanan, browser tidak menyimpan file yang dipilih. Pilih foto sampul lagi.</span>
            @endif
        </div>

        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-store"></i> Link Marketplace</h6>
            <p class="adm-section-desc">Opsional. Tempel link produk lengkap (diawali https://). Yang kosong tidak ditampilkan.</p>
            @foreach ([['shopee', 'Shopee', 'shopee.svg'], ['tokopedia', 'Tokopedia', 'tokopedia.svg'], ['lazada', 'Lazada', 'lazada.webp'], ['tiktokshop', 'TikTok Shop', 'tiktok.webp']] as [$field, $label, $logo])
                @php
                    $stored = $product->{$field};
                    $current = old($field, $isUrl($stored) ? $stored : '');
                @endphp
                <div class="mb-2">
                    <div class="input-group">
                        <span class="input-group-text" title="{{ $label }}"><img src="{{ url('assets/images/' . $logo) }}" width="18" height="18" alt="{{ $label }}" style="object-fit:contain"></span>
                        <input type="url" inputmode="url" class="form-control{{ $inv($field) }}" name="{{ $field }}" id="{{ $field }}" maxlength="2048"
                            value="{{ $current }}" placeholder="https://... (link {{ $label }})">
                    </div>
                    @error($field)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @if (filled($stored) && !$isUrl($stored) && !old($field))
                        <span class="adm-help text-warning">Isi lama “{{ \Illuminate\Support\Str::limit($stored, 20) }}” bukan link yang valid, jadi dikosongkan.</span>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="adm-section">
            <h6 class="adm-section-title"><i class="bx bx-hash"></i> Tags</h6>
            <p class="adm-section-desc">Kata kunci untuk pencarian, pisahkan dengan koma.</p>
            <input type="text" class="form-control{{ $inv('keyword') }}" name="keyword" id="keyword" maxlength="255"
                value="{{ $val('keyword') }}" placeholder="mis. wariga, dewasa ayu, bali">
            @error('keyword')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        @unless ($isEdit)
            <div class="adm-section">
                <h6 class="adm-section-title"><i class="bx bx-images"></i> Galeri Foto</h6>
                <p class="adm-section-desc">Opsional. Foto tambahan (isi buku, halaman dalam, dll.). Boleh pilih beberapa sekaligus. JPG / PNG / WEBP, maks 5MB per foto, maks 10 foto.</p>
                <input type="file" name="gallery[]" class="form-control{{ $errors->has('gallery') || $errors->has('gallery.*') ? ' is-invalid' : '' }}" accept="image/jpeg,image/png,image/webp" multiple id="galleryCreateInput">
                @if ($errors->has('gallery') || $errors->has('gallery.*'))
                    <div class="invalid-feedback d-block">{{ $errors->first('gallery') ?: $errors->first('gallery.*') }}</div>
                @endif
                @if ($errors->any())
                    <span class="adm-help text-warning"><i class="bx bx-info-circle"></i> Foto galeri perlu dipilih ulang.</span>
                @endif
                <div class="row g-2 mt-1" id="galleryCreatePreview"></div>
            </div>
        @endunless
    </div>
</div>
