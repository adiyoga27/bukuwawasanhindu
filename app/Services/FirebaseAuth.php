<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Verifikasi Firebase ID token (hasil login Google di browser) tanpa SDK tambahan.
 * Ref: https://firebase.google.com/docs/auth/admin/verify-id-tokens#verify_id_tokens_using_a_third-party_jwt_library
 */
class FirebaseAuth
{
    private const CERTS_URL = 'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com';

    public static function enabled(): bool
    {
        return filled(config('services.firebase.api_key')) && filled(config('services.firebase.project_id'));
    }

    /**
     * @return array{uid:string,email:?string,email_verified:bool,name:?string,picture:?string,provider:?string}
     *
     * @throws RuntimeException bila token tidak sah
     */
    public function verifyIdToken(string $idToken): array
    {
        $projectId = (string) config('services.firebase.project_id');
        if ($projectId === '') {
            throw new RuntimeException('Firebase belum dikonfigurasi.');
        }

        JWT::$leeway = 60;
        try {
            $claims = (array) JWT::decode($idToken, $this->keys());
        } catch (\Throwable $e) {
            throw new RuntimeException('Token Google tidak valid: ' . $e->getMessage(), 0, $e);
        }

        if (($claims['aud'] ?? null) !== $projectId || ($claims['iss'] ?? null) !== 'https://securetoken.google.com/' . $projectId) {
            throw new RuntimeException('Token bukan untuk project Firebase ini.');
        }
        if (empty($claims['sub']) || !is_string($claims['sub']) || ($claims['auth_time'] ?? PHP_INT_MAX) > time() + 60) {
            throw new RuntimeException('Token Google tidak lengkap.');
        }

        $firebase = (array) ($claims['firebase'] ?? []);

        return [
            'uid' => $claims['sub'],
            'email' => isset($claims['email']) ? strtolower((string) $claims['email']) : null,
            'email_verified' => (bool) ($claims['email_verified'] ?? false),
            'name' => $claims['name'] ?? null,
            'picture' => $claims['picture'] ?? null,
            'provider' => $firebase['sign_in_provider'] ?? null,
        ];
    }

    /** Sertifikat publik Google, di-cache sesuai header Cache-Control. */
    private function keys(): array
    {
        $certs = Cache::get('firebase.certs');
        if (!$certs) {
            $res = Http::timeout(10)->get(self::CERTS_URL);
            if (!$res->ok()) {
                throw new RuntimeException('Gagal mengambil sertifikat Google.');
            }
            $certs = $res->json();
            $ttl = preg_match('/max-age=(\d+)/', (string) $res->header('Cache-Control'), $m) ? (int) $m[1] : 3600;
            Cache::put('firebase.certs', $certs, max(60, $ttl - 60));
        }

        $keys = [];
        foreach ((array) $certs as $kid => $pem) {
            $keys[$kid] = new Key($pem, 'RS256');
        }

        return $keys;
    }
}
