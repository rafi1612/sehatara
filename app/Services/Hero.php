<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Bagian utama (hero) beranda. Teks, pilihan cepat, dan gambar bisa diubah dari panel admin.
 */
class Hero
{
    public const CHIP_BAWAAN = ['Demam', 'Flu', 'Gula darah', 'Stres kerja', 'Sarapan sehat'];

    public const MAKS_CHIP = 8;

    public static function ambil(): array
    {
        $baris = Setting::whereIn('kunci', ['hero_judul', 'hero_deskripsi', 'hero_chips', 'hero_bg', 'hero_gambar'])
            ->pluck('nilai', 'kunci');

        $chips = $baris->has('hero_chips')
            ? array_values(array_filter(array_map('trim', explode(',', (string) $baris['hero_chips'])), fn ($c) => $c !== ''))
            : self::CHIP_BAWAAN;

        return [
            'judul' => $baris['hero_judul'] ?? null,
            'deskripsi' => $baris['hero_deskripsi'] ?? null,
            'chips' => array_slice($chips, 0, self::MAKS_CHIP),
            'bg' => self::url($baris['hero_bg'] ?? null),
            'gambar' => self::url($baris['hero_gambar'] ?? null),
        ];
    }

    private static function url(?string $path): ?string
    {
        $path = trim((string) $path);

        return $path !== '' ? url('media/'.$path) : null;
    }
}
