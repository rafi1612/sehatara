<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Janji konsultasi, resep dan rincian obat, serta antrean loket (dokter dan apotek).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('kode', 20)->unique();
            $t->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignUlid('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $t->date('tanggal');
            $t->time('jam_mulai');
            $t->time('jam_selesai');
            $t->string('status', 20)->default('terjadwal');
            // Hanya terisi selama booking aktif. Unique index ini mencegah dua pasien memesan slot yang sama.
            $t->string('slot_kunci', 60)->nullable()->unique();
            $t->string('qr_token', 64)->unique();
            $t->text('keluhan')->nullable();              // terenkripsi di aplikasi
            $t->text('catatan_dokter')->nullable();       // terenkripsi di aplikasi
            $t->string('alasan_batal', 200)->nullable();
            $t->string('alasan_kode', 30)->nullable();    // berhalangan | di_luar_keahlian | lainnya
            $t->string('dibatalkan_oleh', 20)->nullable();
            // Dokter lain yang disarankan. Validasi di aplikasi, tanpa constraint agar aman di SQLite dan MySQL.
            $t->ulid('doctor_rekomendasi_id')->nullable()->index();
            $t->foreignUlid('jadwal_ulang_dari_id')->nullable()->constrained('konsultasi')->nullOnDelete();
            $t->timestamp('check_in_at')->nullable();
            $t->timestamp('selesai_at')->nullable();
            $t->timestamp('pengingat_at')->nullable();    // pengingat sudah terkirim, agar tidak ganda
            $t->timestamp('tidak_hadir_at')->nullable();
            $t->timestamp('disembunyikan_pasien_at')->nullable(); // pasien menyembunyikan dari daftarnya; data tetap ada
            $t->timestamps();
            $t->index(['user_id', 'status']);
            $t->index(['doctor_id', 'tanggal', 'status']);
        });

        Schema::create('resep', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('kode', 20)->unique();
            $t->foreignUlid('konsultasi_id')->unique()->constrained('konsultasi')->cascadeOnDelete();
            $t->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignUlid('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $t->text('catatan')->nullable();              // terenkripsi di aplikasi
            $t->string('status', 30)->default('diterbitkan');
            $t->timestamp('diteruskan_at')->nullable();
            // Apoteker yang menangani dan harga yang ditetapkannya.
            $t->foreignUlid('apoteker_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('ditangani_at')->nullable();
            $t->unsignedInteger('biaya_layanan')->default(0);
            $t->unsignedInteger('diskon')->default(0);
            $t->timestamp('harga_diatur_at')->nullable();
            $t->foreignUlid('harga_diatur_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('disembunyikan_pasien_at')->nullable();
            $t->timestamps();
        });

        Schema::create('resep_obat', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('resep_id')->constrained('resep')->cascadeOnDelete();
            $t->foreignUlid('medicine_id')->nullable()->constrained('medicines')->nullOnDelete();
            $t->string('nama_obat', 120);
            $t->string('dosis', 60);
            $t->string('aturan_pakai', 190);
            $t->unsignedSmallInteger('jumlah');
            $t->unsignedInteger('harga_satuan')->nullable(); // null berarti belum diberi harga
            $t->timestamps();
        });

        // Satu nomor per loket dan per hari. loket: "dokter-{id}" atau "apotek".
        Schema::create('antrean', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->date('tanggal');
            $t->string('loket', 40);
            $t->unsignedSmallInteger('nomor');
            $t->string('label', 12);
            $t->foreignUlid('konsultasi_id')->nullable()->constrained('konsultasi')->nullOnDelete();
            $t->foreignUlid('resep_id')->nullable()->constrained('resep')->nullOnDelete();
            $t->string('status', 20)->default('menunggu');
            $t->timestamps();
            $t->unique(['tanggal', 'loket', 'nomor']);
        });

        // Riwayat perubahan janji. Hanya bisa ditambah, tidak bisa diubah atau dihapus (dijaga di model).
        Schema::create('riwayat_janji', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('kode', 20);
            $t->foreignUlid('konsultasi_id')->constrained('konsultasi')->restrictOnDelete();
            $t->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignUlid('doctor_id')->constrained('doctors')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('dari_status', 20)->nullable();   // null berarti janji baru dibuat
            $t->string('ke_status', 20);
            $t->timestamp('dicatat_at')->useCurrent();
            $t->index('konsultasi_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_janji');
        Schema::dropIfExists('antrean');
        Schema::dropIfExists('resep_obat');
        Schema::dropIfExists('resep');
        Schema::dropIfExists('konsultasi');
    }
};
