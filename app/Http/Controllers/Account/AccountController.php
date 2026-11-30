<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\DigitalOrder;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Panel pembeli: ringkasan, koleksi buku, pesanan, profil.
 */
class AccountController extends Controller
{
    private function customer()
    {
        return Auth::guard('customer')->user();
    }

    public function dashboard()
    {
        $customer = $this->customer();
        $recent = $customer->books()->orderByPivot('last_read_at', 'desc')->orderByPivot('created_at', 'desc')->take(4)->get();

        return view('contents.account.dashboard', [
            'recent' => $recent,
            'bookCount' => $customer->books()->count(),
            'openOrders' => $customer->orders()->whereIn('status', [DigitalOrder::PENDING, DigitalOrder::WAITING, DigitalOrder::REJECTED])->with('items')->latest('id')->get(),
            'orderCount' => $customer->orders()->count(),
        ]);
    }

    public function library(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $books = $this->customer()->books()
            ->withTrashed()
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('author', 'like', "%{$q}%")))
            ->orderByPivot('created_at', 'desc')
            ->paginate(24)->withQueryString();

        return view('contents.account.library', compact('books', 'q'));
    }

    public function orders()
    {
        $orders = $this->customer()->orders()->with('items')->latest('id')->paginate(15);

        return view('contents.account.orders', compact('orders'));
    }

    public function orderShow(DigitalOrder $order)
    {
        $this->authorizeOrder($order);
        $order->load('items.book');

        return view('contents.account.order-show', [
            'order' => $order,
            'configs' => Website::first(),
        ]);
    }

    /**
     * Pembeli menekan "Konfirmasi via WhatsApp": tandai pesanan menunggu verifikasi,
     * lalu buka WhatsApp admin dengan pesan yang sudah terisi.
     */
    public function confirmWhatsapp(DigitalOrder $order)
    {
        $this->authorizeOrder($order);
        $wa = $this->adminWhatsapp();
        if (!$wa) {
            return back()->with('error', 'Nomor WhatsApp admin belum tersedia. Silakan hubungi kami melalui halaman Kontak.');
        }
        if (!$order->canConfirm()) {
            return back()->with('info', 'Pesanan ini tidak memerlukan konfirmasi pembayaran lagi.');
        }

        $order->forceFill([
            'status' => DigitalOrder::WAITING,
            'wa_confirmed_at' => now(),
            'wa_confirm_count' => $order->wa_confirm_count + 1,
        ])->save();

        return redirect()->away('https://wa.me/' . $wa . '?text=' . rawurlencode($order->whatsappMessage()));
    }

    private function adminWhatsapp(): ?string
    {
        $wa = preg_replace('/\D/', '', (string) Website::first()?->phone);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }

        return strlen($wa) >= 9 ? $wa : null;
    }

    public function cancelOrder(DigitalOrder $order)
    {
        $this->authorizeOrder($order);
        if (!$order->canCancel()) {
            return back()->with('error', 'Pesanan ini tidak bisa dibatalkan.');
        }
        $order->update(['status' => DigitalOrder::CANCELLED]);

        return redirect()->route('account.orders')->with('success', 'Pesanan ' . $order->invoice . ' dibatalkan.');
    }

    public function profile()
    {
        return view('contents.account.profile', ['customer' => $this->customer()]);
    }

    public function updateProfile(Request $request)
    {
        $customer = $this->customer();
        $request->merge(['email' => strtolower(trim((string) $request->email))]);
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customer->id)],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], [
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);
        $customer->update(['name' => strip_tags($data['name']), 'email' => $data['email'], 'phone' => $data['phone'] ?? null]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $customer = $this->customer();
        $request->validate([
            'current_password' => $customer->has_password ? 'required|string' : 'nullable',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung huruf.',
            'password.numbers' => 'Password harus mengandung angka.',
        ]);
        if ($customer->has_password && !Hash::check((string) $request->current_password, $customer->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }
        $customer->update(['password' => $request->password, 'has_password' => true]);
        $request->session()->regenerate();

        return back()->with('success', 'Password berhasil diganti.');
    }

    private function authorizeOrder(DigitalOrder $order): void
    {
        abort_unless($order->customer_id === $this->customer()->id, 404);
    }
}
