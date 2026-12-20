<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Satu baris per halaman yang dibuka. Saat akun dihapus, user_id menjadi NULL dan catatannya tetap ada.
class KunjunganSitus extends Model
{
    use HasUlids;

    protected $table = 'kunjungan_situs';

    public $timestamps = false;

    protected $fillable = ['user_id', 'peran', 'ip_address', 'metode', 'path', 'nama_rute', 'user_agent', 'dikunjungi_at'];

    protected function casts(): array
    {
        return ['dikunjungi_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
