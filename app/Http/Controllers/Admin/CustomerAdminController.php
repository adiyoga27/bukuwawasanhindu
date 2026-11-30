<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerBook;
use App\Models\DigitalBook;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class CustomerAdminController extends Controller
{
    public function index()
    {
        $customers = Customer::withCount(['books', 'orders'])->latest('id')->get();

        return view('contents.admin.customers.index', compact('customers'));
    }

    public function show(Customer $customer)
    {
        $customer->load(['books' => fn ($q) => $q->withTrashed(), 'orders' => fn ($q) => $q->withCount('items')->latest('id')]);
        $available = DigitalBook::whereNotIn('id', $customer->books->pluck('id'))->orderBy('title')->get(['id', 'title']);

        return view('contents.admin.customers.show', compact('customer', 'available'));
    }

    /** Berikan akses buku secara manual (mis. bayar di luar website / hadiah). */
    public function grant(Request $request, Customer $customer)
    {
        $request->validate(['digital_book_id' => 'required|integer|exists:digital_books,id']);
        CustomerBook::firstOrCreate(['customer_id' => $customer->id, 'digital_book_id' => (int) $request->digital_book_id]);

        return back()->with('success', 'Buku berhasil ditambahkan ke koleksi ' . $customer->name . '.');
    }

    public function revoke(Customer $customer, string $book)
    {
        CustomerBook::where('customer_id', $customer->id)->where('digital_book_id', (int) $book)->delete();

        return back()->with('success', 'Akses buku dicabut dari koleksi ' . $customer->name . '.');
    }

    public function resetPassword(Request $request, Customer $customer)
    {
        $request->validate(['password' => ['required', Password::min(8)]], ['password.min' => 'Password minimal 8 karakter.']);
        $customer->update(['password' => $request->password]);

        return back()->with('success', 'Password ' . $customer->name . ' berhasil diganti. Beritahukan password baru ke pembeli.');
    }

    public function toggle(Customer $customer)
    {
        $customer->update(['is_active' => !$customer->is_active]);

        return back()->with('success', 'Akun ' . $customer->name . ($customer->is_active ? ' diaktifkan.' : ' dinonaktifkan (tidak bisa login).'));
    }
}
