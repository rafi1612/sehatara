<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Throwable;

// Kredensial layanan pihak ketiga yang diisi admin di menu Integrasi.
// Rahasia (client secret, server key) disimpan terenkripsi di tabel settings.
// Jika belum diisi di menu Integrasi, nilai dari .env dipakai.
class IntegrasiService
{
    public static function googleClientId(): string
    {
        return (string) (Setting::get('integrasi_google_client_id') ?: config('services.google.client_id'));
    }

    public static function googleClientSecret(): string
    {
        return self::baca('integrasi_google_client_secret', config('services.google.client_secret'));
    }

    public static function googleSiap(): bool
    {
        return self::googleClientId() !== '' && self::googleClientSecret() !== '';
    }

    public static function midtransServerKey(): string
    {
        return self::baca('integrasi_midtrans_server_key', config('services.midtrans.server_key'));
    }

    public static function midtransClientKey(): string
    {
        return (string) (Setting::get('integrasi_midtrans_client_key') ?: config('services.midtrans.client_key'));
    }

    public static function midtransSiap(): bool
    {
        return self::midtransServerKey() !== '';
    }

    public static function midtransProduksi(): bool
    {
        $nilai = Setting::get('integrasi_midtrans_produksi');

        return $nilai !== null ? $nilai === '1' : (bool) config('services.midtrans.production');
    }

    public static function midtransMetode(): array
    {
        $nilai = Setting::get('integrasi_midtrans_metode');
        if ($nilai === null) {
            return config('services.midtrans.metode', []);
        }

        return array_values(array_filter(array_map('trim', explode(',', $nilai))));
    }

    // Rahasia disimpan terenkripsi. Nilai kosong berarti "biarkan nilai yang sudah tersimpan".
    public static function simpanRahasia(string $kunci, ?string $nilai): void
    {
        if ($nilai === null || $nilai === '') {
            return;
        }
        Setting::updateOrCreate(['kunci' => $kunci], ['nilai' => Crypt::encryptString($nilai)]);
    }

    public static function simpan(string $kunci, string $nilai): void
    {
        Setting::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
    }

    public static function adaRahasia(string $kunci): bool
    {
        return filled(Setting::get($kunci));
    }

    private static function baca(string $kunci, ?string $bawaan): string
    {
        $tersimpan = Setting::get($kunci);
        if (! filled($tersimpan)) {
            return (string) $bawaan;
        }

        try {
            return Crypt::decryptString($tersimpan);
        } catch (Throwable) {
            // APP_KEY berubah: rahasia tidak bisa dibaca. Admin perlu mengisi ulang di menu Integrasi.
            return '';
        }
    }
}
