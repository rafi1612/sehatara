<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Antrean extends Model
{
    use HasUlids;

    protected $table = 'antrean';

    public const LOKET_APOTEK = 'apotek';

    protected $fillable = ['tanggal', 'loket', 'nomor', 'label', 'konsultasi_id', 'resep_id', 'status'];

    protected $casts = ['tanggal' => 'date'];

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasi_id');
    }

    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }

    public static function loketDokter(string $doctorId): string
    {
        return 'dokter-'.$doctorId;
    }
}
