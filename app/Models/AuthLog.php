<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AuthLog extends Model
{
    use MassPrunable;

    public const UPDATED_AT = null;

    public const EVENTS = [
        'login' => ['Login berhasil', 'success', 'bx-log-in-circle'],
        'logout' => ['Logout', 'secondary', 'bx-log-out-circle'],
        'failed' => ['Login gagal', 'danger', 'bx-error-circle'],
        'lockout' => ['Diblokir sementara', 'warning', 'bx-lock-alt'],
    ];

    protected $fillable = ['user_id', 'email', 'event', 'ip', 'user_agent'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $event, ?User $user = null, ?string $email = null): void
    {
        try {
            $request = request();
            static::create([
                'user_id' => $user?->id,
                'email' => mb_substr($email ?? $user?->email ?? '', 0, 255) ?: null,
                'event' => $event,
                'ip' => $request?->ip(),
                'user_agent' => mb_substr((string) $request?->userAgent(), 0, 500) ?: null,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal mencatat log user: ' . $e->getMessage());
        }
    }

    /** Ringkasan perangkat dari user agent, mis. "Chrome · Windows". */
    public function getDeviceAttribute(): string
    {
        $ua = (string) $this->user_agent;
        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'SamsungBrowser') => 'Samsung Internet',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Safari/') => 'Safari',
            str_contains($ua, 'curl') => 'curl',
            default => 'Browser lain',
        };
        $os = match (true) {
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Mac OS') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => '',
        };

        return $ua === '' ? '-' : $browser . ($os ? ' · ' . $os : '');
    }

    /** Hapus log lebih dari 1 tahun (php artisan model:prune). */
    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subYear());
    }
}
