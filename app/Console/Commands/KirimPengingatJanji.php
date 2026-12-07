<?php

namespace App\Console\Commands;

use App\Services\KonsultasiService;
use Illuminate\Console\Command;

class KirimPengingatJanji extends Command
{
    protected $signature = 'konsultasi:kirim-pengingat';

    protected $description = 'Mengirim pengingat ke pasien sekitar satu jam sebelum jadwal konsultasi';

    public function handle(KonsultasiService $layanan): int
    {
        $jumlah = $layanan->kirimPengingat();
        $this->info("{$jumlah} pengingat dikirim.");

        return self::SUCCESS;
    }
}
