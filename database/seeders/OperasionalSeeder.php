<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;

// Data contoh untuk mencoba alur: jadwal praktik, akun dokter, apoteker, dan pasien.
// Jalankan: php artisan db:seed --class=OperasionalSeeder
class OperasionalSeeder extends Seeder
{
    public function run(): void
    {
        // Sinkronkan bidang dokter contoh (hanya yang masih 'umum') dan nonaktifkan profil apoteker.
        foreach (Doctor::all() as $d) {
            if ($d->bidang === 'umum') {
                $d->update(['bidang' => Doctor::bidangDariSpesialis((string) $d->spesialis)]);
            }
            if (stripos((string) $d->spesialis, 'apoteker') !== false) {
                $d->update(['aktif' => false]);
            }
        }

        $dokter = Doctor::where('aktif', true)->orderBy('id')->get();

        foreach ($dokter as $d) {
            if ($d->jadwalPraktik()->exists()) {
                continue;
            }
            foreach ([1, 2, 3, 4, 5] as $hari) {
                $d->jadwalPraktik()->create(['hari' => $hari, 'jam_mulai' => '09:00', 'jam_selesai' => '12:00', 'durasi_menit' => $d->durasi_menit ?: 30, 'aktif' => true]);
            }
        }

        $anak = Doctor::where('bidang', 'anak')->first() ?? $dokter->first();

        User::updateOrCreate(['email' => 'dokter@sehatku.test'], [
            'name' => 'dr. Demo Dokter', 'password' => 'password123', 'role' => 'dokter', 'doctor_id' => $anak?->id,
        ]);
        User::updateOrCreate(['email' => 'apoteker@sehatku.test'], [
            'name' => 'Apt. Demo Apoteker', 'password' => 'password123', 'role' => 'apoteker',
        ]);
        User::updateOrCreate(['email' => 'petugas@sehatku.test'], [
            'name' => 'Petugas Demo', 'password' => 'password123', 'role' => 'petugas',
        ]);
        User::updateOrCreate(['email' => 'pasien@sehatku.test'], [
            'name' => 'Pasien Demo', 'password' => 'password123', 'role' => 'user',
        ]);
    }
}
