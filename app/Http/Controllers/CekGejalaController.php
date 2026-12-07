<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CekGejalaController extends Controller
{
    public const USIA = ['anak' => 'Anak', 'dewasa' => 'Dewasa', 'lansia' => 'Lansia'];

    /** Mencocokkan gejala yang dipilih dengan daftar kondisi. Ini bukan diagnosis. */
    public function index(Request $request)
    {
        $gejala = config('sehatku.gejala');
        $kondisi = config('sehatku.kondisi');
        $usia = array_key_exists($request->query('usia'), self::USIA) ? $request->query('usia') : 'dewasa';
        $dipilih = array_filter((array) $request->query('gejala', []), 'is_string');
        $pilih = array_values(array_intersect(array_keys($gejala), $dipilih));
        $bahaya = array_values(array_filter($pilih, fn ($g) => $gejala[$g]['bahaya']));

        $hasil = [];
        if ($pilih) {
            foreach ($kondisi as $slug => $k) {
                if (! in_array($usia, $k['kelompok'], true)) {
                    continue;
                }
                $cocok = array_values(array_intersect($k['gejala'], $pilih));
                if (! $cocok) {
                    continue;
                }
                $hasil[] = $k + ['slug' => $slug, 'cocok' => $cocok, 'skor' => count($cocok) / count($k['gejala'])];
            }
            usort($hasil, fn ($a, $b) => [$b['urgensi'] === 'darurat', $b['skor'], count($b['cocok'])]
                <=> [$a['urgensi'] === 'darurat', $a['skor'], count($a['cocok'])]);
            $hasil = array_slice($hasil, 0, 6);
        }

        return view('cek.gejala', [
            'gejalaList' => $gejala,
            'usiaList' => self::USIA,
            'usia' => $usia,
            'pilih' => $pilih,
            'bahaya' => $bahaya,
            'hasil' => $hasil,
        ]);
    }
}
