<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Catatan setiap halaman situs yang dibuka: pengguna (atau tamu), alamat IP, halaman, dan waktu.
// Saat akun dihapus, user_id menjadi NULL. Baris kunjungannya tetap ada.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan_situs', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('peran', 20);                 // user, dokter, apoteker, petugas, admin, atau tamu
            $t->string('ip_address', 45);
            $t->string('metode', 10);
            $t->string('path', 255);                 // pola rute, bukan URL asli, agar token tidak tersimpan
            $t->string('nama_rute', 120)->nullable();
            $t->string('user_agent', 255)->nullable();
            $t->timestamp('dikunjungi_at')->useCurrent();
            $t->index('ip_address');
            $t->index('dikunjungi_at');
            $t->index(['user_id', 'dikunjungi_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan_situs');
    }
};
