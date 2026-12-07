<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;

// Dokter umum dan spesialis contoh, lengkap dengan akun login (Portal Staf) dan jadwal praktik mingguan.
// Aman dijalankan berulang: data dicocokkan lewat nama dokter dan email akun.
// Jalankan sendiri: php artisan db:seed --class=DokterSeeder
// Semua akun contoh memakai kata sandi: password123 (ganti sebelum dipakai sungguhan).
class DokterSeeder extends Seeder
{
    public function run(): void
    {
        // Data placeholder lama dinonaktifkan agar tidak tampil di halaman Konsultasi Dokter. Admin boleh menghapusnya.
        Doctor::whereIn('nama', ['dr. Nama Dokter Umum', 'dr. Nama Dokter, Sp.A', 'dr. Nama Dokter, Sp.OG', 'Nama, S.Psi., M.Psi.'])
            ->update(['aktif' => false]);

        $senJum = [1, 2, 3, 4, 5];

        // [nama, keterangan spesialis, bidang, ikon, durasi, email akun, hari praktik, jam mulai, jam selesai]
        $daftar = [
            ['dr. Andi Pratama', 'Dokter Umum', 'umum', 'user', 20, 'dokter.umum1@sehatku.test', $senJum, '08:00', '12:00'],
            ['dr. Siti Rahmawati', 'Dokter Umum', 'umum', 'user', 20, 'dokter.umum2@sehatku.test', $senJum, '13:00', '17:00'],
            ['dr. Budi Santoso', 'Dokter Umum', 'umum', 'user', 20, 'dokter.umum3@sehatku.test', [1, 3, 5, 6], '09:00', '13:00'],

            ['dr. Maya Kusuma, Sp.A', 'Spesialis Anak', 'anak', 'stethoscope', 30, 'dokter.anak@sehatku.test', $senJum, '09:00', '12:00'],
            ['dr. Rina Wulandari, Sp.OG', 'Spesialis Kandungan', 'kandungan', 'stethoscope', 30, 'dokter.kandungan@sehatku.test', [1, 3, 5], '13:00', '16:00'],
            ['dr. Hendra Wijaya, Sp.JP', 'Spesialis Jantung', 'kardiologi', 'stethoscope', 30, 'dokter.jantung@sehatku.test', [2, 4], '09:00', '13:00'],
            ['dr. Dewi Lestari, Sp.PD', 'Spesialis Penyakit Dalam', 'penyakit-dalam', 'stethoscope', 30, 'dokter.penyakitdalam@sehatku.test', $senJum, '10:00', '14:00'],
            ['dr. Agus Salim, Sp.N', 'Spesialis Saraf', 'saraf', 'stethoscope', 30, 'dokter.saraf@sehatku.test', [2, 4, 6], '09:00', '12:00'],
            ['dr. Fitri Handayani, Sp.KK', 'Spesialis Kulit dan Kelamin', 'kulit', 'stethoscope', 30, 'dokter.kulit@sehatku.test', [1, 3, 5], '14:00', '17:00'],
            ['dr. Reza Mahendra, Sp.KJ', 'Spesialis Kesehatan Jiwa', 'jiwa', 'heart', 45, 'dokter.jiwa@sehatku.test', [2, 4], '10:00', '15:00'],
        ];

        foreach ($daftar as [$nama, $spesialis, $bidang, $ikon, $durasi, $email, $hari, $mulai, $selesai]) {
            $dokter = Doctor::updateOrCreate(['nama' => $nama], [
                'spesialis' => $spesialis, 'bidang' => $bidang, 'ikon' => $ikon, 'jadwal' => '',
                'durasi_menit' => $durasi, 'aktif' => true, 'menerima_janji' => true,
            ]);

            if (! $dokter->jadwalPraktik()->exists()) {
                foreach ($hari as $h) {
                    $dokter->jadwalPraktik()->create([
                        'hari' => $h, 'jam_mulai' => $mulai, 'jam_selesai' => $selesai, 'durasi_menit' => $durasi, 'aktif' => true,
                    ]);
                }
            }

            User::updateOrCreate(['email' => $email], [
                'name' => $nama, 'password' => 'password123', 'role' => 'dokter', 'doctor_id' => $dokter->id,
            ]);
        }
    }
}
