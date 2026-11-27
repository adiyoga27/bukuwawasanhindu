<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan kolom SEO (ala Yoast) ke products, articles, dan website.
 * AMAN untuk production: hanya ADD COLUMN nullable, tidak mengubah / menghapus data lama.
 */
return new class extends Migration
{
    private array $columns = [
        'products' => [
            'meta_title'       => 'string',
            'meta_description' => 'text',
            'focus_keyword'    => 'string',
        ],
        'articles' => [
            'focus_keyword' => 'string',
        ],
        'website' => [
            'seo_meta_title'       => 'string',
            'seo_meta_description' => 'text',
            'seo_meta_keywords'    => 'text',
            'seo_focus_keyword'    => 'string',
            'seo_og_image'         => 'string',
        ],
    ];

    public function up(): void
    {
        foreach ($this->columns as $tableName => $cols) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $cols) {
                foreach ($cols as $name => $type) {
                    if (! Schema::hasColumn($tableName, $name)) {
                        $table->{$type}($name)->nullable();
                    }
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->columns as $tableName => $cols) {
            $existing = array_values(array_filter(
                array_keys($cols),
                fn ($name) => Schema::hasColumn($tableName, $name)
            ));
            if ($existing) {
                Schema::table($tableName, fn (Blueprint $table) => $table->dropColumn($existing));
            }
        }
    }
};
