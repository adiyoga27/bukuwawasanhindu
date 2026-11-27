{{--
    Panel SEO ala Yoast.
    Parameter:
      $seoId        : prefix id unik (wajib), mis. "add_seo", "edit_seo", "article_seo_5"
      $names        : ['focus' => ..., 'title' => ..., 'desc' => ..., 'slug' => ... (opsional)]
      $values       : nilai awal dengan key yang sama seperti $names
      $titleSource  : selector input judul di dalam form (untuk fallback SEO title & slug)
      $editorId     : id textarea/TinyMCE konten (opsional)
      $baseUrl      : URL dasar untuk preview, mis. url('product').'/'
      $minWords     : minimal kata yang disarankan (default 300)
      $imageSources : selector gambar/thumbnail dipisah koma (opsional)
      $mode         : 'content' (default) atau 'page' (homepage, tanpa analisis konten)
--}}
@php
    $names = array_merge(['focus' => 'focus_keyword', 'title' => 'meta_title', 'desc' => 'meta_description', 'slug' => null], $names ?? []);
    $values = $values ?? [];
    $mode = $mode ?? 'content';
    $siteName = $siteName ?? 'Buku Wawasan Hindu';
@endphp

@once
    <style>
        .seo-panel { border: 1px solid #e3e6ef; border-radius: 8px; background: #fbfcfe; }
        .seo-panel .seo-head { padding: .75rem 1rem; cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: .5rem; }
        .seo-panel .seo-head h6 { margin: 0; font-weight: 600; }
        .seo-panel .seo-body { padding: 0 1rem 1rem; }
        .seo-badge { display: inline-flex; align-items: center; gap: .35rem; font-size: .75rem; padding: .15rem .55rem; border-radius: 20px; background: #eef0f5; color: #555; white-space: nowrap; }
        .seo-badge::before { content: ''; width: 9px; height: 9px; border-radius: 50%; background: #adb5bd; }
        .seo-badge-good::before { background: #34a853; } .seo-badge-ok::before { background: #f4a100; } .seo-badge-bad::before { background: #dc3545; }
        .seo-progress { height: 5px; background: #e9ecef; border-radius: 3px; overflow: hidden; margin-top: 4px; }
        .seo-progress > div { height: 100%; width: 0; transition: width .2s; }
        .seo-bg-good { background: #34a853; } .seo-bg-ok { background: #f4a100; } .seo-bg-bad { background: #dc3545; }
        .seo-snippet { background: #fff; border: 1px solid #e3e6ef; border-radius: 8px; padding: .85rem 1rem; font-family: Arial, sans-serif; max-width: 640px; }
        .seo-snippet .seo-prev-url { color: #202124; font-size: 13px; }
        .seo-snippet .seo-prev-title { color: #1a0dab; font-size: 19px; line-height: 1.3; margin: 2px 0; }
        .seo-snippet .seo-prev-desc { color: #4d5156; font-size: 14px; line-height: 1.5; }
        .seo-results { list-style: none; padding: 0; margin: 0; }
        .seo-item { display: flex; gap: .6rem; align-items: flex-start; padding: .35rem 0; border-bottom: 1px dashed #eceef3; font-size: .85rem; }
        .seo-dot { flex: 0 0 11px; height: 11px; border-radius: 50%; margin-top: .3rem; }
        .seo-dot.seo-good { background: #34a853; } .seo-dot.seo-ok { background: #f4a100; } .seo-dot.seo-bad { background: #dc3545; }
    </style>
    <script src="{{ url('assets/js/seo-analyzer.js') }}?v=1" defer></script>
@endonce

<div class="seo-panel mb-3" id="{{ $seoId }}"
    data-title-source="{{ $titleSource ?? '' }}"
    data-editor-id="{{ $editorId ?? '' }}"
    data-base-url="{{ $baseUrl ?? url('/') . '/' }}"
    data-site-name="{{ $siteName }}"
    data-min-words="{{ $minWords ?? 300 }}"
    data-image-sources="{{ $imageSources ?? '' }}"
    data-mode="{{ $mode }}">

    <div class="seo-head" data-bs-toggle="collapse" data-bs-target="#{{ $seoId }}_body" aria-expanded="true">
        <h6><i class="fas fa-search me-1"></i> SEO (Google)</h6>
        <div class="d-flex gap-2">
            <span class="seo-badge seo-score-seo">SEO: <span class="seo-badge-text">-</span></span>
            @if ($mode !== 'page')
                <span class="seo-badge seo-score-read">Keterbacaan: <span class="seo-badge-text">-</span></span>
            @endif
        </div>
    </div>

    <div class="collapse show seo-body" id="{{ $seoId }}_body">
        <div class="mb-3">
            <label class="form-label fw-semibold" for="{{ $seoId }}_focus">Focus keyword</label>
            <input type="text" class="form-control seo-focus" id="{{ $seoId }}_focus" name="{{ $names['focus'] }}"
                value="{{ $values['focus'] ?? '' }}" placeholder="Kata kunci utama, mis. buku upakara bali" maxlength="255">
            <small class="text-muted">Kata kunci utama yang ingin halaman ini muncul di Google.</small>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Preview Google</label>
            <div class="seo-snippet">
                <div class="seo-prev-url"></div>
                <div class="seo-prev-title"></div>
                <div class="seo-prev-desc"></div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold" for="{{ $seoId }}_title">SEO title</label>
            <input type="text" class="form-control seo-title" id="{{ $seoId }}_title" name="{{ $names['title'] }}"
                value="{{ $values['title'] ?? '' }}" maxlength="255"
                placeholder="Kosongkan untuk memakai judul + &quot;| {{ $siteName }}&quot;">
            <div class="seo-progress"><div class="seo-title-bar"></div></div>
            <small class="text-muted seo-title-count"></small>
        </div>

        @if ($names['slug'])
            <div class="mb-3">
                <label class="form-label fw-semibold" for="{{ $seoId }}_slug">Slug (URL)</label>
                <div class="input-group">
                    <span class="input-group-text small">{{ $baseUrl ?? '' }}</span>
                    <input type="text" class="form-control seo-slug" id="{{ $seoId }}_slug" name="{{ $names['slug'] }}"
                        value="{{ $values['slug'] ?? '' }}" maxlength="255" placeholder="otomatis dari judul">
                    <button type="button" class="btn btn-outline-secondary seo-gen-slug" title="Buat ulang dari judul">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <small class="text-muted">Mengubah slug produk/artikel lama akan mengubah URL-nya yang sudah terindex Google.</small>
            </div>
        @endif

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label class="form-label fw-semibold mb-1" for="{{ $seoId }}_desc">Meta description</label>
                @if ($mode !== 'page')
                    <button type="button" class="btn btn-link btn-sm p-0 seo-gen-desc">Buat dari konten</button>
                @endif
            </div>
            <textarea class="form-control seo-desc" id="{{ $seoId }}_desc" name="{{ $names['desc'] }}" rows="3" maxlength="500"
                placeholder="Ringkasan 120–160 karakter yang memuat focus keyword">{{ $values['desc'] ?? '' }}</textarea>
            <div class="seo-progress"><div class="seo-desc-bar"></div></div>
            <small class="text-muted seo-desc-count"></small>
        </div>

        <ul class="nav nav-tabs nav-tabs-custom mt-2" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#{{ $seoId }}_tab_seo" role="tab">Analisis SEO</a>
            </li>
            @if ($mode !== 'page')
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#{{ $seoId }}_tab_read" role="tab">Keterbacaan</a>
                </li>
            @endif
        </ul>
        <div class="tab-content pt-2">
            <div class="tab-pane active" id="{{ $seoId }}_tab_seo" role="tabpanel">
                <ul class="seo-results seo-results-seo"></ul>
            </div>
            @if ($mode !== 'page')
                <div class="tab-pane" id="{{ $seoId }}_tab_read" role="tabpanel">
                    <ul class="seo-results seo-results-read"></ul>
                </div>
            @endif
        </div>
    </div>
</div>
