<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\AuthLog;
use App\Models\User;
use App\Support\ErrorLogReader;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class LogController extends Controller
{
    /** Tanggal filter yang aman (Y-m-d) atau null. */
    private function date(?string $v): ?string
    {
        return $v && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null;
    }

    public function users(Request $request)
    {
        $event = $request->query('event');
        $q = trim((string) $request->query('q', ''));
        $from = $this->date($request->query('from'));
        $to = $this->date($request->query('to'));

        $logs = AuthLog::with('user')
            ->when(array_key_exists((string) $event, AuthLog::EVENTS), fn ($b) => $b->where('event', $event))
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w->where('email', 'like', "%{$q}%")->orWhere('ip', 'like', "%{$q}%")))
            ->when($from, fn ($b) => $b->whereDate('created_at', '>=', $from))
            ->when($to, fn ($b) => $b->whereDate('created_at', '<=', $to))
            ->latest('id')
            ->paginate(25)->withQueryString();

        $since = now()->subDay();
        $stats = [
            'login_24h' => AuthLog::where('event', 'login')->where('created_at', '>=', $since)->count(),
            'failed_24h' => AuthLog::where('event', 'failed')->where('created_at', '>=', $since)->count(),
            'lockout_24h' => AuthLog::where('event', 'lockout')->where('created_at', '>=', $since)->count(),
            'last_login' => AuthLog::where('event', 'login')->latest('id')->first(),
        ];
        // IP dengan login gagal terbanyak (7 hari) -> indikasi percobaan menebak password
        $suspicious = AuthLog::selectRaw('ip, COUNT(*) as total, MAX(created_at) as last_at')
            ->whereIn('event', ['failed', 'lockout'])
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('ip')->having('total', '>=', 5)->orderByDesc('total')->limit(5)->get();

        return view('contents.admin.logs.users', compact('logs', 'stats', 'suspicious', 'event', 'q', 'from', 'to'));
    }

    public function audit(Request $request)
    {
        $action = $request->query('action');
        $module = $request->query('module');
        $userId = $request->query('user');
        $q = trim((string) $request->query('q', ''));
        $from = $this->date($request->query('from'));
        $to = $this->date($request->query('to'));

        $logs = AuditLog::query()
            ->when(array_key_exists((string) $action, AuditLog::ACTIONS), fn ($b) => $b->where('action', $action))
            ->when(array_key_exists((string) $module, AuditLog::MODULES), fn ($b) => $b->where('auditable_type', $module))
            ->when(ctype_digit((string) $userId), fn ($b) => $b->where('user_id', (int) $userId))
            ->when($q !== '', fn ($b) => $b->where('label', 'like', "%{$q}%"))
            ->when($from, fn ($b) => $b->whereDate('created_at', '>=', $from))
            ->when($to, fn ($b) => $b->whereDate('created_at', '<=', $to))
            ->latest('id')
            ->paginate(20)->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name']);
        $stats = [
            'today' => AuditLog::whereDate('created_at', today())->count(),
            'week' => AuditLog::where('created_at', '>=', now()->subDays(7))->count(),
            'deleted_week' => AuditLog::where('action', 'deleted')->where('created_at', '>=', now()->subDays(7))->count(),
        ];

        return view('contents.admin.logs.audit', compact('logs', 'users', 'stats', 'action', 'module', 'userId', 'q', 'from', 'to'));
    }

    public function errors(Request $request)
    {
        $level = $request->query('level', 'error');
        $q = trim((string) $request->query('q', ''));
        $date = $this->date($request->query('date'));

        $data = ErrorLogReader::read();
        $all = collect($data['entries']);

        $errorLevels = ['emergency', 'alert', 'critical', 'error'];
        $filtered = $all
            ->when($level === 'error', fn ($c) => $c->whereIn('level', $errorLevels))
            ->when($level !== 'error' && $level !== 'all' && array_key_exists($level, ErrorLogReader::LEVELS), fn ($c) => $c->where('level', $level))
            ->when($date, fn ($c) => $c->filter(fn ($e) => str_starts_with($e['time'], $date)))
            ->when($q !== '', fn ($c) => $c->filter(fn ($e) => stripos($e['message'] . ' ' . $e['code'] . ' ' . $e['file'], $q) !== false))
            ->values();

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 25;
        $logs = new LengthAwarePaginator($filtered->forPage($page, $perPage)->values(), $filtered->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        $errorsOnly = $all->whereIn('level', $errorLevels);
        $stats = [
            'today' => $errorsOnly->filter(fn ($e) => str_starts_with($e['time'], now()->format('Y-m-d')))->count(),
            'week' => $errorsOnly->filter(fn ($e) => $e['time'] >= now()->subDays(7)->format('Y-m-d H:i:s'))->count(),
            'warnings' => $all->where('level', 'warning')->count(),
            'size' => $data['size'],
            'truncated' => $data['truncated'],
        ];
        // Error yang paling sering muncul (7 hari)
        $top = $errorsOnly->filter(fn ($e) => $e['time'] >= now()->subDays(7)->format('Y-m-d H:i:s'))
            ->groupBy('hash')->map(fn ($g) => ['message' => $g->first()['message'], 'count' => $g->count(), 'last' => $g->first()['time']])
            ->sortByDesc('count')->take(5)->values();

        return view('contents.admin.logs.errors', compact('logs', 'stats', 'top', 'level', 'q', 'date'));
    }

    public function downloadErrors()
    {
        abort_unless(is_file(ErrorLogReader::path()), 404);

        return response()->download(ErrorLogReader::path(), 'laravel-' . now()->format('Ymd-His') . '.log', ['Content-Type' => 'text/plain']);
    }
}
