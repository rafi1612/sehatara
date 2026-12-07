<?php

namespace Database\Seeders;

use App\Models\BidangDokter;
use App\Models\Doctor;
use App\Models\JenisDokter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Menambahkan 29 dokter spesialis dari 29 bidang yang berbeda (gelombang kedua), lengkap dengan nama dan gelar,
 * keterangan spesialis, jadwal praktik (teks dan jadwal mingguan untuk pemesanan), jenis dan bidang,
 * durasi konsultasi, email akun, dan kata sandi. Isinya ada di data/dokter_spesialis_tambahan.json.
 * Daftar email dan kata sandi juga ada di AKUN-DOKTER-SPESIALIS-2.csv.
 *
 * Aman dijalankan berulang kali: dokter yang namanya atau email akunnya sudah ada dilewati,
 * sehingga dokter yang pernah Anda ubah dan foto yang sudah diunggah tidak tersentuh.
 * Bidang yang slug atau namanya sudah ada dipakai ulang, bukan dibuat ganda.
 *
 *   php artisan db:seed --class=DokterSpesialisTambahanSeeder
 */
class DokterSpesialisTambahanSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(database_path('seeders/data/dokter_spesialis_tambahan.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $jenis = JenisDokter::where('slug', 'spesialis')->first()
            ?? JenisDokter::where('slug', '!=', 'umum')->orderBy('urutan')->first();

        if (! $jenis) {
            $this->command?->error('Jenis "Dokter Spesialis" tidak ditemukan. Jalankan php artisan migrate terlebih dahulu.');

            return;
        }

        // Bidang dipakai ulang bila slug atau namanya sudah ada, dan dibuat baru bila belum.
        $peta = [];
        foreach ($data['bidang'] as $b) {
            $bidang = BidangDokter::where('slug', $b['slug'])->first()
                ?? BidangDokter::whereRaw('lower(nama) = ?', [mb_strtolower($b['nama'])])->first();

            if (! $bidang) {
                $bidang = BidangDokter::create([
                    'jenis_dokter_id' => $jenis->id,
                    'slug' => $b['slug'],
                    'nama' => $b['nama'],
                    'contoh' => $b['contoh'],
                    'urutan' => (int) BidangDokter::where('jenis_dokter_id', $jenis->id)->max('urutan') + 1,
                    'aktif' => true,
                ]);
            }

            $peta[$b['slug']] = $bidang->slug;
        }

        $baru = 0;
        foreach ($data['dokter'] as $row) {
            if (Doctor::where('nama', $row['nama'])->exists() || User::where('email', $row['email'])->exists()) {
                continue;
            }

            DB::transaction(function () use ($row, $peta) {
                $dokter = Doctor::create([
                    'nama' => $row['nama'],
                    'spesialis' => $row['spesialis'],
                    'bidang' => $peta[$row['bidang']],
                    'ikon' => $row['ikon'],
                    'jadwal' => $row['jadwal'],
                    'durasi_menit' => $row['durasi_menit'],
                    'aktif' => true,
                    'menerima_janji' => true,
                ]);

                // Jadwal mingguan yang dipakai pasien untuk memesan. Selaras dengan teks jadwal di kartu dokter.
                foreach ($row['jadwal_praktik'] as $j) {
                    $dokter->jadwalPraktik()->create([
                        'hari' => $j['hari'],
                        'jam_mulai' => $j['jam_mulai'],
                        'jam_selesai' => $j['jam_selesai'],
                        'durasi_menit' => $row['durasi_menit'],
                        'aktif' => true,
                    ]);
                }

                // Akun login Portal Staf. Kata sandi di-hash otomatis oleh model User.
                User::create([
                    'name' => $dokter->nama,
                    'email' => $row['email'],
                    'password' => $row['password'],
                    'role' => 'dokter',
                    'doctor_id' => $dokter->id,
                ]);
            });

            $baru++;
        }

        $this->command?->info("Dokter spesialis baru ditambahkan: {$baru}. Data lama dan foto tidak diubah.");
    }
}
