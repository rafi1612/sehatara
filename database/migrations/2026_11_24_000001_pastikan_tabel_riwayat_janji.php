<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Memastikan tabel riwayat_janji ada. Dibuat untuk database yang diimpor dari dump lama
// sehingga migrasi 2026_10_11_000003 tidak tercatat atau tidak membuat tabel ini.
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('riwayat_janji')) {
            return;
        }

        foreach (['users', 'doctors', 'konsultasi'] as $induk) {
            if (! Schema::hasTable($induk)) {
                throw new RuntimeException("Tabel '{$induk}' belum ada. Jalankan 'php artisan migrate' sampai selesai, lalu ulangi.");
            }
        }

        Schema::create('riwayat_janji', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('kode', 20);
            $t->foreignUlid('konsultasi_id')->constrained('konsultasi')->restrictOnDelete();
            $t->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignUlid('doctor_id')->constrained('doctors')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('dari_status', 20)->nullable();
            $t->string('ke_status', 20);
            $t->timestamp('dicatat_at')->useCurrent();
            $t->index('konsultasi_id');
        });
    }

    public function down(): void
    {
        // Riwayat perubahan janji tidak dihapus saat migrasi dibatalkan.
    }
};
