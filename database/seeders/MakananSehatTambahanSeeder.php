<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Seeder;

/**
 * Menambahkan 20 resep Makanan Sehat gelombang kedua (nama resep, kategori, waktu memasak,
 * jumlah porsi, ikon cadangan, tujuan/manfaat, bahan, cara membuat, dan catatan).
 * Isinya ada di data/resep_tambahan.json dan berbeda dari data/resep.json.
 *
 * Aman dijalankan berulang kali: resep yang slug atau namanya sudah ada dilewati,
 * sehingga resep yang pernah Anda ubah dan gambar yang sudah diunggah tidak tersentuh.
 *
 *   php artisan db:seed --class=MakananSehatTambahanSeeder
 */
class MakananSehatTambahanSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(database_path('seeders/data/resep_tambahan.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $baru = 0;
        foreach ($data as $i => $row) {
            $sudahAda = Recipe::where('slug', $row['slug'])
                ->orWhere('judul', $row['judul'])
                ->exists();

            if ($sudahAda) {
                continue;
            }

            $resep = new Recipe($row);
            // Tanggal buat dibuat lebih lama agar beranda (yang menampilkan resep terbaru)
            // tetap memuat resep Anda yang sudah bergambar. Urutan daftar mengikuti berkas.
            $resep->created_at = now()->subMonths(3)->subMinutes($i);
            $resep->save();
            $baru++;
        }

        $this->command?->info("Resep baru ditambahkan: {$baru}. Data lama dan gambar tidak diubah.");
    }
}
