@extends('layouts.admin')
@section('title', 'Log Errors')
@section('content')
    @php
        $sizeMb = number_format($stats['size'] / 1048576, 1, ',', '.');
        $levelOptions = ['error' => 'Error (semua tingkat berat)', 'warning' => 'Warning', 'info' => 'Info', 'debug' => 'Debug', 'all' => 'Semua level'];
    @endphp
    <div class="adm-page-head">
        <div>
            <h1>Log Errors</h1>
            <p>Kesalahan sistem yang tercatat di server. Jika admin melihat pesan dengan <b>Kode: ERR-XXXXXX</b>, tempel kodenya di kolom cari untuk melihat penyebabnya.</p>
        </div>
        <div class="adm-page-actions">
            <a href="{{ route('admin.logs.errors.download') }}" class="btn btn-light"><i class="bx bx-download"></i> Unduh file log ({{ $sizeMb }} MB)</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon {{ $stats['today'] ? 'tone-red' : 'tone-green' }}"><i class="bx bx-bug"></i></span><div><b>{{ $stats['today'] }}</b><small>Error hari ini</small></div></div></div>
        <div class="col-sm-4"><div class="card adm-stat mb-0"><span class="adm-stat-icon tone-amber"><i class="bx bx-error"></i></span><div><b>{{ $stats['week'] }}</b><small>Error 7 hari terakhir</small></div></div></div>
        <div class="col-sm-4"><a href="{{ url('admin/logs/errors') }}?level=warning" class="card adm-stat mb-0"><span class="adm-stat-icon tone-slate"><i class="bx bx-info-circle"></i></span><div><b>{{ $stats['warnings'] }}</b><small>Warning</small></div></a></div>
    </div>

    @if ($top->isNotEmpty())
        <div class="card mt-3">
            <div class="card-body">
                <div class="adm-card-head"><h2><i class="bx bx-error text-danger"></i> Paling sering muncul (7 hari)</h2></div>
                <ul class="adm-top-list">
                    @foreach ($top as $t)
                        <li><b class="cnt">{{ $t['count'] }}×</b><div class="adm-log-msg">{{ \Illuminate\Support\Str::limit($t['message'], 220) }}<small class="d-block text-muted">terakhir {{ $t['last'] }}</small></div></li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="card mt-3">
        <div class="card-body">
            <form method="GET" class="adm-filter">
                <div>
                    <label for="f_level">Level</label>
                    <select name="level" id="f_level" class="form-select">
                        @foreach ($levelOptions as $k => $label)
                            <option value="{{ $k }}" @selected($level === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="adm-filter-q">
                    <label for="f_q">Cari pesan / kode / file</label>
                    <input type="search" name="q" id="f_q" value="{{ $q }}" class="form-control" placeholder="mis. ERR-AB12CD atau Permission denied">
                </div>
                <div><label for="f_date">Tanggal</label><input type="date" name="date" id="f_date" value="{{ $date }}" class="form-control"></div>
                <div class="adm-filter-btns">
                    <button class="btn btn-primary"><i class="bx bx-filter-alt"></i> Filter</button>
                    @if ($level !== 'error' || $q !== '' || $date)
                        <a href="{{ url('admin/logs/errors') }}" class="btn btn-light" title="Reset filter"><i class="bx bx-reset"></i></a>
                    @endif
                </div>
            </form>

            @if ($stats['truncated'])
                <div class="adm-tip mb-3"><i class="bx bx-info-circle"></i><div>File log besar, jadi yang ditampilkan hanya catatan terbaru (±6 MB terakhir). Unduh file log untuk melihat semuanya.</div></div>
            @endif

            @if ($logs->isEmpty())
                <div class="adm-empty"><i class="bx bx-check-circle text-success"></i>{{ $q !== '' || $date || $level !== 'error' ? 'Tidak ada catatan yang cocok dengan filter.' : 'Tidak ada error tercatat. Sistem berjalan normal.' }}</div>
            @else
                <div class="table-responsive">
                    <table class="table adm-log-table mb-0">
                        <thead><tr><th>Waktu</th><th>Level</th><th>Pesan</th></tr></thead>
                        <tbody>
                            @foreach ($logs as $log)
                                <tr>
                                    <td class="adm-log-time">{{ $log['time'] }}<small>{{ \Illuminate\Support\Carbon::parse($log['time'])->diffForHumans() }}</small></td>
                                    <td><span class="badge bg-{{ \App\Support\ErrorLogReader::LEVELS[$log['level']] ?? 'secondary' }} text-uppercase">{{ $log['level'] }}</span></td>
                                    <td class="adm-log-msg" style="min-width:360px">
                                        @if ($log['code'])<span class="badge bg-dark me-1">{{ $log['code'] }}</span>@endif
                                        {{ \Illuminate\Support\Str::limit($log['message'], 400) }}
                                        @if ($log['file'])<div><code>{{ $log['file'] }}</code></div>@endif
                                        @if (mb_strlen($log['detail']) > mb_strlen($log['message']) + 5)
                                            <details class="adm-log-detail">
                                                <summary>Detail teknis</summary>
                                                <pre class="adm-pre">{{ $log['detail'] }}</pre>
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
