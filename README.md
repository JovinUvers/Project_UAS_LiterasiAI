# PinjamAset — Aplikasi Peminjaman Aset Perusahaan

Aplikasi web untuk meminjam aset perusahaan **berdasarkan jadwal**: ruang meeting, peralatan shooting, audio,
proyektor, alat tulis kantor, kendaraan, atau aset apa pun yang ditambahkan Admin.
Tidak ada batas jumlah atau lama pinjam. Satu-satunya aturan: jadwal pada aset yang sama tidak boleh bentrok.

Laravel 12 · PHP 8.2 · MySQL · Bootstrap 5 · Proyek UAS Literasi AI, Kelompok 13

---

## Preview

| Halaman masuk | Dashboard Admin |
|---|---|
| ![Halaman masuk](docs/preview/01-masuk.png) | ![Dashboard Admin](docs/preview/02-dashboard-admin.png) |

| Daftar aset | Detail aset + jadwal |
|---|---|
| ![Daftar aset](docs/preview/03-daftar-aset.png) | ![Detail aset](docs/preview/04-detail-aset.png) |

| Formulir pinjam (Karyawan) | Beranda Karyawan |
|---|---|
| ![Formulir pinjam](docs/preview/05-pinjam-aset.png) | ![Beranda Karyawan](docs/preview/06-beranda-karyawan.png) |

| Data peminjaman & laporan (Admin) | Tampilan di HP |
|---|---|
| ![Data peminjaman](docs/preview/07-data-peminjaman.png) | ![Tampilan HP](docs/preview/08-tampilan-hp.png) |

---

## Fitur

**Karyawan**
- Melihat daftar aset per kategori, statusnya sekarang (bebas / sedang dipakai), dan jadwal yang sudah terisi
- Mengajukan pinjam dengan tanggal & jam mulai–selesai (beberapa jam atau beberapa hari)
- Pengajuan otomatis ditolak bila bentrok dengan jadwal yang sudah disetujui
- Membatalkan sebelum jam mulai, melihat riwayat sendiri

**Admin**
- Dashboard: pengajuan menunggu (dengan tanda bentrok), aset sedang dipakai, jadwal berikutnya
- Menyetujui / menolak pengajuan, menandai peminjaman selesai saat aset kembali
- Menambah, mengubah, menghapus aset dengan **kategori bebas**; mematikan aset yang sedang diperbaiki
- Mengelola akun Admin & Karyawan
- Menyaring dan mencetak laporan peminjaman (bisa disimpan sebagai PDF)

---

## Coba sendiri: dari download sampai jalan

Panduan ini untuk **Windows + Laragon**. Waktu yang dibutuhkan sekitar 10–15 menit (sebagian besar untuk mengunduh).

### 1. Siapkan Laragon

1. Unduh dan pasang **Laragon Full** dari [laragon.org/download](https://laragon.org/download/).
   Laragon sudah berisi PHP, MySQL, dan Composer.
2. Buka Laragon, klik **Start All**. Tunggu sampai Apache dan MySQL berjalan.

### 2. Download proyek

Pilih salah satu:

- **Tanpa Git:** di halaman repo ini klik tombol hijau **Code → Download ZIP**.
  Ekstrak ke `C:\laragon\www\`, lalu ubah nama foldernya (misalnya `Project_UAS_LiterasiAI-main`) menjadi `Project_UAS_LiterasiAI`.
- **Dengan Git / GitHub Desktop:** clone repo ini ke `C:\laragon\www\`.

Hasilnya:

```
C:\laragon\www\Project_UAS_LiterasiAI\
├── database-mysql\
├── web-pinjam-aset\
└── BACA-DULU.txt
```

### 3. Pasang dependensi (sekali saja)

Di Laragon klik **Terminal**, lalu jalankan:

```
cd C:\laragon\www\Project_UAS_LiterasiAI\web-pinjam-aset
composer install
copy .env.example .env
php artisan key:generate
```

`composer install` mengunduh folder `vendor` (butuh internet, beberapa menit). Folder ini memang tidak disimpan di GitHub.

### 4. Pasang database

Di folder `web-pinjam-aset`, klik dua kali **`1-PASANG-DATABASE.bat`**:

- Pilih **1** untuk data awal (2 akun + 30 aset), atau **2** untuk data awal + contoh peminjaman (disarankan agar langsung terlihat isinya).
- Ketik **Y**, tunggu sampai muncul **[BERHASIL]**.

Tanggal di data contoh mengikuti hari file SQL itu dibuat (akhir November 2026). Untuk data contoh dengan tanggal **hari ini**,
jalankan di Terminal Laragon (dari folder `web-pinjam-aset`): `php artisan migrate:fresh --seed --seeder=ContohSeeder`.

*Cara manual:* Laragon → **Database** (HeidiSQL) → **File → Run SQL file** → pilih
`database-mysql\peminjaman_aset_contoh.sql`.

### 5. Jalankan

Klik dua kali **`2-JALANKAN-WEB.bat`**. Browser terbuka di **http://localhost:8000**.
Biarkan jendela hitamnya terbuka selama mencoba.

*Lewat Terminal:* `php artisan serve` dari folder `web-pinjam-aset`.

### 6. Masuk

| Peran | Username | Password |
|---|---|---|
| Admin | `Admin1` | `Admin` |
| Karyawan | `Victor` | `Karyawan1` |

Username boleh huruf kecil, password harus persis.

### 7. Skenario uji coba (5 menit)

1. Masuk sebagai **Victor** → **Daftar Aset** → klik **Ruang Meeting Mawar** → lihat jadwalnya.
2. Klik **Pinjam aset ini**, pilih besok pukul 09.00–11.00, isi keperluan → **Kirim Pengajuan**. Status: *Menunggu*.
3. Keluar, masuk sebagai **Admin1**. Di Dashboard, pengajuan tadi muncul → **Setujui**.
4. Masuk lagi sebagai **Victor**, ajukan aset yang sama besok pukul 10.00–12.00 → sistem menolak karena **bentrok**.
   Coba pukul 11.00–12.00 → diterima, karena jadwalnya hanya bersebelahan.
5. Sebagai **Admin1**: **Aset → Tambah Aset** dengan kategori baru buatanmu sendiri, lalu lihat kategori itu muncul di daftar.
6. Sebagai **Admin1**: **Peminjaman → Cetak** untuk melihat laporan.

### Membuka dari HP

HP dan laptop harus di Wi-Fi yang sama. Jendela `2-JALANKAN-WEB.bat` menampilkan alamat IPv4 laptop,
misalnya `192.168.1.10`. Buka `http://192.168.1.10:8000` di browser HP.
Alamat ini juga bisa dijadikan QR code untuk presentasi.

---

## Bila ada masalah

| Pesan / gejala | Solusi |
|---|---|
| `composer` tidak dikenal | Jalankan perintah dari **Terminal Laragon**, bukan CMD biasa |
| `vendor/autoload.php` tidak ditemukan | Belum `composer install` (langkah 3) |
| `No application encryption key` | `php artisan key:generate` |
| `SQLSTATE[HY000] [2002]` | MySQL belum jalan: Laragon → **Start All** |
| `Unknown database 'peminjaman_aset'` | Jalankan `1-PASANG-DATABASE.bat` (langkah 4) |
| `Access denied for user 'root'` | Isi `DB_PASSWORD` di file `web-pinjam-aset\.env` |
| `php.exe tidak ditemukan` | Laragon → klik kanan → **Tools → Path → Add Laragon to Path** |
| Port 8000 sudah dipakai | `php artisan serve --port=8001` |

Panduan lebih rinci ada di [`web-pinjam-aset/README.md`](web-pinjam-aset/README.md) dan [`BACA-DULU.txt`](BACA-DULU.txt).

---

## Struktur proyek

```
├── database-mysql/          file SQL siap import (data awal & data contoh)
├── docs/preview/            gambar preview di README ini
└── web-pinjam-aset/         aplikasi Laravel
    ├── app/Models/          Pengguna, Aset, Peminjaman (cek bentrok jadwal di Aset::bentrokDengan)
    ├── app/Http/Controllers Auth, Dashboard, Aset, Peminjaman, Pengguna
    ├── resources/views/     tampilan (Blade + Bootstrap 5)
    ├── database/            migrasi & seeder
    ├── routes/web.php       rute + pembatasan peran
    └── tests/Feature/       pengujian otomatis: php artisan test
```
