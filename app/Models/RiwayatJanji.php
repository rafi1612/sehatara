<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

// Riwayat perubahan janji. Setiap pembuatan dan perubahan status tercatat di sini.
// Catatan ini tidak bisa diubah atau dihapus, karena statistik klinik bergantung padanya.
class RiwayatJanji extends Model
{
    use HasUlids;

    protected $table = 'riwayat_janji';

    public $timestamps = false;

    protected $fillable = ['kode', 'konsultasi_id', 'user_id', 'doctor_id', 'tanggal', 'dari_status', 'ke_status', 'dicatat_at'];

    protected $casts = [
        'tanggal' => 'date',
        'dicatat_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Riwayat janji tidak boleh diubah.');
        });

        static::deleting(function () {
            throw new LogicException('Riwayat janji tidak boleh dihapus.');
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public static function catat(Konsultasi $k, ?string $dari, string $ke): void
    {
        static::create([
            'kode' => $k->kode,
            'konsultasi_id' => $k->id,
            'user_id' => $k->user_id,
            'doctor_id' => $k->doctor_id,
            'tanggal' => $k->tanggal,
            'dari_status' => $dari,
            'ke_status' => $ke,
            'dicatat_at' => now(),
        ]);
    }
}
