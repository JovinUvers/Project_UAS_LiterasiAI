<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel aset — apa pun milik perusahaan yang bisa dipinjam:
 * ruang meeting, kamera, kendaraan, proyektor, dan lain-lain.
 * Satu baris = satu aset (satu ruangan / satu unit alat).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();          // misal: AST-001
            $table->string('nama', 100);
            $table->string('kategori', 50);                // bebas: Ruang Meeting, Peralatan Shooting, ...
            $table->string('lokasi', 100)->nullable();     // misal: Lantai 2
            $table->text('keterangan')->nullable();        // kapasitas, spesifikasi, kelengkapan
            $table->boolean('bisa_dipinjam')->default(true); // false = sedang perbaikan / tidak dipinjamkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset');
    }
};
