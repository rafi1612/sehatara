<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Resep extends Model
{
    use HasUlids;

    protected $table = 'resep';

    public const STATUS = [
        'diterbitkan' => 'Diterbitkan',
        'diteruskan_apotek' => 'Diteruskan ke apotek',
        'sedang_disiapkan' => 'Sedang disiapkan',
        'siap_diambil' => 'Siap diambil',
        'diambil' => 'Sudah diambil',
    ];

    // Alur status apotek: status saat ini => status berikutnya.
    public const ALUR_APOTEK = [
        'diteruskan_apotek' => 'sedang_disiapkan',
        'sedang_disiapkan' => 'siap_diambil',
        'siap_diambil' => 'diambil',
    ];

    protected $fillable = [
        'kode', 'konsultasi_id', 'user_id', 'doctor_id', 'catatan', 'status', 'diteruskan_at', 'apoteker_id',
        'ditangani_at', 'biaya_layanan', 'diskon', 'harga_diatur_at', 'harga_diatur_oleh',
    ];

    protected $casts = [
        'diteruskan_at' => 'datetime',
        'ditangani_at' => 'datetime',
        'harga_diatur_at' => 'datetime',
        'catatan' => 'encrypted',
    ];

    // Apoteker yang mengambil resep ini. Kosong sampai apoteker pertama menekan "Mulai siapkan".
    public function penangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'apoteker_id');
    }

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasi_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ResepObat::class, 'resep_id');
    }

    public function antrean(): HasOne
    {
        return $this->hasOne(Antrean::class, 'resep_id');
    }

    // Tagihan obat resep ini. Resep hanya bisa disiapkan dan diberikan setelah tagihan ini lunas.
    public function tagihan(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'resep_id')->where('jenis', 'obat');
    }

    // Dicek langsung ke database, bukan dari cache relasi, agar tetap benar saat status berubah bersamaan.
    public function sudahLunas(): bool
    {
        return $this->tagihan()->where('status', 'lunas')->exists();
    }

    public function hargaDiatur(): bool
    {
        return $this->harga_diatur_at !== null;
    }

    public function subtotalObat(): int
    {
        return (int) $this->items->sum(fn (ResepObat $i) => (int) $i->harga_satuan * (int) $i->jumlah);
    }

    // Total tagihan obat: subtotal obat + biaya layanan apotek - diskon. Tidak pernah negatif.
    public function totalObat(): int
    {
        return max(0, $this->subtotalObat() + (int) $this->biaya_layanan - (int) $this->diskon);
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public static function kodeBaru(): string
    {
        do {
            $kode = 'RSP-'.strtoupper(Str::random(6));
        } while (self::where('kode', $kode)->exists());

        return $kode;
    }
}
