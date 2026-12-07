<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasUlids;

    // Ikon SVG per kategori resep (dipakai saat resep belum punya foto).
    private const IKON_KATEGORI = [
        'Sarapan' => 'sun',
        'Makan Utama' => 'utensils',
        'Makan Siang' => 'utensils',
        'Camilan' => 'apple',
        'Minuman' => 'droplet',
    ];

    protected $fillable = ['slug', 'judul', 'ikon', 'kategori', 'tujuan', 'waktu_menit', 'porsi', 'bahan', 'langkah', 'catatan', 'gambar', 'gambar_fokus_x', 'gambar_fokus_y', 'gambar_zoom'];

    protected $casts = ['bahan' => 'array', 'langkah' => 'array'];

    public function getRouteKeyName(): string { return 'slug'; }

    // Pencarian judul, tujuan, kategori, dan bahan.
    public function scopeCari(Builder $query, string $kata): Builder
    {
        $like = '%'.$kata.'%';

        return $query->where(fn ($q) => $q->where('judul', 'like', $like)
            ->orWhere('tujuan', 'like', $like)
            ->orWhere('kategori', 'like', $like)
            ->orWhere('bahan', 'like', $like));
    }

    public static function ikonUntuk(string $kategori): string
    {
        return self::IKON_KATEGORI[$kategori] ?? 'apple';
    }

    public function ikonKategori(): string
    {
        return self::ikonUntuk($this->kategori);
    }
}
