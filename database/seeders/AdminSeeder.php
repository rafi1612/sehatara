<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sehatku.test'],
            ['name' => 'Administrator', 'password' => 'admin12345', 'role' => 'admin']
        );

        $default = [
            'banner_judul' => 'Kenali depresi setelah melahirkan sejak dini',
            'banner_teks' => 'Sedih berkepanjangan, sulit tidur, atau kehilangan minat pada bayi dan diri sendiri bisa menjadi tanda depresi pascamelahirkan. Bila gejala tidak membaik atau semakin berat, konsultasikan ke dokter atau psikolog.',
            'banner_link' => '/artikel?topik=mental',
            'banner_link_text' => 'Lihat panduan kesehatan mental',
            'hero_judul' => 'Pahami kesehatan Anda dengan informasi yang ditinjau medis',
            'hero_deskripsi' => 'Artikel, makanan sehat, dan resep obat yang jelas, serta alat cek kesehatan mandiri untuk membantu keputusan harian Anda.',
            'footer_deskripsi' => 'Pusat informasi kesehatan yang ditinjau tenaga medis. Kami membantu Anda memahami kesehatan, bukan menggantikan dokter.',
        ];
        foreach ($default as $k => $v) {
            Setting::firstOrCreate(['kunci' => $k], ['nilai' => $v]);
        }
    }
}
