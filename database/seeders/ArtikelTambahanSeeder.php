<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

/**
 * Menambahkan 23 artikel menu Kategori gelombang ketiga, dengan porsi terbanyak untuk lansia
 * (14 lansia, 5 dewasa, 4 anak). Isinya ada di data/artikel_tambahan.json.
 *
 * Aman dijalankan berulang kali: artikel yang slug atau judulnya sudah ada dilewati,
 * sehingga artikel yang pernah Anda ubah dan gambar yang sudah diunggah tidak tersentuh.
 *
 *   php artisan db:seed --class=ArtikelTambahanSeeder
 */
class ArtikelTambahanSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(database_path('seeders/data/artikel_tambahan.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $baru = 0;
        foreach ($data as $i => $row) {
            $sudahAda = Article::where('slug', $row['slug'])
                ->orWhere('judul', $row['judul'])
                ->exists();

            if ($sudahAda) {
                continue;
            }

            $artikel = new Article($row);
            // Tanggal buat dibuat lebih lama agar beranda (yang menampilkan artikel terbaru)
            // tetap memuat artikel Anda yang sudah bergambar. Urutan daftar mengikuti berkas.
            $artikel->created_at = now()->subMonths(4)->subMinutes($i);
            $artikel->save();
            $baru++;
        }

        $this->command?->info("Artikel baru ditambahkan: {$baru}. Data lama dan gambar tidak diubah.");
    }
}
