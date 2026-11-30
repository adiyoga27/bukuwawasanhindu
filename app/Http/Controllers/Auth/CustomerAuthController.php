<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuthLog;
use App\Models\Customer;
use App\Models\User;
use App\Models\Website;
use App\Services\FirebaseAuth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * Login & daftar pembeli buku digital (guard "customer").
 */
class CustomerAuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS = 300;

    /** Tujuan setelah login yang diizinkan lewat ?next= */
    private const NEXT = ['keranjang' => 'digital.cart', 'koleksi' => 'account.library'];

    public function showLogin(Request $request)
    {
        $this->rememberNext($request);

        return view('contents.guest.auth.login', ['configs' => Website::first()]);
    }

    public function showRegister(Request $request)
    {
        $this->rememberNext($request);

        return view('contents.guest.auth.register', ['configs' => Website::first()]);
    }

    public function login(Request $request)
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
        $admin = User::where('email', $email)->first();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);
            if ($admin) {
                AuthLog::record('lockout', null, $email);
            }

            return back()->withErrors(['email' => 'Terlalu banyak percobaan gagal. Demi keamanan, coba lagi dalam ' . $minutes . ' menit.'])->onlyInput('email');
        }

        // Satu form untuk semua: cek akun admin dan akun pembeli (datanya tetap terpisah)
        $customer = Customer::where('email', $email)->first();
        $adminOk = $admin && $admin->role === User::ROLE_ADMIN && Hash::check($request->password, $admin->password);
        $customerOk = $customer && Hash::check($request->password, $customer->password);

        if (!$adminOk && !$customerOk) {
            RateLimiter::hit($key, self::LOCK_SECONDS);
            if ($admin) {
                AuthLog::record('failed', $admin, $email);
            }
            $left = RateLimiter::remaining($key, self::MAX_ATTEMPTS);

            return back()->withErrors([
                'email' => 'Email atau password salah.' . ($left > 0 && $left <= 3 ? ' Sisa ' . $left . ' kali percobaan sebelum diblokir sementara.' : ''),
            ])->onlyInput('email');
        }

        if (!$adminOk && !$customer->is_active) {
            return back()->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi admin.'])->onlyInput('email');
        }

        RateLimiter::clear($key);
        $intended = (string) $request->session()->pull('url.intended', '');
        $intendedPath = ltrim((string) parse_url($intended, PHP_URL_PATH), '/');
        $toAdmin = str_starts_with($intendedPath . '/', 'admin/');

        if ($adminOk && !$admin->is_active) {
            AuthLog::record('failed', $admin, $email);

            return back()->withErrors(['email' => 'Akun admin Anda sedang dinonaktifkan. Hubungi admin lain.'])->onlyInput('email');
        }

        // Satu sesi hanya satu role: admin ATAU pembeli (admin didahulukan bila keduanya cocok)
        if ($adminOk) {
            Auth::guard('customer')->logout();
            Auth::guard('web')->login($admin);
            $admin->forceFill(['last_login_at' => now()])->save();
            AuthLog::record('login', $admin);
            $request->session()->regenerate(); // cegah session fixation

            return redirect($toAdmin ? $intended : url('admin'));
        }

        $this->loginCustomer($request, $customer, $request->boolean('remember'));

        return redirect($intended && !$toAdmin ? $intended : route('account.dashboard'))
            ->with('success', 'Selamat datang kembali, ' . $customer->first_name . '!');
    }

    public function register(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->email))]);
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:255|unique:customers,email',
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung huruf.',
            'password.numbers' => 'Password harus mengandung angka.',
        ]);

        $customer = Customer::create([
            'name' => strip_tags($data['name']),
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'last_login_at' => now(),
        ]);

        $this->loginCustomer($request, $customer, true);

        return redirect()->intended(route('account.dashboard'))->with('success', 'Akun berhasil dibuat. Selamat datang, ' . $customer->first_name . '!');
    }

    /**
     * Login / daftar otomatis dengan akun Google (Firebase Authentication).
     * Browser mengirim Firebase ID token, server memverifikasi tanda tangannya ke Google.
     */
    public function google(Request $request, FirebaseAuth $firebase)
    {
        if (!FirebaseAuth::enabled()) {
            return response()->json(['message' => 'Login Google belum diaktifkan.'], 503);
        }
        $request->validate(['id_token' => 'required|string|max:4096']);

        try {
            $g = $firebase->verifyIdToken($request->input('id_token'));
        } catch (\Throwable $e) {
            Log::warning('Login Google ditolak: ' . $e->getMessage());

            return response()->json(['message' => 'Login Google gagal diverifikasi. Silakan coba lagi.'], 422);
        }

        if ($g['provider'] !== 'google.com' || !$g['email'] || !$g['email_verified']) {
            return response()->json(['message' => 'Akun Google ini belum memiliki email terverifikasi.'], 422);
        }

        // Admin: email Google sama dengan email akun admin -> masuk panel admin.
        // Akun admin TIDAK pernah dibuat otomatis lewat Google.
        $admin = User::where('email', Str::lower($g['email']))->first();
        if ($admin && $admin->role === User::ROLE_ADMIN) {
            if (!$admin->is_active) {
                AuthLog::record('failed', $admin, $admin->email);

                return response()->json(['message' => 'Akun admin Anda sedang dinonaktifkan. Hubungi admin lain.'], 403);
            }
            Auth::guard('customer')->logout();
            Auth::guard('web')->login($admin);
            $admin->forceFill(['last_login_at' => now()])->save();
            AuthLog::record('login', $admin);
            $request->session()->regenerate();
            $intended = (string) $request->session()->pull('url.intended', '');
            $toAdmin = str_starts_with(ltrim((string) parse_url($intended, PHP_URL_PATH), '/') . '/', 'admin/');

            return response()->json(['redirect' => $toAdmin ? $intended : url('admin')]);
        }

        // Pembeli: 1) akun yang sudah terhubung, 2) email sama (hubungkan otomatis), 3) akun baru
        $customer = Customer::where('google_uid', $g['uid'])->first()
            ?? Customer::where('email', $g['email'])->first();

        if ($customer) {
            if (!$customer->is_active) {
                return response()->json(['message' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi admin.'], 403);
            }
            $customer->forceFill([
                'google_uid' => $customer->google_uid ?: $g['uid'],
                'avatar' => $g['picture'] ? mb_substr($g['picture'], 0, 500) : $customer->avatar,
            ]);
            $welcome = 'Selamat datang kembali, ';
        } else {
            $customer = new Customer([
                'name' => mb_substr(strip_tags($g['name'] ?: Str::before($g['email'], '@')), 0, 100),
                'email' => $g['email'],
                'google_uid' => $g['uid'],
                'avatar' => $g['picture'] ? mb_substr($g['picture'], 0, 500) : null,
                'password' => Str::random(40),
                'has_password' => false,
            ]);
            $welcome = 'Akun berhasil dibuat. Selamat datang, ';
        }
        $customer->save();
        $this->loginCustomer($request, $customer, true);
        session()->flash('success', $welcome . $customer->first_name . '!');

        return response()->json(['redirect' => redirect()->intended(route('account.dashboard'))->getTargetUrl()]);
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('digital.index')->with('success', 'Anda sudah keluar.');
    }

    /** Masuk sebagai pembeli; sesi admin (bila ada) dikeluarkan agar role tidak tercampur. */
    private function loginCustomer(Request $request, Customer $customer, bool $remember): void
    {
        if ($admin = Auth::guard('web')->user()) {
            AuthLog::record('logout', $admin);
            Auth::guard('web')->logout();
        }
        Auth::guard('customer')->login($customer, $remember);
        $customer->forceFill(['last_login_at' => now()])->save();
        $request->session()->regenerate(); // cegah session fixation
    }

    private function rememberNext(Request $request): void
    {
        $next = $request->query('next');
        if (isset(self::NEXT[$next])) {
            $request->session()->put('url.intended', route(self::NEXT[$next]));
        }
    }
}
