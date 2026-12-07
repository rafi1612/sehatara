<?php

namespace App\Services;

use App\Models\Antrean;
use App\Models\Doctor;
use App\Models\JadwalLibur;
use App\Models\Konsultasi;
use App\Models\User;
use App\Notifications\PerubahanStatus;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Seluruh aturan pemesanan, pembatalan, check-in, dan perubahan status konsultasi.
class KonsultasiService
{
    // Alur status yang diubah dokter: status saat ini => status berikutnya.
    private const ALUR_DOKTER = ['check_in' => 'dalam_konsultasi', 'dalam_konsultasi' => 'selesai'];

    // Check-in dibuka sekian menit sebelum jadwal dan ditutup saat jadwal berakhir.
    public const CHECK_IN_SEBELUM_MENIT = 60;

    public function __construct(private SlotService $slot, private AntreanService $antrean) {}

    public function pesan(User $pasien, Doctor $dokter, Carbon $tanggal, string $jam, ?string $keluhan = null, ?Konsultasi $asal = null): Konsultasi
    {
        if (! $dokter->aktif) {
            throw ValidationException::withMessages(['jam' => 'Dokter ini sedang tidak membuka praktik.']);
        }
        if (! $this->slot->dalamRentang($tanggal)) {
            throw ValidationException::withMessages(['tanggal' => 'Tanggal berada di luar batas pemesanan.']);
        }

        $jam = substr($jam, 0, 5);

        $k = DB::transaction(function () use ($pasien, $dokter, $tanggal, $jam, $keluhan, $asal) {
            // Baris dokter dikunci agar pemesanan untuk dokter yang sama diproses bergantian. Tanpa ini, dua janji
            // dengan jam mulai berbeda tetapi saling tumpang tindih (durasi berbeda) bisa lolos bersamaan.
            $dok = Doctor::whereKey($dokter->id)->lockForUpdate()->first() ?? $dokter;

            // Jam selesai mengikuti durasi jadwal tempat slot ini berada.
            $slot = $this->slot->pastikanKosong($dok, $tanggal, $jam);

            $sudahAda = Konsultasi::where('user_id', $pasien->id)
                ->whereDate('tanggal', $tanggal)
                ->where('jam_mulai', $jam.':00')
                ->whereIn('status', Konsultasi::AKTIF)
                ->exists();
            if ($sudahAda) {
                throw ValidationException::withMessages(['jam' => 'Anda sudah memiliki konsultasi pada tanggal dan jam tersebut.']);
            }

            try {
                // Unique index pada slot_kunci tetap menjadi penjaga terakhir bila dua pasien memesan jam yang sama.
                return Konsultasi::create([
                    'kode' => Konsultasi::kodeBaru(),
                    'user_id' => $pasien->id,
                    'doctor_id' => $dokter->id,
                    'tanggal' => $tanggal->toDateString(),
                    'jam_mulai' => $jam.':00',
                    'jam_selesai' => $slot['selesai'].':00',
                    'status' => 'terjadwal',
                    'slot_kunci' => $dokter->id.'|'.$tanggal->toDateString().' '.$jam,
                    'qr_token' => Konsultasi::tokenBaru(),
                    'keluhan' => $keluhan ?: null,
                    'jadwal_ulang_dari_id' => $asal?->id,
                ]);
            } catch (QueryException $e) {
                if (($e->errorInfo[1] ?? null) === 1062) {
                    throw ValidationException::withMessages(['jam' => 'Maaf, jadwal ini baru saja dipesan orang lain. Silakan pilih jam lain.']);
                }
                throw $e;
            }
        });

        $tgl = $tanggal->translatedFormat('l, d F Y');
        $pasien->notify(new PerubahanStatus(
            $asal ? 'Jadwal ulang dikonfirmasi' : 'Konsultasi berhasil dipesan',
            "Konsultasi {$k->kode} dengan {$dokter->nama} pada {$tgl} pukul {$jam} sudah terjadwal. Tunjukkan QR Code saat tiba di klinik.",
            route('akun.konsultasi', $k),
            'sukses'
        ));
        $this->beritahuDokter($dokter, 'Jadwal konsultasi baru', "{$pasien->name} memesan konsultasi {$k->kode} pada {$tgl} pukul {$jam}.", route('dokter.konsultasi', $k));
        $this->beritahuPetugas($asal ? 'Jadwal ulang baru' : 'Jadwal konsultasi baru', "{$pasien->name} memesan konsultasi dengan {$dokter->nama} pada {$tgl} pukul {$jam} (kode {$k->kode}).", route('petugas.index'));

        return $k;
    }

    /** Batas waktu pembatalan oleh pasien dalam menit (dari config). */
    public function batasBatalPasienMenit(): int
    {
        return (int) config('sehatku.janji.batas_batal_pasien_menit', 120);
    }

    /** Batas pembatalan oleh pasien untuk satu janji: sekian menit sebelum jadwal. */
    public function batasBatalPasien(Konsultasi $k): Carbon
    {
        return $k->waktuMulai()->subMinutes($this->batasBatalPasienMenit());
    }

    /** Pasien masih boleh membatalkan: janji masih terjadwal dan belum melewati batas. */
    public function bisaDibatalkanPasien(Konsultasi $k): bool
    {
        return $k->status === 'terjadwal' && now()->lt($this->batasBatalPasien($k));
    }

    /**
     * Pembatalan oleh pasien, dokter, atau admin. Slot langsung dilepas agar bisa dipesan orang lain.
     * $kode: alasan terstruktur dari dokter (berhalangan | di_luar_keahlian | lainnya).
     * $rekomendasiId: dokter lain yang disarankan dokter (opsional, hanya untuk pembatalan oleh dokter).
     */
    public function batalkan(Konsultasi $k, string $oleh, ?string $alasan = null, ?string $kode = null, ?string $rekomendasiId = null): void
    {
        DB::transaction(function () use ($k, $oleh, $alasan, $kode, $rekomendasiId) {
            // Diperiksa ulang di dalam kunci: pembatalan ganda atau bersamaan dengan check-in tidak boleh lolos.
            $terkunci = Konsultasi::whereKey($k->id)->lockForUpdate()->firstOrFail();

            if (! $terkunci->isAktif()) {
                throw ValidationException::withMessages(['status' => 'Konsultasi ini sudah tidak aktif.']);
            }
            if ($terkunci->status === 'dalam_konsultasi') {
                throw ValidationException::withMessages(['status' => 'Konsultasi yang sedang berjalan tidak dapat dibatalkan. Selesaikan pemeriksaan terlebih dahulu.']);
            }
            if ($oleh === 'pasien') {
                if ($terkunci->status !== 'terjadwal') {
                    throw ValidationException::withMessages(['status' => 'Konsultasi yang sudah check-in tidak dapat dibatalkan. Silakan hubungi petugas.']);
                }
                if (! $this->bisaDibatalkanPasien($terkunci)) {
                    throw ValidationException::withMessages(['status' => 'Pembatalan hanya dapat dilakukan sampai pukul '.$this->batasBatalPasien($terkunci)->format('H:i').', sebelum jadwal. Silakan hubungi petugas.']);
                }
            }

            $terkunci->update([
                'status' => $oleh === 'pasien' ? 'batal_pasien' : 'batal_dokter',
                'slot_kunci' => null,
                'alasan_batal' => $this->teksAlasan($oleh === 'dokter' ? $kode : null, $alasan),
                'alasan_kode' => $oleh === 'dokter' ? $kode : null,
                'doctor_rekomendasi_id' => $oleh === 'dokter' ? $rekomendasiId : null,
                'dibatalkan_oleh' => $oleh,
            ]);
            Antrean::where('konsultasi_id', $terkunci->id)->where('status', 'menunggu')->update(['status' => 'dilewati']);
        });

        $k->refresh()->load(['user', 'doctor', 'rekomendasi']);
        $tgl = $k->tanggal->translatedFormat('d F Y');

        if ($oleh === 'pasien') {
            $this->beritahuDokter($k->doctor, 'Pasien membatalkan konsultasi', "Konsultasi {$k->kode} pada {$tgl} pukul {$k->jamMulai()} dibatalkan oleh pasien.", route('dokter.index'));
            $this->beritahuPetugas('Pasien membatalkan konsultasi', "Konsultasi {$k->kode} dengan {$k->doctor->nama} pada {$tgl} pukul {$k->jamMulai()} dibatalkan oleh pasien.", route('petugas.index'));

            return;
        }

        $siapa = $oleh === 'admin' ? 'admin SehatKu' : 'dokter';
        $teks = "Konsultasi {$k->kode} dengan {$k->doctor->nama} pada {$tgl} pukul {$k->jamMulai()} dibatalkan oleh {$siapa}.";
        if ($k->alasan_batal) {
            $teks .= " Alasan: {$k->alasan_batal}.";
        }
        if ($k->rekomendasi) {
            $teks .= " Dokter yang disarankan: {$k->rekomendasi->nama} ({$k->rekomendasi->namaBidang()}).";
        }
        $teks .= ' Anda dapat memilih jadwal ulang melalui tautan ini, termasuk dokter lain.';

        $k->user?->notify(new PerubahanStatus('Jadwal konsultasi dibatalkan', $teks, route('akun.jadwal-ulang', $k), 'peringatan'));

        if ($oleh === 'admin') {
            $this->beritahuDokter($k->doctor, 'Konsultasi dibatalkan admin', "Konsultasi {$k->kode} pada {$tgl} pukul {$k->jamMulai()} dibatalkan admin.", route('dokter.index'));
        }
    }

    // Saat dokter menambahkan libur, semua konsultasi yang jatuh di rentang itu dibatalkan otomatis.
    public function batalkanTerdampakLibur(JadwalLibur $libur, string $oleh): int
    {
        $q = Konsultasi::where('doctor_id', $libur->doctor_id)
            ->whereDate('tanggal', $libur->tanggal)
            ->whereIn('status', ['terjadwal', 'check_in']);

        if ($libur->jam_mulai && $libur->jam_selesai) {
            $q->where('jam_mulai', '<', $libur->jam_selesai)->where('jam_selesai', '>', $libur->jam_mulai);
        }

        $daftar = $q->get();
        foreach ($daftar as $k) {
            $this->batalkan($k, $oleh, $libur->alasan, 'berhalangan');
        }

        return $daftar->count();
    }

    // Pasien memilih jadwal baru setelah dibatalkan. Jadwal lama ditandai "dijadwal ulang".
    public function jadwalUlang(Konsultasi $lama, Doctor $dokter, Carbon $tanggal, string $jam): Konsultasi
    {
        return DB::transaction(function () use ($lama, $dokter, $tanggal, $jam) {
            // Baris asal dikunci agar klik ganda pada "Konfirmasi jadwal baru" tidak membuat dua jadwal.
            $terkunci = Konsultasi::whereKey($lama->id)->lockForUpdate()->firstOrFail();
            if ($terkunci->status !== 'batal_dokter') {
                throw ValidationException::withMessages(['status' => 'Hanya konsultasi yang dibatalkan dokter yang dapat dijadwal ulang.']);
            }
            if ($terkunci->ulang()->exists()) {
                throw ValidationException::withMessages(['status' => 'Konsultasi ini sudah dijadwal ulang.']);
            }

            $baru = $this->pesan($lama->user, $dokter, $tanggal, $jam, $lama->keluhan, $lama);
            $terkunci->update(['status' => 'dijadwal_ulang']);

            return $baru;
        });
    }

    public function checkIn(Konsultasi $k, bool $olehDokter = false, bool $tanpaJendela = false): Antrean
    {
        if ($k->status !== 'terjadwal') {
            throw ValidationException::withMessages(['qr' => 'Konsultasi ini sudah check-in atau tidak aktif.']);
        }
        // Petugas loket ($tanpaJendela) boleh check-in kapan saja, termasuk sebelum jam dan tanggal konsultasi.
        // Yang ditolak hanya janji pada tanggal yang sudah lewat.
        if ($tanpaJendela) {
            if ($k->tanggal->lt(today())) {
                throw ValidationException::withMessages(['qr' => 'Tanggal konsultasi ini sudah lewat.']);
            }
        } elseif (! $k->tanggal->isToday()) {
            throw ValidationException::withMessages(['qr' => 'Check-in hanya dapat dilakukan pada tanggal konsultasi.']);
        }

        // Jendela waktu hanya berlaku untuk check-in mandiri. Dokter boleh mencatat check-in kapan saja pada hari itu.
        if (! $olehDokter && ! $tanpaJendela) {
            $sekarang = now();
            if ($sekarang->lt($k->waktuMulai()->subMinutes(self::CHECK_IN_SEBELUM_MENIT))) {
                throw ValidationException::withMessages(['qr' => 'Check-in dibuka '.self::CHECK_IN_SEBELUM_MENIT.' menit sebelum jadwal.']);
            }
            if ($sekarang->gt($k->waktuSelesai())) {
                throw ValidationException::withMessages(['qr' => 'Jadwal konsultasi ini sudah lewat.']);
            }
        }

        $k->load(['user', 'doctor']);

        $antrean = DB::transaction(function () use ($k) {
            // Status diperiksa ulang di dalam kunci. Check-in mandiri dan admin yang bersamaan tidak boleh
            // menghasilkan dua nomor antrean untuk satu konsultasi.
            $terkunci = Konsultasi::whereKey($k->id)->lockForUpdate()->firstOrFail();
            if ($terkunci->status !== 'terjadwal') {
                throw ValidationException::withMessages(['qr' => 'Konsultasi ini sudah check-in atau tidak aktif.']);
            }

            $antrean = $this->antrean->ambil(Antrean::loketDokter($k->doctor_id), 'K', $k->tanggal, ['konsultasi_id' => $k->id]);
            $terkunci->update(['status' => 'check_in', 'check_in_at' => now()]);

            return $antrean;
        });

        $k->refresh()->load(['user', 'doctor']);

        $k->user?->notify(new PerubahanStatus(
            'Check-in berhasil',
            "Nomor antrean konsultasi Anda {$antrean->label}. Silakan menunggu di ruang tunggu.",
            route('akun.konsultasi', $k),
            'sukses'
        ));
        $this->beritahuDokter($k->doctor, 'Pasien sudah check-in', "{$k->user?->name} check-in dengan nomor antrean {$antrean->label}.", route('dokter.index'));

        return $antrean;
    }

    /**
     * Dokter menekan badge status di antrean hari ini: terjadwal -> check-in -> sedang konsultasi -> selesai.
     * Setiap klik maju satu langkah. Hasil: status baru.
     */
    public function majukanStatusDokter(Konsultasi $k): string
    {
        $k->refresh();

        if ($k->status === 'terjadwal') {
            $this->checkIn($k, true);

            return 'check_in';
        }

        $baru = self::ALUR_DOKTER[$k->status] ?? null;
        if ($baru === null) {
            throw ValidationException::withMessages(['status' => 'Status ini tidak dapat diubah lagi.']);
        }
        $this->ubahStatusDokter($k, $baru);

        return $baru;
    }

    public function ubahStatusDokter(Konsultasi $k, string $baru, ?string $catatan = null): void
    {
        DB::transaction(function () use ($k, $baru, $catatan) {
            $terkunci = Konsultasi::whereKey($k->id)->lockForUpdate()->firstOrFail();
            if ((self::ALUR_DOKTER[$terkunci->status] ?? null) !== $baru) {
                throw ValidationException::withMessages(['status' => 'Perubahan status tidak sesuai alurnya.']);
            }

            // Satu dokter hanya menangani satu konsultasi berjalan pada satu waktu.
            if ($baru === 'dalam_konsultasi') {
                $sedang = Konsultasi::where('doctor_id', $terkunci->doctor_id)
                    ->whereDate('tanggal', $terkunci->tanggal)
                    ->where('status', 'dalam_konsultasi')
                    ->whereKeyNot($terkunci->id)
                    ->with('user')->first();
                if ($sedang) {
                    throw ValidationException::withMessages(['status' => 'Selesaikan dulu konsultasi '.$sedang->user?->name.' yang sedang berjalan sebelum memulai pasien berikutnya.']);
                }
            }

            $data = ['status' => $baru];
            if ($catatan !== null && $catatan !== '') {
                $data['catatan_dokter'] = $catatan;
            }
            if ($baru === 'dalam_konsultasi') {
                Antrean::where('konsultasi_id', $terkunci->id)->update(['status' => 'dipanggil']);
            }
            if ($baru === 'selesai') {
                $data['selesai_at'] = now();
                $data['slot_kunci'] = null;
                Antrean::where('konsultasi_id', $terkunci->id)->update(['status' => 'selesai']);
            }
            $terkunci->update($data);
        });

        $k->refresh()->loadMissing('user');
        if ($baru === 'selesai') {
            // Tagihan konsultasi dibuat setelah pemeriksaan selesai, sesuai tarif dokter.
            app(PembayaranService::class)->buatTagihan($k);
        }
        if ($baru === 'dalam_konsultasi') {
            $k->user?->notify(new PerubahanStatus('Giliran Anda', 'Dokter memanggil Anda untuk konsultasi.', route('akun.konsultasi', $k), 'info'));
        } else {
            $k->user?->notify(new PerubahanStatus('Konsultasi selesai', 'Terima kasih sudah berkonsultasi. Jika ada resep, resep muncul di akun Anda beserta nomor antrean obat.', route('akun.konsultasi', $k), 'sukses'));
        }
    }

    /**
     * Memanggil pasien check-in dengan nomor antrean terkecil. Pasien yang belum check-in tidak pernah dipanggil,
     * dan satu dokter hanya menangani satu konsultasi berjalan pada satu waktu.
     */
    public function panggilBerikutnya(Doctor $dokter): Konsultasi
    {
        $k = DB::transaction(function () use ($dokter) {
            // Baris dokter dikunci agar dua panggilan bersamaan tidak sama-sama lolos pemeriksaan "masih ada yang berjalan".
            Doctor::whereKey($dokter->id)->lockForUpdate()->first();

            $sedang = Konsultasi::where('doctor_id', $dokter->id)
                ->whereDate('tanggal', today())
                ->where('status', 'dalam_konsultasi')
                ->exists();
            if ($sedang) {
                throw ValidationException::withMessages(['status' => 'Selesaikan konsultasi yang sedang berjalan sebelum memanggil pasien berikutnya.']);
            }

            $antrean = Antrean::with('konsultasi.user')
                ->whereDate('tanggal', today())
                ->where('loket', Antrean::loketDokter($dokter->id))
                ->where('status', 'menunggu')
                ->whereHas('konsultasi', fn ($q) => $q->where('status', 'check_in'))
                ->orderBy('nomor')
                ->first();
            if (! $antrean) {
                throw ValidationException::withMessages(['status' => 'Belum ada pasien yang check-in.']);
            }

            $k = $antrean->konsultasi;
            $this->ubahStatusDokter($k, 'dalam_konsultasi');

            return $k;
        });

        return $k->fresh(['user', 'antrean']);
    }

    /**
     * Janji terjadwal yang jam selesainya sudah lewat dan belum check-in ditandai tidak hadir. Slot dilepas,
     * dan pasien diberi tahu. Hasil: jumlah janji yang diubah.
     */
    public function tandaiTidakHadir(): int
    {
        $kandidat = Konsultasi::with(['user', 'doctor'])
            ->where('status', 'terjadwal')
            ->whereDate('tanggal', '<=', today())
            ->get()
            ->filter(fn (Konsultasi $k) => $k->waktuSelesai()->lt(now()));

        $jumlah = 0;
        foreach ($kandidat as $k) {
            // Hanya baris yang masih terjadwal yang diubah. Menjalankan perintah dua kali tidak menghasilkan notifikasi ganda.
            $diubah = Konsultasi::whereKey($k->id)->where('status', 'terjadwal')->update([
                'status' => 'tidak_hadir',
                'slot_kunci' => null,
                'tidak_hadir_at' => now(),
            ]);
            if ($diubah === 0) {
                continue;
            }
            $jumlah++;

            $k->user?->notify(new PerubahanStatus(
                'Anda tidak hadir',
                "Konsultasi {$k->kode} dengan {$k->doctor->nama} pada ".$k->tanggal->translatedFormat('d F Y')." pukul {$k->jamMulai()} tercatat tidak hadir karena belum check-in hingga jadwal berakhir.",
                route('akun.konsultasi', $k),
                'peringatan'
            ));
        }

        return $jumlah;
    }

    /**
     * Pengingat satu jam sebelum jadwal. Setiap janji hanya diingatkan sekali (kolom pengingat_at).
     * Hasil: jumlah pengingat yang dikirim.
     */
    public function kirimPengingat(): int
    {
        $sekarang = now();
        $sampai = $sekarang->copy()->addMinutes((int) config('sehatku.janji.pengingat_menit', 60));

        $kandidat = Konsultasi::with(['user', 'doctor'])
            ->where('status', 'terjadwal')
            ->whereNull('pengingat_at')
            ->whereDate('tanggal', '>=', $sekarang->toDateString())
            ->whereDate('tanggal', '<=', $sampai->toDateString())
            ->get()
            ->filter(fn (Konsultasi $k) => $k->waktuMulai()->between($sekarang, $sampai));

        $jumlah = 0;
        foreach ($kandidat as $k) {
            $ditandai = Konsultasi::whereKey($k->id)->whereNull('pengingat_at')->update(['pengingat_at' => now()]);
            if ($ditandai === 0) {
                continue;
            }
            $jumlah++;

            $k->user?->notify(new PerubahanStatus(
                'Pengingat konsultasi',
                "Konsultasi {$k->kode} dengan {$k->doctor->nama} dimulai pukul {$k->jamMulai()}. Check-in dibuka 60 menit sebelum jadwal, dan Anda dapat check-in dengan memindai QR loket di klinik.",
                route('akun.konsultasi', $k),
                'info'
            ));
        }

        return $jumlah;
    }

    private function teksAlasan(?string $kode, ?string $alasan): ?string
    {
        $label = $kode ? (Konsultasi::ALASAN_BATAL[$kode] ?? null) : null;
        $alasan = $alasan !== null ? trim($alasan) : null;

        $teks = $label && $alasan ? $label.': '.$alasan : ($label ?: ($alasan ?: null));

        return $teks ? Str::limit($teks, 200, '') : null;
    }

    // Semua akun petugas menerima notifikasi pemesanan dan pembatalan, karena petugas melayani check-in di loket.
    private function beritahuPetugas(string $judul, string $pesan, string $url): void
    {
        $akun = User::where('role', 'petugas')->get();

        if ($akun->isEmpty()) {
            Log::warning("Notifikasi petugas tidak terkirim: belum ada akun petugas. Judul: {$judul}.");

            return;
        }

        foreach ($akun as $petugas) {
            $petugas->notify(new PerubahanStatus($judul, $pesan, $url, 'info'));
        }
    }

    private function beritahuDokter(?Doctor $dokter, string $judul, string $pesan, string $url): void
    {
        if (! $dokter) {
            return;
        }

        $akun = $dokter->akun;
        if (! $akun) {
            // Dokter tanpa akun login tidak punya kotak notifikasi. Admin perlu membuat akun di menu Dokter.
            Log::warning("Notifikasi dokter tidak terkirim: {$dokter->nama} belum memiliki akun login. Judul: {$judul}.");

            return;
        }

        $akun->notify(new PerubahanStatus($judul, $pesan, $url, 'info'));
    }
}
