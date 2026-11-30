<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Ubah exception menjadi pesan yang jelas untuk admin, tanpa membocorkan detail teknis.
 * Detail lengkap dicatat di log dengan kode referensi yang sama.
 */
class AdminError
{
    public static function message(\Throwable $e, string $action, array $context = []): string
    {
        $code = 'ERR-' . strtoupper(Str::random(6));
        Log::error("[$code] Gagal $action", $context + ['error' => $e->getMessage(), 'at' => $e->getFile() . ':' . $e->getLine()]);

        return 'Gagal ' . $action . ': ' . self::reason($e) . ' (Kode: ' . $code . ')';
    }

    private static function reason(\Throwable $e): string
    {
        if ($e instanceof UploadFailed) {
            return 'foto tidak bisa disimpan ke server. Coba unggah ulang; jika tetap gagal, folder penyimpanan server perlu dicek.';
        }
        if ($e instanceof QueryException) {
            $errno = (int) ($e->errorInfo[1] ?? 0);
            $msg = $e->getMessage();

            return match (true) {
                $errno === 1406 => 'ada isian yang terlalu panjang' . (preg_match("/column '([^']+)'/", $msg, $m) ? ' (kolom ' . $m[1] . ')' : '') . '. Persingkat lalu simpan lagi.',
                $errno === 1048 => 'ada isian wajib yang kosong' . (preg_match("/Column '([^']+)'/", $msg, $m) ? ' (kolom ' . $m[1] . ')' : '') . '.',
                $errno === 1062 => 'data yang sama sudah ada (duplikat).',
                $errno === 1452 => 'kategori yang dipilih sudah tidak ada. Muat ulang halaman lalu pilih kategori lagi.',
                $errno === 1366 || $errno === 1264 => 'ada isian angka yang formatnya tidak sesuai atau nilainya terlalu besar.',
                in_array($errno, [2002, 2006, 2013, 1040, 1205, 1213], true) => 'koneksi ke database sedang bermasalah atau sibuk. Tunggu sebentar lalu coba lagi.',
                default => 'terjadi kesalahan pada database.',
            };
        }

        return 'terjadi kesalahan sistem yang tidak terduga. Coba lagi; jika masih gagal, kirim kode ini ke pengelola website.';
    }
}
