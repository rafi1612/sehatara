<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Jenis dokter = kartu di halaman "Pilih jenis dokter" (mis. Dokter Umum, Dokter Spesialis). Diatur admin.
class JenisDokter extends Model
{
    use HasUlids;

    protected $table = 'jenis_dokter';

    protected $fillable = ['slug', 'nama', 'label', 'deskripsi', 'ikon', 'urutan', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public const IKON = [
        'user' => 'Orang (umum)',
        'stethoscope' => 'Stetoskop (spesialis)',
        'heart' => 'Hati (jantung, jiwa)',
        'smile' => 'Senyum (gigi, konseling)',
        'activity' => 'Denyut (perawatan)',
        'shield' => 'Perisai (pencegahan)',
        'leaf' => 'Daun (herbal, gizi)',
        'pill' => 'Pil (farmasi)',
        'syringe' => 'Suntik (vaksin)',
        'thermometer' => 'Termometer (demam)',
    ];

    public function bidang(): HasMany
    {
        return $this->hasMany(BidangDokter::class, 'jenis_dokter_id')->orderBy('urutan')->orderBy('nama');
    }

    public function ikonAman(): string
    {
        return array_key_exists((string) $this->ikon, self::IKON) ? $this->ikon : 'stethoscope';
    }
}
