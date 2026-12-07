<?php

namespace App\Http\Controllers;

class LayananController extends Controller
{
    /** Kelompok layanan di halaman indeks, beserta penjelasan singkatnya. */
    public const KELOMPOK = [
        'Konsultasi & pemeriksaan' => 'Bicarakan keluhan, pesan janji dokter, dan siapkan pemeriksaan penunjang.',
        'Pantau kesehatan' => 'Pantau kondisi harian, pola makan, aktivitas, vaksin, dan kesehatan mental.',
        'Belajar & fitur lain' => 'Bacaan, video, dan fitur tambahan Sehatara.',
    ];

    /** Halaman indeks: 12 layanan dikelompokkan menurut tujuannya. */
    public function index()
    {
        $semua = collect(\App\Services\Beranda::layananTampil());

        $kelompok = collect(self::KELOMPOK)->mapWithKeys(fn ($deskripsi, $nama) => [
            $nama => [
                'deskripsi' => $deskripsi,
                'layanan' => $semua->where('kelompok', $nama)->values(),
            ],
        ]);

        return view('layanan.index', ['kelompok' => $kelompok]);
    }

    /** Halaman satu layanan. Layanan terkait diambil dari kelompok yang sama. */
    public function show(string $slug)
    {
        $semua = collect(\App\Services\Beranda::layananTampil());
        $layanan = $semua->firstWhere('slug', $slug);

        abort_unless($layanan, 404);

        $terkait = $semua->where('kelompok', $layanan['kelompok'])
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values();

        if ($terkait->count() < 3) {
            $terkait = $terkait->merge(
                $semua->where('kelompok', '!=', $layanan['kelompok'])
                    ->where('slug', '!=', $slug)
                    ->take(3 - $terkait->count())
            )->values();
        }

        return view('layanan.show', ['l' => $layanan, 'terkait' => $terkait]);
    }

    /** Mengubah data tautan menjadi URL. Dipakai di halaman layanan. */
    public static function url(array $tautan): string
    {
        return $tautan['url'] ?? route($tautan['route'], $tautan['params'] ?? []);
    }
}
