<?php

namespace App\Support;

/**
 * Membaca storage/logs/laravel.log (format Monolog) menjadi daftar entri.
 */
class ErrorLogReader
{
    public const LEVELS = [
        'emergency' => 'danger', 'alert' => 'danger', 'critical' => 'danger', 'error' => 'danger',
        'warning' => 'warning', 'notice' => 'info', 'info' => 'info', 'debug' => 'secondary',
    ];

    /** Batas bagian akhir file yang dibaca (byte), agar tetap cepat walau log besar. */
    private const MAX_BYTES = 6 * 1024 * 1024;

    public static function path(): string
    {
        return storage_path('logs/laravel.log');
    }

    /**
     * @return array{entries: array<int, array>, truncated: bool, size: int}
     */
    public static function read(): array
    {
        $path = self::path();
        if (!is_file($path) || !is_readable($path)) {
            return ['entries' => [], 'truncated' => false, 'size' => 0];
        }

        $size = filesize($path);
        $fh = fopen($path, 'rb');
        $truncated = $size > self::MAX_BYTES;
        if ($truncated) {
            fseek($fh, -self::MAX_BYTES, SEEK_END);
            fgets($fh); // buang baris yang terpotong
        }
        $content = stream_get_contents($fh);
        fclose($fh);

        $parts = preg_split('/^(?=\[\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2})/m', (string) $content, -1, PREG_SPLIT_NO_EMPTY);
        $entries = [];
        foreach ($parts as $raw) {
            if (!preg_match('/^\[(\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2})[^\]]*\]\s+(\w+)\.(\w+):\s?(.*)$/s', $raw, $m)) {
                continue;
            }
            $body = rtrim($m[4]);
            $firstLine = strtok($body, "\n");
            // pesan utama = sebelum konteks JSON {"exception": ...} / {"userId": ...}
            $message = trim(preg_replace('/\s+\{"(exception|userId|error|id|title|product|at)".*$/s', '', (string) $firstLine));
            // lokasi file pertama yang disebut, mis. "... at /path/File.php:123)"
            // utamakan file aplikasi (bukan vendor/) dari pesan & stack trace
            $file = null;
            if (preg_match_all('/(?: at |#\d+ )(\/[^\s:(]+\.php)(?::|\()(\d+)/', $body, $all, PREG_SET_ORDER)) {
                $base = base_path() . '/';
                $pick = collect($all)->first(fn ($x) => preg_match('#^' . preg_quote($base, '#') . '(app|resources|routes|config|database)/#', $x[1]))
                    ?? collect($all)->first(fn ($x) => !str_contains($x[1], '/vendor/') && !str_contains($x[1], '/storage/framework/') && !str_ends_with($x[1], 'public/index.php'))
                    ?? $all[0];
                $file = str_replace($base, '', $pick[1]) . ':' . $pick[2];
            }
            // error di dalam view Blade: tampilkan nama file view-nya
            if (preg_match('/\(View: ([^)]+\.blade\.php)\)/', (string) $firstLine, $vm)) {
                $file = str_replace(base_path() . '/', '', $vm[1]);
            }
            preg_match('/\b(ERR-[A-Z0-9]{6})\b/', $firstLine, $cm);

            $entries[] = [
                'time' => str_replace('T', ' ', $m[1]),
                'env' => $m[2],
                'level' => strtolower($m[3]),
                'message' => mb_substr($message !== '' ? $message : (string) $firstLine, 0, 600),
                'file' => $file,
                'code' => $cm[1] ?? null,
                'detail' => mb_substr($body, 0, 12000),
                'hash' => substr(md5(preg_replace('/\d+/', '0', $message)), 0, 10),
            ];
        }

        return ['entries' => array_reverse($entries), 'truncated' => $truncated, 'size' => $size];
    }
}
