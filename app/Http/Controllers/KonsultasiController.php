<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\JenisDokter;
use App\Services\KonsultasiService;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function __construct(private SlotService $slot, private KonsultasiService $layanan) {}

    // Alur: pilih jenis dokter -> pilih dokter -> pilih tanggal dan jam.
    // Jenis diatur admin (menu Jenis Dokter). Parameter "kategori" berisi slug jenis.
    // Dokter, nama, dan bidang spesialisnya diatur admin di menu Tim Medis.
    public function index(Request $request)
    {
        $jenisList = JenisDokter::where('aktif', true)
            ->with(['bidang' => fn ($q) => $q->where('aktif', true)])
            ->orderBy('urutan')->orderBy('nama')->get();

        // Jumlah dokter aktif per jenis, untuk angka di kartu jenis.
        $perBidang = Doctor::where('aktif', true)->selectRaw('bidang, count(*) as n')->groupBy('bidang')->pluck('n', 'bidang');
        foreach ($jenisList as $j) {
            $j->jumlah_dokter = $j->bidang->sum(fn ($b) => (int) ($perBidang[$b->slug] ?? 0));
        }

        $jenis = $jenisList->firstWhere('slug', $request->query('kategori'));

        // Semua dokter aktif pada jenis yang dipilih, langsung tampil tanpa langkah memilih bidang.
        $dokter = collect();
        if ($jenis) {
            $dokter = Doctor::where('aktif', true)
                ->whereIn('bidang', $jenis->bidang->pluck('slug')->all())
                ->orderBy('nama')->get();
        }

        return view('konsultasi.index', [
            'kategori' => $jenis?->slug,
            'jenisList' => $jenisList,
            'jenis' => $jenis,
            'dokter' => $dokter,
        ]);
    }

    public function jadwal(Request $request, Doctor $doctor)
    {
        abort_unless($doctor->aktif, 404);

        $tanggal = $this->tanggal($request);
        $hari = collect(range(0, SlotService::HARI_BOOKING))->map(fn ($i) => [
            'tanggal' => today()->addDays($i),
            'kosong' => count($this->slot->kosong($doctor, today()->addDays($i))),
        ]);

        return view('konsultasi.pesan', [
            'dokter' => $doctor,
            'tanggal' => $tanggal,
            'slot' => $this->slot->slot($doctor, $tanggal),
            'hari' => $hari,
        ]);
    }

    public function pesan(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'jam' => ['required', 'date_format:H:i'],
            'keluhan' => ['nullable', 'string', 'max:500'],
        ]);

        $k = $this->layanan->pesan(
            $request->user(),
            $doctor,
            Carbon::createFromFormat('Y-m-d', $data['tanggal'])->startOfDay(),
            $data['jam'],
            $data['keluhan'] ?? null,
        );

        return redirect()->route('akun.konsultasi', $k)->with('success', 'Jadwal berhasil dipesan. Kode konsultasi Anda '.$k->kode.'.');
    }

    // Carbon 3 melempar exception untuk teks tanggal yang tidak valid (termasuk kosong), jadi dibungkus try/catch.
    private function tanggal(Request $request): Carbon
    {
        try {
            $t = Carbon::createFromFormat('Y-m-d', (string) $request->query('tanggal'))->startOfDay();
        } catch (\Throwable) {
            $t = today();
        }

        return $this->slot->dalamRentang($t) ? $t : today();
    }
}
