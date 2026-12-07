<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class KategoriObat extends Model
{
    use HasUlids;

    protected $table = 'kategori_obat';

    protected $fillable = ['slug', 'nama', 'ikon', 'urutan', 'gambar', 'gambar_fokus_x', 'gambar_fokus_y', 'gambar_zoom'];

    // Pilihan ikon SVG untuk kategori (nama ikon => keterangan untuk admin).
    public const IKON = [
        'thermometer' => 'Termometer (demam)',
        'flame' => 'Api (maag, lambung)',
        'wind' => 'Angin (alergi, pernapasan)',
        'droplet' => 'Tetesan (cairan, diare)',
        'sun' => 'Matahari (vitamin)',
        'heart' => 'Hati (jantung, tekanan darah)',
        'syringe' => 'Suntik (vaksin, injeksi)',
        'moon' => 'Bulan (tidur)',
        'activity' => 'Denyut (kebugaran)',
        'shield' => 'Perisai (imunitas)',
        'leaf' => 'Daun (herbal)',
        'smile' => 'Senyum (mental)',
        'pill' => 'Pil (umum)',
    ];

    private static ?Collection $cache = null;

    protected static function booted(): void
    {
        static::saved(fn () => self::$cache = null);
        static::deleted(fn () => self::$cache = null);
    }

    public function obat(): HasMany
    {
        return $this->hasMany(Medicine::class, 'kategori', 'slug');
    }

    // Semua kategori, diurutkan dan diindeks dengan slug.
    public static function semua(): Collection
    {
        return self::$cache ??= static::orderBy('urutan')->orderBy('nama')->get()->keyBy('slug');
    }

    public function ikonNama(): string
    {
        return array_key_exists($this->ikon, self::IKON) ? $this->ikon : 'pill';
    }
}
