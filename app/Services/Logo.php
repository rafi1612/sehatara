<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Logo situs. Bisa diubah dari panel admin (Teks Beranda & Logo).
 * Jika admin mengunggah gambar, gambar itu menggantikan logo bawaan (ikon + nama).
 */
class Logo
{
    public const IKON = [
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
        'logo_ikon' => 'activity',
        'logo_depan' => 'Sehat',
        'logo_belakang' => 'ara',
    ];

    private static ?array $cache = null;

    public static function ambil(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $baris = Setting::whereIn('kunci', ['logo_ikon', 'logo_depan', 'logo_belakang', 'logo_gambar'])
            ->pluck('nilai', 'kunci');

        // Kunci yang belum pernah disimpan memakai bawaan; kunci yang sengaja dikosongkan tetap kosong.
        $ambil = fn (string $kunci) => $baris->has($kunci)
            ? trim((string) $baris[$kunci])
            : (self::BAWAAN[$kunci] ?? '');

        $ikon = $ambil('logo_ikon');
        $depan = $ambil('logo_depan');
        $belakang = $ambil('logo_belakang');
        $gambar = trim((string) ($baris['logo_gambar'] ?? ''));

        return self::$cache = [
            'ikon' => array_key_exists($ikon, self::IKON) ? $ikon : self::BAWAAN['logo_ikon'],
            'depan' => $depan !== '' ? $depan : self::BAWAAN['logo_depan'],
            'belakang' => $belakang,
            'gambar' => $gambar !== '' ? url('media/'.$gambar) : null,
        ];
    }
}
