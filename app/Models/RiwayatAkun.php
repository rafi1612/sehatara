<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

// Catatan kejadian akun (daftar, nonaktifkan, hapus). Tidak menyimpan nama atau email.
// Saat akun dihapus, user_id menjadi NULL dan catatannya tetap ada.
class RiwayatAkun extends Model
{
    use HasUlids;

    protected $table = 'riwayat_akun';

    public $timestamps = false;

    protected $fillable = ['user_id', 'peran', 'aksi', 'keterangan', 'dicatat_at'];

    protected $casts = ['dicatat_at' => 'datetime'];
}
