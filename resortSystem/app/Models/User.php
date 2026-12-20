<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

// All users. role = admin, employee or customer.
#[Fillable(['name', 'username', 'email', 'role', 'password', 'must_change_password', 'google_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_EMPLOYEE = 'employee';
    public const ROLE_CUSTOMER = 'customer';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_EMPLOYEE => 'Employee',
        self::ROLE_CUSTOMER => 'Customer',
    ];

    // can use the admin side
    public const STAFF_ROLES = [self::ROLE_ADMIN, self::ROLE_EMPLOYEE];

    protected $primaryKey = 'user_id';

    protected $attributes = [
        'role' => self::ROLE_CUSTOMER,
        'must_change_password' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
        ];
    }

    /* ---------- Relationships ---------- */

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'user_id', 'user_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(Log::class, 'user_id', 'user_id');
    }

    /* ---------- Roles ---------- */

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isStaff(): bool
    {
        return $this->hasRole(...self::STAFF_ROLES);
    }

    public function scopeStaff(Builder $query): void
    {
        $query->whereIn('role', self::STAFF_ROLES);
    }

    public function scopeCustomers(Builder $query): void
    {
        $query->where('role', self::ROLE_CUSTOMER);
    }

    /* ---------- Display helpers ---------- */

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? Str::headline($this->role);
    }

    public function getInitialsAttribute(): string
    {
        return Str::of($this->name)->explode(' ')->filter()->take(2)
            ->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))->implode('');
    }

    public function getFirstNameAttribute(): string
    {
        return Str::before($this->name, ' ');
    }

    // Temp password like "luna-7Kq2-mx" (no look-alike chars like l/1/O/0)
    public static function generateTemporaryPassword(): string
    {
        $alphabet = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $pick = fn (int $length) => collect(range(1, $length))
            ->map(fn () => $alphabet[random_int(0, strlen($alphabet) - 1)])->implode('');

        return 'luna-'.$pick(4).'-'.Str::lower($pick(2));
    }
}
