<?php

namespace App\Services;

use App\Models\Setting;

// Footer situs: deskripsi, catatan kaki, tautan kolom, dan media sosial. Bisa diubah dari panel admin.
class Footer
{
    // Media sosial yang tersedia. Tautan kosong berarti ikon disembunyikan.
    public const SOSIAL = [
        'instagram' => ['nama' => 'Instagram', 'ikon' => 'instagram', 'warna' => '#E1306C', 'contoh' => 'https://instagram.com/namaakun'],
        'facebook' => ['nama' => 'Facebook', 'ikon' => 'facebook', 'warna' => '#1877F2', 'contoh' => 'https://facebook.com/namahalaman'],
        'tiktok' => ['nama' => 'TikTok', 'ikon' => 'tiktok', 'warna' => '#FE2C55', 'contoh' => 'https://tiktok.com/@namaakun'],
        'whatsapp' => ['nama' => 'WhatsApp', 'ikon' => 'whatsapp', 'warna' => '#25D366', 'contoh' => 'https://wa.me/6281234567890'],
    ];

    public const DESKRIPSI_BAWAAN = 'Pusat informasi kesehatan yang ditinjau tenaga medis. Kami membantu Anda memahami kesehatan, bukan menggantikan dokter.';

    public const DISCLAIMER_BAWAAN = 'Informasi di situs ini bersifat edukatif dan tidak menggantikan saran, diagnosis, atau perawatan dari tenaga medis. Jika kondisi Anda darurat, segera hubungi fasilitas kesehatan terdekat.';

    public static function kolomBawaan(): array
    {
        return [
            ['judul' => 'Jelajahi', 'tautan' => [
                ['nama' => 'Kategori', 'url' => '/artikel'],
                ['nama' => 'Makanan Sehat', 'url' => '/resep'],
                ['nama' => 'Resep Obat', 'url' => '/obat'],
            ]],
        ];
    }

    public static function ambil(): array
    {
        $kunci = ['footer_deskripsi', 'footer_disclaimer', 'footer_kolom'];
        foreach (array_keys(self::SOSIAL) as $p) {
            $kunci[] = 'sosial_'.$p;
            $kunci[] = 'sosial_'.$p.'_ikon';
        }

        $baris = Setting::whereIn('kunci', $kunci)->pluck('nilai', 'kunci');

        $sosial = [];
        foreach (self::SOSIAL as $p => $m) {
            $gambar = trim((string) ($baris['sosial_'.$p.'_ikon'] ?? ''));
            $sosial[] = [
                'kunci' => $p,
                'nama' => $m['nama'],
                'ikon' => $m['ikon'],
                'warna' => $m['warna'],
                'contoh' => $m['contoh'],
                'url' => trim((string) ($baris['sosial_'.$p] ?? '')),
                'gambar' => $gambar !== '' ? url('media/'.$gambar) : null,
            ];
        }

        return [
            'deskripsi' => $baris->has('footer_deskripsi') ? trim((string) $baris['footer_deskripsi']) : self::DESKRIPSI_BAWAAN,
            'disclaimer' => $baris->has('footer_disclaimer') ? trim((string) $baris['footer_disclaimer']) : self::DISCLAIMER_BAWAAN,
            'kolom' => array_slice(self::bacaKolom($baris['footer_kolom'] ?? null) ?? self::kolomBawaan(), 0, 2),
            'sosial' => $sosial,
        ];
    }

    // Membaca kolom tautan dari JSON. Entri yang tidak lengkap dilewati.
    public static function bacaKolom(?string $json): ?array
    {
        if ($json === null || trim($json) === '') {
            return null;
        }

        $data = json_decode($json, true);
        if (! is_array($data)) {
            return null;
        }

        return array_values(array_map(fn ($k) => [
            'judul' => (string) ($k['judul'] ?? ''),
            'tautan' => array_values(array_filter((array) ($k['tautan'] ?? []), fn ($t) => ! empty($t['nama']) && ! empty($t['url']))),
        ], array_filter($data, 'is_array')));
    }
}
