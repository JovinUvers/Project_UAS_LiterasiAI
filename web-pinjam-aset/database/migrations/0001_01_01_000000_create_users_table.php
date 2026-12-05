<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel pengguna (Admin dan Karyawan) + tabel sesi bawaan Laravel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengguna', 50)->unique();   // dipakai untuk masuk
            $table->string('nama', 100);
            $table->string('jabatan', 100)->nullable();      // misal: Staf Keuangan
            $table->string('password');
            $table->string('peran', 20)->default('karyawan'); // 'admin' | 'karyawan'
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('pengguna');
    }
};
