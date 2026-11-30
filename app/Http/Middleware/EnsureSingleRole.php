<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Satu sesi hanya boleh satu role. Bila admin (guard web) dan pembeli (guard customer)
 * sama-sama login di browser yang sama (sesi lama / campuran), keduanya dikeluarkan
 * dan pengguna diminta masuk ulang dengan akun yang sesuai.
 */
class EnsureSingleRole
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('web')->check() && Auth::guard('customer')->check()) {
            Auth::guard('web')->logout();
            Auth::guard('customer')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $msg = 'Demi keamanan, Anda dikeluarkan karena akun admin dan akun pembeli terbuka bersamaan. Silakan masuk lagi dengan salah satu akun.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 401);
            }

            return redirect()->route('customer.login')->with('error', $msg);
        }

        return $next($request);
    }
}
