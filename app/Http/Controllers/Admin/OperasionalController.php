<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\CariJanjiLoket;
use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\Konsultasi;
use App\Services\CheckInMandiriService;
use App\Services\KonsultasiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

// Meja pendaftaran: QR loket, check-in cadangan dengan pemindai, pembatalan, dan pemantauan antrean hari ini.
class OperasionalController extends Controller
{
    use CariJanjiLoket;

    public function __construct(private KonsultasiService $layanan, private CheckInMandiriService $mandiri) {}

    public function index()
    {
        $hari = today();

        return view('admin.operasional.index', [
            'konsultasi' => Konsultasi::with(['user', 'doctor'])->whereDate('tanggal', $hari)->orderBy('jam_mulai')->get(),
            'antrean' => Antrean::with(['konsultasi.doctor', 'konsultasi.user', 'resep.user'])
                ->whereDate('tanggal', $hari)->orderBy('loket')->orderBy('nomor')->get(),
        ]);
    }

    // Halaman QR loket untuk meja pendaftaran atau layar. QR diperbarui otomatis lewat qrData().
    public function qr()
    {
        return view('admin.operasional.qr', [
            'url' => $this->mandiri->urlLoket(),
            'sisa' => $this->mandiri->sisaDetik(),
        ]);
    }

    // Layar pemindai terpisah: dibuka di monitor/tablet lain agar kamera bisa dipakai memindai QR pasien.
    public function pemindai()
    {
        return view('admin.operasional.pemindai');
    }

    public function qrData(): JsonResponse
    {
        return response()->json([
            'url' => $this->mandiri->urlLoket(),
            'sisa' => $this->mandiri->sisaDetik(),
        ]);
    }

    public function checkIn(Request $request)
    {
        $data = $request->validate(['qr' => ['required', 'string', 'max:120']]);
        $masukan = trim($data['qr']);

        try {
            $k = $this->cariJanji($masukan);
            $antrean = $this->layanan->checkIn($k);
        } catch (ValidationException $e) {
            $pesan = $e->validator->errors()->first('qr');

            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'pesan' => $pesan], 422);
            }

            return back()->withErrors(['qr' => $pesan])->withInput();
        }

        $k->load('user', 'doctor');

        // Layar pemindai memanggil lewat fetch dan membutuhkan JSON; formulir biasa tetap kembali dengan pesan.
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'pasien' => $k->user?->name,
                'dokter' => $k->doctor->nama,
                'nomor' => $antrean->label,
                'jam' => $k->jamMulai(),
            ]);
        }

        return back()->with('success', 'Check-in '.$k->user?->name.' berhasil. Nomor antrean: '.$antrean->label.' ('.$k->doctor->nama.').');
    }

    public function batal(Request $request, Konsultasi $konsultasi)
    {
        $data = $request->validate(['alasan' => ['required', 'string', 'max:200']]);
        $this->layanan->batalkan($konsultasi, 'admin', $data['alasan']);

        return back()->with('success', 'Konsultasi '.$konsultasi->kode.' dibatalkan. Pasien sudah diberi tahu.');
    }
}
