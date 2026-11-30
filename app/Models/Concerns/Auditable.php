<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Support\Str;

/**
 * Catat otomatis setiap tambah / ubah / hapus data ke tabel audit_logs.
 * (Update massal lewat query builder tidak tercatat karena tidak memicu event model.)
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            AuditLog::record($model, 'created', null, $model->auditValues($model->getAttributes()));
        });

        static::updated(function ($model) {
            $changes = $model->auditValues($model->getChanges());
            if (!$changes) {
                return;
            }
            $old = [];
            foreach (array_keys($changes) as $key) {
                $old[$key] = $model->getRawOriginal($key);
            }
            AuditLog::record($model, 'updated', $model->auditValues($old), $changes);
        });

        static::deleted(function ($model) {
            AuditLog::record($model, 'deleted', $model->auditValues($model->getAttributes()), null);
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function ($model) {
                AuditLog::record($model, 'restored', null, null);
            });
        }
    }

    /** Buang kolom yang tidak perlu/rahasia & persingkat teks panjang. */
    public function auditValues(array $values): array
    {
        $hidden = array_merge(['created_at', 'updated_at', 'deleted_at', 'password', 'remember_token'], $this->auditExclude ?? []);
        $out = [];
        foreach ($values as $key => $value) {
            if (in_array($key, $hidden, true)) {
                continue;
            }
            if (is_string($value) && mb_strlen($value) > 300) {
                $value = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($value))), 300) . ' [' . mb_strlen($value) . ' karakter]';
            }
            $out[$key] = $value;
        }

        return $out;
    }

    public function auditLabel(): string
    {
        foreach (['title', 'name', 'app_name', 'question', 'content'] as $f) {
            if (filled($this->{$f} ?? null)) {
                return Str::limit(strip_tags((string) $this->{$f}), 80);
            }
        }

        return '#' . $this->getKey();
    }
}
