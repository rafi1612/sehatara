<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\JadwalLibur;
use App\Models\Konsultasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Aturan pengelolaan jadwal praktik dan libur dokter: tumpang tindih, janji terdampak, dan pembatalan massal.
class JadwalDokterService
{
    // Batas rentang libur sekali input, supaya tidak membuat ratusan baris tanpa sengaja.
    public const MAKS_HARI_LIBUR = 60;

    // Janji yang masih bisa dibatalkan karena jadwal berubah. Konsultasi yang sedang berjalan tidak disentuh.
    private const STATUS_TERDAMPAK = ['terjadwal', 'check_in'];

    public function __construct(private KonsultasiService $layanan) {}

    /** Jadwal lain pada hari yang sama yang tumpang tindih dengan rentang jam ini. Jam berdempetan (12:00 dan 12:00) tidak dianggap bentrok. */
    public function bentrok(Doctor $dokter, int $hari, string $mulai, string $selesai, ?string $abaikanId = null, bool $hanyaAktif = false): ?JadwalDokter
    {
        $a = SlotService::menit($mulai);
        $b = SlotService::menit($selesai);

        return $dokter->jadwalPraktik()
            ->where('hari', $hari)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->when($hanyaAktif, fn ($q) => $q->where('aktif', true))
            ->get()
            ->first(fn (JadwalDokter $j) => $a < SlotService::menit($j->jamSelesai()) && $b > SlotService::menit($j->jamMulai()));
    }

    /**
     * Janji aktif di masa depan yang jatuh pada jadwal ini.
     * Jika $baru diberikan (hari, jam_mulai, jam_selesai), janji yang masih tertampung rentang baru tidak dihitung.
     * Jadwal yang sedang nonaktif tidak punya janji terdampak karena sudah tidak membuka pemesanan.
     */
    public function janjiTerdampak(JadwalDokter $jadwal, ?array $baru = null): Collection
    {
        if (! $jadwal->aktif) {
            return collect();
        }

        $a = SlotService::menit($jadwal->jamMulai());
        $b = SlotService::menit($jadwal->jamSelesai());

        return Konsultasi::with('user')
            ->where('doctor_id', $jadwal->doctor_id)
            ->whereIn('status', self::STATUS_TERDAMPAK)
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')->orderBy('jam_mulai')
            ->get()
            ->filter(function (Konsultasi $k) use ($jadwal, $a, $b, $baru) {
                if ($k->tanggal->dayOfWeekIso !== (int) $jadwal->hari) {
                    return false;
                }
                if ($k->tanggal->isToday() && $k->waktuSelesai()->lte(now())) {
                    return false;
                }

                $m = SlotService::menit($k->jamMulai());
                $s = SlotService::menit($k->jamSelesai());
                if (! ($m < $b && $s > $a)) {
                    return false;
                }

                $masihTertampung = $baru
                    && (int) $baru['hari'] === (int) $jadwal->hari
                    && $m >= SlotService::menit($baru['jam_mulai'])
                    && $s <= SlotService::menit($baru['jam_selesai']);

                return ! $masihTertampung;
            })
            ->values();
    }

    /** Janji aktif yang jatuh pada tanggal libur (dan rentang jam, bila tidak seharian). */
    public function janjiTerdampakLibur(Doctor $dokter, array $tanggal, ?string $mulai, ?string $selesai): Collection
    {
        if ($tanggal === []) {
            return collect();
        }

        return Konsultasi::with('user')
            ->where('doctor_id', $dokter->id)
            ->whereIn('status', self::STATUS_TERDAMPAK)
            ->whereDate('tanggal', '>=', min($tanggal))
            ->whereDate('tanggal', '<=', max($tanggal))
            ->orderBy('tanggal')->orderBy('jam_mulai')
            ->get()
            ->filter(function (Konsultasi $k) use ($tanggal, $mulai, $selesai) {
                if (! in_array($k->tanggal->toDateString(), $tanggal, true)) {
                    return false;
                }
                if ($mulai && $selesai) {
                    return SlotService::menit($k->jamMulai()) < SlotService::menit($selesai)
                        && SlotService::menit($k->jamSelesai()) > SlotService::menit($mulai);
                }

                return true;
            })
            ->values();
    }

    /** Daftar tanggal (Y-m-d) dari awal sampai akhir, dua-duanya termasuk. */
    public function rentangTanggal(string $dari, ?string $sampai): array
    {
        $awal = Carbon::createFromFormat('Y-m-d', $dari)->startOfDay();
        $akhir = $sampai ? Carbon::createFromFormat('Y-m-d', $sampai)->startOfDay() : $awal->copy();

        if ($awal->diffInDays($akhir) + 1 > self::MAKS_HARI_LIBUR) {
            throw ValidationException::withMessages(['tanggal_sampai' => 'Rentang libur maksimal '.self::MAKS_HARI_LIBUR.' hari sekali input.']);
        }

        $hasil = [];
        for ($d = $awal->copy(); $d->lte($akhir); $d->addDay()) {
            $hasil[] = $d->toDateString();
        }

        return $hasil;
    }

    /** Membatalkan banyak janji sekaligus (satu transaksi). Setiap pasien menerima notifikasi berisi tautan jadwal ulang. */
    public function batalkanJanji(Collection $janji, string $alasan): int
    {
        DB::transaction(function () use ($janji, $alasan) {
            foreach ($janji as $k) {
                $this->layanan->batalkan($k, 'dokter', $alasan);
            }
        });

        return $janji->count();
    }

    /**
     * Menyimpan libur untuk setiap tanggal. Mode:
     *  - batalkan     : janji yang terdampak dibatalkan dan pasien diberi tahu
     *  - tutup_kosong : hanya slot kosong yang ditutup, janji yang sudah ada dibiarkan
     * Hasil: ['libur' => jumlah baris libur baru, 'batal' => jumlah janji dibatalkan].
     */
    public function simpanLibur(Doctor $dokter, array $tanggal, ?string $mulai, ?string $selesai, ?string $alasan, string $mode): array
    {
        return DB::transaction(function () use ($dokter, $tanggal, $mulai, $selesai, $alasan, $mode) {
            $baru = 0;
            $batal = 0;

            foreach ($tanggal as $tgl) {
                $sudahAda = $dokter->libur()
                    ->whereDate('tanggal', $tgl)
                    ->where('jam_mulai', $mulai)
                    ->where('jam_selesai', $selesai)
                    ->exists();
                if ($sudahAda) {
                    continue;
                }

                $libur = $dokter->libur()->create([
                    'tanggal' => $tgl,
                    'jam_mulai' => $mulai,
                    'jam_selesai' => $selesai,
                    'alasan' => $alasan,
                ]);
                $baru++;

                if ($mode === 'batalkan') {
                    $batal += $this->layanan->batalkanTerdampakLibur($libur, 'dokter');
                }
            }

            return ['libur' => $baru, 'batal' => $batal];
        });
    }
}
