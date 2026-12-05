<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel peminjaman — jadwal pemakaian aset.
 * Alur status: menunggu → disetujui → selesai
 *              menunggu → ditolak
 *              menunggu / disetujui → dibatalkan (oleh peminjam sendiri)
 * Dua peminjaman "disetujui" untuk aset yang sama tidak boleh bentrok jadwalnya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->restrictOnDelete();
            $table->foreignId('aset_id')->constrained('aset')->restrictOnDelete();
            $table->dateTime('mulai');
            $table->dateTime('selesai');
            $table->string('keperluan', 255);
            $table->string('status', 20)->default('menunggu')->index();
            $table->string('catatan_admin', 255)->nullable();   // alasan ditolak / catatan saat selesai
            $table->foreignId('diproses_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->dateTime('disetujui_pada')->nullable();
            $table->dateTime('selesai_pada')->nullable();        // kapan aset benar-benar dikembalikan
            $table->timestamps();

            $table->index(['aset_id', 'mulai', 'selesai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
