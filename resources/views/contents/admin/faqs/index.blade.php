@extends('layouts.admin')
@php use App\Models\Faq; use Illuminate\Support\Str; @endphp
@section('title', 'FAQ')
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>FAQ / Pertanyaan Umum</h1>
            <p>FAQ berstatus <b>Aktif</b> tampil di halaman FAQ (link di footer), dikelompokkan per kategori dan diurutkan dari angka urutan terkecil.</p>
        </div>
        <div class="adm-page-actions">
            <a href="{{ url('faq') }}" target="_blank" rel="noopener" class="btn btn-light"><i class="bx bx-link-external"></i> Lihat halaman FAQ</a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFaqModal"><i class="bx bx-plus"></i> Tambah FAQ</button>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger"><i class="bx bx-error-circle"></i> {{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-hover w-100 js-datatable">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Urutan</th>
                        <th>Pertanyaan & Jawaban</th>
                        <th>Status</th>
                        <th class="text-end" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $item)
                        <tr>
                            <td data-order="{{ array_search($item->category, array_keys(Faq::CATEGORIES)) }}"><span class="badge bg-light text-dark border">{{ $item->category_label }}</span></td>
                            <td>{{ $item->sort_order }}</td>
                            <td style="white-space: normal; min-width: 320px;">
                                <b>{{ $item->question }}</b><br>
                                <small class="text-muted">{{ Str::limit($item->answer, 160) }}</small>
                            </td>
                            <td data-order="{{ (int) $item->is_active }}">
                                {!! $item->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Tidak Aktif</span>' !!}
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <button type="button" class="btn btn-soft-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editFaqModal{{ $item->id }}"><i class="bx bx-edit-alt"></i> Edit</button>
                                    <form action="{{ route('faqs.destroy', $item) }}" method="POST" class="d-inline" data-confirm="FAQ &quot;{{ Str::limit($item->question, 60) }}&quot; akan dihapus.">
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

    @include('contents.admin.faqs.form-modal', ['modalId' => 'addFaqModal', 'title' => 'Tambah FAQ', 'action' => route('faqs.store'), 'faq' => null])
    @foreach ($datas as $item)
        @include('contents.admin.faqs.form-modal', ['modalId' => 'editFaqModal' . $item->id, 'title' => 'Edit FAQ', 'action' => route('faqs.update', $item), 'faq' => $item])
    @endforeach
@endsection

@section('js')
    <script>
        document.querySelectorAll('.faq-answer').forEach(function (ta) {
            var counter = document.getElementById(ta.id + '_count');
            var update = function () { counter.textContent = ta.value.length + ' / 3000 karakter'; };
            ta.addEventListener('input', update);
            update();
        });
    </script>
@endsection
