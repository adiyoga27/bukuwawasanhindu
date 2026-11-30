@php use App\Models\Faq; @endphp
<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ $action }}" method="POST" class="modal-content">
            @csrf
            @if ($faq)
                @method('PUT')
            @endif
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $modalId }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="{{ $modalId }}_q" class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="question" id="{{ $modalId }}_q" value="{{ $faq?->question }}" maxlength="255" required placeholder="mis. Bagaimana cara membaca buku digital?">
                </div>
                <div class="mb-3">
                    <label for="{{ $modalId }}_a" class="form-label">Jawaban <span class="text-danger">*</span></label>
                    <textarea class="form-control faq-answer" name="answer" id="{{ $modalId }}_a" rows="5" maxlength="3000" required placeholder="Tulis jawaban singkat dan jelas. Tekan Enter untuk baris baru.">{{ $faq?->answer }}</textarea>
                    <small class="text-muted" id="{{ $modalId }}_a_count"></small>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="{{ $modalId }}_cat" class="form-label">Kategori</label>
                        <select class="form-select" name="category" id="{{ $modalId }}_cat">
                            @foreach (Faq::CATEGORIES as $key => [$label])
                                <option value="{{ $key }}" @selected(($faq?->category ?? 'umum') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="{{ $modalId }}_order" class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="sort_order" id="{{ $modalId }}_order" value="{{ $faq?->sort_order ?? 0 }}" min="0" max="9999">
                        <small class="text-muted">Angka kecil tampil lebih dulu.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="{{ $modalId }}_active" class="form-label">Status</label>
                        <select class="form-select" name="is_active" id="{{ $modalId }}_active">
                            <option value="1" @selected(!$faq || $faq->is_active)>Aktif (tampil)</option>
                            <option value="0" @selected($faq && !$faq->is_active)>Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <small class="text-muted"><i class="bx bx-info-circle"></i> FAQ kategori <b>Buku Digital</b> juga tampil di halaman Buku Digital.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
