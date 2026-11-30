<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DigitalOrder extends Model
{
    public const PENDING = 'pending';
    public const WAITING = 'waiting';
    public const PAID = 'paid';
    public const REJECTED = 'rejected';
    public const CANCELLED = 'cancelled';

    /** label, warna, ikon Font Awesome */
    public const STATUSES = [
        self::PENDING => ['Menunggu Pembayaran', 'warning', 'fa-clock'],
        self::WAITING => ['Menunggu Verifikasi', 'info', 'fa-hourglass-half'],
        self::PAID => ['Lunas', 'success', 'fa-check-circle'],
        self::REJECTED => ['Pembayaran Ditolak', 'danger', 'fa-times-circle'],
        self::CANCELLED => ['Dibatalkan', 'secondary', 'fa-ban'],
    ];

    protected $fillable = [
        'invoice', 'customer_id', 'total', 'status', 'payment_proof', 'payer_name',
        'customer_note', 'admin_note', 'proof_uploaded_at', 'wa_confirmed_at', 'wa_confirm_count', 'paid_at',
    ];

    protected $casts = [
        'total' => 'integer',
        'proof_uploaded_at' => 'datetime',
        'wa_confirmed_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function getRouteKeyName()
    {
        return 'invoice';
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(DigitalOrderItem::class);
    }

    public static function newInvoice(): string
    {
        do {
            $inv = 'BD' . now()->format('ymd') . strtoupper(Str::random(5));
        } while (static::where('invoice', $inv)->exists());

        return $inv;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? $this->status;
    }

    public function statusColor(): string
    {
        return self::STATUSES[$this->status][1] ?? 'secondary';
    }

    public function statusIcon(): string
    {
        return self::STATUSES[$this->status][2] ?? 'fa-circle';
    }

    /** Pembeli masih boleh mengirim (ulang) konfirmasi pembayaran. */
    public function canConfirm(): bool
    {
        return in_array($this->status, [self::PENDING, self::WAITING, self::REJECTED], true);
    }

    /** Pesan WhatsApp konfirmasi pembayaran ke admin. */
    public function whatsappMessage(): string
    {
        $this->loadMissing(['items', 'customer']);
        $lines = [
            'Halo admin Buku Wawasan Hindu 🙏',
            'Saya sudah transfer untuk pesanan buku digital berikut, mohon diverifikasi:',
            '',
            '🧾 No. Pesanan: *' . $this->invoice . '*',
            '💰 Total: *' . DigitalBook::rupiah($this->total) . '*',
            '📚 Buku:',
        ];
        foreach ($this->items as $i => $it) {
            $lines[] = ($i + 1) . '. ' . $it->title;
        }
        $lines[] = '';
        $lines[] = '👤 Nama: ' . $this->customer?->name;
        $lines[] = '📧 Email akun: ' . $this->customer?->email;
        $lines[] = '';
        $lines[] = 'Bukti transfer saya lampirkan di chat ini.';
        $lines[] = 'Verifikasi admin: ' . url('admin/digital-orders/' . $this->invoice);

        return implode("\n", $lines);
    }

    public function canCancel(): bool
    {
        return $this->status === self::PENDING;
    }

    /** Tandai lunas & masukkan semua buku ke koleksi pelanggan. */
    public function markPaid(?string $note = null): void
    {
        DB::transaction(function () use ($note) {
            $this->update(['status' => self::PAID, 'paid_at' => now(), 'admin_note' => $note]);
            foreach ($this->items as $item) {
                CustomerBook::firstOrCreate(
                    ['customer_id' => $this->customer_id, 'digital_book_id' => $item->digital_book_id],
                    ['digital_order_id' => $this->id]
                );
            }
        });
    }
}
