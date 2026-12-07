<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Konsultasi extends Model
{
    use HasUlids;

    protected $table = 'konsultasi';

    public const STATUS = [
        'terjadwal' => 'Terjadwal',
        'check_in' => 'Sudah check-in',
        'dalam_konsultasi' => 'Sedang konsultasi',
        'selesai' => 'Selesai',
        'tidak_hadir' => 'Tidak hadir',
        'batal_pasien' => 'Dibatalkan pasien',
        'batal_dokter' => 'Dibatalkan / ditolak',
        'dijadwal_ulang' => 'Dijadwalkan ulang',
    ];

    // Status yang masih memakan slot dan belum selesai.
    public const AKTIF = ['terjadwal', 'check_in', 'dalam_konsultasi'];

    // Alasan terstruktur saat dokter membatalkan jadwal.
    public const ALASAN_BATAL = [
        'berhalangan' => 'Dokter berhalangan',
        'di_luar_keahlian' => 'Di luar keahlian dokter',
        'lainnya' => 'Alasan lain',
    ];

    // Setiap pembuatan janji dan setiap perubahan status tercatat otomatis di riwayat_janji.
    protected static function booted(): void
    {
        static::created(function (Konsultasi $k) {
            RiwayatJanji::catat($k, null, (string) ($k->status ?? 'terjadwal'));
        });

        static::updated(function (Konsultasi $k) {
            if ($k->wasChanged('status')) {
                RiwayatJanji::catat($k, (string) $k->getOriginal('status'), (string) $k->status);
            }
        });
    }

    protected $fillable = [
        'kode', 'user_id', 'doctor_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'status', 'slot_kunci',
        'qr_token', 'keluhan', 'catatan_dokter', 'alasan_batal', 'alasan_kode', 'doctor_rekomendasi_id',
        'dibatalkan_oleh', 'jadwal_ulang_dari_id', 'check_in_at', 'selesai_at', 'pengingat_at', 'tidak_hadir_at',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'keluhan' => 'encrypted',
        'catatan_dokter' => 'encrypted',
        'check_in_at' => 'datetime',
        'selesai_at' => 'datetime',
        'pengingat_at' => 'datetime',
        'tidak_hadir_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    // Dokter yang disarankan dokter saat jadwal dibatalkan.
    public function rekomendasi(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_rekomendasi_id');
    }

    public function resep(): HasOne
    {
        return $this->hasOne(Resep::class, 'konsultasi_id');
    }

    // Tarif konsultasi saja. Tagihan obat ada di Resep::tagihan().
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'konsultasi_id')->where('jenis', 'konsultasi');
    }

    public function antrean(): HasOne
    {
        return $this->hasOne(Antrean::class, 'konsultasi_id');
    }

    public function asal(): BelongsTo
    {
        return $this->belongsTo(self::class, 'jadwal_ulang_dari_id');
    }

    public function ulang(): HasOne
    {
        return $this->hasOne(self::class, 'jadwal_ulang_dari_id');
    }

    public function isAktif(): bool
    {
        return in_array($this->status, self::AKTIF, true);
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function jamMulai(): string
    {
        return substr((string) $this->jam_mulai, 0, 5);
    }

    public function jamSelesai(): string
    {
        return substr((string) $this->jam_selesai, 0, 5);
    }

    public function waktuMulai(): Carbon
    {
        return Carbon::parse($this->tanggal->format('Y-m-d').' '.$this->jamMulai());
    }

    public function waktuSelesai(): Carbon
    {
        return Carbon::parse($this->tanggal->format('Y-m-d').' '.$this->jamSelesai());
    }

    // Isi QR Code. Awalan SEHATKU| memudahkan petugas mengenali QR milik sistem ini.
    public function qrIsi(): string
    {
        return 'SEHATKU|'.$this->qr_token;
    }

    public static function kodeBaru(): string
    {
        do {
            $kode = 'KNS-'.strtoupper(Str::random(6));
        } while (self::where('kode', $kode)->exists());

        return $kode;
    }

    public static function tokenBaru(): string
    {
        return Str::random(48);
    }
}
