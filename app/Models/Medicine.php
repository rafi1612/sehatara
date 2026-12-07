<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasUlids;

    protected $fillable = ['slug', 'nama', 'kategori', 'jenis', 'untuk', 'cara_pakai', 'perhatian', 'kapan_ke_dokter', 'gambar', 'gambar_fokus_x', 'gambar_fokus_y', 'gambar_zoom'];

    protected $casts = ['perhatian' => 'array'];

    public function getRouteKeyName(): string { return 'slug'; }

    // Pencarian nama, jenis, kegunaan, dan nama kategori obat.
    public function scopeCari(Builder $query, string $kata): Builder
    {
        $like = '%'.$kata.'%';

        // Nama kategori ikut dicari, sehingga "maag" menemukan obat di kategori maag.
        $kategori = KategoriObat::where('nama', 'like', $like)->pluck('slug')->all();

        return $query->where(fn ($q) => $q->where('nama', 'like', $like)
            ->orWhere('jenis', 'like', $like)
            ->orWhere('untuk', 'like', $like)
            ->orWhereIn('kategori', $kategori));
    }

    public function namaKategori(): string
    {
        return KategoriObat::semua()[$this->kategori]->nama ?? 'Lainnya';
    }

    public function ikonKategori(): string
    {
        return KategoriObat::semua()[$this->kategori]?->ikonNama() ?? 'pill';
    }
}
