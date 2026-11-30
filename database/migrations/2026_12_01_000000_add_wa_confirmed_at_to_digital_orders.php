<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Penanda pembeli sudah mengirim konfirmasi pembayaran via WhatsApp. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('digital_orders', function (Blueprint $table) {
            $table->timestamp('wa_confirmed_at')->nullable()->after('proof_uploaded_at');
            $table->unsignedSmallInteger('wa_confirm_count')->default(0)->after('wa_confirmed_at');
        });
    }

    public function down(): void
    {
        Schema::table('digital_orders', function (Blueprint $table) {
            $table->dropColumn(['wa_confirmed_at', 'wa_confirm_count']);
        });
    }
};
