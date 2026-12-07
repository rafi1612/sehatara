<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use App\Models\Konsultasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

// Mengubah status janji hari ini secara berkala, supaya perubahan di dasbor langsung bisa dilihat.
// Untuk uji coba lokal. Menolak dijalankan di production.
class DasborSimulasiLive extends Command
{
    protected $signature = 'dasbor:simulasi-live
        {--jumlah=20 : Jumlah perubahan}
        {--jeda=4 : Jeda antar perubahan dalam detik}';

    protected $description = 'Mengubah status janji hari ini secara berkala untuk menguji dasbor langsung';

    private const LANJUT = [
        'terjadwal' => 'check_in',
        'check_in' => 'dalam_konsultasi',
        'dalam_konsultasi' => 'selesai',
    ];

    public function handle(): int
    {
        if (app()->isProduction()) {
            $this->error('Perintah ini tidak boleh dijalankan di production.');

            return self::FAILURE;
        }

        $pasien = User::where('email', 'like', '%'.DasborIsiContoh::DOMAIN)->get();
        $dokter = Doctor::where('aktif', true)->where('menerima_janji', true)->get();
        if ($pasien->isEmpty() || $dokter->isEmpty()) {
            $this->error('Jalankan dulu: php artisan dasbor:isi-contoh');

            return self::FAILURE;
        }

        $jumlah = max(1, (int) $this->option('jumlah'));
        $jeda = max(1, (int) $this->option('jeda'));
        $this->info("Mulai {$jumlah} perubahan, jeda {$jeda} detik. Buka Dasbor Statistik sekarang.");

        for ($i = 1; $i <= $jumlah; $i++) {
            $aktif = Konsultasi::where('tanggal', Carbon::today()->toDateString())
                ->whereIn('status', array_keys(self::LANJUT))
                ->inRandomOrder()
                ->first();

            if ($aktif && random_int(0, 1) === 1) {
                $dari = $aktif->status;
                $ke = self::LANJUT[$dari];
                $aktif->forceFill([
                    'status' => $ke,
                    'check_in_at' => in_array($ke, ['check_in', 'dalam_konsultasi', 'selesai'], true)
                        ? ($aktif->check_in_at ?? now()) : $aktif->check_in_at,
                    'selesai_at' => $ke === 'selesai' ? now() : $aktif->selesai_at,
                ])->save();
                $this->line("[{$i}] {$aktif->kode}: {$dari} -> {$ke}");
            } else {
                $k = new Konsultasi();
                $k->forceFill([
                    'kode' => 'KNS-'.Str::upper(Str::random(6)),
                    'user_id' => $pasien->random()->id,
                    'doctor_id' => $dokter->random()->id,
                    'tanggal' => Carbon::today()->toDateString(),
                    'jam_mulai' => sprintf('%02d:%02d:00', random_int(8, 15), random_int(0, 1) * 30),
                    'jam_selesai' => sprintf('%02d:%02d:00', random_int(9, 16), random_int(0, 1) * 30),
                    'status' => 'terjadwal',
                    'qr_token' => Str::random(64),
                ]);
                $k->save();
                $this->line("[{$i}] {$k->kode}: janji baru (terjadwal)");
            }

            if ($i < $jumlah) {
                sleep($jeda);
            }
        }

        $this->info('Selesai.');

        return self::SUCCESS;
    }
}
