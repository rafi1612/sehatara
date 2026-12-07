<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

// Jenis dokter (kartu "Pilih jenis dokter") dan bidang keahlian, data dokter,
// serta jadwal praktik mingguan, libur, dan jam praktik tambahan.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_dokter', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('slug', 40)->unique();
            $t->string('nama', 60);
            $t->string('label', 40)->default('Dokter');
            $t->text('deskripsi');
            $t->string('ikon', 30)->default('stethoscope');
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });

        Schema::create('bidang_dokter', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('jenis_dokter_id')->constrained('jenis_dokter')->restrictOnDelete();
            $t->string('slug', 40)->unique();
            $t->string('nama', 80);
            $t->string('contoh', 200)->nullable();
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });

        // Data awal: Dokter Umum dan Dokter Spesialis beserta bidangnya.
        $waktu = now();
        $umum = (string) Str::ulid();
        DB::table('jenis_dokter')->insert([
            'id' => $umum,
            'slug' => 'umum', 'nama' => 'Dokter Umum', 'label' => 'Penyakit biasa', 'ikon' => 'user', 'urutan' => 1, 'aktif' => true,
            'deskripsi' => 'Untuk keluhan umum dan penyakit biasa, seperti demam, flu, batuk, diare, sakit kepala, nyeri ringan, dan konsultasi kesehatan rutin.',
            'created_at' => $waktu, 'updated_at' => $waktu,
        ]);
        $spesialis = (string) Str::ulid();
        DB::table('jenis_dokter')->insert([
            'id' => $spesialis,
            'slug' => 'spesialis', 'nama' => 'Dokter Spesialis', 'label' => 'Penyakit khusus', 'ikon' => 'stethoscope', 'urutan' => 2, 'aktif' => true,
            'deskripsi' => 'Untuk penyakit yang membutuhkan keahlian khusus, seperti kanker, penyakit jantung, stroke, paru, kehamilan, dan lainnya. Pilih bidang sesuai keluhan Anda.',
            'created_at' => $waktu, 'updated_at' => $waktu,
        ]);

        $bidang = [
            [$umum, 'umum', 'Dokter Umum', 'Demam, flu, batuk, diare, nyeri ringan'],
            [$spesialis, 'onkologi', 'Kanker (Onkologi)', 'Benjolan mencurigakan, kanker, kemoterapi'],
            [$spesialis, 'kardiologi', 'Jantung (Kardiologi)', 'Nyeri dada, jantung berdebar, tekanan darah tinggi'],
            [$spesialis, 'saraf', 'Saraf & Otak (Neurologi)', 'Stroke, kejang, kesemutan, sakit kepala berat'],
            [$spesialis, 'paru', 'Paru & Pernapasan (Pulmonologi)', 'Asma, TBC, sesak napas berkepanjangan'],
            [$spesialis, 'penyakit-dalam', 'Penyakit Dalam (Internis)', 'Diabetes, ginjal, liver, maag kronis'],
            [$spesialis, 'anak', 'Anak (Spesialis Anak)', 'Tumbuh kembang, imunisasi, penyakit pada anak'],
            [$spesialis, 'kandungan', 'Kandungan (Obgyn)', 'Kehamilan, kesehatan ibu, gangguan haid'],
            [$spesialis, 'kulit', 'Kulit & Kelamin (Dermatologi)', 'Jerawat, ruam, gatal, penyakit kulit'],
            [$spesialis, 'mata', 'Mata (Oftalmologi)', 'Mata merah, penglihatan kabur'],
            [$spesialis, 'tulang', 'Tulang & Sendi (Ortopedi)', 'Patah tulang, nyeri sendi, cedera olahraga'],
            [$spesialis, 'gigi', 'Gigi & Mulut', 'Sakit gigi, gusi berdarah'],
            [$spesialis, 'jiwa', 'Kesehatan Jiwa (Psikiatri)', 'Cemas, depresi, gangguan tidur, stres'],
        ];
        foreach ($bidang as $i => [$jenis, $slug, $nama, $contoh]) {
            DB::table('bidang_dokter')->insert([
                'id' => (string) Str::ulid(), 'jenis_dokter_id' => $jenis, 'slug' => $slug, 'nama' => $nama, 'contoh' => $contoh,
                'urutan' => $i + 1, 'aktif' => true, 'created_at' => $waktu, 'updated_at' => $waktu,
            ]);
        }

        Schema::create('doctors', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('nama');
            $t->string('spesialis');
            $t->string('bidang', 30)->default('umum');
            $t->string('ikon', 16)->default('🧑‍⚕️');
            $t->string('jadwal');
            $t->unsignedSmallInteger('durasi_menit')->default(30);
            $t->unsignedInteger('biaya')->default(0);     // tarif konsultasi; 0 berarti gratis
            $t->boolean('aktif')->default(true);
            $t->boolean('menerima_janji')->default(true); // saklar sementara untuk menjeda pemesanan
            $t->string('gambar')->nullable();
            $t->unsignedTinyInteger('gambar_fokus_x')->default(50);
            $t->unsignedTinyInteger('gambar_fokus_y')->default(50);
            $t->unsignedSmallInteger('gambar_zoom')->default(100);
            $t->timestamps();
        });

        // Akun dokter menghubungkan pengguna ke data dokter.
        Schema::table('users', function (Blueprint $t) {
            $t->foreignUlid('doctor_id')->nullable()->after('role')->constrained('doctors')->nullOnDelete();
        });

        // Jadwal praktik mingguan. hari: 1 = Senin ... 7 = Minggu (ISO).
        Schema::create('jadwal_dokter', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $t->unsignedTinyInteger('hari');
            $t->time('jam_mulai');
            $t->time('jam_selesai');
            $t->unsignedSmallInteger('durasi_menit')->default(30);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
            $t->index(['doctor_id', 'hari']);
        });

        // Libur atau berhalangan. Jam kosong berarti seharian penuh.
        Schema::create('jadwal_libur', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $t->date('tanggal');
            $t->time('jam_mulai')->nullable();
            $t->time('jam_selesai')->nullable();
            $t->string('alasan', 150)->nullable();
            $t->timestamps();
            $t->index(['doctor_id', 'tanggal']);
        });

        // Jam praktik tambahan pada satu tanggal tertentu, di luar jadwal mingguan.
        Schema::create('jadwal_khusus', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $t->date('tanggal');
            $t->time('jam_mulai');
            $t->time('jam_selesai');
            $t->unsignedSmallInteger('durasi_menit')->default(30);
            $t->timestamps();
            $t->index(['doctor_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_khusus');
        Schema::dropIfExists('jadwal_libur');
        Schema::dropIfExists('jadwal_dokter');
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('doctor_id');
        });
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('bidang_dokter');
        Schema::dropIfExists('jenis_dokter');
    }
};
