<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\Konsultasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

// Pilihan jadwal ulang setelah dokter membatalkan, dikelompokkan agar pasien mudah memilih.
class PilihanJadwalUlang
{
    // Jumlah slot kosong terdekat yang ditampilkan per dokter.
    public const SLOT_PER_DOKTER = 6;

    public function __construct(private SlotService $slot) {}

    /**
     * Hasil:
     *  - rekomendasi : entri dokter yang disarankan dokter (ditampilkan paling atas), atau null
     *  - sama        : entri dokter asal, tanggal lain (null bila dokter asal tidak menerima janji)
     *  - sebidang    : daftar entri dokter lain di bidang yang sama yang punya slot kosong
     *  - lain        : daftar entri bidang lain; hanya terisi bila tampil_lain = true
     *  - tampil_lain : true bila alasannya di luar keahlian, atau bidang yang sama tidak punya slot kosong
     * Entri: ['dokter' => Doctor, 'slot' => [['tanggal' => Carbon, 'jam' => 'HH:MM'], ...]]
     */
    public function untuk(Konsultasi $k): array
    {
        $asal = $k->doctor;

        $rekom = $k->rekomendasi;
        if ($rekom && ($rekom->id === $asal->id || ! $this->bisaDipilih($rekom))) {
            $rekom = null;
        }

        $sama = $this->bisaDipilih($asal) ? $this->entri($asal, $k->tanggal) : null;

        $kandidat = Doctor::where('aktif', true)
            ->where('menerima_janji', true)
            ->where('id', '!=', $asal->id)
            ->when($rekom, fn ($q) => $q->where('id', '!=', $rekom->id))
            ->orderBy('nama')
            ->get();

        $sebidang = $kandidat
            ->where('bidang', $asal->bidang)
            ->map(fn (Doctor $d) => $this->entri($d))
            ->filter(fn (array $e) => $e['slot'] !== [])
            ->values();

        $lainSemua = $kandidat
            ->where('bidang', '!=', $asal->bidang)
            ->map(fn (Doctor $d) => $this->entri($d))
            ->filter(fn (array $e) => $e['slot'] !== [])
            ->values();

        $rekomEntri = $rekom ? $this->entri($rekom) : null;

        // Bidang yang sama dianggap punya slot bila ada slot pada dokter asal (tanggal lain),
        // pada dokter sebidang lain, atau pada dokter yang disarankan.
        $bidangPunyaSlot = ($sama !== null && $sama['slot'] !== [])
            || $sebidang->isNotEmpty()
            || ($rekomEntri !== null && $rekom->bidang === $asal->bidang && $rekomEntri['slot'] !== []);

        $tampilLain = $k->alasan_kode === 'di_luar_keahlian' || ! $bidangPunyaSlot;

        return [
            'rekomendasi' => $rekomEntri,
            'sama' => $sama,
            'sebidang' => $sebidang,
            'lain' => $tampilLain ? $lainSemua : collect(),
            'tampil_lain' => $tampilLain,
        ];
    }

    private function entri(Doctor $d, ?Carbon $kecuali = null): array
    {
        return ['dokter' => $d, 'slot' => $this->slot->kosongBerikutnya($d, self::SLOT_PER_DOKTER, $kecuali)];
    }

    private function bisaDipilih(Doctor $d): bool
    {
        return (bool) $d->aktif && (bool) $d->menerima_janji;
    }
}
