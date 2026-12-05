<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

/**
 * Data awal: akun Admin & Karyawan + daftar aset perusahaan.
 * Jalankan: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::create([
            'nama_pengguna' => 'Admin1',
            'nama' => 'Admin Umum',
            'jabatan' => 'General Affair',
            'password' => 'Admin',
            'peran' => Pengguna::ADMIN,
        ]);

        Pengguna::create([
            'nama_pengguna' => 'Victor',
            'nama' => 'Victor',
            'jabatan' => 'Staf Marketing',
            'password' => 'Karyawan1',
            'peran' => Pengguna::KARYAWAN,
        ]);

        $aset = [
            // [nama, kategori, lokasi, keterangan]
            ['Ruang Meeting Mawar', 'Ruang Meeting', 'Lantai 2', 'Kapasitas 8 orang · TV 55" · papan tulis'],
            ['Ruang Meeting Melati', 'Ruang Meeting', 'Lantai 2', 'Kapasitas 12 orang · proyektor · video conference'],
            ['Ruang Rapat Utama', 'Ruang Meeting', 'Lantai 3', 'Kapasitas 20 orang · sound system · proyektor'],
            ['Studio Podcast', 'Ruang Meeting', 'Lantai 1', 'Kedap suara · 2 mic · lampu studio'],
            ['Kamera Sony A7 IV', 'Peralatan Shooting', 'Lemari Studio', 'Lensa 24-70 mm · 2 baterai · kartu 128 GB'],
            ['Kamera Canon EOS R6', 'Peralatan Shooting', 'Lemari Studio', 'Lensa 50 mm · 2 baterai'],
            ['Gimbal DJI RS 3', 'Peralatan Shooting', 'Lemari Studio', null],
            ['Tripod Manfrotto', 'Peralatan Shooting', 'Lemari Studio', 'Tinggi maks. 1,7 m'],
            ['Lighting Kit LED (2 lampu)', 'Peralatan Shooting', 'Lemari Studio', '2 lampu + stand + softbox'],
            ['Drone DJI Mini 4 Pro', 'Peralatan Shooting', 'Lemari Studio', '3 baterai · wajib izin terbang di area tertentu'],
            ['Mic Wireless Rode GO II', 'Audio', 'Lemari Studio', '2 pemancar + 1 penerima'],
            ['Speaker Portable JBL', 'Audio', 'Ruang GA', null],
            ['Proyektor Epson', 'Elektronik & Presentasi', 'Ruang GA', 'HDMI · kabel 5 m'],
            ['Laptop Presentasi', 'Elektronik & Presentasi', 'Ruang GA', 'Windows 11 · PowerPoint'],
            ['Mobil Operasional (Avanza)', 'Kendaraan', 'Parkir Basement', 'Kembalikan dengan bensin minimal 1/2'],

            // Alat tulis kantor (stationery) yang biasa dipinjam, bukan habis pakai
            ['Stapler Besar HD-50', 'Alat Tulis Kantor', 'Ruang GA', 'Menjepret hingga 100 lembar · isi staples 23/10'],
            ['Pelubang Kertas Besar', 'Alat Tulis Kantor', 'Ruang GA', 'Hingga 150 lembar · 2 lubang'],
            ['Dispenser Selotip Besar', 'Alat Tulis Kantor', 'Ruang GA', 'Untuk selotip lebar 1 inci'],
            ['Set Gunting & Cutter', 'Alat Tulis Kantor', 'Ruang GA', 'Gunting besar + cutter L-500 + alas potong A3'],
            ['Kalkulator Meja Casio 12 Digit', 'Alat Tulis Kantor', 'Ruang Keuangan', null],
            ['Label Maker Brother', 'Alat Tulis Kantor', 'Ruang GA', 'Pita label 12 mm'],
            ['Papan Flipchart + Spidol', 'Alat Tulis Kantor', 'Gudang Lantai 1', 'Kertas flipchart 20 lembar · 4 spidol'],

            // Peralatan kantor lainnya
            ['Mesin Laminating A3', 'Peralatan Kantor', 'Ruang Fotokopi', 'Panaskan 5 menit sebelum dipakai'],
            ['Pemotong Kertas A3 (Paper Trimmer)', 'Peralatan Kantor', 'Ruang Fotokopi', null],
            ['Mesin Jilid Spiral', 'Peralatan Kantor', 'Ruang Fotokopi', 'Ring spiral tersedia di GA'],
            ['Printer Portable Epson', 'Peralatan Kantor', 'Ruang GA', 'Wi-Fi · kertas A4'],
            ['Scanner Dokumen Portable', 'Peralatan Kantor', 'Ruang GA', 'USB · scan bolak-balik'],
            ['Pointer Presentasi Logitech', 'Elektronik & Presentasi', 'Ruang GA', null],
            ['Webcam & Speakerphone Konferensi', 'Elektronik & Presentasi', 'Ruang GA', 'Untuk meeting online di ruangan tanpa video conference'],
            ['Kabel Roll 10 m (4 stop kontak)', 'Elektronik & Presentasi', 'Gudang Lantai 1', null],
        ];

        foreach ($aset as $i => [$nama, $kategori, $lokasi, $keterangan]) {
            Aset::create([
                'kode' => 'AST-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'nama' => $nama,
                'kategori' => $kategori,
                'lokasi' => $lokasi,
                'keterangan' => $keterangan,
            ]);
        }
    }
}
