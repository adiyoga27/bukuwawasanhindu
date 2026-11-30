<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel log sistem (hanya MENAMBAH tabel baru, tidak mengubah tabel yang ada).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('auth_logs')) {
            Schema::create('auth_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('email')->nullable()->index();
                $table->string('event', 20)->index(); // login, logout, failed, lockout
                $table->string('ip', 45)->nullable()->index();
                $table->string('user_agent', 500)->nullable();
                $table->timestamp('created_at')->nullable()->index();
            });
        }

        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('user_name')->nullable();
                $table->string('action', 20)->index(); // created, updated, deleted, restored
                $table->string('auditable_type', 100)->index();
                $table->unsignedBigInteger('auditable_id')->nullable()->index();
                $table->string('label')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->string('url', 500)->nullable();
                $table->string('ip', 45)->nullable();
                $table->timestamp('created_at')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        // sengaja tidak menghapus tabel log di production
    }
};
