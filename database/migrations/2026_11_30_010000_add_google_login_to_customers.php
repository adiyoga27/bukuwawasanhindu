<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Login Google (Firebase Authentication) untuk pembeli. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('google_uid', 128)->nullable()->unique()->after('phone');
            $table->string('avatar', 500)->nullable()->after('google_uid');
            // false = akun dibuat lewat Google & belum pernah membuat password sendiri
            $table->boolean('has_password')->default(true)->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['google_uid']);
            $table->dropColumn(['google_uid', 'avatar', 'has_password']);
        });
    }
};
