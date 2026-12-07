<?php

namespace App\Services;

use App\Models\Antrean;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AntreanService
{
    // Mengambil nomor berikutnya pada loket dan hari tertentu. Kunci baris mencegah dua pasien mendapat nomor sama.
    public function ambil(string $loket, string $awalan, Carbon $tanggal, array $relasi = []): Antrean
    {
        return DB::transaction(function () use ($loket, $awalan, $tanggal, $relasi) {
            $tgl = $tanggal->toDateString();
            $terakhir = (int) Antrean::where('tanggal', $tgl)->where('loket', $loket)->lockForUpdate()->max('nomor');
            $nomor = $terakhir + 1;

            return Antrean::create(array_merge([
                'tanggal' => $tgl,
                'loket' => $loket,
                'nomor' => $nomor,
                'label' => $awalan.'-'.str_pad((string) $nomor, 3, '0', STR_PAD_LEFT),
                'status' => 'menunggu',
            ], $relasi));
        });
    }

    public function jumlahDidepan(Antrean $a): int
    {
        return Antrean::where('tanggal', $a->tanggal->toDateString())
            ->where('loket', $a->loket)
            ->where('status', 'menunggu')
            ->where('nomor', '<', $a->nomor)
            ->count();
    }
}
