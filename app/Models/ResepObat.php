<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResepObat extends Model
{
    use HasUlids;

    protected $table = 'resep_obat';

    // harga_satuan diisi apoteker. Kosong (null) berarti belum diberi harga.
    protected $fillable = ['resep_id', 'medicine_id', 'nama_obat', 'dosis', 'aturan_pakai', 'jumlah', 'harga_satuan'];

    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    // Subtotal baris obat, atau null bila belum diberi harga.
    public function subtotal(): ?int
    {
        return $this->harga_satuan === null ? null : (int) $this->harga_satuan * (int) $this->jumlah;
    }
}
