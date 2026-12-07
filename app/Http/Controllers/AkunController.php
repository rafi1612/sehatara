<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesImages;
use App\Models\Antrean;
use App\Models\Doctor;
use App\Models\Konsultasi;
use App\Models\Resep;
use App\Models\User;
use App\Services\AntreanService;
use App\Services\CheckInMandiriService;
use App\Services\KonsultasiService;
use App\Services\PembayaranService;
use App\Services\PilihanJadwalUlang;
use App\Services\ResepService;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

// Akun pasien: profil, janji, resep, dan jadwal ulang.
class AkunController extends Controller
{
    use HandlesImages;

    // Pengelompokan tab "Janji Saya".
    private const GRUP_JANJI = [
        'aktif' => ['terjadwal', 'check_in', 'dalam_konsultasi', 'batal_dokter'],
        'selesai' => ['selesai'],
        'batal' => ['batal_pasien', 'dijadwal_ulang', 'tidak_hadir'],
    ];

    public function __construct(
        private KonsultasiService $layanan,
        private SlotService $slot,
        private AntreanService $antrean,
        private ResepService $resep,
        private CheckInMandiriService $mandiri,
        private PilihanJadwalUlang $pilihanUlang,
    ) {}

    // Profil Saya.
    public function index(Request $request)
    {
        $user = $request->user();

        return view('akun.index', [
            'user' => $user,
            'qrTeks' => $user->qrPasienTeks(),
        ]);
    }

    // Notifikasi dipisah dari profil: halaman sendiri, dengan penanda belum dibaca dan tombol tandai semua dibaca.
    public function notifikasi(Request $request)
    {
        $user = $request->user();

        return view('akun.notifikasi', [
            'notifikasi' => $user->notifications()->latest()->paginate(15),
            'belumDibaca' => $user->unreadNotifications()->count(),
        ]);
    }

    // QR pasien lama langsung tidak berlaku setelah diperbarui.
    public function perbaruiQr(Request $request)
    {
        $request->user()->perbaruiQrPasien();

        return redirect()->route('akun.index')->with('success', 'QR baru berhasil dibuat. QR lama tidak berlaku lagi.');
    }

    public function ubahProfil(Request $request)
    {
        return view('akun.profil-ubah', ['user' => $request->user()]);
    }

    // Email sengaja tidak bisa diubah dari sini karena dipakai untuk masuk.
    public function simpanProfil(Request $request)
    {
        $user = $request->user();
        $request->merge(['telepon' => User::normalisasiTelepon($request->input('telepon'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:20', 'regex:/^0[0-9]{8,13}$/'],
            'tanggal_lahir' => ['nullable', 'date_format:Y-m-d', 'before:today', 'after:1900-01-01'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'kota' => ['nullable', 'string', 'max:100'],
            'avatar' => $this->aturanGambar(),
            'hapus_avatar' => ['nullable', 'boolean'],
        ], [
            'telepon.regex' => 'Nomor telepon tidak valid. Contoh: 081234567890.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'tanggal_lahir.after' => 'Tanggal lahir tidak valid.',
        ]);

        $isi = Arr::only($data, ['name', 'telepon', 'tanggal_lahir', 'jenis_kelamin', 'kota']);

        // Foto baru menggantikan yang lama; centang "hapus foto" mengosongkannya.
        $baru = $this->simpanGambar($request, 'avatars', 'avatar');
        if ($baru || $request->boolean('hapus_avatar')) {
            $this->hapusGambar($user->avatar);
            $isi['avatar'] = $baru;
        }

        $user->update($isi);

        return redirect()->route('akun.index')->with('success', 'Profil berhasil diperbarui.');
    }

    // Pasien menyembunyikan janji yang sudah selesai atau dibatalkan dari daftarnya.
    // Data tidak dihapus: tetap dipakai untuk statistik dan riwayat perubahan.
    public function sembunyikanJanji(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['string', 'max:40'],
        ], ['ids.required' => 'Pilih janji yang ingin disembunyikan.']);

        $jumlah = Konsultasi::where('user_id', $request->user()->id)
            ->whereIn('id', $data['ids'])
            ->whereNotIn('status', ['terjadwal', 'check_in', 'dalam_konsultasi'])
            ->whereNull('disembunyikan_pasien_at')
            ->update(['disembunyikan_pasien_at' => now()]);

        return back()->with('success', $jumlah > 0
            ? $jumlah.' janji disembunyikan dari riwayat Anda. Data tetap tersimpan untuk statistik klinik.'
            : 'Tidak ada janji yang bisa disembunyikan. Janji yang masih aktif tidak bisa disembunyikan.');
    }

    // Pasien menyembunyikan resep yang sudah diambil dari daftarnya. Resep yang masih aktif tetap tampil.
    public function sembunyikanResep(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['string', 'max:40'],
        ], ['ids.required' => 'Pilih resep yang ingin disembunyikan.']);

        $jumlah = Resep::where('user_id', $request->user()->id)
            ->whereIn('id', $data['ids'])
            ->where('status', 'diambil')
            ->whereNull('disembunyikan_pasien_at')
            ->update(['disembunyikan_pasien_at' => now()]);

        return back()->with('success', $jumlah > 0
            ? $jumlah.' resep disembunyikan dari daftar Anda. Data tetap tersimpan.'
            : 'Hanya resep yang sudah diambil yang bisa disembunyikan.');
    }

    // Pasien menampilkan kembali janji yang sudah disembunyikan ke daftar utama.
    public function tampilkanJanji(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['string', 'max:40'],
        ], ['ids.required' => 'Pilih janji yang ingin ditampilkan kembali.']);

        $jumlah = Konsultasi::where('user_id', $request->user()->id)
            ->whereIn('id', $data['ids'])
            ->whereNotNull('disembunyikan_pasien_at')
            ->update(['disembunyikan_pasien_at' => null]);

        return back()->with('success', $jumlah > 0
            ? $jumlah.' janji ditampilkan kembali ke daftar utama.'
            : 'Tidak ada janji yang bisa ditampilkan kembali.');
    }

    // Pasien menampilkan kembali resep yang sudah disembunyikan ke daftar utama.
    public function tampilkanResep(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['string', 'max:40'],
        ], ['ids.required' => 'Pilih resep yang ingin ditampilkan kembali.']);

        $jumlah = Resep::where('user_id', $request->user()->id)
            ->whereIn('id', $data['ids'])
            ->whereNotNull('disembunyikan_pasien_at')
            ->update(['disembunyikan_pasien_at' => null]);

        return back()->with('success', $jumlah > 0
            ? $jumlah.' resep ditampilkan kembali ke daftar utama.'
            : 'Tidak ada resep yang bisa ditampilkan kembali.');
    }

    public function janji(Request $request)
    {
        $tab = array_key_exists((string) $request->query('status'), self::GRUP_JANJI) ? $request->query('status') : 'semua';

        $query = Konsultasi::with(['doctor', 'ulang'])
            ->where('user_id', $request->user()->id)
            ->when(
                $request->query('lihat') === 'tersembunyi',
                fn ($q) => $q->whereNotNull('disembunyikan_pasien_at'),
                fn ($q) => $q->whereNull('disembunyikan_pasien_at')
            );
        if ($tab !== 'semua') {
            $query->whereIn('status', self::GRUP_JANJI[$tab]);
        }

        return view('akun.janji', [
            'janji' => $query->orderByDesc('tanggal')->orderByDesc('jam_mulai')->paginate(10)->withQueryString(),
            'tab' => $tab,
        ]);
    }

    public function resepSaya(Request $request)
    {
        $lihatTersembunyi = $request->query('lihat') === 'tersembunyi';

        return view('akun.resep-saya', [
            'resep' => Resep::with(['doctor'])
                ->withCount('items')
                ->where('user_id', $request->user()->id)
                ->when(
                    $lihatTersembunyi,
                    fn ($q) => $q->whereNotNull('disembunyikan_pasien_at'),
                    fn ($q) => $q->whereNull('disembunyikan_pasien_at')
                )
                ->latest()
                ->get(),
        ]);
    }

    // Pembatalan oleh pasien. Batas waktu dan status diperiksa di KonsultasiService.
    public function batal(Request $request, Konsultasi $konsultasi)
    {
        $this->milikSaya($request, $konsultasi);
        $user = $request->user();
        $data = $request->validate([
            'alasan' => ['nullable', 'string', 'max:200'],
        ]);

        $this->layanan->batalkan($konsultasi, 'pasien', $data['alasan'] ?? null);

        return redirect()->route('akun.janji')->with('success', 'Konsultasi berhasil dibatalkan.');
    }

    // Halaman detail satu janji: jadwal, status, antrean, QR check-in untuk janji ini, dan batas pembatalan.
    // Dibuka setelah pasien memesan, sehingga pasien langsung melihat janji yang baru dibuat.
    public function konsultasi(Request $request, Konsultasi $konsultasi)
    {
        $this->milikSaya($request, $konsultasi);

        // Pulang dari halaman pembayaran Midtrans (?bayar=1): periksa status ke Midtrans sekarang juga.
        if ($request->boolean('bayar')) {
            app(PembayaranService::class)->sinkronKonsultasi($konsultasi);
        }

        $k = $konsultasi->load(['doctor', 'rekomendasi', 'ulang', 'asal', 'antrean', 'resep']);

        return view('akun.konsultasi', [
            'k' => $k,
            'didepan' => $k->antrean ? $this->antrean->jumlahDidepan($k->antrean) : 0,
            'tanpaQr' => (bool) config('sehatku.checkin_mandiri.tombol_tanpa_qr'),
            'geofence' => $this->mandiri->geofenceAktif(),
            'bisaBatal' => $this->layanan->bisaDibatalkanPasien($k),
            'batasBatal' => $this->layanan->batasBatalPasien($k),
        ]);
    }

    // Pilihan jadwal ulang dalam kelompok: rekomendasi dokter, dokter sama, sebidang, lalu bidang lain.
    public function jadwalUlang(Request $request, Konsultasi $konsultasi)
    {
        $this->milikSaya($request, $konsultasi);
        $this->pastikanBisaDijadwalUlang($konsultasi);

        return view('akun.jadwal-ulang', [
            'k' => $konsultasi,
            'pilihan' => $this->pilihanUlang->untuk($konsultasi),
        ]);
    }

    // Tombol "Lihat semua jadwal": kalender satu dokter. Pemesanan tetap lewat halaman konfirmasi.
    public function jadwalUlangDokter(Request $request, Konsultasi $konsultasi, Doctor $doctor)
    {
        $this->milikSaya($request, $konsultasi);
        $this->pastikanBisaDijadwalUlang($konsultasi);
        abort_unless($doctor->aktif && $doctor->menerima_janji, 404);

        $tanggal = $this->tanggalKalender($request);

        return view('akun.jadwal-ulang-kalender', [
            'k' => $konsultasi,
            'dokter' => $doctor,
            'tanggal' => $tanggal,
            'hari' => collect(range(0, SlotService::HARI_BOOKING))->map(fn ($i) => [
                'tanggal' => today()->addDays($i),
                'kosong' => count($this->slot->kosong($doctor, today()->addDays($i))),
            ]),
            'slot' => $this->slot->kosong($doctor, $tanggal),
        ]);
    }

    public function konfirmasiUlang(Request $request, Konsultasi $konsultasi)
    {
        $this->milikSaya($request, $konsultasi);
        $this->pastikanBisaDijadwalUlang($konsultasi);
        $data = $this->dataJadwalUlang($request);

        $dokter = Doctor::findOrFail($data['doctor']);
        $tanggal = Carbon::createFromFormat('Y-m-d', $data['tanggal'])->startOfDay();
        $slot = $this->slot->pastikanKosong($dokter, $tanggal, $data['jam']);

        return view('akun.jadwal-ulang-konfirmasi', [
            'k' => $konsultasi,
            'dokter' => $dokter,
            'tanggal' => $tanggal,
            'jam' => $data['jam'],
            'selesai' => $slot['selesai'],
        ]);
    }

    // Jadwal baru hanya ditetapkan setelah pasien menekan tombol konfirmasi di halaman sebelumnya.
    public function simpanUlang(Request $request, Konsultasi $konsultasi)
    {
        $this->milikSaya($request, $konsultasi);
        $this->pastikanBisaDijadwalUlang($konsultasi);
        $data = $this->dataJadwalUlang($request);

        $k = $this->layanan->jadwalUlang(
            $konsultasi,
            Doctor::findOrFail($data['doctor']),
            Carbon::createFromFormat('Y-m-d', $data['tanggal'])->startOfDay(),
            $data['jam'],
        );

        return redirect()->route('akun.konsultasi', $k)->with('success', 'Jadwal baru berhasil dikonfirmasi. Kode konsultasi: '.$k->kode.'.');
    }

    // Data untuk polling antrean di dashboard (JSON).
    public function antrean(Request $request, Konsultasi $konsultasi)
    {
        $this->milikSaya($request, $konsultasi);
        $a = $konsultasi->antrean()->first();

        if (! $a) {
            return response()->json(['status' => $konsultasi->status, 'antrean' => null]);
        }

        return response()->json([
            'status' => $konsultasi->status,
            'antrean' => [
                'label' => $a->label,
                'status' => $a->status,
                'didepan' => $this->antrean->jumlahDidepan($a),
            ],
        ]);
    }

    public function resep(Request $request, Resep $resep)
    {
        abort_unless($resep->user_id === $request->user()->id, 404);
        $resep->load(['doctor', 'items', 'antrean', 'tagihan']);

        return view('akun.resep', ['resep' => $resep, 'lunas' => $resep->sudahLunas()]);
    }

    // Salinan resep untuk dicetak atau disimpan sebagai PDF.
    public function cetakResep(Request $request, Resep $resep)
    {
        abort_unless($resep->user_id === $request->user()->id, 404);
        // Resep baru bisa dicetak setelah tagihan obatnya lunas.
        abort_unless($resep->sudahLunas(), 403, 'Resep bisa dicetak setelah tagihan obat lunas.');

        $resep->load(['doctor', 'items', 'antrean', 'user', 'konsultasi.pembayaran', 'tagihan.penerima']);

        return view('resep.cetak', ['resep' => $resep, 'kembali' => route('akun.resep', $resep)]);
    }

    public function kirimApotek(Request $request, Resep $resep)
    {
        abort_unless($resep->user_id === $request->user()->id, 404);

        $antrean = $this->resep->teruskanApotek($resep);

        return back()->with('success', 'Resep diteruskan ke apotek. Nomor antrean apotek Anda: '.$antrean->label.'.');
    }

    public function bacaNotifikasi(Request $request, string $id)
    {
        $n = $request->user()->notifications()->findOrFail($id);
        $n->markAsRead();

        return redirect()->to($n->data['url'] ?? route('akun.index'));
    }

    public function bacaSemua(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back();
    }

    private function milikSaya(Request $request, Konsultasi $k): void
    {
        abort_unless($k->user_id === $request->user()->id, 404);
    }

    private function pastikanBisaDijadwalUlang(Konsultasi $k): void
    {
        abort_unless($k->status === 'batal_dokter' && ! $k->ulang()->exists(), 404);
    }

    private function dataJadwalUlang(Request $request): array
    {
        return $request->validate([
            'doctor' => ['required', 'string', 'exists:doctors,id'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'jam' => ['required', 'date_format:H:i'],
        ]);
    }

    // Tanggal untuk kalender; jatuh ke hari ini bila tidak valid atau di luar rentang pemesanan.
    private function tanggalKalender(Request $request): Carbon
    {
        try {
            $t = Carbon::createFromFormat('Y-m-d', (string) $request->query('tanggal'))->startOfDay();
        } catch (\Throwable) {
            $t = today();
        }

        return $this->slot->dalamRentang($t) ? $t : today();
    }
}
