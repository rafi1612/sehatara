<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Bidang keahlian dokter di dalam satu jenis (mis. Jantung, Anak). Slug-nya disimpan di kolom doctors.bidang.
class BidangDokter extends Model
{
    use HasUlids;

    protected $table = 'bidang_dokter';

    protected $fillable = ['jenis_dokter_id', 'slug', 'nama', 'contoh', 'urutan', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    // Bidang bawaan sistem: dipakai sebagai cadangan untuk dokter tanpa bidang, jadi tidak boleh dihapus atau dinonaktifkan.
    public const BAWAAN = 'umum';

    private static ?array $nama = null;

    protected static function booted(): void
    {
        static::saved(fn () => self::$nama = null);
        static::deleted(fn () => self::$nama = null);
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisDokter::class, 'jenis_dokter_id');
    }

    public function bawaan(): bool
    {
        return $this->slug === self::BAWAAN;
    }

    // Nama tampilan untuk slug bidang. Memakai daftar bawaan di kode bila slug tidak ada di database.
    public static function namaDari(string $slug): string
    {
        self::$nama ??= static::pluck('nama', 'slug')->all();

        return self::$nama[$slug] ?? (Doctor::BIDANG[$slug]['nama'] ?? 'Dokter Umum');
    }
}
