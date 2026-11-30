<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Pembeli yang dinonaktifkan admin langsung dikeluarkan. */
class EnsureCustomerActive
{
    public function handle(Request $request, Closure $next)
    {
        $customer = Auth::guard('customer')->user();
        if ($customer && !$customer->is_active) {
            Auth::guard('customer')->logout();
            $request->session()->regenerate();

            return redirect()->route('customer.login')->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi admin.']);
        }

        return $next($request);
    }
}
