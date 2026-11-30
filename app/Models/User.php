<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    public const ROLE_ADMIN = 'admin';

    public const ROLES = ['admin' => 'Admin', 'customer' => 'Pembeli'];

    protected $attributes = ['role' => self::ROLE_ADMIN, 'is_active' => true];

    use Auditable;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    /** Admin aktif yang boleh membuka panel admin. */
    public function isActiveAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN && $this->is_active;
    }

    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->name ?: 'A', 0, 1));
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }
}
