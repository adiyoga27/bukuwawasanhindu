<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuthLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /** Maks percobaan login gagal sebelum diblokir sementara. */
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS = 300;

    /** Halaman login lama: sekarang semua login lewat satu form di /masuk. */
    public function login()
    {
        if (Auth::check()) {
            return redirect('admin');
        }
        session()->reflash();

        return redirect()->route('customer.login');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $email = Str::lower(trim($request->email));
        $key = 'login:' . $email . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);
            AuthLog::record('lockout', null, $email);

            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan login yang gagal. Demi keamanan, coba lagi dalam ' . $minutes . ' menit.',
            ])->onlyInput('email');
        }

        $user = User::where('email', $email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            RateLimiter::clear($key);
            Auth::login($user);
            $request->session()->regenerate(); // cegah session fixation
            AuthLog::record('login', $user);

            return redirect()->intended('admin');
        }

        RateLimiter::hit($key, self::LOCK_SECONDS);
        AuthLog::record('failed', $user, $email);
        $left = RateLimiter::remaining($key, self::MAX_ATTEMPTS);

        return back()->withErrors([
            'email' => 'Email atau password salah.' . ($left > 0 && $left <= 3 ? ' Sisa ' . $left . ' kali percobaan sebelum diblokir sementara.' : ''),
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        if ($user = Auth::user()) {
            AuthLog::record('logout', $user);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login')->with('success', 'Anda sudah keluar.');
    }
}
