@extends('layouts.admin')
@section('title', 'Log User')
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>Log User</h1>
            <p>Riwayat masuk & keluar panel admin. Perhatikan <b>login gagal</b> dari IP yang tidak dikenal, bisa jadi ada yang mencoba menebak password.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-6 col-xl-3"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-green"><i class="bx bx-log-in-circle"></i></span><div><b>{{ $stats['login_24h'] }}</b><small>Login berhasil (24 jam)</small></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card adm-stat mb-0"><span class="adm-stat-icon {{ $stats['failed_24h'] ? 'tone-red' : 'tone-slate' }}"><i class="bx bx-error-circle"></i></span><div><b>{{ $stats['failed_24h'] }}</b><small>Login gagal (24 jam)</small></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card adm-stat mb-0"><span class="adm-stat-icon {{ $stats['lockout_24h'] ? 'tone-amber' : 'tone-slate' }}"><i class="bx bx-lock-alt"></i></span><div><b>{{ $stats['lockout_24h'] }}</b><small>Diblokir sementara (24 jam)</small></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-blue"><i class="bx bx-time-five"></i></span><div><b style="font-size:1rem">{{ $stats['last_login']?->created_at?->diffForHumans() ?? '-' }}</b><small>Login terakhir{{ $stats['last_login'] ? ' · ' . $stats['last_login']->ip : '' }}</small></div></div></div>
    </div>

    @if ($suspicious->isNotEmpty())
        <div class="alert alert-warning d-flex gap-2 mt-3 mb-0" style="border-radius:14px">
            <i class="bx bx-shield-quarter fs-4"></i>
            <div>
                <b>Perhatian: ada IP dengan banyak login gagal dalam 7 hari terakhir.</b>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($suspicious as $s)
                        <li><a href="{{ url('admin/logs/users') }}?q={{ urlencode($s->ip) }}">{{ $s->ip }}</a> — {{ $s->total }}× gagal, terakhir {{ \Illuminate\Support\Carbon::parse($s->last_at)->diffForHumans() }}</li>
                    @endforeach
                </ul>
                <small>Login otomatis diblokir 5 menit setelah 5× gagal. Jika ini bukan Anda, segera ganti password admin.</small>
            </div>
        </div>
    @endif

    <div class="card mt-3">
        <div class="card-body">
            <form method="GET" class="adm-filter">
                <div>
                    <label for="f_event">Aktivitas</label>
                    <select name="event" id="f_event" class="form-select">
                        <option value="">Semua aktivitas</option>
                        @foreach (\App\Models\AuthLog::EVENTS as $k => [$label])
                            <option value="{{ $k }}" @selected($event === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-filter-q">
                    <label for="f_q">Email / IP</label>
                    <input type="search" name="q" id="f_q" value="{{ $q }}" class="form-control" placeholder="Cari email atau alamat IP">
                </div>
                <div><label for="f_from">Dari tanggal</label><input type="date" name="from" id="f_from" value="{{ $from }}" class="form-control"></div>
                <div><label for="f_to">Sampai tanggal</label><input type="date" name="to" id="f_to" value="{{ $to }}" class="form-control"></div>
                <div class="adm-filter-btns">
                    <button class="btn btn-primary"><i class="bx bx-filter-alt"></i> Filter</button>
                    @if ($event || $q !== '' || $from || $to)
                        <a href="{{ url('admin/logs/users') }}" class="btn btn-light" title="Reset filter"><i class="bx bx-reset"></i></a>
                    @endif
                </div>
            </form>

            @if ($logs->isEmpty())
                <div class="adm-empty"><i class="bx bx-user-check"></i>Belum ada catatan{{ $event || $q !== '' || $from || $to ? ' yang cocok dengan filter' : '. Log mulai tercatat sejak fitur ini aktif' }}.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover adm-log-table align-middle mb-0">
                        <thead><tr><th>Waktu</th><th>Aktivitas</th><th>User / Email</th><th>IP</th><th>Perangkat</th></tr></thead>
                        <tbody>
                            @foreach ($logs as $log)
                                @php [$label, $tone, $icon] = \App\Models\AuthLog::EVENTS[$log->event] ?? [$log->event, 'secondary', 'bx-info-circle']; @endphp
                                <tr>
                                    <td class="adm-log-time">{{ $log->created_at?->format('d M Y H:i:s') }}<small>{{ $log->created_at?->diffForHumans() }}</small></td>
                                    <td><span class="badge bg-{{ $tone }}"><i class="bx {{ $icon }}"></i> {{ $label }}</span></td>
                                    <td>
                                        @if ($log->user)<b>{{ $log->user->name }}</b><br>@endif
                                        <small class="text-muted">{{ $log->email ?? '-' }}</small>
                                        @if ($log->event === 'failed' && !$log->user_id)<br><small class="text-danger">email tidak terdaftar</small>@endif
                                    </td>
                                    <td><a href="{{ url('admin/logs/users') }}?q={{ urlencode((string) $log->ip) }}" class="text-decoration-none"><code>{{ $log->ip ?? '-' }}</code></a></td>
                                    <td><span title="{{ $log->user_agent }}">{{ $log->device }}</span></td>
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
