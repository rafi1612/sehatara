<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Identitas situs: ikon dan nama merek, slogan, serta ikon tab browser (favicon).
 * Semuanya diatur dari admin: Pengaturan situs > Logo, slide & akses cepat.
 *
 * Gambar logo yang diunggah hanya menggantikan KOTAK IKON di sebelah nama merek.
 * Nama dan slogan tetap tampil, sehingga susunan header selalu seperti contoh:
 * [kotak ikon] Sehatara / Bersama FKUI untuk Indonesia Sehat.
 */
class Logo
{
    public const IKON = [
        'plus' => 'Tambah (bawaan)',
        'activity' => 'Denyut nadi',
        'heart' => 'Hati',
        'leaf' => 'Daun',
        'stethoscope' => 'Stetoskop',
        'shieldcheck' => 'Perisai sehat',
        'pill' => 'Pil',
        'smile' => 'Senyum',
        'apple' => 'Apel',
    ];

    private const BAWAAN = [
        'logo_ikon_merek' => 'plus',
        'logo_depan' => 'Sehat',
        'logo_belakang' => 'ara',
        'logo_slogan' => 'Bersama FKUI untuk Indonesia Sehat',
    ];

    private static ?array $cache = null;

    private static ?array $cacheFavicon = null;

    public static function ambil(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $baris = Setting::whereIn('kunci', ['logo_ikon_merek', 'logo_depan', 'logo_belakang', 'logo_slogan', 'logo_gambar'])
            ->pluck('nilai', 'kunci');

        // Kunci yang belum pernah disimpan memakai bawaan; kunci yang sengaja dikosongkan tetap kosong.
        $ambil = fn (string $kunci) => $baris->has($kunci)
            ? trim((string) $baris[$kunci])
            : (self::BAWAAN[$kunci] ?? '');

        $ikon = $ambil('logo_ikon_merek');
        $depan = $ambil('logo_depan');
        $gambar = trim((string) ($baris['logo_gambar'] ?? ''));

        return self::$cache = [
            'ikon' => array_key_exists($ikon, self::IKON) ? $ikon : self::BAWAAN['logo_ikon_merek'],
            'depan' => $depan !== '' ? $depan : self::BAWAAN['logo_depan'],
            'belakang' => $ambil('logo_belakang'),
            'slogan' => $ambil('logo_slogan'),
            'gambar' => $gambar !== '' ? url('media/'.$gambar) : null,
        ];
    }

    /**
     * Ikon tab browser. Jika admin mengunggah gambar, itulah yang dipakai.
     * Jika tidak, dipakai favicon bawaan Sehatara (kotak hijau dengan tanda tambah).
     * Alamat diberi cap waktu supaya browser memuat ulang saat gambar diganti.
     */
    public static function favicon(): array
    {
        if (self::$cacheFavicon !== null) {
            return self::$cacheFavicon;
        }

        $baris = Setting::where('kunci', 'favicon_gambar')->first();
        $path = trim((string) ($baris?->nilai ?? ''));

        if ($path === '') {
            return self::$cacheFavicon = [
                'kustom' => false,
                'url' => asset('favicon.svg'),
                'tipe' => 'image/svg+xml',
            ];
        }

        $cap = $baris->updated_at?->timestamp ?? 1;
        $ekstensi = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return self::$cacheFavicon = [
            'kustom' => true,
            'url' => url('media/'.$path).'?v='.$cap,
            'tipe' => match ($ekstensi) {
                'jpg', 'jpeg' => 'image/jpeg',
                'webp' => 'image/webp',
                default => 'image/png',
            },
        ];
    }
}
