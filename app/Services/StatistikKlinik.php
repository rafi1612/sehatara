<?php

namespace App\Services;

use App\Models\RiwayatJanji;

use App\Models\BidangDokter;
use App\Models\Doctor;
use App\Models\Konsultasi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Statistik kunjungan untuk Dasbor Admin. Hanya membaca data, tidak mengubah apa pun.
// "Berobat" berarti pasien benar-benar datang: sudah check-in, sedang konsultasi, atau selesai.
class StatistikKlinik
{
    public const PERIODE = [
        7 => '7 hari terakhir',
        30 => '30 hari terakhir',
        90 => '3 bulan terakhir',
        365 => '1 tahun terakhir',
    ];

    public const PERIODE_BAWAAN = 30;

    public const BEROBAT = ['check_in', 'dalam_konsultasi', 'selesai'];

    public static function periodeAman(mixed $nilai): int
    {
        $n = (int) $nilai;

        return array_key_exists($n, self::PERIODE) ? $n : self::PERIODE_BAWAAN;
    }

    // Sidik jari isi dasbor. Dipakai halaman untuk tahu kapan perlu memperbarui grafik tanpa muat ulang.
    public static function sidik(array $data): string
    {
        unset($data['diperbarui']);

        return md5(json_encode($data));
    }

    // ID dokter umum: bidang "umum", atau bidang yang berada di bawah jenis dokter bernama "umum".
    public function dokterUmumIds(): array
    {
        $bidang = BidangDokter::whereHas('jenis', fn ($q) => $q->where('slug', 'umum'))->pluck('slug')->all();
        $bidang[] = 'umum';

        return Doctor::whereIn('bidang', array_values(array_unique($bidang)))
            ->pluck('id')
            ->all();
    }

    public function ambil(int $periode): array
    {
        $periode = self::periodeAman($periode);
        $hariIni = Carbon::today();
        $mulai = $hariIni->copy()->subDays($periode - 1);
        $rentang = [$mulai->toDateString(), $hariIni->toDateString()];
        $umum = $this->dokterUmumIds();
        $umumSet = array_flip($umum);
        $tglHariIni = $hariIni->toDateString();

        // Kueri dasar untuk konsultasi yang sudah berobat pada rentang waktu.
        $berobat = fn () => DB::table('konsultasi')
            ->whereIn('status', self::BEROBAT)
            ->whereBetween('tanggal', $rentang);

        // Angka ringkas untuk kartu di atas.
        $janjiHariIni = DB::table('konsultasi')
            ->where('tanggal', $tglHariIni)
            ->whereNotIn('status', ['batal_pasien', 'batal_dokter', 'dijadwal_ulang'])
            ->count();
        $menunggu = DB::table('konsultasi')->where('tanggal', $tglHariIni)->where('status', 'check_in')->count();
        $selesaiHariIni = DB::table('konsultasi')->where('tanggal', $tglHariIni)->where('status', 'selesai')->count();
        $pasienUnik = (int) $berobat()->distinct()->count('user_id');

        // Janji yang akan datang: besok sampai 7 hari ke depan. Belum masuk statistik sebelum tanggalnya tiba.
        $akanDatang = (int) DB::table('konsultasi')
            ->where('status', 'terjadwal')
            ->whereBetween('tanggal', [now()->addDay()->toDateString(), now()->addDays(7)->toDateString()])
            ->count();

        // Sebaran status janji hari ini: dipakai untuk bagian "Hari ini" di dasbor.
        $hitungHariIni = DB::table('konsultasi')
            ->where('tanggal', $tglHariIni)
            ->select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');
        $statusHariIni = [
            'terjadwal' => (int) ($hitungHariIni['terjadwal'] ?? 0),
            'check_in' => (int) ($hitungHariIni['check_in'] ?? 0),
            'dalam_konsultasi' => (int) ($hitungHariIni['dalam_konsultasi'] ?? 0),
            'selesai' => (int) ($hitungHariIni['selesai'] ?? 0),
            'batal' => (int) (($hitungHariIni['batal_pasien'] ?? 0) + ($hitungHariIni['batal_dokter'] ?? 0)),
            'tidak_hadir' => (int) ($hitungHariIni['tidak_hadir'] ?? 0),
            'dijadwal_ulang' => (int) ($hitungHariIni['dijadwal_ulang'] ?? 0),
        ];

        // Pembanding: periode sebelumnya dengan panjang yang sama, untuk persentase naik atau turun.
        $sebelumMulai = $mulai->copy()->subDays($periode)->toDateString();
        $sebelumAkhir = $mulai->copy()->subDay()->toDateString();
        $sebelumQ = fn () => DB::table('konsultasi')
            ->whereIn('status', self::BEROBAT)
            ->whereBetween('tanggal', [$sebelumMulai, $sebelumAkhir]);
        $pembanding = [
            'pasien_unik' => (int) $sebelumQ()->distinct()->count('user_id'),
            'kunjungan_umum' => (int) $sebelumQ()->whereIn('doctor_id', $umum)->count(),
        ];

        // Frekuensi berobat ke dokter umum, per pasien.
        $perPasien = $berobat()
            ->whereIn('doctor_id', $umum)
            ->select('user_id', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('user_id')
            ->pluck('jumlah', 'user_id');

        $kunjunganUmum = (int) $perPasien->sum();
        $pasienUmum = $perPasien->count();
        $rataRata = $pasienUmum > 0 ? round($kunjunganUmum / $pasienUmum, 1) : 0;

        // Distribusi: berapa pasien yang berobat 1x, 2x, dan seterusnya.
        $frekuensi = [
            '1x' => 0,
            '2x' => 0,
            '3x' => 0,
            '4–5x' => 0,
            '6x atau lebih' => 0,
        ];
        foreach ($perPasien as $n) {
            $n = (int) $n;
            $kunci = match (true) {
                $n <= 1 => '1x',
                $n === 2 => '2x',
                $n === 3 => '3x',
                $n <= 5 => '4–5x',
                default => '6x atau lebih',
            };
            $frekuensi[$kunci]++;
        }

        // Pasien paling sering berobat ke dokter umum (10 teratas).
        $top = DB::table('konsultasi')
            ->join('users', 'users.id', '=', 'konsultasi.user_id')
            ->whereIn('konsultasi.status', self::BEROBAT)
            ->whereBetween('konsultasi.tanggal', $rentang)
            ->whereIn('konsultasi.doctor_id', $umum)
            ->groupBy('users.id', 'users.name')
            ->select('users.name', DB::raw('COUNT(*) as jumlah'))
            ->orderByDesc('jumlah')
            ->orderBy('users.name')
            ->limit(10)
            ->get();

        // Kunjungan per dokter umum.
        $perDokter = DB::table('konsultasi')
            ->join('doctors', 'doctors.id', '=', 'konsultasi.doctor_id')
            ->whereIn('konsultasi.status', self::BEROBAT)
            ->whereBetween('konsultasi.tanggal', $rentang)
            ->whereIn('konsultasi.doctor_id', $umum)
            ->groupBy('doctors.id', 'doctors.nama')
            ->select('doctors.nama', DB::raw('COUNT(*) as jumlah'))
            ->orderByDesc('jumlah')
            ->orderBy('doctors.nama')
            ->get();

        // Kunjungan harian (dokter umum dibanding spesialis). Periode panjang dikelompokkan per minggu.
        $ukuran = $periode <= 31 ? 1 : 7;
        $jumlahBucket = (int) ceil($periode / $ukuran);
        $seri = [];
        for ($b = 0; $b < $jumlahBucket; $b++) {
            $seri[$b] = [
                'label' => $mulai->copy()->addDays($b * $ukuran)->translatedFormat('d M'),
                'umum' => 0,
                'spesialis' => 0,
            ];
        }
        $baris = $berobat()
            ->select('tanggal', 'doctor_id', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('tanggal', 'doctor_id')
            ->get();
        $awal = $mulai->copy()->startOfDay();
        foreach ($baris as $r) {
            $tgl = Carbon::parse($r->tanggal)->startOfDay();
            $indeks = intdiv((int) $awal->diffInDays($tgl, true), $ukuran);
            if (! isset($seri[$indeks])) {
                continue;
            }
            $kelompok = isset($umumSet[$r->doctor_id]) ? 'umum' : 'spesialis';
            $seri[$indeks][$kelompok] += (int) $r->jumlah;
        }

        // Sebaran status seluruh konsultasi pada periode.
        $statusHitung = DB::table('konsultasi')
            ->whereBetween('tanggal', $rentang)
            ->select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');
        $statusLabel = [];
        $statusKunci = [];
        $statusJumlah = [];
        foreach (Konsultasi::STATUS as $kunci => $label) {
            $jml = (int) ($statusHitung[$kunci] ?? 0);
            if ($jml === 0) {
                continue;
            }
            $statusLabel[] = $label;
            $statusKunci[] = $kunci;
            $statusJumlah[] = $jml;
        }

        // Riwayat perubahan janji (tidak bisa dihapus): 200 perubahan terakhir, terbaru di atas.
        // ULID berurutan menurut waktu, jadi urutan id sama dengan urutan waktu.
        // Jika tabel riwayat belum dimigrasi, log dikosongkan alih-alih menampilkan error 500.
        $terbaruLog = ! Schema::hasTable('riwayat_janji') ? [] : RiwayatJanji::with(['doctor:id,nama', 'user:id,name'])
            ->orderByDesc('id')
            ->limit(200)
            ->get()
            ->map(fn (RiwayatJanji $r) => [
                'id' => $r->id,
                'waktu' => $r->dicatat_at->translatedFormat('d M').' · '.$r->dicatat_at->format('H:i:s'),
                'kode' => $r->kode,
                'pasien' => $r->user?->name ?? 'Akun dihapus',
                'dokter' => $r->doctor?->nama ?? '-',
                'jadwal' => $r->tanggal->translatedFormat('d M Y'),
                'dari' => $r->dari_status ? (Konsultasi::STATUS[$r->dari_status] ?? $r->dari_status) : 'Janji dibuat',
                'dari_kunci' => $r->dari_status ?? 'baru',
                'ke' => Konsultasi::STATUS[$r->ke_status] ?? $r->ke_status,
                'ke_kunci' => $r->ke_status,
            ])
            ->values()
            ->all();

        // Aktivitas terbaru: janji yang paling baru berubah, untuk tabel yang diperbarui otomatis.
        $terbaru = Konsultasi::with(['user:id,name', 'doctor:id,nama'])
            ->orderByDesc('updated_at')
            ->limit(8)
            ->get()
            ->map(fn (Konsultasi $k) => [
                'kode' => $k->kode,
                'pasien' => $k->user?->name ?? '-',
                'dokter' => $k->doctor?->nama ?? '-',
                'tanggal' => $k->tanggal->translatedFormat('d M Y').' · '.$k->jamMulai(),
                'status' => $k->statusLabel(),
                'kunci' => $k->status,
                'diubah' => $k->updated_at->format('H:i:s'),
            ])
            ->values()
            ->all();

        return [
            'periode' => $periode,
            'periode_label' => self::PERIODE[$periode],
            'kpi' => [
                'janji_hari_ini' => $janjiHariIni,
                'menunggu' => $menunggu,
                'selesai_hari_ini' => $selesaiHariIni,
                'pasien_unik' => $pasienUnik,
                'kunjungan_umum' => $kunjunganUmum,
                'rata_rata_umum' => $rataRata,
                'pasien_umum' => $pasienUmum,
            ],
            'harian' => [
                'label' => array_column($seri, 'label'),
                'umum' => array_column($seri, 'umum'),
                'spesialis' => array_column($seri, 'spesialis'),
            ],
            'status' => [
                'label' => $statusLabel,
                'kunci' => $statusKunci,
                'jumlah' => $statusJumlah,
            ],
            'frekuensi' => [
                'label' => array_keys($frekuensi),
                'jumlah' => array_values($frekuensi),
            ],
            'top' => [
                'label' => $top->pluck('name')->all(),
                'jumlah' => $top->pluck('jumlah')->map(fn ($v) => (int) $v)->values()->all(),
            ],
            'dokter' => [
                'label' => $perDokter->pluck('nama')->all(),
                'jumlah' => $perDokter->pluck('jumlah')->map(fn ($v) => (int) $v)->values()->all(),
            ],
            'akan_datang' => $akanDatang,
            'hari_ini' => $statusHariIni,
            'pembanding' => $pembanding,
            'terbaru' => $terbaruLog,
            'diperbarui' => now()->format('H:i:s'),
        ];
    }
}
