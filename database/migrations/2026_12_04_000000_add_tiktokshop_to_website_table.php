<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('website', 'tiktokshop')) {
            Schema::table('website', function (Blueprint $table) {
                $table->string('tiktokshop')->nullable()->after('lazada');
            });
        }
    }

    public function down(): void
    {
        Schema::table('website', function (Blueprint $table) {
            $table->dropColumn('tiktokshop');
        });
    }
};
