<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CariJanjiLoket;
use App\Models\Konsultasi;
use App\Services\CheckInMandiriService;
use App\Services\KonsultasiService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

// Akun petugas loket. Melakukan check-in pasien dengan tiga cara: pemindai QR, kode konsultasi yang diketik,
// atau tombol Check-in pada daftar janji. Daftar janji mencakup hari ini sampai 14 hari ke depan,
// sehingga pemesanan untuk hari lain tetap terlihat. Aturan waktu check-in sama dengan check-in mandiri pasien.
class PetugasController extends Controller
{
    use CariJanjiLoket;

    public const HARI_KE_DEPAN = 14;

    public function __construct(private KonsultasiService $layanan, private CheckInMandiriService $mandiri) {}

    public function index()
    {
        $mulai = today();
        $sampai = today()->addDays(self::HARI_KE_DEPAN);

        $janji = Konsultasi::with(['user', 'doctor', 'antrean', 'pembayaran', 'resep.tagihan'])
            ->whereBetween('tanggal', [$mulai->toDateString(), $sampai->toDateString()])
            ->whereNotIn('status', ['batal_pasien', 'batal_dokter', 'dijadwal_ulang'])
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('petugas.index', [
            'janji' => $janji,
            'jumlahHariIni' => $janji->filter(fn (Konsultasi $k) => $k->tanggal->isToday())->count(),
            'batasHari' => self::HARI_KE_DEPAN,
        ]);
    }

    // Halaman pemindai yang sama dengan meja operasional, hanya URL kembali dan URL check-in yang berbeda.
    public function pemindai()
    {
        return view('admin.operasional.pemindai', [
            'urlCheckin' => route('petugas.checkin'),
            'urlKembali' => route('petugas.index'),
        ]);
    }

    public function checkIn(Request $request)
    {
        $data = $request->validate(['qr' => ['required', 'string', 'max:120']]);

        try {
            $k = $this->cariJanji(trim($data['qr']));
            $antrean = $this->layanan->checkIn($k, false, true);
        } catch (ValidationException $e) {
            $pesan = $e->validator->errors()->first('qr');

            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'pesan' => $pesan], 422);
            }

            return back()->withErrors(['qr' => $pesan])->withInput();
        }

        $k->load('user', 'doctor');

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

    // Check-in dari daftar janji, tanpa memindai. Petugas tidak perlu menunggu jendela waktu.
    public function checkInJanji(Konsultasi $konsultasi)
    {
        try {
            $antrean = $this->layanan->checkIn($konsultasi, false, true);
        } catch (ValidationException $e) {
            return back()->withErrors(['qr' => $e->validator->errors()->first('qr')]);
        }

        $konsultasi->load('user', 'doctor');

        return back()->with('success', 'Check-in '.$konsultasi->user?->name.' berhasil. Nomor antrean: '.$antrean->label.'.');
    }
}
