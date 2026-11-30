<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Toko Buku Digital:
 * - customers           : akun pembeli (terpisah dari tabel users = admin)
 * - digital_books       : buku digital (file PDF disimpan privat)
 * - digital_orders      : pesanan + bukti transfer
 * - digital_order_items : buku dalam pesanan (harga dikunci saat checkout)
 * - customer_books      : koleksi buku milik pelanggan (akses baca/unduh)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 30)->nullable();
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('digital_books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('author')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->unsignedInteger('page_count')->nullable();
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('promo_price')->default(0);
            $table->longText('description')->nullable();
            $table->string('cover')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->boolean('is_downloadable')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('digital_orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice', 30)->unique();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->unsignedInteger('total')->default(0);
            $table->string('status', 20)->default('pending')->index();
            $table->string('payment_proof')->nullable();
            $table->string('payer_name')->nullable();
            $table->string('customer_note', 500)->nullable();
            $table->string('admin_note', 500)->nullable();
            $table->timestamp('proof_uploaded_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('digital_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('digital_order_id')->constrained('digital_orders')->cascadeOnDelete();
            $table->foreignId('digital_book_id')->constrained('digital_books');
            $table->string('title');
            $table->unsignedInteger('price')->default(0);
            $table->timestamps();
        });

        Schema::create('customer_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('digital_book_id')->constrained('digital_books')->cascadeOnDelete();
            $table->foreignId('digital_order_id')->nullable()->constrained('digital_orders')->nullOnDelete();
            $table->unsignedInteger('last_page')->default(0);
            $table->timestamp('last_read_at')->nullable();
            $table->timestamps();
            $table->unique(['customer_id', 'digital_book_id']);
        });

        Schema::table('website', function (Blueprint $table) {
            $table->text('payment_info')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('website', function (Blueprint $table) {
            $table->dropColumn('payment_info');
        });
        Schema::dropIfExists('customer_books');
        Schema::dropIfExists('digital_order_items');
        Schema::dropIfExists('digital_orders');
        Schema::dropIfExists('digital_books');
        Schema::dropIfExists('customers');
    }
};
