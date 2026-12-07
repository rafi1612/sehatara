<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Metode pembayaran (rekening bank, dompet digital, QRIS) yang dikelola admin, serta tagihan.
// Setiap konsultasi punya paling banyak dua tagihan: 'konsultasi' (tarif dokter) dan 'obat' (harga resep).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metode_bayar', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('nama', 60);
            $t->string('jenis', 20)->default('bank');     // bank | dompet | qris | lainnya
            $t->text('nomor')->nullable();                // terenkripsi di aplikasi
            $t->string('atas_nama', 120)->nullable();
            $t->string('catatan', 255)->nullable();
            $t->string('gambar')->nullable();             // QRIS (opsional), path di disk public
            $t->boolean('aktif')->default(true);
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('konsultasi_id')->constrained('konsultasi')->cascadeOnDelete();
            $t->string('jenis', 20)->default('konsultasi');
            $t->foreignUlid('resep_id')->nullable()->constrained('resep')->nullOnDelete();
            $t->unsignedInteger('jumlah');
            $t->string('status', 30)->default('belum_bayar');
            $t->string('metode', 20)->nullable();
            // Salinan rekening tujuan, disimpan saat pasien memilih agar riwayat tetap benar.
            $t->foreignUlid('metode_bayar_id')->nullable()->constrained('metode_bayar')->nullOnDelete();
            $t->string('tujuan_nama', 60)->nullable();
            $t->text('tujuan_nomor')->nullable();         // terenkripsi di aplikasi
            $t->string('tujuan_atas_nama', 120)->nullable();
            // Pembayaran online (Midtrans).
            $t->string('gateway', 20)->nullable();
            $t->string('gateway_order_id', 64)->nullable()->unique();
            $t->string('gateway_redirect_url', 255)->nullable();
            $t->string('gateway_status', 30)->nullable();
            $t->string('gateway_jenis', 40)->nullable();
            $t->timestamp('gateway_diperbarui_at')->nullable();
            $t->timestamp('dipilih_at')->nullable();
            $t->timestamp('lunas_at')->nullable();
            $t->foreignUlid('dikonfirmasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['konsultasi_id', 'jenis'], 'pembayaran_konsultasi_jenis_unique');
            $t->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('metode_bayar');
    }
};
