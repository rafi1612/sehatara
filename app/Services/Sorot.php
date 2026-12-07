<?php

namespace App\Services;

// Menandai kata yang dicari di dalam teks hasil. Teks di-escape dulu, jadi aman ditampilkan.
class Sorot
{
    public static function tandai(?string $teks, string $kata): string
    {
        $aman = e((string) $teks);
        $kata = trim($kata);

        if ($kata === '') {
            return $aman;
        }

        $pola = '/('.preg_quote(e($kata), '/').')/iu';

        return preg_replace($pola, '<mark>$1</mark>', $aman) ?? $aman;
    }
}
