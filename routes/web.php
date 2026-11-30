<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CategoryAdminController;
use App\Http\Controllers\Admin\CategoryArticleController;
use App\Http\Controllers\Admin\PageAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\ProductGalleryController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\TestimoniController;
use App\Http\Controllers\Admin\WebsiteController;
use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Account\ReaderController;
use App\Http\Controllers\Admin\CustomerAdminController;
use App\Http\Controllers\Admin\DigitalBookAdminController;
use App\Http\Controllers\Admin\DigitalOrderAdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Guest\DigitalBookController;
use App\Http\Controllers\Guest\DigitalCartController;
use App\Http\Controllers\Guest\BookController;
use App\Http\Controllers\Guest\CartController;
use App\Http\Controllers\Guest\PageController;
use App\Http\Controllers\Guest\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/book', [BookController::class, 'index'])->name('book');
Route::get('/product/{slug}', [BookController::class, 'show']);
Route::get('/categories/{slug}', [BookController::class, 'showByCategory']);

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');

// Login terpadu: admin & pembeli memakai satu form di /masuk
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [CustomerAuthController::class, 'login'])->middleware('throttle:20,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ================= Buku Digital (toko) =================
Route::get('buku-digital', [DigitalBookController::class, 'index'])->name('digital.index');
Route::get('buku-digital/keranjang', [DigitalCartController::class, 'index'])->name('digital.cart');
Route::post('buku-digital/keranjang/{book}', [DigitalCartController::class, 'add'])->name('digital.cart.add');
Route::delete('buku-digital/keranjang/{book}', [DigitalCartController::class, 'remove'])->name('digital.cart.remove');
Route::post('buku-digital/checkout', [DigitalCartController::class, 'checkout'])->middleware('role:customer')->name('digital.checkout');
Route::get('buku-digital/{book}', [DigitalBookController::class, 'show'])->name('digital.show');

// ================= Akun pembeli =================
Route::middleware('guest:customer')->group(function () {
    Route::get('masuk', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('masuk', [CustomerAuthController::class, 'login'])->middleware('throttle:20,1');
    Route::get('daftar', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('daftar', [CustomerAuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('masuk/google', [CustomerAuthController::class, 'google'])->middleware('throttle:20,1')->name('customer.google');
});
Route::post('keluar', [CustomerAuthController::class, 'logout'])->name('customer.logout');

Route::prefix('akun')->middleware(['role:customer', \App\Http\Middleware\EnsureCustomerActive::class])->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('koleksi', [AccountController::class, 'library'])->name('library');
    Route::get('pesanan', [AccountController::class, 'orders'])->name('orders');
    Route::get('pesanan/{order}', [AccountController::class, 'orderShow'])->name('orders.show');
    Route::post('pesanan/{order}/konfirmasi-wa', [AccountController::class, 'confirmWhatsapp'])->middleware('throttle:10,1')->name('orders.confirm-wa');
    Route::post('pesanan/{order}/batal', [AccountController::class, 'cancelOrder'])->name('orders.cancel');
    Route::get('profil', [AccountController::class, 'profile'])->name('profile');
    Route::put('profil', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::put('profil/password', [AccountController::class, 'updatePassword'])->name('profile.password');

    Route::get('baca/{book}', [ReaderController::class, 'read'])->name('read')->withTrashed();
    Route::get('baca/{book}/file', [ReaderController::class, 'file'])->name('read.file')->withTrashed();
    Route::post('baca/{book}/posisi', [ReaderController::class, 'progress'])->name('read.progress')->withTrashed();
    Route::get('unduh/{book}', [ReaderController::class, 'download'])->name('download')->withTrashed();
});

Route::get('contact',[PageController::class, 'contact']);
Route::get('about',[PageController::class, 'about']);
Route::get('how-to-purchase',[PageController::class, 'howToPurchase']);
Route::get('faq', [PageController::class, 'faq'])->name('faq');
Route::get('testimoni',[PageController::class, 'testimoni']);
Route::get('articles', [PageController::class, 'articles']);
Route::get('articles/{slug}', [PageController::class, 'articlesDetail']);
Route::prefix('admin')->middleware('role:admin')->group(function () {
   // Upload gambar dari editor (TinyMCE) — hanya admin
   Route::post('upload-image', [WebsiteController::class, 'uploadImage'])->name('admin.upload-image');
   Route::get('/', [PageAdminController::class, 'index'])->name('admin');
   // keep-alive: menjaga sesi tetap aktif selama form admin dibuka
   Route::get('ping', fn () => response()->noContent())->name('admin.ping');
   Route::resource('categories', CategoryAdminController::class);
   Route::resource('products', ProductAdminController::class);
   Route::get('configs', [WebsiteController::class,'index']);
   Route::post('configs', [WebsiteController::class,'store']);
   Route::get('configs/how-to-purchase', [WebsiteController::class, 'howToPurchase']);
   Route::post('configs/how-to-purchase', [WebsiteController::class, 'howToPurchaseStore']);
   Route::get('configs/about', [WebsiteController::class, 'about']);
   Route::post('configs/about', [WebsiteController::class, 'aboutStore']);

   Route::resource('category-article', CategoryArticleController::class);
   Route::resource('articles', ArticleController::class);
   Route::resource('testimonies', TestimoniController::class);
   Route::resource('quotes', QuoteController::class)->only(['index', 'store', 'update', 'destroy']);
   Route::resource('faqs', \App\Http\Controllers\Admin\FaqAdminController::class)->only(['index', 'store', 'update', 'destroy']);
   Route::post('/products/gallery', [ProductGalleryController::class, 'store'])->name('product.gallery.store');
   Route::post('/products/gallery/delete', [ProductGalleryController::class, 'destroy'])->name('product.gallery.destroy');
   Route::resource('stocks', StockController::class);

   // Buku Digital
   Route::resource('digital-books', DigitalBookAdminController::class)->except(['show']);
   Route::get('digital-orders', [DigitalOrderAdminController::class, 'index'])->name('admin.digital-orders.index');
   Route::post('digital-orders/payment-info', [DigitalOrderAdminController::class, 'paymentInfo'])->name('admin.digital-orders.payment-info');
   Route::get('digital-orders/{order}', [DigitalOrderAdminController::class, 'show'])->name('admin.digital-orders.show');
   Route::get('digital-orders/{order}/bukti', [DigitalOrderAdminController::class, 'proof'])->name('admin.digital-orders.proof');
   Route::post('digital-orders/{order}/approve', [DigitalOrderAdminController::class, 'approve'])->name('admin.digital-orders.approve');
   Route::post('digital-orders/{order}/reject', [DigitalOrderAdminController::class, 'reject'])->name('admin.digital-orders.reject');
   // Kelola pengguna & role (admin + pembeli)
   Route::get('users', [\App\Http\Controllers\Admin\UserAdminController::class, 'index'])->name('admin.users.index');
   Route::post('users', [\App\Http\Controllers\Admin\UserAdminController::class, 'store'])->name('admin.users.store');
   Route::prefix('users/{type}/{id}')->whereIn('type', ['admin', 'customer'])->whereNumber('id')->group(function () {
       Route::put('/', [\App\Http\Controllers\Admin\UserAdminController::class, 'update'])->name('admin.users.update');
       Route::delete('/', [\App\Http\Controllers\Admin\UserAdminController::class, 'destroy'])->name('admin.users.destroy');
       Route::post('password', [\App\Http\Controllers\Admin\UserAdminController::class, 'password'])->name('admin.users.password');
       Route::post('role', [\App\Http\Controllers\Admin\UserAdminController::class, 'role'])->name('admin.users.role');
       Route::post('toggle', [\App\Http\Controllers\Admin\UserAdminController::class, 'toggle'])->name('admin.users.toggle');
   });
   Route::get('customers', fn () => redirect()->route('admin.users.index', ['tab' => 'customer']))->name('admin.customers.index');
   Route::get('customers/{customer}', [CustomerAdminController::class, 'show'])->name('admin.customers.show');
   Route::post('customers/{customer}/grant', [CustomerAdminController::class, 'grant'])->name('admin.customers.grant');
   Route::delete('customers/{customer}/books/{book}', [CustomerAdminController::class, 'revoke'])->name('admin.customers.revoke');
   Route::post('customers/{customer}/password', [CustomerAdminController::class, 'resetPassword'])->name('admin.customers.password');
   Route::post('customers/{customer}/toggle', [CustomerAdminController::class, 'toggle'])->name('admin.customers.toggle');

   // Log System
   Route::prefix('logs')->group(function () {
       Route::get('users', [LogController::class, 'users'])->name('admin.logs.users');
       Route::get('audit', [LogController::class, 'audit'])->name('admin.logs.audit');
       Route::get('errors', [LogController::class, 'errors'])->name('admin.logs.errors');
       Route::get('errors/download', [LogController::class, 'downloadErrors'])->name('admin.logs.errors.download');
   });
   
Route::prefix('report')->group(function () {
    Route::get('/google-analytics', [ReportController::class, 'googleAnalytics'])->name('admin.reports.analytics');
    Route::get('/google-analytics/data', [ReportController::class, 'getAnalyticsData'])->name('admin.reports.analytics.data');
    Route::post('/google-analytics/clear-cache', [ReportController::class, 'clearCache'])->name('admin.reports.analytics.clear-cache');
});
});


