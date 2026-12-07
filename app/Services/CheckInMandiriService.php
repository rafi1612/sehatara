<?php

namespace App\Services;

use App\Models\Konsultasi;
use App\Models\User;
use Illuminate\Support\Collection;

// Check-in mandiri: token QR loket yang berganti tiap 5 menit, serta pembatasan lokasi (geofence) opsional.
class CheckInMandiriService
{
    // Panjang jendela token dalam detik (5 menit).
    public const PERIODE_TOKEN = 300;

    // Token untuk satu waktu tertentu. Sama dengan floor(time()/300); waktu dibaca dari Carbon agar bisa diuji.
    public function tokenPada(int $detik): string
    {
        $jendela = intdiv($detik, self::PERIODE_TOKEN);

        return hash_hmac('sha256', 'loket|'.$jendela, (string) config('app.key'));
    }

    public function tokenSekarang(): string
    {
        return $this->tokenPada(now()->getTimestamp());
    }

    // Berlaku untuk jendela sekarang dan jendela sebelumnya, jadi 5 sampai 10 menit.
    public function tokenValid(string $token): bool
    {
        $detik = now()->getTimestamp();
        foreach ([$detik, $detik - self::PERIODE_TOKEN] as $saat) {
            if (hash_equals($this->tokenPada($saat), $token)) {
                return true;
            }
        }

        return false;
    }

    public function urlLoket(): string
    {
        return route('checkin.mandiri', $this->tokenSekarang());
    }

    // Sisa detik sebelum token berganti, untuk tampilan.
    public function sisaDetik(): int
    {
        return self::PERIODE_TOKEN - (now()->getTimestamp() % self::PERIODE_TOKEN);
    }

    // Janji pasien hari ini yang belum selesai.
    public function janjiHariIni(User $pasien): Collection
    {
        return Konsultasi::with(['doctor', 'antrean'])
            ->where('user_id', $pasien->id)
            ->whereDate('tanggal', today())
            ->whereIn('status', ['terjadwal', 'check_in', 'dalam_konsultasi'])
            ->orderBy('jam_mulai')
            ->get();
    }

    public function geofenceAktif(): bool
    {
        return (bool) config('sehatku.checkin_mandiri.geofence.aktif');
    }

    // Null bila lokasi lolos atau geofence mati. Jika tidak, mengembalikan pesan untuk pasien.
    public function periksaLokasi(?float $lat, ?float $lng): ?string
    {
        if (! $this->geofenceAktif()) {
            return null;
        }

        $g = (array) config('sehatku.checkin_mandiri.geofence', []);
        $latKlinik = (float) ($g['lat'] ?? 0);
        $lngKlinik = (float) ($g['lng'] ?? 0);

        // Konfigurasi belum lengkap: tolak (aman) daripada membiarkan semua lokasi lolos.
        if ($latKlinik == 0.0 && $lngKlinik == 0.0) {
            return 'Lokasi klinik belum diatur. Hubungi petugas.';
        }
        if ($lat === null || $lng === null) {
            return 'Lokasi Anda diperlukan untuk check-in. Izinkan akses lokasi pada browser, lalu coba lagi.';
        }

        $jarak = $this->jarakMeter($latKlinik, $lngKlinik, $lat, $lng);
        if ($jarak > (int) ($g['radius_meter'] ?? 150)) {
            return 'Anda berada di luar area klinik. Check-in mandiri hanya dapat dilakukan di lokasi klinik.';
        }

        return null;
    }

    // Jarak dua koordinat dalam meter (rumus haversine).
    public function jarakMeter(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $jariBumi = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $jariBumi * asin(min(1.0, sqrt($a)));
    }
}
