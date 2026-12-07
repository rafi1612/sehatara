<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Services\CheckInMandiriService;
use App\Services\KonsultasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

// Check-in oleh pasien sendiri. Pindai QR loket membuka halaman ini, lalu KonsultasiService::checkIn dipanggil.
class CheckInMandiriController extends Controller
{
    public function __construct(private CheckInMandiriService $mandiri, private KonsultasiService $layanan) {}

    // GET /checkin/{token}: pintu masuk dari pemindaian QR.
    public function buka(Request $request, string $token)
    {
        if (! $this->mandiri->tokenValid($token)) {
            return $this->tokenBasi();
        }

        $janji = $this->mandiri->janjiHariIni($request->user());
        if ($janji->isEmpty()) {
            return redirect()->route('akun.janji')->with('error', 'Anda tidak memiliki janji konsultasi hari ini.');
        }

        // Sudah check-in: tampilkan nomor yang ada, jangan buat nomor baru.
        $sudah = $janji->first(fn (Konsultasi $k) => in_array($k->status, ['check_in', 'dalam_konsultasi'], true));
        if ($sudah) {
            return $this->sudahAtauTidakBisa($sudah);
        }

        $terjadwal = $janji->where('status', 'terjadwal')->values();
        if ($terjadwal->isEmpty()) {
            return redirect()->route('akun.janji')->with('error', 'Tidak ada janji yang bisa di-check-in hari ini.');
        }

        // Lebih dari satu janji: pasien memilih sendiri.
        if ($terjadwal->count() > 1) {
            return view('checkin.pilih', [
                'token' => $token,
                'janji' => $terjadwal,
                'geofence' => $this->mandiri->geofenceAktif(),
            ]);
        }

        $k = $terjadwal->first();

        // Geofence aktif dan lokasi belum dikirim: ambil lokasi dulu di halaman ini.
        if ($this->mandiri->geofenceAktif() && ! $request->has(['lat', 'lng'])) {
            return view('checkin.lokasi', ['token' => $token, 'k' => $k]);
        }

        return $this->lakukan($request, $k);
    }

    // POST /checkin/{token}: dipakai dari halaman pilih janji atau halaman lokasi.
    public function simpan(Request $request, string $token)
    {
        if (! $this->mandiri->tokenValid($token)) {
            return $this->tokenBasi();
        }

        $janji = $this->mandiri->janjiHariIni($request->user());
        $id = ((string) $request->input('konsultasi', '')) ?: null;
        $k = $id ? $janji->firstWhere('id', $id) : $this->janjiTunggal($janji);

        if (! $k) {
            return redirect()->route('akun.janji')->with('error', 'Pilih jadwal yang akan di-check-in.');
        }

        return $this->lakukan($request, $k);
    }

    // POST /akun/konsultasi/{konsultasi}/checkin: cadangan tanpa QR. Mati kecuali diaktifkan di config.
    public function tanpaQr(Request $request, Konsultasi $konsultasi)
    {
        abort_unless((bool) config('sehatku.checkin_mandiri.tombol_tanpa_qr'), 404);
        abort_unless($konsultasi->user_id === $request->user()->id, 404);

        return $this->lakukan($request, $konsultasi);
    }

    // Satu-satunya jalur yang menjalankan check-in: cek lokasi (jika aktif), lalu KonsultasiService::checkIn.
    private function lakukan(Request $request, Konsultasi $k)
    {
        if ($k->status !== 'terjadwal') {
            return $this->sudahAtauTidakBisa($k);
        }

        $pesan = $this->mandiri->periksaLokasi(
            $this->angka($request->input('lat')),
            $this->angka($request->input('lng')),
        );
        if ($pesan) {
            return redirect()->route('akun.konsultasi', $k)->with('error', $pesan);
        }

        try {
            $antrean = $this->layanan->checkIn($k);
        } catch (ValidationException $e) {
            return redirect()->route('akun.konsultasi', $k)->with('error', $e->validator->errors()->first());
        }

        return redirect()->route('akun.konsultasi', $k)
            ->with('success', 'Check-in berhasil. Nomor antrean Anda: '.$antrean->label.'. Silakan menunggu di ruang tunggu.');
    }

    private function sudahAtauTidakBisa(Konsultasi $k)
    {
        if ($k->antrean && in_array($k->status, ['check_in', 'dalam_konsultasi'], true)) {
            return redirect()->route('akun.konsultasi', $k)
                ->with('success', 'Anda sudah check-in. Nomor antrean Anda: '.$k->antrean->label.'.');
        }

        return redirect()->route('akun.konsultasi', $k)->with('error', 'Konsultasi ini tidak dapat di-check-in.');
    }

    // Janji yang dipakai bila pasien hanya punya satu: yang sudah check-in, atau satu-satunya yang terjadwal.
    private function janjiTunggal(Collection $janji): ?Konsultasi
    {
        $aktif = $janji->first(fn (Konsultasi $k) => in_array($k->status, ['check_in', 'dalam_konsultasi'], true));
        if ($aktif) {
            return $aktif;
        }

        $terjadwal = $janji->where('status', 'terjadwal');

        return $terjadwal->count() === 1 ? $terjadwal->first() : null;
    }

    private function tokenBasi()
    {
        return redirect()->route('akun.janji')
            ->with('error', 'QR ini sudah tidak berlaku. Pindai QR terbaru di meja pendaftaran.');
    }

    private function angka($nilai): ?float
    {
        if ($nilai === null || $nilai === '' || ! is_numeric($nilai)) {
            return null;
        }

        return (float) $nilai;
    }
}
