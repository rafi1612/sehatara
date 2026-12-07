<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use App\Models\Konsultasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Mengisi dasbor dengan pasien dan kunjungan contoh selama 90 hari terakhir, untuk uji coba lokal.
// Data dibuat langsung tanpa notifikasi atau tagihan. Menolak dijalankan di production.
class DasborIsiContoh extends Command
{
    public const DOMAIN = '@contoh-dasbor.test';

    protected $signature = 'dasbor:isi-contoh
        {--pasien=40 : Jumlah pasien contoh}
        {--hapus : Hapus pasien contoh lama lebih dulu}';

    protected $description = 'Mengisi dasbor dengan kunjungan contoh (uji coba lokal)';

    public function handle(): int
    {
        if (app()->isProduction()) {
            $this->error('Perintah ini tidak boleh dijalankan di production.');

            return self::FAILURE;
        }

        if ($this->option('hapus')) {
            $terhapus = User::where('email', 'like', '%'.self::DOMAIN)->delete();
            $this->info("Pasien contoh lama dihapus: {$terhapus}.");
        }

        $dokter = Doctor::where('aktif', true)->where('menerima_janji', true)->get();
        if ($dokter->isEmpty()) {
            $this->error('Belum ada dokter aktif. Jalankan seeder dokter lebih dulu.');

            return self::FAILURE;
        }

        $umum = $dokter->where('bidang', 'umum')->values();
        $spesialis = $dokter->where('bidang', '!=', 'umum')->values();
        $sandi = Hash::make('contoh-dasbor');

        $pasien = [];
        for ($i = 1; $i <= (int) $this->option('pasien'); $i++) {
            $pasien[] = User::create([
                'name' => 'Pasien Contoh '.$i,
                'email' => 'pasien'.$i.'-'.Str::lower(Str::random(6)).self::DOMAIN,
                'password' => $sandi,
                'role' => 'user',
            ]);
        }

        $jumlah = 0;
        $hariIni = Carbon::today();
        foreach ($pasien as $p) {
            for ($n = random_int(1, 6); $n > 0; $n--) {
                $selisih = random_int(-90, 7);
                $tanggal = $hariIni->copy()->addDays($selisih);
                $pilihUmum = $umum->isNotEmpty() && ($spesialis->isEmpty() || random_int(1, 100) <= 70);
                $d = $pilihUmum ? $umum->random() : $spesialis->random();
                $status = $this->statusAcak($selisih);
                $mulai = Carbon::createFromTime(8, 0)->addMinutes(30 * random_int(0, 15));
                $jamMulai = $mulai->format('H:i:s');
                $jamSelesai = $mulai->copy()->addMinutes(30)->format('H:i:s');
                $batal = str_starts_with($status, 'batal');

                $k = new Konsultasi();
                $k->forceFill([
                    'kode' => 'KNS-'.Str::upper(Str::random(6)),
                    'user_id' => $p->id,
                    'doctor_id' => $d->id,
                    'tanggal' => $tanggal->toDateString(),
                    'jam_mulai' => $jamMulai,
                    'jam_selesai' => $jamSelesai,
                    'status' => $status,
                    'qr_token' => Str::random(64),
                    'alasan_batal' => $batal ? 'Contoh pembatalan' : null,
                    'dibatalkan_oleh' => $batal ? (str_contains($status, 'pasien') ? 'pasien' : 'dokter') : null,
                    'check_in_at' => in_array($status, ['check_in', 'dalam_konsultasi', 'selesai'], true)
                        ? $tanggal->copy()->setTimeFromTimeString($jamMulai) : null,
                    'selesai_at' => $status === 'selesai'
                        ? $tanggal->copy()->setTimeFromTimeString($jamSelesai) : null,
                ]);
                $k->save();
                $jumlah++;
            }
        }

        $this->info($jumlah.' kunjungan contoh untuk '.count($pasien).' pasien dibuat. Buka Dasbor Statistik untuk melihatnya.');

        return self::SUCCESS;
    }

    // Status dibuat sesuai tanggalnya: masa depan terjadwal, hari ini beragam, masa lalu mostly selesai.
    private function statusAcak(int $selisih): string
    {
        if ($selisih > 0) {
            return $this->pilihBerbobot(['terjadwal' => 90, 'batal_pasien' => 10]);
        }
        if ($selisih === 0) {
            return $this->pilihBerbobot([
                'terjadwal' => 20, 'check_in' => 15, 'dalam_konsultasi' => 15,
                'selesai' => 30, 'batal_pasien' => 10, 'tidak_hadir' => 10,
            ]);
        }

        return $this->pilihBerbobot([
            'selesai' => 75, 'tidak_hadir' => 8, 'batal_pasien' => 7, 'batal_dokter' => 5, 'dijadwal_ulang' => 5,
        ]);
    }

    private function pilihBerbobot(array $bobot): string
    {
        $titik = random_int(1, array_sum($bobot));
        foreach ($bobot as $kunci => $b) {
            $titik -= $b;
            if ($titik <= 0) {
                return $kunci;
            }
        }

        return array_key_first($bobot);
    }
}
