<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => \App\Http\Middleware\EnsureRole::class]);
        $middleware->web(append: [\App\Http\Middleware\EnsureSingleRole::class]);
        // Pembeli (guard customer) diarahkan ke halaman masuk pembeli, admin ke /login
        $middleware->redirectGuestsTo(fn () => route('customer.login'));
        $middleware->redirectUsersTo(fn (\Illuminate\Http\Request $r) => $r->is('masuk', 'daftar')
            ? route('account.dashboard')
            : url('admin'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Halaman admin dibiarkan terlalu lama -> token form kedaluwarsa (419).
        // Kembalikan ke form dengan isian tetap ada + pesan jelas, bukan halaman "Page Expired".
        // (Laravel sudah mengubah TokenMismatchException menjadi HttpException 419 sebelum callback ini dipanggil)
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }
            $msg = 'Sesi halaman sudah kedaluwarsa karena halaman terlalu lama dibiarkan terbuka, jadi data BELUM tersimpan. '
                . 'Isian Anda sudah dikembalikan, silakan klik Simpan sekali lagi (foto perlu dipilih ulang).';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'status' => false, 'message' => $msg], 419);
            }
            if (!$request->is('admin', 'admin/*', 'login', 'logout')) {
                return redirect()->back()
                    ->withInput($request->except(['_token', '_method', 'password', 'password_confirmation', 'current_password']))
                    ->with('error', 'Halaman sudah terlalu lama dibuka sehingga sesi kedaluwarsa. Silakan coba sekali lagi.');
            }
            if (!auth()->check()) {
                return redirect()->route('customer.login')->with('error', 'Sesi login Anda sudah habis. Silakan masuk lagi.');
            }

            return redirect()->back()
                ->withInput($request->except(['_token', '_method', 'password']))
                ->with('error', $msg);
        });

        // File yang dikirim melebihi batas server
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, \Illuminate\Http\Request $request) {
            $msg = 'Ukuran file yang diunggah terlalu besar untuk server (maks ' . ini_get('post_max_size') . ' sekali kirim), jadi data BELUM tersimpan. Kecilkan ukuran foto lalu coba lagi.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'status' => false, 'message' => $msg], 413);
            }

            return redirect()->back()->with('error', $msg);
        });
    })->create();
