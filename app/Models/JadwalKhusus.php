<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Jam praktik tambahan pada satu tanggal. Slotnya ditambahkan ke slot dari jadwal mingguan pada tanggal itu saja.
class JadwalKhusus extends Model
{
    use HasUlids;

    protected $table = 'jadwal_khusus';

    protected $fillable = ['doctor_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'durasi_menit'];

    protected $casts = ['tanggal' => 'date', 'durasi_menit' => 'integer'];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function jamMulai(): string
    {
        return substr((string) $this->jam_mulai, 0, 5);
    }

    public function jamSelesai(): string
    {
        return substr((string) $this->jam_selesai, 0, 5);
    }

    public function rentang(): string
    {
        return $this->jamMulai().'–'.$this->jamSelesai();
    }
}
