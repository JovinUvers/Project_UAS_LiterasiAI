<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Pengguna aplikasi: Admin (mengelola) atau Karyawan (meminjam).
 */
class Pengguna extends Authenticatable
{
    public const ADMIN = 'admin';
    public const KARYAWAN = 'karyawan';

    public const PERAN = [self::ADMIN => 'Admin', self::KARYAWAN => 'Karyawan'];

    protected $table = 'pengguna';

    protected $fillable = ['nama_pengguna', 'nama', 'jabatan', 'password', 'peran'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function isAdmin(): bool
    {
        return $this->peran === self::ADMIN;
    }

    public function isKaryawan(): bool
    {
        return $this->peran === self::KARYAWAN;
    }

    public function labelPeran(): string
    {
        return self::PERAN[$this->peran] ?? ucfirst($this->peran);
    }

    public function inisial(): string
    {
        return mb_strtoupper(mb_substr($this->nama, 0, 1));
    }
}
