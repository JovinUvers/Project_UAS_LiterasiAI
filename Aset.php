<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Aset perusahaan yang bisa dipinjam (ruang meeting, alat shooting, kendaraan, dll).
 * Tidak ada stok: aset dipinjam per jadwal, selama jadwalnya tidak bentrok.
 */
class Aset extends Model
{
    protected $table = 'aset';

    protected $fillable = ['kode', 'nama', 'kategori', 'lokasi', 'keterangan', 'bisa_dipinjam'];

    /**
     * Saran kategori + ikonnya (Bootstrap Icons). Kategori tetap bebas diisi apa saja;
     * kategori yang tidak ada di sini memakai ikon kotak.
     */
    public const KATEGORI = [
        'Ruang Meeting' => 'bi-door-open',
        'Peralatan Shooting' => 'bi-camera-reels',
        'Audio' => 'bi-mic',
        'Elektronik & Presentasi' => 'bi-projector',
        'Kendaraan' => 'bi-car-front',
        'Alat Tulis Kantor' => 'bi-paperclip',
        'Peralatan Kantor' => 'bi-printer',
    ];

    protected function casts(): array
    {
        return ['bisa_dipinjam' => 'boolean'];
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function ikon(): string
    {
        return self::KATEGORI[$this->kategori] ?? 'bi-box-seam';
    }

    /** Semua kategori yang dipakai + saran bawaan, untuk filter dan isian formulir. */
    public static function daftarKategori(): array
    {
        return collect(array_keys(self::KATEGORI))
            ->merge(static::query()->distinct()->orderBy('kategori')->pluck('kategori'))
            ->unique()->values()->all();
    }

    /**
     * Peminjaman yang sedang berjalan (null = aset sedang bebas).
     * "Disetujui" + jam mulai sudah lewat = sedang dipakai, sampai admin menandai selesai.
     */
    public function pemakaianSekarang(): ?Peminjaman
    {
        return $this->peminjaman()
            ->where('status', Peminjaman::DISETUJUI)
            ->where('mulai', '<=', now())
            ->orderBy('mulai')
            ->with('pengguna')
            ->first();
    }

    /** Jadwal disetujui yang sedang berjalan atau akan datang, urut waktu. */
    public function jadwalMendatang(int $batas = 10)
    {
        return $this->peminjaman()
            ->where('status', Peminjaman::DISETUJUI)
            ->orderBy('mulai')
            ->with('pengguna')
            ->limit($batas)
            ->get();
    }

    /**
     * Peminjaman disetujui lain yang jadwalnya bertabrakan dengan rentang ini.
     * Bentrok bila: mulai_lain < selesai_baru DAN selesai_lain > mulai_baru.
     */
    public function bentrokDengan($mulai, $selesai, ?int $kecualiId = null): ?Peminjaman
    {
        return $this->peminjaman()
            ->where('status', Peminjaman::DISETUJUI)
            ->where('mulai', '<', $selesai)
            ->where('selesai', '>', $mulai)
            ->when($kecualiId, fn ($q) => $q->whereKeyNot($kecualiId))
            ->with('pengguna')
            ->orderBy('mulai')
            ->first();
    }

    /** Kode berikutnya, misal AST-016. */
    public static function kodeBerikutnya(): string
    {
        $angka = static::where('kode', 'like', 'AST-%')->pluck('kode')
            ->map(fn ($k) => (int) substr($k, 4))->max() ?? 0;

        return 'AST-'.str_pad((string) ($angka + 1), 3, '0', STR_PAD_LEFT);
    }
}
