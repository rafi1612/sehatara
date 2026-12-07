<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

// Akun pengguna, pengaturan situs, konten edukasi (artikel, makanan sehat, obat, video),
// riwayat pemeriksaan mandiri, berkas gambar, dan riwayat akun.
// Semua kunci utama memakai ULID, bukan auto-increment.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('name', 100);
            $t->string('email', 150)->unique();
            $t->text('telepon')->nullable();              // terenkripsi di aplikasi
            $t->string('password');
            $t->string('pin')->nullable();                // hash PIN 6 digit
            $t->string('role', 20)->default('user');
            $t->string('google_id', 255)->nullable()->unique();
            $t->string('qr_pasien', 64)->nullable()->unique();
            $t->date('tanggal_lahir')->nullable();
            $t->string('jenis_kelamin', 1)->nullable();   // L / P
            $t->text('kota')->nullable();                 // terenkripsi di aplikasi
            $t->string('avatar')->nullable();
            $t->timestamp('nonaktif_at')->nullable();
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('kunci')->unique();
            $t->text('nilai')->nullable();
            $t->timestamps();
        });

        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->ulidMorphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });

        // Riwayat tanpa identitas: user_id menjadi NULL saat akun dihapus, tetapi catatannya tetap ada.
        Schema::create('riwayat_akun', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('peran', 20)->nullable();
            $t->string('aksi', 40);
            $t->string('keterangan', 255)->nullable();
            $t->timestamp('dicatat_at')->useCurrent();
        });

        Schema::create('riwayat_cek', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('jenis', 20);
            $t->string('judul', 120);
            $t->text('ringkasan');                        // terenkripsi di aplikasi
            $t->text('data')->nullable();                 // terenkripsi di aplikasi
            $t->timestamps();
            $t->index(['user_id', 'jenis']);
        });

        Schema::create('berkas_gambar', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('folder', 40)->nullable();
            $t->string('nama', 255);
            $t->string('mime', 60);
            $t->unsignedInteger('ukuran');
            $t->binary('isi');
            $t->timestamps();
        });
        // Di MySQL, binary() hanya BLOB (maks. 64 KB). Naikkan ke LONGBLOB agar foto muat.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE berkas_gambar MODIFY isi LONGBLOB NOT NULL');
        }

        Schema::create('articles', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('slug')->unique();
            $t->string('judul');
            $t->string('tag');
            $t->string('kelompok', 12)->default('dewasa');
            $t->string('ikon', 16)->default('📄');
            $t->text('ringkasan');
            $t->longText('isi');
            $t->string('peninjau');
            $t->string('gambar')->nullable();
            $t->unsignedTinyInteger('gambar_fokus_x')->default(50);
            $t->unsignedTinyInteger('gambar_fokus_y')->default(50);
            $t->unsignedSmallInteger('gambar_zoom')->default(100);
            $t->timestamps();
        });

        Schema::create('recipes', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('slug')->unique();
            $t->string('judul');
            $t->string('ikon', 16)->default('🍽️');
            $t->string('kategori');
            $t->string('tujuan');
            $t->unsignedSmallInteger('waktu_menit');
            $t->unsignedTinyInteger('porsi')->default(2);
            $t->json('bahan');
            $t->json('langkah');
            $t->text('catatan')->nullable();
            $t->string('gambar')->nullable();
            $t->unsignedTinyInteger('gambar_fokus_x')->default(50);
            $t->unsignedTinyInteger('gambar_fokus_y')->default(50);
            $t->unsignedSmallInteger('gambar_zoom')->default(100);
            $t->timestamps();
        });

        Schema::create('medicines', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('slug')->unique();
            $t->string('nama');
            $t->string('ikon', 16)->default('💊');
            $t->string('kategori', 20)->default('lainnya');
            $t->string('jenis');
            $t->text('untuk');
            $t->text('cara_pakai');
            $t->json('perhatian');
            $t->text('kapan_ke_dokter');
            $t->string('gambar')->nullable();
            $t->unsignedTinyInteger('gambar_fokus_x')->default(50);
            $t->unsignedTinyInteger('gambar_fokus_y')->default(50);
            $t->unsignedSmallInteger('gambar_zoom')->default(100);
            $t->timestamps();
        });

        Schema::create('kategori_obat', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('slug', 40)->unique();
            $t->string('nama', 60);
            $t->string('ikon', 30)->default('pill');
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->string('gambar')->nullable();
            $t->unsignedTinyInteger('gambar_fokus_x')->default(50);
            $t->unsignedTinyInteger('gambar_fokus_y')->default(50);
            $t->unsignedSmallInteger('gambar_zoom')->default(100);
            $t->timestamps();
        });

        Schema::create('videos', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('judul', 150);
            $t->text('ringkasan');
            $t->string('url', 255);
            $t->string('video_id', 20);
            $t->string('kelompok', 12)->default('dewasa');
            $t->string('tag', 60)->nullable();
            $t->string('peninjau', 100);
            $t->unsignedSmallInteger('durasi_menit')->nullable();
            $t->timestamps();
        });

        // Data awal: kategori obat dan banner beranda.
        $waktu = now();
        DB::table('kategori_obat')->insert([
            ['id' => (string) Str::ulid(), 'slug' => 'demam', 'nama' => 'Obat demam & nyeri', 'ikon' => 'thermometer', 'urutan' => 1, 'created_at' => $waktu, 'updated_at' => $waktu],
            ['id' => (string) Str::ulid(), 'slug' => 'maag', 'nama' => 'Obat maag & asam lambung', 'ikon' => 'flame', 'urutan' => 2, 'created_at' => $waktu, 'updated_at' => $waktu],
            ['id' => (string) Str::ulid(), 'slug' => 'alergi', 'nama' => 'Obat alergi', 'ikon' => 'wind', 'urutan' => 3, 'created_at' => $waktu, 'updated_at' => $waktu],
            ['id' => (string) Str::ulid(), 'slug' => 'cairan', 'nama' => 'Diare & dehidrasi', 'ikon' => 'droplet', 'urutan' => 4, 'created_at' => $waktu, 'updated_at' => $waktu],
            ['id' => (string) Str::ulid(), 'slug' => 'suplemen', 'nama' => 'Vitamin & suplemen', 'ikon' => 'sun', 'urutan' => 5, 'created_at' => $waktu, 'updated_at' => $waktu],
            ['id' => (string) Str::ulid(), 'slug' => 'lainnya', 'nama' => 'Lainnya', 'ikon' => 'pill', 'urutan' => 99, 'created_at' => $waktu, 'updated_at' => $waktu],
        ]);

        $banner = [
            'banner_judul' => 'Kenali depresi setelah melahirkan sejak dini',
            'banner_teks' => 'Sedih berkepanjangan, sulit tidur, atau kehilangan minat pada bayi dan diri sendiri bisa menjadi tanda depresi pascamelahirkan. Bila gejala tidak membaik atau semakin berat, konsultasikan ke dokter atau psikolog.',
            'banner_link' => '/artikel?topik=mental',
            'banner_link_text' => 'Lihat panduan kesehatan mental',
        ];
        foreach ($banner as $kunci => $nilai) {
            DB::table('settings')->insert([
                'id' => (string) Str::ulid(), 'kunci' => $kunci, 'nilai' => $nilai, 'created_at' => $waktu, 'updated_at' => $waktu,
            ]);
        }
    }

    public function down(): void
    {
        foreach (['kategori_obat', 'videos', 'medicines', 'recipes', 'articles', 'berkas_gambar', 'riwayat_cek',
            'riwayat_akun', 'notifications', 'settings', 'password_reset_tokens', 'users'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
