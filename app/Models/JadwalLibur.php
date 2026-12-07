<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalLibur extends Model
{
    use HasUlids;

    protected $table = 'jadwal_libur';

    protected $fillable = ['doctor_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'alasan'];

    protected $casts = ['tanggal' => 'date'];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function jamMulai(): ?string
    {
        return $this->jam_mulai ? substr((string) $this->jam_mulai, 0, 5) : null;
    }

    public function jamSelesai(): ?string
    {
        return $this->jam_selesai ? substr((string) $this->jam_selesai, 0, 5) : null;
    }
}
