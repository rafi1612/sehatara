<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalDokter extends Model
{
    use HasUlids;

    protected $table = 'jadwal_dokter';

    protected $fillable = ['doctor_id', 'hari', 'jam_mulai', 'jam_selesai', 'durasi_menit', 'aktif'];

    protected $casts = ['aktif' => 'boolean', 'durasi_menit' => 'integer'];

    public const HARI = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function namaHari(): string
    {
        return self::HARI[$this->hari] ?? '-';
    }

    public function rentang(): string
    {
        return $this->jamMulai().'–'.$this->jamSelesai();
    }

    public function jamMulai(): string
    {
        return substr((string) $this->jam_mulai, 0, 5);
    }

    public function jamSelesai(): string
    {
        return substr((string) $this->jam_selesai, 0, 5);
    }
}
