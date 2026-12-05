<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\Peminjaman;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

/**
 * Data awal + beberapa peminjaman contoh (untuk presentasi/demo).
 * Jalankan: php artisan migrate:fresh --seed --seeder=ContohSeeder
 */
class ContohSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        $admin = Pengguna::where('nama_pengguna', 'Admin1')->first();
        $victor = Pengguna::where('nama_pengguna', 'Victor')->first();
        $a = fn (string $kode) => Aset::where('kode', $kode)->value('id');
        $hari = fn (int $selisih, string $jam) => today()->addDays($selisih)->setTimeFromTimeString($jam);

        $contoh = [
            // [aset, mulai, selesai, keperluan, status, catatan admin]
            ['AST-002', $hari(-7, '09:00'), $hari(-7, '11:00'), 'Rapat evaluasi kampanye bulanan', Peminjaman::SELESAI, null],
            ['AST-005', $hari(-5, '08:00'), $hari(-4, '17:00'), 'Shooting video profil perusahaan', Peminjaman::SELESAI, 'Lengkap, baterai terisi'],
            ['AST-015', $hari(-3, '07:00'), $hari(-3, '18:00'), 'Kunjungan klien di Bekasi', Peminjaman::DITOLAK, 'Mobil dipakai direksi hari itu.'],
            ['AST-007', $hari(-2, '09:00'), $hari(-1, '17:00'), 'Konten media sosial', Peminjaman::DISETUJUI, null],   // lewat jam selesai
            ['AST-001', now()->startOfHour(), now()->startOfHour()->addHours(2), 'Rapat tim marketing', Peminjaman::DISETUJUI, null], // sedang berjalan
            ['AST-004', $hari(1, '13:00'), $hari(1, '15:00'), 'Rekaman podcast episode 12', Peminjaman::DISETUJUI, null],
            ['AST-010', $hari(2, '06:00'), $hari(2, '10:00'), 'Pengambilan gambar udara gedung', Peminjaman::MENUNGGU, null],
            ['AST-003', $hari(3, '10:00'), $hari(3, '12:00'), 'Presentasi ke calon klien', Peminjaman::MENUNGGU, null],
            ['AST-023', $hari(-6, '13:00'), $hari(-6, '16:00'), 'Laminating sertifikat pelatihan', Peminjaman::SELESAI, null],
            ['AST-025', $hari(1, '09:00'), $hari(1, '12:00'), 'Menjilid proposal klien', Peminjaman::MENUNGGU, null],
        ];

        foreach ($contoh as [$kode, $mulai, $selesai, $keperluan, $status, $catatan]) {
            $disetujui = in_array($status, [Peminjaman::DISETUJUI, Peminjaman::SELESAI]);
            Peminjaman::create([
                'pengguna_id' => $victor->id,
                'aset_id' => $a($kode),
                'mulai' => $mulai,
                'selesai' => $selesai,
                'keperluan' => $keperluan,
                'status' => $status,
                'catatan_admin' => $catatan,
                'diproses_oleh' => $status === Peminjaman::MENUNGGU ? null : $admin->id,
                'disetujui_pada' => $disetujui ? $mulai->copy()->subDay() : null,
                'selesai_pada' => $status === Peminjaman::SELESAI ? $selesai : null,
                'created_at' => $mulai->copy()->subDays(2),
            ]);
        }
    }
}
