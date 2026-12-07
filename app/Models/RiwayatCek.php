<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatCek extends Model
{
    use HasUlids;

    protected $table = 'riwayat_cek';

    public const JENIS = [
        'imt' => 'IMT',
        'kalori' => 'Kebutuhan kalori',
        'diabetes' => 'Risiko diabetes',
        'gejala' => 'Cek gejala',
    ];

    protected $fillable = ['jenis', 'judul', 'ringkasan', 'data'];

    protected $casts = ['data' => 'encrypted:array', 'ringkasan' => 'encrypted'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Label yang rapi untuk setiap kunci data (dipakai di riwayat dan PDF). */
    public static function labelData(string $kunci): string
    {
        $peta = [
            'tinggi_cm' => 'Tinggi badan (cm)',
            'berat_kg' => 'Berat badan (kg)',
            'imt' => 'IMT',
            'kategori' => 'Kategori',
            'jenis_kelamin' => 'Jenis kelamin',
            'usia' => 'Usia',
            'aktivitas' => 'Tingkat aktivitas',
            'kebutuhan_kkal' => 'Kebutuhan harian (kkal)',
            'skor' => 'Skor',
            'tingkat_risiko' => 'Tingkat risiko',
            'gejala' => 'Gejala',
        ];

        return $peta[$kunci] ?? ucfirst(str_replace('_', ' ', $kunci));
    }

    public function namaJenis(): string
    {
        return self::JENIS[$this->jenis] ?? 'Cek kesehatan';
    }
}
