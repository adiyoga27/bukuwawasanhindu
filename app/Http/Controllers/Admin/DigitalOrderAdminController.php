<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DigitalOrder;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DigitalOrderAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $orders = DigitalOrder::with('customer')->withCount('items')
            ->when(isset(DigitalOrder::STATUSES[$status]), fn ($q) => $q->where('status', $status))
            ->latest('id')->get();

        $counts = DigitalOrder::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');
        $revenue = (int) DigitalOrder::where('status', DigitalOrder::PAID)->sum('total');

        return view('contents.admin.digital-orders.index', [
            'orders' => $orders,
            'status' => $status,
            'counts' => $counts,
            'revenue' => $revenue,
            'paymentInfo' => Website::first()?->payment_info,
        ]);
    }

    public function show(DigitalOrder $order)
    {
        $order->load(['customer', 'items.book']);

        return view('contents.admin.digital-orders.show', compact('order'));
    }

    public function proof(DigitalOrder $order)
    {
        $disk = Storage::disk('local');
        abort_unless($order->payment_proof && $disk->exists($order->payment_proof), 404);

        return response()->file($disk->path($order->payment_proof), ['Cache-Control' => 'private, no-store']);
    }

    public function approve(Request $request, DigitalOrder $order)
    {
        if ($order->status === DigitalOrder::PAID) {
            return back()->with('error', 'Pesanan ini sudah lunas.');
        }
        $order->markPaid($request->input('admin_note') ? strip_tags(mb_substr($request->input('admin_note'), 0, 500)) : null);

        return back()->with('success', 'Pesanan ' . $order->invoice . ' ditandai LUNAS. ' . $order->items()->count() . ' buku sudah masuk ke koleksi pembeli.');
    }

    public function reject(Request $request, DigitalOrder $order)
    {
        $request->validate(['admin_note' => 'required|string|max:500'], ['admin_note.required' => 'Tulis alasan penolakan agar pembeli tahu apa yang harus diperbaiki.']);
        if ($order->status === DigitalOrder::PAID) {
            return back()->with('error', 'Pesanan yang sudah lunas tidak bisa ditolak.');
        }
        $order->update(['status' => DigitalOrder::REJECTED, 'admin_note' => strip_tags($request->admin_note)]);

        return back()->with('success', 'Pembayaran pesanan ' . $order->invoice . ' ditolak. Pembeli bisa mengirim ulang konfirmasi via WhatsApp.');
    }

    public function paymentInfo(Request $request)
    {
        $request->validate(['payment_info' => 'nullable|string|max:3000']);
        $site = Website::first();
        if (!$site) {
            return back()->with('error', 'Data website belum ada. Isi dulu menu Info Toko & SEO.');
        }
        $site->update(['payment_info' => strip_tags((string) $request->payment_info)]);

        return back()->with('success', 'Info rekening pembayaran disimpan.');
    }
}
