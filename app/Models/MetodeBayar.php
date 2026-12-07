<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

// Rekening bank, dompet digital, atau QRIS yang bisa dipilih pasien saat membayar dengan transfer.
// Nomor rekening disimpan terenkripsi. Dikelola admin di menu Metode Pembayaran.
class MetodeBayar extends Model
{
    use HasUlids;

    protected $table = 'metode_bayar';

    public const JENIS = [
        'bank' => 'Rekening bank',
        'dompet' => 'Dompet digital',
        'qris' => 'QRIS',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = ['nama', 'jenis', 'nomor', 'atas_nama', 'catatan', 'gambar', 'aktif', 'urutan'];

    protected $casts = [
        'nomor' => 'encrypted',
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function jenisLabel(): string
    {
        return self::JENIS[$this->jenis] ?? 'Lainnya';
    }

    // Judul pilihan di halaman pembayaran pasien.
    public function judulPilihan(): string
    {
        return match ($this->jenis) {
            'qris' => 'QRIS '.$this->nama,
            'dompet' => 'Bayar lewat '.$this->nama,
            default => 'Transfer '.$this->nama,
        };
    }
}
