<?php

namespace App\Services;

use App\Models\Konsultasi;
use App\Models\Resep;

// Jumlah janji dan resep yang disembunyikan pasien. Dipakai untuk tombol "Disembunyikan (n)".
// Menyembunyikan hanya mengisi kolom disembunyikan_pasien_at. Datanya tidak dihapus.
class RiwayatTersembunyi
{
    public static function janji(?string $userId): int
    {
        if (! $userId) {
            return 0;
        }

        return Konsultasi::where('user_id', $userId)->whereNotNull('disembunyikan_pasien_at')->count();
    }

    public static function resep(?string $userId): int
    {
        if (! $userId) {
            return 0;
        }

        return Resep::where('user_id', $userId)->whereNotNull('disembunyikan_pasien_at')->count();
    }
}
