-- PinjamAset - Aplikasi Peminjaman Aset Perusahaan · Kelompok 13
-- Data awal + 10 contoh peminjaman (tanggal contoh dibuat 27 November 2026) untuk presentasi/demo.
-- Import lewat HeidiSQL (Laragon > Database > File > Run SQL file) atau 1-PASANG-DATABASE.bat
-- PERHATIAN: database peminjaman_aset yang lama akan dihapus dan dibuat ulang.


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

/*!40000 DROP DATABASE IF EXISTS `peminjaman_aset`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `peminjaman_aset` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `peminjaman_aset`;
DROP TABLE IF EXISTS `aset`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `bisa_dipinjam` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `aset_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `aset` WRITE;
/*!40000 ALTER TABLE `aset` DISABLE KEYS */;
INSERT INTO `aset` VALUES
(1,'AST-001','Ruang Meeting Mawar','Ruang Meeting','Lantai 2','Kapasitas 8 orang · TV 55\" · papan tulis',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(2,'AST-002','Ruang Meeting Melati','Ruang Meeting','Lantai 2','Kapasitas 12 orang · proyektor · video conference',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(3,'AST-003','Ruang Rapat Utama','Ruang Meeting','Lantai 3','Kapasitas 20 orang · sound system · proyektor',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(4,'AST-004','Studio Podcast','Ruang Meeting','Lantai 1','Kedap suara · 2 mic · lampu studio',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(5,'AST-005','Kamera Sony A7 IV','Peralatan Shooting','Lemari Studio','Lensa 24-70 mm · 2 baterai · kartu 128 GB',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(6,'AST-006','Kamera Canon EOS R6','Peralatan Shooting','Lemari Studio','Lensa 50 mm · 2 baterai',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(7,'AST-007','Gimbal DJI RS 3','Peralatan Shooting','Lemari Studio',NULL,1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(8,'AST-008','Tripod Manfrotto','Peralatan Shooting','Lemari Studio','Tinggi maks. 1,7 m',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(9,'AST-009','Lighting Kit LED (2 lampu)','Peralatan Shooting','Lemari Studio','2 lampu + stand + softbox',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(10,'AST-010','Drone DJI Mini 4 Pro','Peralatan Shooting','Lemari Studio','3 baterai · wajib izin terbang di area tertentu',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(11,'AST-011','Mic Wireless Rode GO II','Audio','Lemari Studio','2 pemancar + 1 penerima',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(12,'AST-012','Speaker Portable JBL','Audio','Ruang GA',NULL,1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(13,'AST-013','Proyektor Epson','Elektronik & Presentasi','Ruang GA','HDMI · kabel 5 m',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(14,'AST-014','Laptop Presentasi','Elektronik & Presentasi','Ruang GA','Windows 11 · PowerPoint',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(15,'AST-015','Mobil Operasional (Avanza)','Kendaraan','Parkir Basement','Kembalikan dengan bensin minimal 1/2',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(16,'AST-016','Stapler Besar HD-50','Alat Tulis Kantor','Ruang GA','Menjepret hingga 100 lembar · isi staples 23/10',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(17,'AST-017','Pelubang Kertas Besar','Alat Tulis Kantor','Ruang GA','Hingga 150 lembar · 2 lubang',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(18,'AST-018','Dispenser Selotip Besar','Alat Tulis Kantor','Ruang GA','Untuk selotip lebar 1 inci',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(19,'AST-019','Set Gunting & Cutter','Alat Tulis Kantor','Ruang GA','Gunting besar + cutter L-500 + alas potong A3',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(20,'AST-020','Kalkulator Meja Casio 12 Digit','Alat Tulis Kantor','Ruang Keuangan',NULL,1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(21,'AST-021','Label Maker Brother','Alat Tulis Kantor','Ruang GA','Pita label 12 mm',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(22,'AST-022','Papan Flipchart + Spidol','Alat Tulis Kantor','Gudang Lantai 1','Kertas flipchart 20 lembar · 4 spidol',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(23,'AST-023','Mesin Laminating A3','Peralatan Kantor','Ruang Fotokopi','Panaskan 5 menit sebelum dipakai',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(24,'AST-024','Pemotong Kertas A3 (Paper Trimmer)','Peralatan Kantor','Ruang Fotokopi',NULL,1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(25,'AST-025','Mesin Jilid Spiral','Peralatan Kantor','Ruang Fotokopi','Ring spiral tersedia di GA',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(26,'AST-026','Printer Portable Epson','Peralatan Kantor','Ruang GA','Wi-Fi · kertas A4',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(27,'AST-027','Scanner Dokumen Portable','Peralatan Kantor','Ruang GA','USB · scan bolak-balik',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(28,'AST-028','Pointer Presentasi Logitech','Elektronik & Presentasi','Ruang GA',NULL,1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(29,'AST-029','Webcam & Speakerphone Konferensi','Elektronik & Presentasi','Ruang GA','Untuk meeting online di ruangan tanpa video conference',1,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(30,'AST-030','Kabel Roll 10 m (4 stop kontak)','Elektronik & Presentasi','Gudang Lantai 1',NULL,1,'2026-11-27 16:01:38','2026-11-27 16:01:38');
/*!40000 ALTER TABLE `aset` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_11_27_000001_create_aset_table',1),
(5,'2026_11_27_000002_create_peminjaman_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `peminjaman` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pengguna_id` bigint(20) unsigned NOT NULL,
  `aset_id` bigint(20) unsigned NOT NULL,
  `mulai` datetime NOT NULL,
  `selesai` datetime NOT NULL,
  `keperluan` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'menunggu',
  `catatan_admin` varchar(255) DEFAULT NULL,
  `diproses_oleh` bigint(20) unsigned DEFAULT NULL,
  `disetujui_pada` datetime DEFAULT NULL,
  `selesai_pada` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `peminjaman_pengguna_id_foreign` (`pengguna_id`),
  KEY `peminjaman_diproses_oleh_foreign` (`diproses_oleh`),
  KEY `peminjaman_aset_id_mulai_selesai_index` (`aset_id`,`mulai`,`selesai`),
  KEY `peminjaman_status_index` (`status`),
  CONSTRAINT `peminjaman_aset_id_foreign` FOREIGN KEY (`aset_id`) REFERENCES `aset` (`id`),
  CONSTRAINT `peminjaman_diproses_oleh_foreign` FOREIGN KEY (`diproses_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `peminjaman_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `peminjaman` WRITE;
/*!40000 ALTER TABLE `peminjaman` DISABLE KEYS */;
INSERT INTO `peminjaman` VALUES
(1,2,2,'2026-11-20 09:00:00','2026-11-20 11:00:00','Rapat evaluasi kampanye bulanan','selesai',NULL,1,'2026-11-19 09:00:00','2026-11-20 11:00:00','2026-11-18 09:00:00','2026-11-27 16:01:38'),
(2,2,5,'2026-11-22 08:00:00','2026-11-23 17:00:00','Shooting video profil perusahaan','selesai','Lengkap, baterai terisi',1,'2026-11-21 08:00:00','2026-11-23 17:00:00','2026-11-20 08:00:00','2026-11-27 16:01:38'),
(3,2,15,'2026-11-24 07:00:00','2026-11-24 18:00:00','Kunjungan klien di Bekasi','ditolak','Mobil dipakai direksi hari itu.',1,NULL,NULL,'2026-11-22 07:00:00','2026-11-27 16:01:38'),
(4,2,7,'2026-11-25 09:00:00','2026-11-26 17:00:00','Konten media sosial','disetujui',NULL,1,'2026-11-24 09:00:00',NULL,'2026-11-23 09:00:00','2026-11-27 16:01:38'),
(5,2,1,'2026-11-27 16:00:00','2026-11-27 18:00:00','Rapat tim marketing','disetujui',NULL,1,'2026-11-26 16:00:00',NULL,'2026-11-25 16:00:00','2026-11-27 16:01:38'),
(6,2,4,'2026-11-28 13:00:00','2026-11-28 15:00:00','Rekaman podcast episode 12','disetujui',NULL,1,'2026-11-27 13:00:00',NULL,'2026-11-26 13:00:00','2026-11-27 16:01:38'),
(7,2,10,'2026-11-29 06:00:00','2026-11-29 10:00:00','Pengambilan gambar udara gedung','menunggu',NULL,NULL,NULL,NULL,'2026-11-27 06:00:00','2026-11-27 16:01:38'),
(8,2,3,'2026-11-30 10:00:00','2026-11-30 12:00:00','Presentasi ke calon klien','menunggu',NULL,NULL,NULL,NULL,'2026-11-28 10:00:00','2026-11-27 16:01:38'),
(9,2,23,'2026-11-21 13:00:00','2026-11-21 16:00:00','Laminating sertifikat pelatihan','selesai',NULL,1,'2026-11-20 13:00:00','2026-11-21 16:00:00','2026-11-19 13:00:00','2026-11-27 16:01:38'),
(10,2,25,'2026-11-28 09:00:00','2026-11-28 12:00:00','Menjilid proposal klien','menunggu',NULL,NULL,NULL,NULL,'2026-11-26 09:00:00','2026-11-27 16:01:38');
/*!40000 ALTER TABLE `peminjaman` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_pengguna` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `peran` varchar(20) NOT NULL DEFAULT 'karyawan',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengguna_nama_pengguna_unique` (`nama_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES
(1,'Admin1','Admin Umum','General Affair','$2y$12$O5hwDELWLYXJecFpFGgpdeR9FAcDdwP.D44BQ153rjuVpQAFWExNe','admin',NULL,'2026-11-27 16:01:38','2026-11-27 16:01:38'),
(2,'Victor','Victor','Staf Marketing','$2y$12$fZo6Zk5cdaZ/e4e4FOau7.rzNvkS.OdtdvBEfpEAW7Xdn6XyFvMKW','karyawan',NULL,'2026-11-27 16:01:38','2026-11-27 16:01:38');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

