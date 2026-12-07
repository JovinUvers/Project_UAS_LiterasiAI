# PinjamAset — Aplikasi Peminjaman Aset Perusahaan

Laravel 12 · MySQL (Laragon) · Bootstrap 5 · Kelompok 13

Aplikasi untuk meminjam aset perusahaan berdasarkan jadwal: ruang meeting,
peralatan shooting, audio, proyektor, kendaraan, atau aset apa pun yang
ditambahkan Admin. Tidak ada batas jumlah atau lama pinjam; satu-satunya
aturan adalah jadwal pada aset yang sama tidak boleh bentrok.

## Peran

| Peran | Bisa apa |
|---|---|
| **Admin** | Dashboard (pengajuan masuk, aset sedang dipakai, jadwal berikutnya), tambah/ubah/hapus aset dengan kategori bebas, setujui atau tolak pengajuan, tandai peminjaman selesai, kelola akun, saring & cetak laporan |
| **Karyawan** | Lihat daftar aset dan jadwalnya, ajukan pinjam (tanggal & jam mulai–selesai), batalkan sebelum dipakai, lihat riwayat sendiri |

## Akun awal

| Peran | Username | Password |
|---|---|---|
| Admin | `Admin1` | `Admin` |
| Karyawan | `Victor` | `Karyawan1` |

Username tidak peka huruf besar/kecil, **password peka**.
Akun karyawan lain dibuat Admin lewat menu **Pengguna**.

## Alur peminjaman

```
Karyawan ajukan ──► Menunggu ──(Admin setujui)──► Disetujui ──(Admin tandai selesai)──► Selesai
                       │                              │
                       ├──(Admin tolak)──► Ditolak    └──(Karyawan batalkan, sebelum mulai)──► Dibatalkan
                       └──(Karyawan batalkan)──► Dibatalkan
```

- **Bentrok** = dua peminjaman *Disetujui* untuk aset yang sama dengan waktu yang beririsan
  (misal 09.00–11.00 dan 10.00–12.00). Pengajuan yang bentrok ditolak sistem; jadwal yang
  bersebelahan (09.00–11.00 lalu 11.00–12.00) boleh.
- Pengajuan *Menunggu* belum mengunci jadwal. Saat Admin menyetujui, jadwal dicek lagi.
- *Disetujui* + jam mulai sudah lewat = **sedang dipakai**. Lewat jam selesai tapi belum
  ditandai selesai = tanda **Lewat waktu**.
- Aset yang sedang diperbaiki: matikan sakelar **Bisa dipinjam** di formulir aset.

## Menjalankan dengan Laragon

1. Buka Laragon → **Start All**.
2. Klik dua kali `1-PASANG-DATABASE.bat` → pilih 1 (data awal) atau 2 (data awal + contoh).
   *Cara manual:* Laragon → **Database** (HeidiSQL) → File → *Run SQL file* →
   pilih `database-mysql/peminjaman_aset.sql`.
3. Klik dua kali `2-JALANKAN-WEB.bat` → browser terbuka di http://localhost:8000

Alternatif lewat Terminal Laragon (di folder ini):

```
php artisan migrate:fresh --seed                          # data awal
php artisan migrate:fresh --seed --seeder=ContohSeeder    # + contoh peminjaman
php artisan serve
```

## Menjalankan dari hasil clone GitHub

Folder `vendor` dan file `.env` tidak ikut di GitHub, jadi setelah clone jalankan sekali
di Terminal Laragon (di dalam folder `web-pinjam-aset`):

```
composer install
copy .env.example .env
php artisan key:generate
```

Lalu ikuti langkah "Menjalankan dengan Laragon" di atas.

## Struktur penting

```
app/Models/            Pengguna, Aset, Peminjaman (cek bentrok jadwal ada di Aset::bentrokDengan)
app/Http/Controllers/  Auth, Dashboard, Aset, Peminjaman, Pengguna
routes/web.php         semua rute + pembatasan peran (middleware "peran")
resources/views/       tampilan Blade
database/migrations/   struktur tabel
database/seeders/      akun awal + daftar aset (DatabaseSeeder), data contoh (ContohSeeder)
tests/Feature/         pengujian otomatis: php artisan test
```

Saran kategori dan ikonnya ada di `Aset::KATEGORI` (`app/Models/Aset.php`);
kategori lain tetap bisa diketik bebas di formulir aset.
