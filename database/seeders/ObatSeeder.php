<?php

namespace Database\Seeders;

use App\Models\KategoriObat;
use App\Models\Medicine;
use Illuminate\Database\Seeder;

/**
 * Menambahkan katalog Resep Obat (nama, jenis, kategori, untuk apa, cara pakai umum,
 * hal yang perlu diperhatikan, dan kapan harus ke dokter). Isinya ada di data/obat.json.
 *
 * Aman dijalankan berulang kali: obat yang slug atau namanya sudah ada dilewati,
 * sehingga data yang pernah Anda ubah dan gambar yang sudah diunggah tidak tersentuh.
 *
 *   php artisan db:seed --class=ObatSeeder
 */
class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(database_path('seeders/data/obat.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        // Kategori baru dibuat hanya bila belum ada, jadi nama dan gambar kategori lama tetap.
        foreach ($data['kategori'] as $kat) {
            KategoriObat::firstOrCreate(
                ['slug' => $kat['slug']],
                ['nama' => $kat['nama'], 'ikon' => $kat['ikon'], 'urutan' => $kat['urutan']]
            );
        }

        $baru = 0;
        foreach ($data['obat'] as $row) {
            $sudahAda = Medicine::where('slug', $row['slug'])
                ->orWhere('nama', $row['nama'])
                ->exists();

            if ($sudahAda) {
                continue;
            }

            Medicine::create($row);
            $baru++;
        }

        $this->command?->info("Obat baru ditambahkan: {$baru}. Data lama dan gambar tidak diubah.");
    }
}
