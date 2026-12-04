@extends('layouts.admin')
@section('title', 'Info Toko & SEO')
@section('content')
    @php
        $field = function ($name, $label, $placeholder, $value, $icon = null, $help = null, $type = 'text') {
            return compact('name', 'label', 'placeholder', 'value', 'icon', 'help', 'type');
        };
        $sections = [
            ['icon' => 'bx-store-alt', 'title' => 'Identitas Toko', 'desc' => 'Nama dan alamat toko yang tampil di website.', 'fields' => [
                $field('name', 'Nama Toko / Website', 'mis. Buku Wawasan Hindu', $config?->app_name),
                $field('address', 'Alamat', 'mis. Jl. Raya Ubud No. 1, Gianyar, Bali', $config?->address),
            ]],
            ['icon' => 'bx-phone', 'title' => 'Kontak', 'desc' => 'Dipakai untuk tombol WhatsApp dan info di footer.', 'fields' => [
                $field('phone', 'No. WhatsApp', 'mis. 6287762225026', $config?->phone, 'bxl-whatsapp', 'Awali dengan 62 (tanpa 0 dan tanpa +).'),
                $field('email', 'Email', 'mis. halo@bukuwawasanhindu.com', $config?->email, 'bx-envelope', null, 'email'),
            ]],
            ['icon' => 'bx-share-alt', 'title' => 'Media Sosial', 'desc' => 'Tempel link lengkap profil (diawali https://). Kosongkan jika tidak ada.', 'fields' => [
                $field('facebook', 'Facebook', 'https://facebook.com/...', $config?->facebook, 'bxl-facebook'),
                $field('instagram', 'Instagram', 'https://instagram.com/...', $config?->instagram, 'bxl-instagram'),
                $field('tiktok', 'TikTok', 'https://tiktok.com/@...', $config?->tiktok, 'bx-music'),
                $field('youtube', 'YouTube', 'https://youtube.com/@...', $config?->youtube, 'bxl-youtube'),
            ]],
            ['icon' => 'bx-cart', 'title' => 'Toko di Marketplace', 'desc' => 'Link halaman toko Anda (bukan link produk). Tampil di menu Marketplace website.', 'fields' => [
                $field('shopee', 'Shopee', 'https://shopee.co.id/namatoko', $config?->shopee),
                $field('tokopedia', 'Tokopedia', 'https://tokopedia.com/namatoko', $config?->tokopedia),
                $field('lazada', 'Lazada', 'https://lazada.co.id/shop/namatoko', $config?->lazada),
                $field('tiktokshop', 'TikTok Shop', 'https://www.tiktok.com/@namatoko', $config?->tiktokshop),
            ]],
        ];
    @endphp

    <div class="adm-page-head">
        <div>
            <h1>Info Toko & SEO</h1>
            <p>Data ini dipakai di seluruh website: header, footer, tombol WhatsApp, dan tampilan homepage di Google.</p>
        </div>
    </div>

    <form action="{{ url('admin/configs') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-xl-7">
                @foreach ($sections as $sec)
                    <div class="adm-section">
                        <h6 class="adm-section-title"><i class="bx {{ $sec['icon'] }}"></i> {{ $sec['title'] }}</h6>
                        <p class="adm-section-desc">{{ $sec['desc'] }}</p>
                        <div class="row g-3">
                            @foreach ($sec['fields'] as $f)
                                <div class="{{ count($sec['fields']) > 1 ? 'col-md-6' : 'col-12' }}">
                                    <label class="form-label" for="cfg_{{ $f['name'] }}">{{ $f['label'] }}</label>
                                    @if ($f['icon'])
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bx {{ $f['icon'] }}"></i></span>
                                            <input type="{{ $f['type'] }}" class="form-control" name="{{ $f['name'] }}" id="cfg_{{ $f['name'] }}" value="{{ $f['value'] }}" placeholder="{{ $f['placeholder'] }}">
                                        </div>
                                    @else
                                        <input type="{{ $f['type'] }}" class="form-control" name="{{ $f['name'] }}" id="cfg_{{ $f['name'] }}" value="{{ $f['value'] }}" placeholder="{{ $f['placeholder'] }}">
                                    @endif
                                    @if ($f['help'])
                                        <span class="adm-help">{{ $f['help'] }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-xl-5">
                <div class="adm-section">
                    <h6 class="adm-section-title"><i class="bx bx-search-alt"></i> SEO Homepage</h6>
                    <p class="adm-section-desc">Atur bagaimana homepage tampil di hasil pencarian Google. Kosongkan untuk memakai teks bawaan.</p>
                    @include('partials.seo-panel', [
                        'seoId' => 'home_seo',
                        'mode' => 'page',
                        'names' => ['focus' => 'seo_focus_keyword', 'title' => 'seo_meta_title', 'desc' => 'seo_meta_description'],
                        'values' => ['focus' => $config?->seo_focus_keyword, 'title' => $config?->seo_meta_title, 'desc' => $config?->seo_meta_description],
                        'titleSource' => 'input[name=name]',
                        'siteName' => '',
                        'baseUrl' => url('/') . '/',
                    ])
                    <div class="mb-3">
                        <label for="seo_meta_keywords" class="form-label">Meta keywords <span class="opt">(opsional)</span></label>
                        <textarea class="form-control" name="seo_meta_keywords" id="seo_meta_keywords" rows="2" placeholder="buku Hindu, toko buku Hindu, upakara, ...">{{ $config?->seo_meta_keywords }}</textarea>
                        <span class="adm-help">Pisahkan dengan koma.</span>
                    </div>
                    <label class="form-label">Gambar saat dibagikan <span class="opt">(opsional)</span></label>
                    @if ($config?->seo_og_image)
                        <img src="{{ url('storage/' . $config->seo_og_image) }}" class="img-fluid rounded border mb-2" alt="Gambar share saat ini">
                    @endif
                    <label class="adm-upload d-block">
                        <img class="adm-upload-preview" alt="Preview">
                        <i class="bx bx-image-add"></i>
                        <p><b>Pilih gambar</b> — tampil saat link homepage dibagikan ke WhatsApp/Facebook.<br>Ideal 1200×630 px, maks 2MB.<br><span class="adm-upload-name"></span></p>
                        <input type="file" name="seo_og_image" accept="image/*">
                    </label>
                </div>
            </div>
        </div>

        <div class="adm-savebar">
            <small><i class="bx bx-info-circle"></i> Perubahan langsung berlaku di website setelah disimpan.</small>
            <button type="submit" class="btn btn-primary btn-lg"><i class="bx bx-save"></i> Simpan Pengaturan</button>
        </div>
    </form>
@endsection
