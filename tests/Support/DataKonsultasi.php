<?php

namespace Tests\Support;

use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\Konsultasi;
use App\Models\User;
use App\Services\SlotService;
use Carbon\Carbon;

// Pembantu bersama untuk test konsultasi: waktu uji, dokter, akun, jadwal praktik, dan janji.
trait DataKonsultasi
{
    // Menetapkan "sekarang" dalam zona waktu aplikasi. Reset di tearDown() setiap kelas test.
    protected function aturWaktu(string $teks): void
    {
        Carbon::setTestNow(Carbon::parse($teks, 'Asia/Jakarta'));
    }

    protected function buatDokter(array $o = []): Doctor
    {
        return Doctor::create(array_merge([
            'nama' => 'dr. Uji', 'spesialis' => 'Dokter Umum', 'bidang' => 'umum',
            'jadwal' => '-', 'durasi_menit' => 30, 'aktif' => true,
        ], $o))->fresh();
    }

    protected function akunDokter(Doctor $d): User
    {
        return User::create([
            'name' => 'Akun '.$d->nama, 'email' => 'dok'.$d->id.'@example.test',
            'password' => 'rahasia123', 'role' => 'dokter', 'doctor_id' => $d->id,
        ]);
    }

    protected function akunRole(string $role, ?string $email = null): User
    {
        return User::create([
            'name' => ucfirst($role).' Uji', 'email' => $email ?? $role.'@example.test',
            'password' => 'rahasia123', 'role' => $role,
        ]);
    }

    protected function pasien(string $email = 'pasien@example.test', ?string $nama = null): User
    {
        return User::create([
            'name' => $nama ?? 'Pasien '.$email, 'email' => $email,
            'password' => 'rahasia123', 'role' => 'user',
        ]);
    }

    protected function jadwal(Doctor $d, int $hari, string $mulai = '09:00', string $selesai = '12:00', int $durasi = 30): JadwalDokter
    {
        return $d->jadwalPraktik()->create([
            'hari' => $hari, 'jam_mulai' => $mulai, 'jam_selesai' => $selesai, 'durasi_menit' => $durasi, 'aktif' => true,
        ]);
    }

    // Jadwal setiap hari dalam seminggu, supaya selalu ada slot kosong saat diuji.
    protected function jadwalSetiapHari(Doctor $d, string $mulai = '08:00', string $selesai = '16:00'): void
    {
        for ($h = 1; $h <= 7; $h++) {
            $this->jadwal($d, $h, $mulai, $selesai);
        }
    }

    // Janji dibuat langsung, tanpa melewati slot, untuk menyiapkan kondisi tertentu.
    protected function konsultasiPada(
        Doctor $d,
        User $p,
        Carbon $tanggal,
        string $jam,
        string $status = 'terjadwal',
        ?string $alasanKode = null,
        ?int $rekomendasi = null,
    ): Konsultasi {
        $selesai = SlotService::jam(SlotService::menit($jam) + 30);
        $aktif = in_array($status, Konsultasi::AKTIF, true);

        return Konsultasi::create([
            'kode' => Konsultasi::kodeBaru(),
            'user_id' => $p->id,
            'doctor_id' => $d->id,
            'tanggal' => $tanggal->toDateString(),
            'jam_mulai' => $jam.':00',
            'jam_selesai' => $selesai.':00',
            'status' => $status,
            'slot_kunci' => $aktif ? $d->id.'|'.$tanggal->toDateString().' '.$jam : null,
            'qr_token' => Konsultasi::tokenBaru(),
            'alasan_kode' => $alasanKode,
            'doctor_rekomendasi_id' => $rekomendasi,
        ]);
    }
}
