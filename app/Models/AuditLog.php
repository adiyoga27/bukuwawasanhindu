<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AuditLog extends Model
{
    use MassPrunable;

    public const UPDATED_AT = null;

    public const ACTIONS = [
        'created' => ['Tambah', 'success', 'bx-plus-circle'],
        'updated' => ['Ubah', 'primary', 'bx-edit-alt'],
        'deleted' => ['Hapus', 'danger', 'bx-trash'],
        'restored' => ['Pulihkan', 'warning', 'bx-undo'],
    ];

    /** Nama modul yang mudah dipahami admin. */
    public const MODULES = [
        Product::class => 'Buku',
        Category::class => 'Kategori Buku',
        Stock::class => 'Stok',
        ProductGallery::class => 'Galeri Buku',
        Article::class => 'Artikel',
        CategoryArticle::class => 'Kategori Artikel',
        Quote::class => 'Kutipan',
        Faq::class => 'FAQ',
        Testimoni::class => 'Testimoni',
        Website::class => 'Pengaturan Website',
        User::class => 'Pengguna',
        DigitalBook::class => 'Buku Digital',
    ];

    protected $fillable = ['user_id', 'user_name', 'action', 'auditable_type', 'auditable_id', 'label', 'old_values', 'new_values', 'url', 'ip'];

    protected $casts = ['old_values' => 'array', 'new_values' => 'array'];

    public static function record(Model $model, string $action, ?array $old, ?array $new): void
    {
        try {
            $user = auth()->user();
            $request = app()->runningInConsole() ? null : request();
            static::create([
                'user_id' => $user?->id,
                'user_name' => $user?->name ?? (app()->runningInConsole() ? 'Sistem (konsol)' : 'Sistem'),
                'action' => $action,
                'auditable_type' => $model::class,
                'auditable_id' => $model->getKey(),
                'label' => mb_substr((string) (method_exists($model, 'auditLabel') ? $model->auditLabel() : ''), 0, 255) ?: null,
                'old_values' => $old ?: null,
                'new_values' => $new ?: null,
                'url' => $request ? mb_substr($request->method() . ' ' . $request->path(), 0, 500) : null,
                'ip' => $request?->ip(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal mencatat audit log: ' . $e->getMessage());
        }
    }

    public function getModuleAttribute(): string
    {
        return self::MODULES[$this->auditable_type] ?? class_basename($this->auditable_type);
    }

    /** Link ke data di admin (jika masih ada halamannya). */
    public function getAdminUrlAttribute(): ?string
    {
        if ($this->action === 'deleted' || !$this->auditable_id) {
            return null;
        }

        return match ($this->auditable_type) {
            Product::class => url('admin/products/' . $this->auditable_id . '/edit'),
            Stock::class => isset($this->new_values['product_id']) ? url('admin/stocks/' . $this->new_values['product_id']) : null,
            Category::class => url('admin/categories'),
            Article::class => url('admin/articles'),
            CategoryArticle::class => url('admin/category-article'),
            Quote::class => url('admin/quotes'),
            Faq::class => url('admin/faqs'),
            Testimoni::class => url('admin/testimonies'),
            Website::class => url('admin/configs'),
            DigitalBook::class => url('admin/digital-books/' . $this->auditable_id . '/edit'),
            default => null,
        };
    }

    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subYear());
    }
}
