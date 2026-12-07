<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\JadwalKhusus;
use App\Models\JadwalLibur;
use App\Models\Konsultasi;
use App\Models\Medicine;
use App\Services\JadwalDokterService;
use App\Services\KonsultasiService;
use App\Services\ResepService;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PanelDokterController extends Controller
{
    public function __construct(
        private KonsultasiService $layanan,
        private ResepService $resep,
        private JadwalDokterService $jadwalSvc,
        private SlotService $slot,
    ) {}

    private function dokter(Request $request): Doctor
    {
        return $request->user()->dokter;
    }

    private function milikDokter(Request $request, Konsultasi $k): void
    {
        abort_unless($k->doctor_id === $request->user()->doctor_id, 404);
    }

    public function index(Request $request)
    {
        $dokter = $this->dokter($request);
        $pilih = $request->validate(['tanggal' => ['nullable', 'date_format:Y-m-d']])['tanggal'] ?? null;
        $hari = $pilih ? Carbon::parse($pilih)->startOfDay() : today();

        $hariIni = Konsultasi::with(['user', 'resep', 'antrean'])
            ->where('doctor_id', $dokter->id)
            ->whereDate('tanggal', $hari)
            ->whereIn('status', array_merge(Konsultasi::AKTIF, ['selesai', 'tidak_hadir']))
            ->orderBy('jam_mulai')->get();

        // Jumlah janji aktif per tanggal untuk 7 hari ke depan, supaya janji hari lain tidak tersembunyi.
        $perTanggal = Konsultasi::where('doctor_id', $dokter->id)
            ->whereDate('tanggal', '>=', today())
            ->whereDate('tanggal', '<=', today()->addDays(6))
            ->whereIn('status', Konsultasi::AKTIF)
            ->get(['tanggal'])
            ->groupBy(fn ($k) => $k->tanggal->toDateString())
            ->map->count();
        $pekan = collect(range(0, 6))->map(fn ($i) => [
            'tanggal' => today()->addDays($i),
            'jumlah' => $perTanggal[today()->addDays($i)->toDateString()] ?? 0,
        ]);

        return view('dokter.index', [
            'dokter' => $dokter,
            'hari' => $hari,
            'hariIniSaja' => $hari->isToday(),
            'pekan' => $pekan,
            'hariIni' => $hariIni,
            'ringkasan' => [
                'terjadwal' => $hariIni->where('status', 'terjadwal')->count(),
                'check_in' => $hariIni->where('status', 'check_in')->count(),
                'dalam_konsultasi' => $hariIni->where('status', 'dalam_konsultasi')->count(),
                'selesai' => $hariIni->where('status', 'selesai')->count(),
            ],
        ]);
    }

    // Klik badge status di antrean hari ini: maju satu langkah (terjadwal -> check-in -> konsultasi -> selesai).
    public function majukan(Request $request, Konsultasi $konsultasi)
    {
        $this->milikDokter($request, $konsultasi);
        abort_unless($konsultasi->tanggal->isToday(), 404);

        $this->layanan->majukanStatusDokter($konsultasi);

        return back()->with('success', 'Status '.$konsultasi->user?->name.' diubah menjadi '.mb_strtolower($konsultasi->fresh()->statusLabel()).'.');
    }

    // Memanggil pasien check-in dengan nomor antrean terkecil.
    public function panggilBerikutnya(Request $request)
    {
        $k = $this->layanan->panggilBerikutnya($this->dokter($request));

        return redirect()->route('dokter.konsultasi', $k)
            ->with('success', 'Memanggil '.$k->user?->name.' (antrean '.($k->antrean?->label ?? '-').').');
    }

    public function jadwal(Request $request)
    {
        $dokter = $this->dokter($request);

        return view('dokter.jadwal', [
            'dokter' => $dokter,
            'aturan' => $dokter->jadwalPraktik()->orderBy('hari')->orderBy('jam_mulai')->get(),
            'libur' => $dokter->libur()->whereDate('tanggal', '>=', today())->orderBy('tanggal')->get(),
            'hari' => JadwalDokter::HARI,
        ]);
    }

    public function simpanJadwal(Request $request)
    {
        $dokter = $this->dokter($request);
        $data = $this->dataJadwal($request);

        if ($salah = $this->rentangSalah($data)) {
            return back()->withErrors($salah)->withInput();
        }
        if ($b = $this->jadwalSvc->bentrok($dokter, (int) $data['hari'], $data['jam_mulai'], $data['jam_selesai'])) {
            return back()->withErrors(['jam_mulai' => $this->pesanBentrok($b)])->withInput();
        }

        $dokter->jadwalPraktik()->create($data + ['aktif' => true]);

        return back()->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function ubahJadwal(Request $request, JadwalDokter $jadwal)
    {
        $this->milikJadwal($request, $jadwal);

        return view('dokter.jadwal-ubah', ['jadwal' => $jadwal, 'hari' => JadwalDokter::HARI]);
    }

    public function perbaruiJadwal(Request $request, JadwalDokter $jadwal)
    {
        $this->milikJadwal($request, $jadwal);
        $dokter = $this->dokter($request);
        $data = $this->dataJadwal($request);
        $request->validate(['mode' => ['nullable', 'in:tetap,batalkan']]);

        $formUbah = redirect()->route('dokter.jadwal.ubah', $jadwal);
        if ($salah = $this->rentangSalah($data)) {
            return $formUbah->withErrors($salah)->withInput();
        }
        if ($b = $this->jadwalSvc->bentrok($dokter, (int) $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $jadwal->id)) {
            return $formUbah->withErrors(['jam_mulai' => $this->pesanBentrok($b)])->withInput();
        }

        // Janji yang tidak lagi tertampung rentang baru: dokter memutuskan tetap dipertahankan atau dibatalkan.
        $terdampak = $this->jadwalSvc->janjiTerdampak($jadwal, $data);
        if ($terdampak->isNotEmpty() && ! $request->boolean('konfirmasi')) {
            return view('dokter.konfirmasi-dampak', [
                'judul' => 'Konfirmasi perubahan jadwal',
                'intro' => 'Perubahan ini membuat janji di bawah berada di luar jadwal baru.',
                'janji' => $terdampak,
                'aksi' => route('dokter.jadwal.perbarui', $jadwal),
                'method' => 'PUT',
                'hidden' => $data,
                'pilihan' => [
                    ['nilai' => 'tetap', 'label' => 'Pertahankan janji yang sudah ada', 'keterangan' => 'Pemesanan baru mengikuti jadwal baru. Pasien tetap dilayani pada jam yang sudah dipesan.'],
                    ['nilai' => 'batalkan', 'label' => 'Batalkan janji yang terdampak', 'keterangan' => 'Pasien diberi tahu dan dapat memilih jadwal ulang atau dokter lain.'],
                ],
                'tombol' => 'Simpan perubahan jadwal',
                'batal' => route('dokter.jadwal'),
            ]);
        }

        $batal = 0;
        DB::transaction(function () use ($jadwal, $data, $terdampak, $request, &$batal) {
            $jadwal->update($data);
            if ($terdampak->isNotEmpty() && $request->input('mode') === 'batalkan') {
                $batal = $this->jadwalSvc->batalkanJanji($terdampak, 'Jadwal praktik dokter berubah');
            }
        });

        return redirect()->route('dokter.jadwal')->with('success', 'Jadwal praktik diperbarui.'.($batal ? " {$batal} janji dibatalkan dan pasien sudah diberi tahu." : ''));
    }

    // Menutup atau membuka satu jadwal. Menutup tidak menghapus apa pun; janji yang sudah ada tetap berlaku
    // kecuali dokter memilih membatalkannya.
    public function toggleJadwal(Request $request, JadwalDokter $jadwal)
    {
        $this->milikJadwal($request, $jadwal);
        $dokter = $this->dokter($request);

        if (! $jadwal->aktif) {
            if ($b = $this->jadwalSvc->bentrok($dokter, (int) $jadwal->hari, $jadwal->jamMulai(), $jadwal->jamSelesai(), $jadwal->id, true)) {
                return redirect()->route('dokter.jadwal')->withErrors(['jadwal' => 'Jadwal ini bertabrakan dengan jadwal aktif lain. '.$this->pesanBentrok($b)]);
            }
            $jadwal->update(['aktif' => true]);

            return redirect()->route('dokter.jadwal')->with('success', 'Jadwal dibuka kembali untuk pemesanan.');
        }

        $request->validate(['mode' => ['nullable', 'in:tetap,batalkan']]);
        $terdampak = $this->jadwalSvc->janjiTerdampak($jadwal);

        if ($terdampak->isNotEmpty() && ! $request->boolean('konfirmasi')) {
            return view('dokter.konfirmasi-dampak', [
                'judul' => 'Konfirmasi menutup jadwal',
                'intro' => 'Jadwal '.$jadwal->namaHari().' '.$jadwal->rentang().' masih punya janji aktif.',
                'janji' => $terdampak,
                'aksi' => route('dokter.jadwal.toggle', $jadwal),
                'method' => 'PATCH',
                'hidden' => [],
                'pilihan' => [
                    ['nilai' => 'tetap', 'label' => 'Tutup untuk pemesanan baru, janji yang sudah ada tetap berlaku', 'keterangan' => 'Pasien yang sudah memesan tetap dilayani.'],
                    ['nilai' => 'batalkan', 'label' => 'Batalkan juga janji yang sudah ada', 'keterangan' => 'Pasien diberi tahu dan dapat memilih jadwal ulang atau dokter lain.'],
                ],
                'tombol' => 'Tutup jadwal',
                'batal' => route('dokter.jadwal'),
            ]);
        }

        $batal = 0;
        DB::transaction(function () use ($jadwal, $terdampak, $request, &$batal) {
            $jadwal->update(['aktif' => false]);
            if ($terdampak->isNotEmpty() && $request->input('mode') === 'batalkan') {
                $batal = $this->jadwalSvc->batalkanJanji($terdampak, 'Jadwal praktik dokter ditutup');
            }
        });

        return redirect()->route('dokter.jadwal')->with('success', 'Jadwal ditutup untuk pemesanan baru.'.($batal ? " {$batal} janji dibatalkan dan pasien sudah diberi tahu." : ''));
    }

    public function hapusJadwal(Request $request, JadwalDokter $jadwal)
    {
        $this->milikJadwal($request, $jadwal);

        $terdampak = $this->jadwalSvc->janjiTerdampak($jadwal);
        if ($terdampak->isNotEmpty()) {
            return back()->withErrors(['jadwal' => 'Jadwal ini masih punya '.$terdampak->count().' janji aktif. Tutup jadwal (pilih mempertahankan atau membatalkan janji) terlebih dahulu.']);
        }

        $jadwal->delete();

        return back()->with('success', 'Jadwal praktik dihapus.');
    }

    // Saklar "terima janji baru": menjeda pemesanan tanpa menghapus jadwal. Janji yang sudah ada tidak berubah.
    public function toggleTerimaJanji(Request $request)
    {
        $dokter = $this->dokter($request);
        $baru = ! $dokter->menerima_janji;
        $dokter->update(['menerima_janji' => $baru]);

        return back()->with('success', $baru
            ? 'Pemesanan baru dibuka kembali.'
            : 'Pemesanan baru dijeda. Janji yang sudah ada tetap berlaku.');
    }

    // Langkah 1 libur: tampilkan janji yang terdampak sebelum apa pun disimpan.
    public function konfirmasiLibur(Request $request)
    {
        $dokter = $this->dokter($request);
        $d = $this->dataLibur($request);
        $terdampak = $this->jadwalSvc->janjiTerdampakLibur($dokter, $d['tanggal'], $d['jam_mulai'], $d['jam_selesai']);

        $rentang = $d['dari'] === $d['sampai']
            ? Carbon::parse($d['dari'])->translatedFormat('d F Y')
            : Carbon::parse($d['dari'])->translatedFormat('d F Y').' sampai '.Carbon::parse($d['sampai'])->translatedFormat('d F Y');

        return view('dokter.konfirmasi-dampak', [
            'judul' => 'Konfirmasi libur',
            'intro' => 'Libur '.$rentang.($d['jam_mulai'] ? ' pukul '.$d['jam_mulai'].'–'.$d['jam_selesai'] : ' (seharian)').' akan disimpan.',
            'janji' => $terdampak,
            'aksi' => route('dokter.libur.simpan'),
            'method' => 'POST',
            'hidden' => [
                'tanggal' => $d['dari'],
                'tanggal_sampai' => $d['sampai'],
                'jam_mulai' => $d['jam_mulai'],
                'jam_selesai' => $d['jam_selesai'],
                'seharian' => $d['seharian'] ? '1' : '',
                'alasan' => $d['alasan'],
            ],
            'pilihan' => [
                ['nilai' => 'batalkan', 'label' => 'Batalkan janji yang terdampak', 'keterangan' => 'Pasien diberi tahu dan dapat memilih jadwal ulang atau dokter lain.'],
                ['nilai' => 'tutup_kosong', 'label' => 'Tutup slot kosong saja, janji yang sudah ada dibiarkan', 'keterangan' => 'Pasien yang sudah memesan tetap dilayani pada jam yang dipesan.'],
            ],
            'tombol' => 'Simpan libur',
            'batal' => route('dokter.jadwal'),
        ]);
    }

    // Langkah 2 libur: simpan semua tanggal dalam rentang, lalu terapkan pilihan terhadap janji terdampak.
    public function simpanLibur(Request $request)
    {
        $dokter = $this->dokter($request);
        $d = $this->dataLibur($request);
        $mode = $request->validate(['mode' => ['nullable', 'in:batalkan,tutup_kosong']])['mode'] ?? 'batalkan';

        $hasil = $this->jadwalSvc->simpanLibur($dokter, $d['tanggal'], $d['jam_mulai'], $d['jam_selesai'], $d['alasan'], $mode);

        $pesan = $hasil['libur'].' hari libur disimpan.';
        if ($mode === 'batalkan') {
            $pesan .= ' '.$hasil['batal'].' janji terdampak dibatalkan dan pasien sudah diberi tahu untuk memilih jadwal ulang.';
        } else {
            $pesan .= ' Slot kosong ditutup; janji yang sudah ada tetap berlaku.';
        }

        return redirect()->route('dokter.jadwal')->with('success', $pesan);
    }

    public function hapusLibur(Request $request, JadwalLibur $libur)
    {
        abort_unless($libur->doctor_id === $request->user()->doctor_id, 404);
        $libur->delete();

        return back()->with('success', 'Jadwal libur dihapus. Konsultasi yang sudah dibatalkan tidak dipulihkan otomatis.');
    }

    public function konsultasi(Request $request, Konsultasi $konsultasi)
    {
        $this->milikDokter($request, $konsultasi);
        $konsultasi->load(['user', 'resep.items', 'antrean']);

        return view('dokter.konsultasi', [
            'k' => $konsultasi,
            'obatKatalog' => Medicine::orderBy('nama')->get(['id', 'nama']),
            'dokterLain' => $this->dokterPengganti($request->user()->dokter),
        ]);
    }

    public function status(Request $request, Konsultasi $konsultasi)
    {
        $this->milikDokter($request, $konsultasi);
        $data = $request->validate([
            'status' => ['required', 'in:dalam_konsultasi,selesai'],
            'catatan_dokter' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->layanan->ubahStatusDokter($konsultasi, $data['status'], $data['catatan_dokter'] ?? null);

        return back()->with('success', 'Status konsultasi diperbarui.');
    }

    // Pembatalan oleh dokter: alasan terstruktur, dan dokter lain yang disarankan (opsional).
    public function batal(Request $request, Konsultasi $konsultasi)
    {
        $this->milikDokter($request, $konsultasi);
        $dokter = $this->dokter($request);

        $data = $request->validate([
            'alasan_kode' => ['required', 'in:'.implode(',', array_keys(Konsultasi::ALASAN_BATAL))],
            'alasan' => ['nullable', 'string', 'max:200'],
            'doctor_rekomendasi_id' => ['nullable', 'string', 'exists:doctors,id'],
        ]);

        if ($data['alasan_kode'] === 'lainnya' && blank($data['alasan'] ?? null)) {
            throw ValidationException::withMessages(['alasan' => 'Tuliskan alasan pembatalan.']);
        }

        $rekomendasi = isset($data['doctor_rekomendasi_id']) ? (int) $data['doctor_rekomendasi_id'] : null;
        if ($rekomendasi !== null) {
            if ($rekomendasi === $dokter->id) {
                throw ValidationException::withMessages(['doctor_rekomendasi_id' => 'Pilih dokter lain sebagai rekomendasi.']);
            }
            $dipilih = Doctor::find($rekomendasi);
            if (! $dipilih || ! $dipilih->aktif || ! $dipilih->menerima_janji) {
                throw ValidationException::withMessages(['doctor_rekomendasi_id' => 'Dokter yang dipilih sedang tidak menerima janji.']);
            }
        }

        $this->layanan->batalkan($konsultasi, 'dokter', $data['alasan'] ?? null, $data['alasan_kode'], $rekomendasi);

        return redirect()->route('dokter.index')->with('success', 'Jadwal dibatalkan. Pasien akan diberi tahu dan dapat memilih jadwal ulang atau dokter lain.');
    }

    // Dokter lain yang aktif dan menerima janji. Yang satu bidang ditampilkan lebih dulu.
    private function dokterPengganti(Doctor $dokter)
    {
        return Doctor::where('aktif', true)
            ->where('menerima_janji', true)
            ->where('id', '!=', $dokter->id)
            ->orderByRaw('bidang = ? DESC', [$dokter->bidang])
            ->orderBy('nama')
            ->get(['id', 'nama', 'bidang', 'spesialis']);
    }

    public function simpanResep(Request $request, Konsultasi $konsultasi)
    {
        $this->milikDokter($request, $konsultasi);

        // Baris obat yang kosong diabaikan.
        $obat = array_values(array_filter($request->input('obat', []), fn ($o) => trim((string) ($o['nama'] ?? '')) !== ''));
        $request->merge(['obat' => $obat]);

        $data = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
            'obat' => ['required', 'array', 'min:1', 'max:15'],
            'obat.*.nama' => ['required', 'string', 'max:120', 'regex:/\pL/u'],
            'obat.*.dosis' => ['required', 'string', 'max:60'],
            'obat.*.aturan' => ['required', 'string', 'max:190'],
            'obat.*.jumlah' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $resep = $this->resep->terbitkan($konsultasi, $data['obat'], $data['catatan'] ?? null, $request->boolean('teruskan'));

        return redirect()->route('dokter.konsultasi', $konsultasi)
            ->with('success', 'Resep '.$resep->kode.' berhasil diterbitkan.'.($resep->status === 'diteruskan_apotek' ? ' Diteruskan ke apotek.' : ''));
    }

    // Atur slot per tanggal: lihat semua slot satu hari, tutup atau buka tiap slot, dan tambah jam praktik khusus tanggal itu.
    public function slot(Request $request)
    {
        $dokter = $this->dokter($request);
        $tanggal = $this->tanggalSlot($request->query('tanggal'));

        $hari = collect(range(0, SlotService::HARI_BOOKING))->map(function ($i) use ($dokter) {
            $tgl = today()->addDays($i);

            return ['tanggal' => $tgl, 'kosong' => collect($this->slot->slot($dokter, $tgl, true))->where('status', 'kosong')->count()];
        });

        // Slot yang ditutup satuan (jam libur sama persis dengan slot) bisa dibuka lagi dengan satu klik.
        $penutup = [];
        foreach ($dokter->libur()->whereDate('tanggal', $tanggal)->get() as $l) {
            if ($l->jamMulai() && $l->jamSelesai()) {
                $penutup[$l->jamMulai().'-'.$l->jamSelesai()] = $l->id;
            }
        }
        $slot = array_map(fn ($s) => $s + ['libur_id' => $penutup[$s['jam'].'-'.$s['selesai']] ?? null], $this->slot->slot($dokter, $tanggal, true));

        return view('dokter.slot', [
            'dokter' => $dokter,
            'tanggal' => $tanggal,
            'hari' => $hari,
            'slot' => $slot,
            'durasi' => $this->durasiDokter($dokter),
            'khusus' => $dokter->jadwalKhusus()->whereDate('tanggal', $tanggal)->orderBy('jam_mulai')->get(),
        ]);
    }

    public function tutupSlot(Request $request)
    {
        $dokter = $this->dokter($request);
        $data = $request->validate(['tanggal' => ['required', 'date_format:Y-m-d'], 'jam' => ['required', 'date_format:H:i']]);
        $kembali = redirect()->route('dokter.slot', ['tanggal' => $data['tanggal']]);

        $slot = collect($this->slot->slot($dokter, Carbon::createFromFormat('Y-m-d', $data['tanggal'])->startOfDay(), true))->firstWhere('jam', $data['jam']);
        if (! $slot) {
            return $kembali->withErrors(['slot' => 'Slot tidak ditemukan atau waktunya sudah lewat.']);
        }
        if ($slot['status'] === 'terisi') {
            return $kembali->withErrors(['slot' => 'Slot '.$slot['jam'].' sudah dipesan pasien. Batalkan atau jadwal ulang konsultasinya dari antrean terlebih dahulu.']);
        }
        if ($slot['status'] === 'ditutup') {
            return $kembali->with('success', 'Slot '.$slot['jam'].' sudah dalam keadaan tertutup.');
        }

        JadwalLibur::create([
            'doctor_id' => $dokter->id, 'tanggal' => $data['tanggal'],
            'jam_mulai' => $slot['jam'], 'jam_selesai' => $slot['selesai'], 'alasan' => 'Slot ditutup dokter',
        ]);

        return $kembali->with('success', 'Slot '.$slot['jam'].' ditutup. Pasien tidak bisa memilihnya lagi.');
    }

    public function bukaSlot(Request $request, JadwalLibur $libur)
    {
        abort_unless($libur->doctor_id === $request->user()->doctor_id && $libur->jamMulai() && $libur->jamSelesai(), 404);
        $tanggal = $libur->tanggal->format('Y-m-d');
        $jam = $libur->jamMulai();
        $libur->delete();

        return redirect()->route('dokter.slot', ['tanggal' => $tanggal])->with('success', 'Slot '.$jam.' dibuka kembali dan bisa dipesan pasien.');
    }

    public function tambahSlot(Request $request)
    {
        $dokter = $this->dokter($request);
        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
        ]);
        // Lama tiap pasien mengikuti durasi dokter, tidak diisi lagi di form.
        $data['durasi_menit'] = $this->durasiDokter($dokter);
        $kembali = redirect()->route('dokter.slot', ['tanggal' => $data['tanggal']])->withInput();
        $tgl = Carbon::createFromFormat('Y-m-d', $data['tanggal'])->startOfDay();

        if (! $this->slot->dalamRentang($tgl)) {
            return $kembali->withErrors(['tanggal' => 'Tanggal harus dalam '.SlotService::HARI_BOOKING.' hari ke depan.']);
        }
        if ($salah = $this->rentangSalah($data)) {
            return $kembali->withErrors($salah);
        }
        if ($b = $this->jadwalSvc->bentrok($dokter, $tgl->dayOfWeekIso, $data['jam_mulai'], $data['jam_selesai'], null, true)) {
            return $kembali->withErrors(['jam_mulai' => 'Jam ini sudah termasuk jadwal mingguan '.$b->namaHari().' '.$b->rentang().'. Pilih jam di luar jadwal itu.']);
        }

        $a = SlotService::menit($data['jam_mulai']);
        $z = SlotService::menit($data['jam_selesai']);
        foreach ($dokter->jadwalKhusus()->whereDate('tanggal', $tgl)->get() as $k) {
            if ($a < SlotService::menit($k->jamSelesai()) && $z > SlotService::menit($k->jamMulai())) {
                return $kembali->withErrors(['jam_mulai' => 'Jam ini bertabrakan dengan jam tambahan '.$k->rentang().' pada tanggal yang sama.']);
            }
        }

        $dokter->jadwalKhusus()->create($data);
        $jumlah = intdiv($z - $a, (int) $data['durasi_menit']);

        return redirect()->route('dokter.slot', ['tanggal' => $data['tanggal']])
            ->with('success', 'Jam praktik tambahan ditambahkan: '.$jumlah.' slot baru pada '.$tgl->translatedFormat('d F Y').'.');
    }

    public function hapusSlotTambahan(Request $request, JadwalKhusus $khusus)
    {
        abort_unless($khusus->doctor_id === $request->user()->doctor_id, 404);
        $kembali = redirect()->route('dokter.slot', ['tanggal' => $khusus->tanggal->format('Y-m-d')]);

        $a = SlotService::menit($khusus->jamMulai());
        $z = SlotService::menit($khusus->jamSelesai());
        $adaJanji = Konsultasi::where('doctor_id', $khusus->doctor_id)
            ->whereDate('tanggal', $khusus->tanggal)
            ->whereIn('status', Konsultasi::AKTIF)
            ->get()
            ->contains(fn ($k) => SlotService::menit($k->jamMulai()) < $z && SlotService::menit($k->jamSelesai()) > $a);
        if ($adaJanji) {
            return $kembali->withErrors(['slot' => 'Jam tambahan ini masih punya janji aktif. Batalkan atau jadwal ulang konsultasinya dulu.']);
        }

        $khusus->delete();

        return $kembali->with('success', 'Jam praktik tambahan dihapus.');
    }

    private function durasiDokter(Doctor $dokter): int
    {
        $d = (int) $dokter->durasi_menit;

        return in_array($d, [15, 20, 30, 45, 60], true) ? $d : 30;
    }

    private function tanggalSlot(?string $teks): Carbon
    {
        try {
            $t = Carbon::createFromFormat('Y-m-d', (string) $teks)->startOfDay();
        } catch (\Throwable) {
            $t = today();
        }

        return $this->slot->dalamRentang($t) ? $t : today();
    }

    private function milikJadwal(Request $request, JadwalDokter $jadwal): void
    {
        abort_unless($jadwal->doctor_id === $request->user()->doctor_id, 404);
    }

    private function dataJadwal(Request $request): array
    {
        return $request->validate([
            'hari' => ['required', 'integer', 'between:1,7'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'durasi_menit' => ['required', 'integer', 'in:15,20,30,45,60'],
        ]);
    }

    // Jam selesai harus setelah jam mulai dan cukup untuk minimal satu pasien.
    private function rentangSalah(array $data): ?array
    {
        $selisih = SlotService::menit($data['jam_selesai']) - SlotService::menit($data['jam_mulai']);
        if ($selisih <= 0) {
            return ['jam_selesai' => 'Jam selesai harus setelah jam mulai.'];
        }
        if ($selisih < $data['durasi_menit']) {
            return ['jam_selesai' => 'Rentang jam terlalu pendek untuk durasi konsultasi yang dipilih.'];
        }

        return null;
    }

    private function pesanBentrok(JadwalDokter $b): string
    {
        return 'Jam ini bertabrakan dengan jadwal '.$b->namaHari().' '.$b->rentang().'. Ubah jam atau ubah jadwal yang sudah ada.';
    }

    // Validasi bersama untuk langkah konfirmasi dan simpan libur. Hasil: tanggal (daftar Y-m-d), dari, sampai, jam, alasan.
    private function dataLibur(Request $request): array
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'tanggal_sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tanggal'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i'],
            'alasan' => ['nullable', 'string', 'max:150'],
        ]);

        $seharian = $request->boolean('seharian');
        if (! $seharian && (empty($data['jam_mulai']) || empty($data['jam_selesai']) || $data['jam_selesai'] <= $data['jam_mulai'])) {
            throw ValidationException::withMessages(['jam_mulai' => 'Isi rentang jam libur dengan benar, atau pilih "seharian".']);
        }

        $sampai = $data['tanggal_sampai'] ?? $data['tanggal'];

        return [
            'tanggal' => $this->jadwalSvc->rentangTanggal($data['tanggal'], $sampai),
            'dari' => $data['tanggal'],
            'sampai' => $sampai,
            'jam_mulai' => $seharian ? null : $data['jam_mulai'],
            'jam_selesai' => $seharian ? null : $data['jam_selesai'],
            'alasan' => $data['alasan'] ?? null,
            'seharian' => $seharian,
        ];
    }
}
