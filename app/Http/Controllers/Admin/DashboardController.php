<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Recipe;
use App\Models\User;
use App\Services\StatistikKlinik;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private StatistikKlinik $statistik) {}

    public function index(Request $request)
    {
        $periode = StatistikKlinik::periodeAman($request->query('periode'));
        $data = $this->statistik->ambil($periode);

        return view('admin.dashboard', [
            'data' => $data,
            'sig' => StatistikKlinik::sidik($data),
            'periodePilihan' => StatistikKlinik::PERIODE,
            'jumlah' => [
                'artikel' => Article::count(),
                'resep' => Recipe::count(),
                'obat' => Medicine::count(),
                'dokter' => Doctor::count(),
                'pengguna' => User::count(),
            ],
        ]);
    }

    // Dipanggil setiap 3 detik oleh dasbor. Mengembalikan data terbaru dalam JSON, tanpa muat ulang halaman.
    public function data(Request $request): JsonResponse
    {
        $periode = StatistikKlinik::periodeAman($request->query('periode'));
        $data = $this->statistik->ambil($periode);

        return response()->json(['sig' => StatistikKlinik::sidik($data)] + $data)
            ->header('Cache-Control', 'no-store');
    }

    // Laporan siap cetak (Simpan sebagai PDF). Data dihitung saat halaman dibuka.
    public function laporan(Request $request)
    {
        $periode = StatistikKlinik::periodeAman($request->query('periode'));

        return view('admin.dasbor-laporan', [
            'data' => $this->statistik->ambil($periode),
            'dibuat' => now()->translatedFormat('d F Y, H:i').' ('.config('app.timezone').')',
            'periodePilihan' => StatistikKlinik::PERIODE,
        ]);
    }
}
