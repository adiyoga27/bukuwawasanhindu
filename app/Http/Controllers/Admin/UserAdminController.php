<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Kelola semua akun: admin (tabel users) & pembeli (tabel customers).
 * Tambah, ubah data, reset password, ubah role, aktif/nonaktif, hapus.
 */
class UserAdminController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email ini sudah dipakai akun lain.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
    ];

    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['admin', 'customer'], true) ? $request->query('tab') : 'all';

        $admins = User::orderBy('name')->get();
        // Pembeli yang sudah dijadikan admin (email sama) tidak ditampilkan dua kali
        $customers = Customer::withCount(['books', 'orders'])
            ->whereNotIn('email', $admins->pluck('email'))
            ->latest('id')->get();

        $rows = collect();
        if ($tab !== 'customer') {
            $rows = $rows->concat($admins->map(fn (User $u) => $this->row('admin', $u)));
        }
        if ($tab !== 'admin') {
            $rows = $rows->concat($customers->map(fn (Customer $c) => $this->row('customer', $c)));
        }

        return view('contents.admin.users.index', [
            'rows' => $rows,
            'tab' => $tab,
            'counts' => ['all' => $admins->count() + $customers->count(), 'admin' => $admins->count(), 'customer' => $customers->count()],
            'meId' => Auth::id(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->email))]);
        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'name' => 'required|string|min:2|max:100',
            'email' => ['required', 'email', 'max:255', 'unique:users,email', 'unique:customers,email'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'password' => ['required', Password::min(8)],
        ], self::MESSAGES);

        $name = strip_tags($data['name']);
        if ($data['role'] === 'admin') {
            $u = new User(['name' => $name, 'email' => $data['email'], 'password' => $data['password']]);
            $u->role = User::ROLE_ADMIN;
            $u->save();
        } else {
            Customer::create(['name' => $name, 'email' => $data['email'], 'phone' => $data['phone'] ?? null, 'password' => $data['password']]);
        }

        return redirect()->route('admin.users.index', ['tab' => $data['role']])
            ->with('success', 'Akun ' . $name . ' (' . User::ROLES[$data['role']] . ') berhasil dibuat. Beritahukan email & password ke pemilik akun.');
    }

    public function update(Request $request, string $type, int $id)
    {
        $m = $this->find($type, $id);
        $request->merge(['email' => Str::lower(trim((string) $request->email))]);
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique($type === 'admin' ? 'users' : 'customers', 'email')->ignore($m->id),
                Rule::unique($type === 'admin' ? 'customers' : 'users', 'email'),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], self::MESSAGES);

        $m->name = strip_tags($data['name']);
        $m->email = $data['email'];
        if ($type === 'customer') {
            $m->phone = $data['phone'] ?? null;
            if ($m->isDirty('email')) {
                $m->google_uid = null; // email berubah -> tautan Google lama dilepas
            }
        }
        $m->save();

        return back()->with('success', 'Data ' . $m->name . ' berhasil diperbarui.');
    }

    public function password(Request $request, string $type, int $id)
    {
        $m = $this->find($type, $id);
        $request->validate(['password' => ['required', Password::min(8)]], self::MESSAGES);
        $m->password = $request->password;
        if ($type === 'customer') {
            $m->has_password = true;
        }
        $m->setRememberToken(Str::random(60)); // keluarkan sesi "ingat saya" lama
        $m->save();

        return back()->with('success', 'Password ' . $m->name . ' berhasil diganti. Beritahukan password baru ke pemilik akun.');
    }

    public function toggle(string $type, int $id)
    {
        $m = $this->find($type, $id);
        if ($type === 'admin') {
            $this->guardSelf($m, 'menonaktifkan');
            if ($m->is_active) {
                $this->guardLastAdmin($m);
            }
        }
        $m->is_active = !$m->is_active;
        $m->save();

        return back()->with('success', 'Akun ' . $m->name . ($m->is_active ? ' diaktifkan.' : ' dinonaktifkan dan tidak bisa login.'));
    }

    /** Pindah role: admin <-> pembeli. Password & riwayat pembelian tetap. */
    public function role(Request $request, string $type, int $id)
    {
        $m = $this->find($type, $id);
        $request->validate(['role' => ['required', Rule::in(array_keys(User::ROLES))]]);
        $to = $request->role;
        if ($to === $type) {
            return back()->with('success', $m->name . ' sudah ber-role ' . User::ROLES[$to] . '.');
        }

        if ($type === 'admin') {
            $this->guardSelf($m, 'mengubah role');
            $this->guardLastAdmin($m);
            DB::transaction(function () use ($m) {
                $c = Customer::firstOrNew(['email' => $m->email]);
                $c->name = $c->exists ? $c->name : $m->name;
                $c->forceFill(['password' => $m->getAuthPassword(), 'has_password' => true, 'is_active' => true])->save();
                $m->delete();
            });
        } else {
            DB::transaction(function () use ($m) {
                $u = User::firstOrNew(['email' => $m->email]);
                $u->name = $m->name;
                $u->forceFill(['password' => $m->getAuthPassword(), 'role' => User::ROLE_ADMIN, 'is_active' => true])->save();
                // akun pembeli disimpan (riwayat & koleksi) tapi tidak dipakai login lagi
                $m->forceFill(['is_active' => false])->save();
            });
        }

        return redirect()->route('admin.users.index', ['tab' => $to])
            ->with('success', $m->name . ' sekarang ber-role ' . User::ROLES[$to] . '. Login memakai email & password yang sama.');
    }

    public function destroy(string $type, int $id)
    {
        $m = $this->find($type, $id);
        if ($type === 'admin') {
            $this->guardSelf($m, 'menghapus');
            $this->guardLastAdmin($m);
        } elseif ($m->orders()->exists() || $m->books()->exists()) {
            return back()->with('error', $m->name . ' memiliki riwayat pesanan / koleksi buku sehingga tidak bisa dihapus. Nonaktifkan saja akunnya.');
        }
        $name = $m->name;
        $m->delete();

        return back()->with('success', 'Akun ' . $name . ' dihapus.');
    }

    // ---------------------------------------------------------------

    private function find(string $type, int $id): Model
    {
        return match ($type) {
            'admin' => User::findOrFail($id),
            'customer' => Customer::findOrFail($id),
            default => abort(404),
        };
    }

    private function guardSelf(Model $m, string $action): void
    {
        if ($m->id === Auth::id()) {
            abort(back()->with('error', 'Anda tidak bisa ' . $action . ' akun Anda sendiri. Minta admin lain melakukannya.'));
        }
    }

    private function guardLastAdmin(User $m): void
    {
        $others = User::where('role', User::ROLE_ADMIN)->where('is_active', true)->whereKeyNot($m->id)->count();
        if ($others === 0) {
            abort(back()->with('error', 'Harus ada minimal satu admin aktif. Tambahkan admin lain terlebih dahulu.'));
        }
    }

    private function row(string $type, Model $m): array
    {
        return [
            'type' => $type,
            'model' => $m,
            'id' => $m->id,
            'name' => $m->name,
            'email' => $m->email,
            'phone' => $type === 'customer' ? $m->phone : null,
            'active' => (bool) $m->is_active,
            'google' => $type === 'customer' && $m->google_uid,
            'avatar' => $type === 'customer' ? $m->avatar : null,
            'last_login' => $m->last_login_at,
            'created' => $m->created_at,
            'books' => $type === 'customer' ? $m->books_count : null,
            'orders' => $type === 'customer' ? $m->orders_count : null,
        ];
    }
}
