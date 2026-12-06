<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    public const ROLE_OWNER = 'owner';

    public const ROLE_ADMIN_LEGACY = 'admin';

    public const ROLE_KARYAWAN_TOKO = 'karyawan_toko';

    public const ROLE_PELANGGAN = 'pelanggan';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public static function normalizeRole(?string $role): string
    {
        if ($role === null) {
            return '';
        }

        return match ($role) {
            self::ROLE_ADMIN_LEGACY => self::ROLE_OWNER,
            default => $role,
        };
    }

    public function getStoredRole(): string
    {
        return (string) ($this->attributes['role'] ?? '');
    }

    public function hasRole(string $role): bool
    {
        $currentRole = self::normalizeRole($this->getStoredRole());

        return $currentRole === self::normalizeRole($role);
    }

    public function isOwner(): bool
    {
        return $this->hasRole(self::ROLE_OWNER) || $this->getStoredRole() === self::ROLE_ADMIN_LEGACY;
    }

    public function isKaryawanToko(): bool
    {
        return $this->hasRole(self::ROLE_KARYAWAN_TOKO);
    }

    public function isPelanggan(): bool
    {
        return $this->hasRole(self::ROLE_PELANGGAN);
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }
}
