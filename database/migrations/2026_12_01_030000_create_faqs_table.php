<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** FAQ yang dikelola dari panel admin. Diisi awal dengan FAQ bawaan. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('category', 30)->default('umum')->index();
            $table->string('question');
            $table->text('answer');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        $seed = [
            'digital' => [
                ['Bagaimana cara membaca buku digital?', 'Masuk ke akun Anda, buka menu Buku Saya, lalu tekan tombol Baca. Buku terbuka langsung di browser, tidak perlu aplikasi tambahan.'],
                ['Apakah buku bisa diunduh?', 'Tergantung bukunya. Buku berlabel "Baca online + unduh PDF" bisa diunduh; buku berlabel "Baca online" hanya bisa dibaca di website.'],
                ['Bisa dibaca di HP?', 'Bisa. Buku dapat dibaca di HP, tablet, maupun laptop dengan satu akun, dan otomatis melanjutkan dari halaman terakhir yang dibaca.'],
                ['Bagaimana cara membayar buku digital?', 'Setelah checkout, transfer sesuai jumlah yang tertera di halaman pesanan, lalu tekan tombol Konfirmasi via WhatsApp dan kirim foto bukti transfer di chat tersebut.'],
                ['Berapa lama verifikasi pembayaran?', 'Biasanya kurang dari 1x24 jam setelah konfirmasi WhatsApp dikirim. Setelah diverifikasi, buku otomatis muncul di menu Buku Saya.'],
            ],
            'cetak' => [
                ['Bagaimana cara membeli buku cetak?', 'Pilih buku di menu Koleksi Buku → Buku Hindu, masukkan ke keranjang, isi data penerima, lalu kirim pesanan lewat WhatsApp. Admin akan mengonfirmasi total dan cara pembayarannya.'],
                ['Bagaimana mengetahui stok buku?', 'Status stok (tersedia / tinggal sedikit / habis) ditampilkan di halaman detail setiap buku.'],
                ['Bagaimana dengan ongkos kirim?', 'Ongkos kirim menyesuaikan alamat tujuan dan akan diinformasikan admin saat konfirmasi pesanan di WhatsApp.'],
            ],
            'akun' => [
                ['Apakah wajib membuat akun?', 'Akun diperlukan untuk membeli dan membaca buku digital. Anda bisa daftar dengan email atau langsung Masuk dengan Google.'],
                ['Saya lupa password, bagaimana?', 'Masuk dengan Google bila email Anda akun Google, atau hubungi admin lewat WhatsApp untuk mereset password.'],
                ['Bisakah aplikasi dipasang di HP?', 'Bisa. Buka menu Akun di HP, lalu tekan Pasang di layar HP (Android) atau Bagikan → Tambah ke Layar Utama (iPhone).'],
            ],
        ];
        $now = now();
        foreach ($seed as $cat => $items) {
            foreach ($items as $i => [$q, $a]) {
                DB::table('faqs')->insert(['category' => $cat, 'question' => $q, 'answer' => $a, 'is_active' => true, 'sort_order' => ($i + 1) * 10, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
