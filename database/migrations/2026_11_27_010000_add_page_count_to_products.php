<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah kolom tebal halaman buku. AMAN untuk production: hanya ADD COLUMN nullable.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'page_count')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedInteger('page_count')->nullable()->after('author');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'page_count')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('page_count');
            });
        }
    }
};
