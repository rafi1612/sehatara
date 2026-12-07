<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasUlids;

    /** Kelompok usia pembaca sasaran. */
    public const KELOMPOK = ['anak' => 'Anak', 'dewasa' => 'Dewasa', 'lansia' => 'Lansia'];

    public function namaKelompok(): string { return self::KELOMPOK[$this->kelompok] ?? 'Dewasa'; }

    protected $fillable = ['slug', 'judul', 'tag', 'kelompok', 'ikon', 'ringkasan', 'isi', 'peninjau', 'gambar', 'gambar_fokus_x', 'gambar_fokus_y', 'gambar_zoom'];

    public function getRouteKeyName(): string { return 'slug'; }

    /** Perkiraan waktu baca dalam menit (200 kata per menit). */
    public function waktuBaca(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->isi)) / 200));
    }
}
