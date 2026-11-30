@extends('layouts.admin')
@section('title', 'Log Audit')
@section('content')
    @php
        $fieldLabels = [
            'title' => 'Judul', 'name' => 'Nama', 'app_name' => 'Nama website', 'author' => 'Pengarang', 'page_count' => 'Tebal halaman',
            'category_id' => 'Kategori (ID)', 'price' => 'Harga normal', 'discount' => 'Harga promo', 'rating' => 'Rating', 'description' => 'Deskripsi',
            'slug' => 'Slug / URL', 'is_active' => 'Status aktif', 'is_published' => 'Terbit', 'thumbnail' => 'Foto sampul', 'shopee' => 'Shopee',
            'tokopedia' => 'Tokopedia', 'lazada' => 'Lazada', 'tiktokshop' => 'TikTok Shop', 'keyword' => 'Tags', 'meta_title' => 'SEO title',
            'meta_description' => 'Meta description', 'focus_keyword' => 'Focus keyword', 'content' => 'Isi', 'source' => 'Sumber',
            'sort_order' => 'Urutan', 'product_id' => 'Buku (ID)', 'in' => 'Stok masuk', 'out' => 'Stok keluar', 'image_path' => 'File foto',
            'email' => 'Email', 'message' => 'Pesan', 'featured_image' => 'Gambar utama', 'meta_keywords' => 'Meta keywords',
        ];
        $show = function ($v) {
            if ($v === null || $v === '') return '—';
            if (is_bool($v)) return $v ? 'Ya' : 'Tidak';
            if (is_array($v)) return json_encode($v, JSON_UNESCAPED_UNICODE);
            return (string) $v;
        };
    @endphp

    <div class="adm-page-head">
        <div>
            <h1>Log Audit</h1>
            <p>Catatan siapa menambah, mengubah, atau menghapus data, beserta isi sebelum & sesudahnya. Klik <b>Lihat perubahan</b> untuk detail.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-blue"><i class="bx bx-history"></i></span><div><b>{{ $stats['today'] }}</b><small>Perubahan hari ini</small></div></div></div>
        <div class="col-sm-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-violet"><i class="bx bx-edit-alt"></i></span><div><b>{{ $stats['week'] }}</b><small>Perubahan 7 hari terakhir</small></div></div></div>
        <div class="col-sm-4"><a href="{{ url('admin/logs/audit') }}?action=deleted" class="card adm-stat mb-0"><span class="adm-stat-icon {{ $stats['deleted_week'] ? 'tone-red' : 'tone-slate' }}"><i class="bx bx-trash"></i></span><div><b>{{ $stats['deleted_week'] }}</b><small>Data dihapus (7 hari)</small></div></a></div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <form method="GET" class="adm-filter">
                <div>
                    <label for="f_module">Menu / data</label>
                    <select name="module" id="f_module" class="form-select">
                        <option value="">Semua menu</option>
                        @foreach (\App\Models\AuditLog::MODULES as $cls => $label)
                            <option value="{{ $cls }}" @selected($module === $cls)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="f_action">Aksi</label>
                    <select name="action" id="f_action" class="form-select">
                        <option value="">Semua aksi</option>
                        @foreach (\App\Models\AuditLog::ACTIONS as $k => [$label])
                            <option value="{{ $k }}" @selected($action === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="f_user">Oleh</label>
                    <select name="user" id="f_user" class="form-select">
                        <option value="">Semua user</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" @selected((string) $userId === (string) $u->id)>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-filter-q">
                    <label for="f_q">Nama data</label>
                    <input type="search" name="q" id="f_q" value="{{ $q }}" class="form-control" placeholder="mis. judul buku">
                </div>
                <div><label for="f_from">Dari</label><input type="date" name="from" id="f_from" value="{{ $from }}" class="form-control"></div>
                <div><label for="f_to">Sampai</label><input type="date" name="to" id="f_to" value="{{ $to }}" class="form-control"></div>
                <div class="adm-filter-btns">
                    <button class="btn btn-primary"><i class="bx bx-filter-alt"></i> Filter</button>
                    @if ($action || $module || $userId || $q !== '' || $from || $to)
                        <a href="{{ url('admin/logs/audit') }}" class="btn btn-light" title="Reset filter"><i class="bx bx-reset"></i></a>
                    @endif
                </div>
            </form>

            @if ($logs->isEmpty())
                <div class="adm-empty"><i class="bx bx-history"></i>Belum ada catatan{{ $action || $module || $userId || $q !== '' || $from || $to ? ' yang cocok dengan filter' : '. Perubahan data mulai tercatat sejak fitur ini aktif' }}.</div>
            @else
                <div class="table-responsive">
                    <table class="table adm-log-table mb-0">
                        <thead><tr><th>Waktu</th><th>Oleh</th><th>Aksi</th><th>Data</th></tr></thead>
                        <tbody>
                            @foreach ($logs as $log)
                                @php
                                    [$label, $tone, $icon] = \App\Models\AuditLog::ACTIONS[$log->action] ?? [$log->action, 'secondary', 'bx-info-circle'];
                                    $old = $log->old_values ?? [];
                                    $new = $log->new_values ?? [];
                                    $keys = array_values(array_unique(array_merge(array_keys($old), array_keys($new))));
                                @endphp
                                <tr>
                                    <td class="adm-log-time">{{ $log->created_at?->format('d M Y H:i:s') }}<small>{{ $log->created_at?->diffForHumans() }}</small></td>
                                    <td><b>{{ $log->user_name ?? 'Sistem' }}</b><small class="d-block text-muted">{{ $log->ip }}</small></td>
                                    <td><span class="badge bg-{{ $tone }}"><i class="bx {{ $icon }}"></i> {{ $label }}</span></td>
                                    <td class="adm-log-msg" style="min-width:320px">
                                        <span class="text-muted small">{{ $log->module }}</span><br>
                                        <b>{{ $log->label ?? '#' . $log->auditable_id }}</b>
                                        @if ($log->admin_url)
                                            <a href="{{ $log->admin_url }}" class="small ms-1">buka <i class="bx bx-link-external"></i></a>
                                        @endif
                                        @if ($log->action === 'updated' && $keys)
                                            <div class="small text-muted">Diubah: {{ collect($keys)->map(fn ($k) => $fieldLabels[$k] ?? $k)->implode(', ') }}</div>
                                        @endif
                                        @if ($keys)
                                            <details class="adm-log-detail">
                                                <summary>Lihat {{ $log->action === 'updated' ? 'perubahan' : 'data' }}</summary>
                                                <table class="adm-diff">
                                                    @if ($log->action === 'updated')
                                                        <tr><th>Kolom</th><td class="fw-semibold">Sebelum</td><td class="fw-semibold">Sesudah</td></tr>
                                                    @endif
                                                    @foreach ($keys as $k)
                                                        <tr>
                                                            <th>{{ $fieldLabels[$k] ?? $k }}</th>
                                                            @if ($log->action === 'updated')
                                                                <td class="old">{{ $show($old[$k] ?? null) }}</td>
                                                                <td class="new">{{ $show($new[$k] ?? null) }}</td>
                                                            @else
                                                                <td colspan="2" class="{{ $log->action === 'deleted' ? 'old' : 'new' }}" style="text-decoration:none">{{ $show($log->action === 'deleted' ? ($old[$k] ?? null) : ($new[$k] ?? null)) }}</td>
                                                            @endif
                                                        </tr>
                                                    @endforeach
                                                </table>
                                            </details>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $logs->links('pagination::bootstrap-5') }}
            @endif
        </div>
    </div>
@endsection
