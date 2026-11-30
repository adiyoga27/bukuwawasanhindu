<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\DigitalBook;
use App\Models\DigitalOrder;
use App\Models\User;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Alur toko buku digital: daftar → keranjang → checkout → bukti bayar → admin terima → baca/unduh.
 * Jalankan: APP_CONFIG_CACHE=/tmp/none.php APP_ROUTES_CACHE=/tmp/none.php php artisan test --filter=DigitalStore
 */
class DigitalStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Pengaman: jangan pernah jalan di database produksi
        $this->assertSame('sqlite', DB::connection()->getDriverName(), 'Test harus memakai SQLite, bukan database produksi.');
        Storage::fake('local');
        Storage::fake('public');
        Website::create(['app_name' => 'Test', 'address' => 'Bali', 'phone' => '6281234567890', 'payment_info' => "BCA 123\na.n. Toko"]);
    }

    private function book(array $attrs = []): DigitalBook
    {
        Storage::disk('local')->put('digital-books/a.pdf', "%PDF-1.4\n%%EOF");

        return DigitalBook::create($attrs + [
            'title' => 'Bhagavad Gita Digital', 'slug' => 'bhagavad-gita-digital', 'price' => 50000, 'promo_price' => 40000,
            'file_path' => 'digital-books/a.pdf', 'file_size' => 20, 'is_active' => true, 'is_downloadable' => false,
        ]);
    }

    public function test_public_pages_render(): void
    {
        $book = $this->book();
        $this->get('/buku-digital')->assertOk()->assertSee('Bhagavad Gita Digital')->assertSee('Koleksi Buku');
        $this->get('/buku-digital/' . $book->slug)->assertOk()->assertSee('Rp40.000');
        $this->get('/masuk')->assertOk();
        $this->get('/daftar')->assertOk();
        $this->get('/buku-digital/keranjang')->assertOk();
    }

    public function test_full_purchase_flow(): void
    {
        $book = $this->book();

        // Tamu masukkan ke keranjang lalu checkout -> diminta login
        $this->post('/buku-digital/keranjang/' . $book->slug)->assertRedirect();
        $this->get('/buku-digital/keranjang')->assertSee('Masuk untuk Checkout');
        $this->get('/akun')->assertRedirect('/masuk');

        // Daftar
        $this->post('/daftar', [
            'name' => 'Made Test', 'email' => 'MADE@example.com', 'phone' => '0812345678',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect();
        $customer = Customer::where('email', 'made@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($customer, 'customer');
        $this->assertGuest('web'); // pembeli tidak login sebagai admin
        $this->get('/admin')->assertRedirect('/akun'); // pembeli tidak punya akses panel admin

        // Checkout (keranjang masih tersimpan di session)
        $this->post('/buku-digital/checkout')->assertRedirect();
        $order = DigitalOrder::firstOrFail();
        $this->assertSame(40000, $order->total);
        $this->assertSame(DigitalOrder::PENDING, $order->status);

        // Belum bayar -> belum bisa baca
        $this->get('/akun/baca/' . $book->slug)->assertNotFound();
        $this->get('/akun/pesanan/' . $order->invoice)->assertOk()->assertSee('BCA 123');

        // Konfirmasi via WhatsApp -> menunggu verifikasi & diarahkan ke wa.me
        $res = $this->post('/akun/pesanan/' . $order->invoice . '/konfirmasi-wa');
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $res->headers->get('Location'));
        $this->assertStringContainsString(rawurlencode($order->invoice), $res->headers->get('Location'));
        $order->refresh();
        $this->assertSame(DigitalOrder::WAITING, $order->status);
        $this->assertNotNull($order->wa_confirmed_at);
        $this->get('/akun/pesanan/' . $order->invoice)->assertSee('Konfirmasi sudah dikirim');

        // Pelanggan lain tidak bisa melihat pesanan ini
        $other = Customer::create(['name' => 'Lain', 'email' => 'lain@example.com', 'password' => 'rahasia123']);
        $this->actingAs($other, 'customer')->get('/akun/pesanan/' . $order->invoice)->assertNotFound();

        // Admin menerima
        auth('customer')->logout();
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
        $this->actingAs($admin, 'web')->get('/admin/digital-orders')->assertOk()->assertSee($order->invoice);
        $this->get('/admin/digital-orders/' . $order->invoice)->assertOk();
        $this->get('/admin/digital-orders/' . $order->invoice)->assertSee('sudah konfirmasi via WhatsApp');
        $this->post('/admin/digital-orders/' . $order->invoice . '/approve')->assertRedirect();
        $this->assertSame(DigitalOrder::PAID, $order->fresh()->status);
        $this->assertTrue($customer->owns($book));

        auth('web')->logout();
        // Pembeli membaca; buku "baca online saja" tidak bisa diunduh / dibuka langsung
        $this->actingAs($customer, 'customer');
        $this->get('/akun/koleksi')->assertOk()->assertSee('Bhagavad Gita Digital');
        $this->get('/akun')->assertOk()->assertSee('Mulai Baca')->assertSee('Mau apa hari ini?');
        $this->get('/akun/pesanan')->assertOk()->assertSee('Baca Buku');
        $this->get('/akun/profil')->assertOk()->assertSee('Keluar dari Akun');
        $this->get('/akun/baca/' . $book->slug)->assertOk()->assertDontSee('Unduh PDF');
        $this->get('/akun/baca/' . $book->slug . '/file')->assertForbidden();
        $this->get('/akun/baca/' . $book->slug . '/file', ['X-Reader' => '1'])->assertOk();
        $this->get('/akun/unduh/' . $book->slug)->assertRedirect('/akun/baca/' . $book->slug);
        $this->post('/akun/baca/' . $book->slug . '/posisi', ['page' => 7])->assertNoContent();
        $this->assertSame(7, (int) DB::table('customer_books')->value('last_page'));

        // Jika admin izinkan unduh -> bisa diunduh
        $book->update(['is_downloadable' => true]);
        $this->get('/akun/unduh/' . $book->slug)->assertOk()->assertDownload('bhagavad-gita-digital.pdf');

        // Pembeli lain tidak punya akses
        $this->actingAs($other, 'customer')->get('/akun/baca/' . $book->slug)->assertNotFound();
        $this->get('/akun/unduh/' . $book->slug)->assertNotFound();

        // Panel pembeli
        $this->actingAs($customer, 'customer');
        foreach (['/akun', '/akun/pesanan', '/akun/profil'] as $u) {
            $this->get($u)->assertOk();
        }
    }

    public function test_free_book_goes_straight_to_library(): void
    {
        $book = $this->book(['price' => 0, 'promo_price' => 0, 'slug' => 'gratis', 'title' => 'Buku Gratis']);
        $c = Customer::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'rahasia123']);
        $this->actingAs($c, 'customer')->post('/buku-digital/keranjang/gratis', ['buy_now' => 1]);
        $this->post('/buku-digital/checkout')->assertRedirect('/akun/koleksi');
        $this->assertTrue($c->owns($book));
    }

    public function test_admin_can_upload_digital_book(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
        $this->actingAs($admin)->get('/admin/digital-books/create')->assertOk();
        $this->post('/admin/digital-books', [
            'title' => 'Sarasamuccaya', 'price' => 30000, 'is_active' => 1, 'is_downloadable' => 1,
            'cover' => UploadedFile::fake()->image('c.jpg', 300, 400),
            'file' => UploadedFile::fake()->create('buku.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/admin/digital-books');
        $b = DigitalBook::firstOrFail();
        $this->assertTrue($b->is_downloadable);
        Storage::disk('local')->assertExists($b->file_path);
        $this->get('/admin/digital-books')->assertOk()->assertSee('Sarasamuccaya');
        $this->get('/admin/digital-books/' . $b->id . '/edit')->assertOk();
        $this->get('/admin/users')->assertOk();
    }

    public function test_google_login_creates_and_links_account(): void
    {
        config(['services.firebase.api_key' => 'k', 'services.firebase.project_id' => 'demo']);
        $fake = new class extends \App\Services\FirebaseAuth {
            public array $claims = [];
            public function verifyIdToken(string $idToken): array { return $this->claims; }
        };
        $this->app->instance(\App\Services\FirebaseAuth::class, $fake);

        $this->get('/masuk')->assertSee('Masuk dengan Google');

        // akun baru dari Google
        $fake->claims = ['uid' => 'g-1', 'email' => 'putu@gmail.com', 'email_verified' => true, 'name' => 'Putu Google', 'picture' => null, 'provider' => 'google.com'];
        $this->postJson('/masuk/google', ['id_token' => 'x'])->assertOk()->assertJsonStructure(['redirect']);
        $c = Customer::where('email', 'putu@gmail.com')->firstOrFail();
        $this->assertSame('g-1', $c->google_uid);
        $this->assertFalse($c->has_password);
        $this->assertAuthenticatedAs($c, 'customer');

        // akun Google boleh membuat password tanpa password lama
        $this->put('/akun/profil/password', ['password' => 'baru12345', 'password_confirmation' => 'baru12345'])->assertSessionHasNoErrors();
        $this->assertTrue($c->fresh()->has_password);
        $this->post('/keluar');

        // email yang sudah terdaftar -> otomatis terhubung, tidak membuat akun ganda
        Customer::create(['name' => 'Lama', 'email' => 'lama@gmail.com', 'password' => 'rahasia123']);
        $fake->claims = ['uid' => 'g-2', 'email' => 'lama@gmail.com', 'email_verified' => true, 'name' => 'Lama', 'picture' => null, 'provider' => 'google.com'];
        $this->postJson('/masuk/google', ['id_token' => 'x'])->assertOk();
        $this->assertSame(1, Customer::where('email', 'lama@gmail.com')->count());
        $this->assertSame('g-2', Customer::where('email', 'lama@gmail.com')->value('google_uid'));
        $this->post('/keluar');

        // email belum terverifikasi ditolak
        $fake->claims['email_verified'] = false;
        $fake->claims['uid'] = 'g-3';
        $this->postJson('/masuk/google', ['id_token' => 'x'])->assertStatus(422);
    }

    public function test_real_verifier_rejects_forged_token(): void
    {
        config(['services.firebase.project_id' => 'demo']);
        \Illuminate\Support\Facades\Cache::put('firebase.certs', [], 60);
        $this->expectException(\RuntimeException::class);
        (new \App\Services\FirebaseAuth())->verifyIdToken('eyJhbGciOiJSUzI1NiIsImtpZCI6IngifQ.eyJzdWIiOiJ4In0.c2ln');
    }

    public function test_unified_login_for_admin_and_customer(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'Admin123!']);
        Customer::create(['name' => 'Pembeli', 'email' => 'beli@example.com', 'password' => 'Beli1234!']);

        // halaman lama & area admin diarahkan ke form tunggal /masuk
        $this->get('/login')->assertRedirect('/masuk');
        $this->get('/admin/products')->assertRedirect('/masuk');

        // admin masuk lewat /masuk -> kembali ke halaman admin yang dituju
        $this->post('/masuk', ['email' => 'ADMIN@example.com', 'password' => 'Admin123!'])->assertRedirect('/admin/products');
        $this->assertAuthenticatedAs($admin, 'web');
        $this->assertGuest('customer');
        $this->post('/logout')->assertRedirect('/masuk');

        // pembeli masuk -> panel akun, bukan admin
        $this->post('/masuk', ['email' => 'beli@example.com', 'password' => 'Beli1234!'])->assertRedirect('/akun');
        $this->assertGuest('web');
        $this->get('/admin')->assertRedirect('/akun')->assertSessionHas('error');
        $this->post('/keluar');

        // form lama (POST /login) tetap berfungsi
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'Admin123!'])->assertRedirect('/admin');

        // password salah
        $this->post('/keluar');
        auth('web')->logout();
        $this->post('/masuk', ['email' => 'beli@example.com', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest('customer');
    }

    public function test_roles_keep_admin_and_customer_panels_separate(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'Admin123!']);
        $this->assertSame(User::ROLE_ADMIN, $admin->fresh()->role);
        $customer = Customer::create(['name' => 'Pembeli', 'email' => 'beli@example.com', 'password' => 'Beli1234!']);

        // pembeli tidak bisa membuka panel admin (termasuk upload gambar editor)
        $this->actingAs($customer, 'customer');
        $this->get('/admin')->assertRedirect('/akun');
        $this->get('/admin/digital-orders')->assertRedirect('/akun');
        $this->post('/admin/upload-image')->assertRedirect('/akun');
        $this->postJson('/admin/upload-image')->assertForbidden();
        $this->get('/akun')->assertOk();
        auth('customer')->logout();

        // admin tidak bisa membuka panel pembeli maupun checkout
        $this->actingAs($admin, 'web');
        $this->get('/akun')->assertRedirect('/admin');
        $this->get('/akun/koleksi')->assertRedirect('/admin');
        $this->post('/buku-digital/checkout')->assertRedirect('/admin');
        $this->get('/admin')->assertOk();

        // akun users tanpa role admin ditolak
        $admin->forceFill(['role' => 'staff'])->save();
        $this->get('/admin')->assertRedirect('/masuk');
        $this->assertGuest('web');
        $admin->forceFill(['role' => 'admin'])->save();

        // login sebagai pembeli mengeluarkan sesi admin, dan sebaliknya
        $this->actingAs($admin, 'web');
        $this->post('/masuk', ['email' => 'beli@example.com', 'password' => 'Beli1234!']);
        $this->assertGuest('web');
        $this->assertAuthenticatedAs($customer, 'customer');
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'Admin123!'])->assertRedirect('/admin');
        $this->assertGuest('customer');
        $this->assertAuthenticatedAs($admin, 'web');

        // sesi campuran (sisa sesi lama): admin + pembeli sekaligus -> keduanya dikeluarkan
        $this->actingAs($customer, 'customer');
        $this->get('/admin')->assertRedirect('/masuk')->assertSessionHas('error');
        $this->assertGuest('web');
        $this->assertGuest('customer');
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'Admin123!']);

        // upload gambar editor: hanya admin, hanya file gambar
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->post('/admin/upload-image', ['file' => \Illuminate\Http\UploadedFile::fake()->image('a.png')])->assertOk()->assertJsonStructure(['location']);
        $this->postJson('/admin/upload-image', ['file' => \Illuminate\Http\UploadedFile::fake()->create('x.php', 1, 'text/x-php')])->assertStatus(422);
        auth('web')->logout();
        $this->post('/api/upload-image')->assertNotFound();
    }

    public function test_google_login_for_admin(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'Admin123!']);
        config(['services.firebase.api_key' => 'k', 'services.firebase.project_id' => 'p', 'services.firebase.auth_domain' => 'd', 'services.firebase.app_id' => 'a']);
        $fake = fn (array $g) => $this->app->instance(\App\Services\FirebaseAuth::class, new class($g) extends \App\Services\FirebaseAuth {
            public function __construct(private array $g) {}
            public function verifyIdToken(string $idToken): array { return $this->g; }
        });

        // email Google = email admin -> masuk panel admin, tidak membuat akun pembeli
        $fake(['uid' => 'g-admin', 'email' => 'Admin@example.com', 'email_verified' => true, 'name' => 'Admin', 'picture' => null, 'provider' => 'google.com']);
        $this->postJson('/masuk/google', ['id_token' => 'x'])->assertOk()->assertJson(['redirect' => url('admin')]);
        $this->assertAuthenticatedAs($admin, 'web');
        $this->assertGuest('customer');
        $this->assertDatabaseMissing('customers', ['email' => 'admin@example.com']);
        $this->get('/admin')->assertOk();
        $this->post('/logout');

        // email Google yang belum diverifikasi ditolak
        $fake(['uid' => 'g-admin', 'email' => 'admin@example.com', 'email_verified' => false, 'name' => 'Admin', 'picture' => null, 'provider' => 'google.com']);
        $this->postJson('/masuk/google', ['id_token' => 'x'])->assertStatus(422);
        $this->assertGuest('web');

        // email lain -> pembeli, tetap tidak bisa membuka admin
        $fake(['uid' => 'g-buyer', 'email' => 'buyer@example.com', 'email_verified' => true, 'name' => 'Buyer', 'picture' => null, 'provider' => 'google.com']);
        $this->postJson('/masuk/google', ['id_token' => 'x'])->assertOk();
        $this->assertGuest('web');
        $this->get('/admin')->assertRedirect('/akun');
    }

    public function test_admin_manages_users_and_roles(): void
    {
        $me = User::create(['name' => 'Santo', 'email' => 'santo@example.com', 'password' => 'Admin123!']);
        $buyer = Customer::create(['name' => 'Made', 'email' => 'made@example.com', 'password' => 'Beli1234!']);
        $this->actingAs($me, 'web');

        $this->get('/admin/users')->assertOk()->assertSee('Kelola Pengguna')->assertSee('made@example.com')->assertSee('santo@example.com');
        $this->get('/admin/customers')->assertRedirect('/admin/users?tab=customer');

        // tambah admin & pembeli
        $this->post('/admin/users', ['role' => 'admin', 'name' => 'Wayan', 'email' => 'Wayan@Example.com', 'password' => 'Wayan123!'])->assertRedirect();
        $wayan = User::where('email', 'wayan@example.com')->firstOrFail();
        $this->assertSame('admin', $wayan->role);
        $this->post('/admin/users', ['role' => 'customer', 'name' => 'X', 'email' => 'made@example.com', 'password' => 'abcdefgh'])->assertSessionHasErrors('email');

        // ubah data & reset password
        $this->put("/admin/users/customer/{$buyer->id}", ['name' => 'Made Baru', 'email' => 'made@example.com', 'phone' => '0812 3456'])->assertSessionHasNoErrors();
        $this->assertSame('Made Baru', $buyer->fresh()->name);
        $this->post("/admin/users/customer/{$buyer->id}/password", ['password' => 'BaruSekali1'])->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('BaruSekali1', $buyer->fresh()->password));

        // pembeli -> admin: password sama, akun pembeli dinonaktifkan
        $this->post("/admin/users/customer/{$buyer->id}/role", ['role' => 'admin'])->assertRedirect('/admin/users?tab=admin');
        $promoted = User::where('email', 'made@example.com')->firstOrFail();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('BaruSekali1', $promoted->password));
        $this->assertFalse($buyer->fresh()->is_active);

        // admin -> pembeli: akun pembeli lama aktif lagi, akses admin hilang
        $this->post("/admin/users/admin/{$promoted->id}/role", ['role' => 'customer']);
        $this->assertNull(User::find($promoted->id));
        $this->assertTrue($buyer->fresh()->is_active);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('BaruSekali1', $buyer->fresh()->password));

        // tidak bisa mengubah / menonaktifkan / menghapus diri sendiri
        $this->post("/admin/users/admin/{$me->id}/role", ['role' => 'customer'])->assertSessionHas('error');
        $this->post("/admin/users/admin/{$me->id}/toggle")->assertSessionHas('error');
        $this->delete("/admin/users/admin/{$me->id}")->assertSessionHas('error');
        $this->assertSame('admin', $me->fresh()->role);

        // admin lain dinonaktifkan -> sesinya langsung tertolak & tidak bisa login
        $this->post("/admin/users/admin/{$wayan->id}/toggle")->assertSessionHas('success');
        $this->assertFalse($wayan->fresh()->is_active);
        auth('web')->logout();
        $this->actingAs($wayan->fresh(), 'web')->get('/admin')->assertRedirect('/masuk');
        $this->post('/masuk', ['email' => 'wayan@example.com', 'password' => 'Wayan123!'])->assertSessionHasErrors('email');
        $this->assertGuest('web');

        // admin aktif terakhir tidak bisa dinonaktifkan oleh admin lain yang... (hanya Santo aktif)
        $this->actingAs($me, 'web');
        $this->post("/admin/users/admin/{$wayan->id}/toggle"); // aktifkan lagi
        $this->delete("/admin/users/admin/{$wayan->id}")->assertSessionHas('success');
        $this->assertNull(User::find($wayan->id));

        // pembeli tanpa riwayat bisa dihapus
        $this->delete("/admin/users/customer/{$buyer->id}")->assertSessionHas('success');

        // pembeli tidak bisa membuka halaman kelola pengguna
        auth('web')->logout();
        $c = Customer::create(['name' => 'C', 'email' => 'c@example.com', 'password' => 'abcdefg1']);
        $this->actingAs($c, 'customer')->get('/admin/users')->assertRedirect('/akun');
    }

    public function test_admin_manages_faq(): void
    {
        // FAQ bawaan terisi lewat migrasi & tampil di halaman publik
        $this->get('/faq')->assertOk()->assertSee('Bagaimana cara membaca buku digital?');
        $this->get('/admin/faqs')->assertRedirect('/masuk');

        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'Admin123!']);
        $this->actingAs($admin, 'web');
        $this->get('/admin/faqs')->assertOk()->assertSee('Tambah FAQ');

        $this->post('/admin/faqs', ['category' => 'umum', 'question' => 'Apakah toko buka hari Minggu?', 'answer' => "Ya.\nBuka pukul 09.00.", 'is_active' => 1, 'sort_order' => 1])->assertSessionHasNoErrors();
        $faq = \App\Models\Faq::where('question', 'Apakah toko buka hari Minggu?')->firstOrFail();
        $this->post('/admin/faqs', ['category' => 'salah', 'question' => '', 'answer' => '', 'is_active' => 1])->assertSessionHasErrors(['category', 'question', 'answer']);

        auth('web')->logout();
        $this->get('/faq')->assertSee('Apakah toko buka hari Minggu?')->assertSee('Ya.<br />', false);

        $this->actingAs($admin, 'web');
        $this->put('/admin/faqs/' . $faq->id, ['category' => 'umum', 'question' => 'Apakah toko buka hari Minggu?', 'answer' => 'Ya.', 'is_active' => 0, 'sort_order' => 1])->assertSessionHasNoErrors();
        auth('web')->logout();
        $this->get('/faq')->assertDontSee('Apakah toko buka hari Minggu?');

        $this->actingAs($admin, 'web')->delete('/admin/faqs/' . $faq->id)->assertSessionHas('success');
        $this->assertNull(\App\Models\Faq::find($faq->id));
    }
}
