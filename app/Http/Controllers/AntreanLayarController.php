<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;

// Layar antrean publik untuk TV ruang tunggu. Hanya label antrean dan nama dokter, tanpa data pribadi pasien.
class AntreanLayarController extends Controller
{
    public function index()
    {
        return view('antrean.layar', ['awal' => $this->susun()]);
    }

    public function data(): JsonResponse
    {
        return response()->json($this->susun());
    }

    private function susun(): array
    {
        // Nomor yang sedang dipanggil per loket hari ini (loket dokter atau apotek).
        $dipanggil = Antrean::query()
            ->whereDate('tanggal', today())
            ->where('status', 'dipanggil')
            ->get(['loket', 'label'])
            ->pluck('label', 'loket');

        $dokter = Doctor::where('aktif', true)
            ->orderBy('nama')
            ->get(['id', 'nama', 'bidang'])
            ->map(fn (Doctor $d) => [
                'nama' => $d->nama,
                'bidang' => $d->namaBidang(),
                'antrean' => $dipanggil[Antrean::loketDokter($d->id)] ?? null,
            ])
            ->values()
            ->all();

        return [
            'diperbarui' => now()->format('H:i:s'),
            'dokter' => $dokter,
            'apotek' => ['antrean' => $dipanggil[Antrean::LOKET_APOTEK] ?? null],
        ];
    }
}
