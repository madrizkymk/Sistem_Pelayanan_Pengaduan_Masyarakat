<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Pengaduan;
use App\Models\TindakLanjut;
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
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_KETUA = 'ketua';
    public const ROLE_BIDANG = 'bidang';

    public static array $roles = [
        self::ROLE_ADMIN,
        self::ROLE_KETUA,
        self::ROLE_BIDANG,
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
        ];
    }

    public function bidangPengaduans(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'bidang_id');
    }

    public function verifiedPengaduans(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'verified_by');
    }

    public function tindakLanjuts(): HasMany
    {
        return $this->hasMany(TindakLanjut::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isKetua(): bool
    {
        return $this->role === self::ROLE_KETUA;
    }

    public function isBidang(): bool
    {
        return $this->role === self::ROLE_BIDANG;
    }
}
