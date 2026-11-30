<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel kutipan tulisan untuk homepage. AMAN: hanya membuat tabel baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('quotes')) {
            Schema::create('quotes', function (Blueprint $table) {
                $table->id();
                $table->text('content');                     // isi kutipan
                $table->string('author')->nullable();        // penulis / tokoh
                $table->string('source')->nullable();        // sumber: kitab, sloka, judul buku
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
