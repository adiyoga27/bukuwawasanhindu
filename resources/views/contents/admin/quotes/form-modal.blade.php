<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ $action }}" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $modalId }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    @csrf
                    @if ($quote)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="{{ $modalId }}_content" class="form-label">Isi Kutipan <span class="text-danger">*</span></label>
                        <textarea class="form-control quote-content" name="content" id="{{ $modalId }}_content" rows="4"
                            maxlength="1000" required placeholder="Tulis kutipan, mis. Kerjakan kewajibanmu tanpa terikat pada hasilnya.">{{ $quote?->content }}</textarea>
                        <small class="text-muted" id="{{ $modalId }}_content_count"></small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="{{ $modalId }}_author" class="form-label">Penulis / Tokoh</label>
                            <input type="text" class="form-control" name="author" id="{{ $modalId }}_author"
                                value="{{ $quote?->author }}" maxlength="255" placeholder="mis. Sri Krishna">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="{{ $modalId }}_source" class="form-label">Sumber</label>
                            <input type="text" class="form-control" name="source" id="{{ $modalId }}_source"
                                value="{{ $quote?->source }}" maxlength="255" placeholder="mis. Bhagavad Gita 2.47">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="{{ $modalId }}_order" class="form-label">Urutan</label>
                            <input type="number" class="form-control" name="sort_order" id="{{ $modalId }}_order"
                                value="{{ $quote?->sort_order ?? 0 }}" min="0" max="9999">
                            <small class="text-muted">Angka kecil tampil lebih dulu.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="{{ $modalId }}_active" class="form-label">Status</label>
                            <select class="form-select" name="is_active" id="{{ $modalId }}_active">
                                <option value="1" @selected(!$quote || $quote->is_active)>Aktif (tampil di homepage)</option>
                                <option value="0" @selected($quote && !$quote->is_active)>Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                </div>
            </form>
    </div>
</div>
