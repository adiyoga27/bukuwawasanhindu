<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\DigitalBook;
use App\Models\DigitalOrder;
use App\Models\DigitalOrderItem;
use App\Models\Website;
use App\Support\DigitalCart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DigitalCartController extends Controller
{
    public function index()
    {
        $books = DigitalCart::books();
        $customer = Auth::guard('customer')->user();
        $ownedIds = $customer ? $customer->books()->pluck('digital_books.id')->all() : [];

        return view('contents.guest.digital.cart', [
            'books' => $books,
            'ownedIds' => $ownedIds,
            'total' => $books->reject(fn ($b) => in_array($b->id, $ownedIds, true))->sum(fn ($b) => $b->finalPrice()),
            'configs' => Website::first(),
        ]);
    }

    public function add(Request $request, DigitalBook $book)
    {
        abort_unless($book->is_active, 404);
        $customer = Auth::guard('customer')->user();

        if ($customer && $customer->owns($book)) {
            return redirect()->route('account.library')->with('info', 'Buku "' . $book->title . '" sudah ada di koleksi Anda.');
        }

        if ($customer && ($open = $this->openOrderFor($customer->id, $book->id))) {
            return redirect()->route('account.orders.show', $open)
                ->with('info', 'Buku ini sudah ada di pesanan ' . $open->invoice . ' yang belum selesai. Selesaikan pembayarannya di sini.');
        }

        DigitalCart::add($book->id);

        if ($request->input('buy_now')) {
            return redirect()->route('digital.cart');
        }

        return back()->with('success', '"' . $book->title . '" ditambahkan ke keranjang.');
    }

    public function remove(DigitalBook $book)
    {
        DigitalCart::remove($book->id);

        return redirect()->route('digital.cart')->with('success', '"' . $book->title . '" dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate(['customer_note' => 'nullable|string|max:500']);
        $customer = Auth::guard('customer')->user();
        $owned = $customer->books()->pluck('digital_books.id')->all();

        $books = DigitalCart::books()->reject(fn ($b) => in_array($b->id, $owned, true))
            ->reject(fn ($b) => $this->openOrderFor($customer->id, $b->id) !== null)
            ->values();

        if ($books->isEmpty()) {
            DigitalCart::clear();

            return redirect()->route('account.orders')->with('info', 'Tidak ada buku baru untuk dibayar. Buku di keranjang sudah Anda miliki atau sudah ada di pesanan lain.');
        }

        $total = $books->sum(fn ($b) => $b->finalPrice());

        $order = DB::transaction(function () use ($customer, $books, $total, $request) {
            $order = DigitalOrder::create([
                'invoice' => DigitalOrder::newInvoice(),
                'customer_id' => $customer->id,
                'total' => $total,
                'status' => DigitalOrder::PENDING,
                'customer_note' => $request->input('customer_note') ? strip_tags($request->input('customer_note')) : null,
            ]);
            foreach ($books as $b) {
                DigitalOrderItem::create([
                    'digital_order_id' => $order->id,
                    'digital_book_id' => $b->id,
                    'title' => $b->title,
                    'price' => $b->finalPrice(),
                ]);
            }

            return $order;
        });

        DigitalCart::clear();

        // Buku gratis langsung masuk koleksi
        if ($total === 0) {
            $order->markPaid('Gratis');

            return redirect()->route('account.library')->with('success', 'Buku berhasil ditambahkan ke koleksi Anda. Selamat membaca!');
        }

        return redirect()->route('account.orders.show', $order)
            ->with('success', 'Pesanan ' . $order->invoice . ' berhasil dibuat. Silakan transfer lalu unggah bukti pembayaran.');
    }

    private function openOrderFor(int $customerId, int $bookId): ?DigitalOrder
    {
        return DigitalOrder::where('customer_id', $customerId)
            ->whereIn('status', [DigitalOrder::PENDING, DigitalOrder::WAITING, DigitalOrder::REJECTED])
            ->whereHas('items', fn ($q) => $q->where('digital_book_id', $bookId))
            ->latest('id')->first();
    }
}
