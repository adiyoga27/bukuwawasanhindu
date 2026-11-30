<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Pembatasan akses berdasarkan role (sekaligus memastikan sudah login).
 *  - role:admin    -> hanya akun admin (tabel users, role admin). Pembeli ditolak.
 *  - role:customer -> hanya akun pembeli (tabel customers). Admin ditolak.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $admin = Auth::guard('web')->user();
        $customer = Auth::guard('customer')->user();

        if ($role === 'admin') {
            if ($admin && $admin->isActiveAdmin()) {
                Auth::shouldUse('web');

                return $next($request);
            }
            if ($admin) { // bukan admin lagi / dinonaktifkan -> keluarkan
                Auth::guard('web')->logout();

                return $this->deny($request, ['customer.login', $admin->is_active ? 'Akun Anda tidak lagi memiliki akses admin.' : 'Akun admin Anda sedang dinonaktifkan.']);
            }

            return $this->deny($request, $customer
                ? ['account.dashboard', 'Akun pembeli tidak memiliki akses ke panel admin.']
                : ['customer.login', 'Silakan masuk dengan akun admin.']);
        }

        if ($role === 'customer') {
            if ($customer) {
                Auth::shouldUse('customer');

                return $next($request);
            }
            if ($admin) {
                return $this->deny($request, ['admin', 'Akun admin tidak bisa membuka panel pembeli. Gunakan akun pembeli untuk membeli & membaca buku.']);
            }

            return $this->deny($request, ['customer.login', 'Silakan masuk terlebih dahulu.']);
        }

        abort(403);
    }

    private function deny(Request $request, array $target)
    {
        [$route, $message] = $target;
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 403);
        }
        if ($route === 'customer.login') {
            $request->session()->put('url.intended', $request->fullUrl());
        }

        return redirect()->route($route)->with('error', $message);
    }
}
