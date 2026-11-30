<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Akun pembeli buku digital. Login memakai guard "customer",
 * terpisah dari akun admin (tabel users) sehingga pembeli tidak bisa masuk panel admin.
 */
class Customer extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'google_uid', 'avatar', 'password', 'has_password', 'is_active', 'last_login_at'];

    protected $hidden = ['password', 'remember_token', 'google_uid'];

    protected $attributes = ['is_active' => true, 'has_password' => true];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'has_password' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function books()
    {
        return $this->belongsToMany(DigitalBook::class, 'customer_books')
            ->withPivot(['digital_order_id', 'last_page', 'last_read_at'])
            ->withTimestamps();
    }

    public function orders()
    {
        return $this->hasMany(DigitalOrder::class);
    }

    public function owns(DigitalBook|int $book): bool
    {
        $id = $book instanceof DigitalBook ? $book->id : $book;

        return $this->books()->where('digital_books.id', $id)->exists();
    }

    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->name ?: 'U', 0, 1));
    }

    public function getFirstNameAttribute(): string
    {
        return explode(' ', trim($this->name))[0] ?: $this->name;
    }
}
