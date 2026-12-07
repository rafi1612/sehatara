<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Tagihan. Ada dua jenis untuk satu konsultasi:
//   konsultasi : tarif dokter, muncul setelah dokter menandai konsultasi selesai.
//   obat       : harga resep yang ditetapkan apoteker. Wajib lunas sebelum resep diberikan.
// Alur status: belum_bayar -> menunggu_konfirmasi (tunai/transfer, dikonfirmasi petugas)
//              belum_bayar -> menunggu_pembayaran (online) -> lunas (otomatis dari Midtrans)
// Aturan lengkapnya ada di PembayaranService.
class Pembayaran extends Model
{
    use HasUlids;

    protected $table = 'pembayaran';

    public const JENIS = [
        'konsultasi' => 'Tarif konsultasi',
        'obat' => 'Tagihan obat',
    ];

    public const STATUS = [
        'belum_bayar' => 'Belum dibayar',
        'menunggu_konfirmasi' => 'Menunggu konfirmasi petugas',
        'menunggu_pembayaran' => 'Menunggu pembayaran online',
        'lunas' => 'Lunas',
    ];

    // Cara bayar manual yang dipilih pasien dan dikonfirmasi petugas loket.
    public const METODE_MANUAL = [
        'tunai' => 'Tunai di loket',
        'transfer' => 'Transfer bank',
    ];

    // Semua label metode yang pernah tersimpan, termasuk data lama.
    public const METODE = [
        'online' => 'Pembayaran online',
        'tunai' => 'Tunai di loket',
        'transfer' => 'Transfer bank',
        'qris' => 'QRIS',
        'gratis' => 'Gratis',
    ];

    protected $fillable = [
        'konsultasi_id', 'jenis', 'resep_id', 'jumlah', 'status', 'metode', 'dipilih_at', 'lunas_at',
        'dikonfirmasi_oleh', 'gateway', 'gateway_order_id', 'gateway_redirect_url', 'gateway_status',
        'gateway_jenis', 'gateway_diperbarui_at',
        'metode_bayar_id', 'tujuan_nama', 'tujuan_nomor', 'tujuan_atas_nama',
    ];

    protected $casts = [
        'dipilih_at' => 'datetime',
        'lunas_at' => 'datetime',
        'gateway_diperbarui_at' => 'datetime',
        'tujuan_nomor' => 'encrypted',
    ];

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasi_id');
    }

    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }

    public function metodeBayar(): BelongsTo
    {
        return $this->belongsTo(MetodeBayar::class, 'metode_bayar_id');
    }

    // Tujuan transfer yang dipilih pasien. Memakai salinan saat pemilihan, sehingga tetap benar meski rekening diubah admin.
    public function tujuanLabel(): string
    {
        if ($this->metode !== 'transfer' || ! $this->tujuan_nama) {
            return $this->metodeLabel();
        }

        return 'Transfer ke '.$this->tujuan_nama.($this->tujuan_atas_nama ? ' a.n. '.$this->tujuan_atas_nama : '');
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    public function lunas(): bool
    {
        return $this->status === 'lunas';
    }

    public function bisaDibayar(): bool
    {
        return ! $this->lunas() && (int) $this->jumlah > 0;
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function metodeLabel(): string
    {
        return self::METODE[$this->metode] ?? '-';
    }

    public function jenisLabel(): string
    {
        return self::JENIS[$this->jenis] ?? 'Tagihan';
    }

    public static function rupiah(int $nilai): string
    {
        return 'Rp '.number_format($nilai, 0, ',', '.');
    }
}
