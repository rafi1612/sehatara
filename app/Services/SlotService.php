<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\JadwalLibur;
use App\Models\Konsultasi;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

// Menghitung slot waktu konsultasi dari jadwal praktik dokter, dikurangi libur dan booking aktif.
class SlotService
{
    // Pasien dapat memesan sampai sekian hari ke depan.
    public const HARI_BOOKING = 14;

    /**
     * Semua slot pada satu tanggal.
     * Hasil: [['jam' => '09:00', 'selesai' => '09:30', 'status' => 'kosong'|'terisi'|'ditutup'], ...]
     * Slot berasal dari jadwal mingguan hari itu ditambah jam praktik tambahan khusus tanggal itu.
     * Untuk pasien ($untukDokter = false): slot yang jatuh pada jam libur atau sudah lewat tidak ditampilkan,
     * dan dokter yang dijeda (menerima_janji = false) tidak menampilkan slot sama sekali.
     * Untuk dokter ($untukDokter = true): slot yang ditutup tetap tampil dengan status 'ditutup'
     * supaya bisa dibuka lagi, dan jeda pemesanan tidak menyembunyikan slot.
     */
    public function slot(Doctor $dokter, Carbon $tanggal, bool $untukDokter = false): array
    {
        $tanggal = $tanggal->copy()->startOfDay();
        if (! $this->dalamRentang($tanggal)) {
            return [];
        }
        if (! $untukDokter && (! $dokter->aktif || $dokter->menerima_janji === false)) {
            return [];
        }

        $aturan = $dokter->jadwalPraktik()
            ->where('aktif', true)
            ->where('hari', $tanggal->dayOfWeekIso)
            ->orderBy('jam_mulai')
            ->get();
        $khusus = $dokter->jadwalKhusus()->whereDate('tanggal', $tanggal)->orderBy('jam_mulai')->get();

        // Rentang praktik hari itu: [awal menit, akhir menit, durasi menit].
        $rentang = [];
        foreach ($aturan->concat($khusus) as $r) {
            $rentang[] = [
                self::menit($r->jamMulai()),
                self::menit($r->jamSelesai()),
                max(10, (int) ($r->durasi_menit ?: $dokter->durasi_menit)),
            ];
        }
        if ($rentang === []) {
            return [];
        }

        $libur = JadwalLibur::where('doctor_id', $dokter->id)->whereDate('tanggal', $tanggal)->get();

        // Janji aktif disimpan sebagai rentang menit. Slot dianggap terisi bila bersinggungan dengan salah satunya,
        // sehingga janji lama tetap aman walaupun durasi jadwal diubah.
        $janji = Konsultasi::where('doctor_id', $dokter->id)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', Konsultasi::AKTIF)
            ->get(['jam_mulai', 'jam_selesai'])
            ->map(fn ($k) => [self::menit((string) $k->jam_mulai), self::menit((string) $k->jam_selesai)])
            ->all();

        $sekarang = now();
        $hasil = [];

        foreach ($rentang as [$awal, $akhir, $durasi]) {
            for ($m = $awal; $m + $durasi <= $akhir; $m += $durasi) {
                $jam = self::jam($m);
                if (isset($hasil[$jam])) {
                    continue;
                }
                $ditutup = $this->kenaLibur($libur, $m, $m + $durasi);
                if ($ditutup && ! $untukDokter) {
                    continue;
                }
                if ($tanggal->copy()->setTime(intdiv($m, 60), $m % 60)->lte($sekarang)) {
                    continue;
                }
                $terisi = $this->bersinggungan($janji, $m, $m + $durasi);
                $hasil[$jam] = [
                    'jam' => $jam,
                    'selesai' => self::jam($m + $durasi),
                    'status' => $terisi ? 'terisi' : ($ditutup ? 'ditutup' : 'kosong'),
                ];
            }
        }

        ksort($hasil);

        return array_values($hasil);
    }

    // Hanya slot yang masih bisa dipesan.
    public function kosong(Doctor $dokter, Carbon $tanggal): array
    {
        return array_values(array_filter($this->slot($dokter, $tanggal), fn ($s) => $s['status'] === 'kosong'));
    }

    // Beberapa slot kosong terdekat, untuk rekomendasi saat jadwal dibatalkan.
    // $kecuali: tanggal yang dilewati (misalnya tanggal jadwal yang dibatalkan, karena sudah tidak tersedia).
    public function kosongBerikutnya(Doctor $dokter, int $batas = 8, ?Carbon $kecuali = null): array
    {
        $hasil = [];
        for ($i = 0; $i <= self::HARI_BOOKING && count($hasil) < $batas; $i++) {
            $tgl = today()->addDays($i);
            if ($kecuali && $tgl->isSameDay($kecuali)) {
                continue;
            }
            foreach ($this->kosong($dokter, $tgl) as $s) {
                $hasil[] = ['tanggal' => $tgl, 'jam' => $s['jam']];
                if (count($hasil) >= $batas) {
                    break;
                }
            }
        }

        return $hasil;
    }

    public function dalamRentang(Carbon $tanggal): bool
    {
        return ! $tanggal->lt(today()) && ! $tanggal->gt(today()->addDays(self::HARI_BOOKING));
    }

    /**
     * Dipanggil tepat sebelum menyimpan booking. Menolak jika slot sudah tidak kosong.
     * Mengembalikan data slot (jam, selesai, status) agar pemanggil memakai jam selesai yang benar.
     */
    public function pastikanKosong(Doctor $dokter, Carbon $tanggal, string $jam): array
    {
        $ada = collect($this->kosong($dokter, $tanggal))->firstWhere('jam', $jam);
        if (! $ada) {
            throw ValidationException::withMessages(['jam' => 'Jadwal tersebut sudah tidak tersedia. Silakan pilih jam lain.']);
        }

        return $ada;
    }

    private function bersinggungan(array $janji, int $awal, int $akhir): bool
    {
        foreach ($janji as [$a, $b]) {
            if ($awal < $b && $akhir > $a) {
                return true;
            }
        }

        return false;
    }

    private function kenaLibur($libur, int $awal, int $akhir): bool
    {
        foreach ($libur as $l) {
            if (! $l->jam_mulai || ! $l->jam_selesai) {
                return true;
            }
            $a = self::menit($l->jamMulai());
            $b = self::menit($l->jamSelesai());
            if ($awal < $b && $akhir > $a) {
                return true;
            }
        }

        return false;
    }

    public static function menit(string $jam): int
    {
        [$h, $m] = array_map('intval', explode(':', substr($jam, 0, 5)));

        return $h * 60 + $m;
    }

    public static function jam(int $menit): string
    {
        return sprintf('%02d:%02d', intdiv($menit, 60), $menit % 60);
    }
}
