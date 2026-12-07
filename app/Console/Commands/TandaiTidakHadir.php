<?php

namespace App\Console\Commands;

use App\Services\KonsultasiService;
use Illuminate\Console\Command;

class TandaiTidakHadir extends Command
{
    protected $signature = 'konsultasi:tandai-tidak-hadir';

    protected $description = 'Mengubah janji terjadwal yang sudah lewat menjadi tidak hadir dan memberi tahu pasien';

    public function handle(KonsultasiService $layanan): int
    {
        $jumlah = $layanan->tandaiTidakHadir();
        $this->info("{$jumlah} janji ditandai tidak hadir.");

        return self::SUCCESS;
    }
}
