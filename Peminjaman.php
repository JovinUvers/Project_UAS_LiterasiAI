<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * Peminjaman (jadwal pemakaian) aset oleh karyawan.
 * menunggu → disetujui → selesai · menunggu → ditolak · menunggu/disetujui → dibatalkan
 */
class Peminjaman extends Model
{
    public const MENUNGGU = 'menunggu';
    public const DISETUJUI = 'disetujui';
    public const SELESAI = 'selesai';
    public const DITOLAK = 'ditolak';
    public const DIBATALKAN = 'dibatalkan';

    /** status => [label, kelas warna badge] */
    public const STATUS = [
        self::MENUNGGU => ['Menunggu', 'text-bg-warning'],
        self::DISETUJUI => ['Disetujui', 'text-bg-primary'],
        self::SELESAI => ['Selesai', 'text-bg-success'],
        self::DITOLAK => ['Ditolak', 'text-bg-danger'],
        self::DIBATALKAN => ['Dibatalkan', 'text-bg-secondary'],
    ];

    protected $table = 'peminjaman';

    protected $fillable = [
        'pengguna_id', 'aset_id', 'mulai', 'selesai', 'keperluan',
        'status', 'catatan_admin', 'diproses_oleh', 'disetujui_pada', 'selesai_pada',
    ];

    protected $attributes = ['status' => self::MENUNGGU];

    protected function casts(): array
    {
        return [
            'mulai' => 'datetime',
            'selesai' => 'datetime',
            'disetujui_pada' => 'datetime',
            'selesai_pada' => 'datetime',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class);
    }

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diproses_oleh');
    }

    /** Nomor tampilan, misal PJ-0007. */
    public function getKodeAttribute(): string
    {
        return 'PJ-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status][0] ?? ucfirst($this->status);
    }

    public function warnaStatus(): string
    {
        return self::STATUS[$this->status][1] ?? 'text-bg-light';
    }

    /** Disetujui dan jam mulainya sudah lewat. */
    public function sedangBerjalan(): bool
    {
        return $this->status === self::DISETUJUI && $this->mulai->lte(now());
    }

    /** Disetujui, sudah lewat jam selesai, tapi belum ditandai selesai oleh admin. */
    public function terlambat(): bool
    {
        return $this->status === self::DISETUJUI && $this->selesai->lt(now());
    }

    /** Teks jadwal ringkas, misal "Jum 27/11 09.00–11.00" atau "27/11 09.00 – 29/11 17.00". */
    public function jadwal(): string
    {
        if ($this->mulai->isSameDay($this->selesai)) {
            return $this->mulai->translatedFormat('D d/m/Y H.i').'–'.$this->selesai->format('H.i');
        }

        return $this->mulai->format('d/m/Y H.i').' – '.$this->selesai->format('d/m/Y H.i');
    }

    // ── Aksi ───────────────────────────────────────────────────────────────

    public function setujui(Pengguna $admin): void
    {
        $this->pastikanStatus(self::MENUNGGU);

        DB::transaction(function () use ($admin) {
            $aset = Aset::lockForUpdate()->find($this->aset_id);
            if (! $aset->bisa_dipinjam) {
                throw new \DomainException("{$aset->nama} sedang tidak bisa dipinjam.");
            }
            if ($lain = $aset->bentrokDengan($this->mulai, $this->selesai, $this->id)) {
                throw new \DomainException("Jadwal bentrok dengan {$lain->kode} ({$lain->pengguna->nama}, {$lain->jadwal()}).");
            }

            $this->update([
                'status' => self::DISETUJUI,
                'diproses_oleh' => $admin->id,
                'disetujui_pada' => now(),
            ]);
        });
    }

    public function tolak(Pengguna $admin, ?string $alasan): void
    {
        $this->pastikanStatus(self::MENUNGGU);

        $this->update([
            'status' => self::DITOLAK,
            'catatan_admin' => $alasan ? mb_substr(trim($alasan), 0, 255) : null,
            'diproses_oleh' => $admin->id,
        ]);
    }

    /** Admin menandai aset sudah dikembalikan / ruangan sudah selesai dipakai. */
    public function selesaikan(Pengguna $admin, ?string $catatan = null): void
    {
        $this->pastikanStatus(self::DISETUJUI);

        $this->update([
            'status' => self::SELESAI,
            'catatan_admin' => $catatan ? mb_substr(trim($catatan), 0, 255) : $this->catatan_admin,
            'diproses_oleh' => $admin->id,
            'selesai_pada' => now(),
        ]);
    }

    /** Peminjam membatalkan sendiri — selama belum mulai dipakai. */
    public function batalkan(Pengguna $oleh): void
    {
        if ($this->pengguna_id !== $oleh->id) {
            throw new \DomainException('Kamu hanya bisa membatalkan peminjamanmu sendiri.');
        }
        if (! in_array($this->status, [self::MENUNGGU, self::DISETUJUI], true) || $this->sedangBerjalan()) {
            throw new \DomainException("Peminjaman {$this->kode} sudah tidak bisa dibatalkan.");
        }

        $this->update(['status' => self::DIBATALKAN]);
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this->status, [self::MENUNGGU, self::DISETUJUI], true) && ! $this->sedangBerjalan();
    }

    private function pastikanStatus(string $status): void
    {
        if ($this->status !== $status) {
            throw new \DomainException("Peminjaman {$this->kode} sudah berstatus \"{$this->labelStatus()}\".");
        }
    }
}
