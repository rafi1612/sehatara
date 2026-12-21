<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasUlids;

    use Notifiable;

    public const PERAN = ['user' => 'Pasien', 'dokter' => 'Dokter', 'apoteker' => 'Apoteker', 'petugas' => 'Petugas', 'admin' => 'Admin'];

    public const JENIS_KELAMIN = ['L' => 'Laki-Laki', 'P' => 'Perempuan'];

    // Awalan isi QR pribadi pasien. Pemindai petugas memakainya untuk membedakan dari QR loket.
    public const PREFIX_QR_PASIEN = 'SEHATKU-PASIEN|';

    protected $fillable = ['name', 'email', 'telepon', 'tanggal_lahir', 'jenis_kelamin', 'kota', 'password', 'pin', 'role', 'doctor_id', 'avatar', 'google_id'];

    protected $hidden = ['password', 'remember_token', 'pin', 'qr_pasien'];

    // Telepon dan kota terenkripsi. Jika nilai lama tidak bisa dibaca (misalnya APP_KEY berbeda saat data dimasukkan),
    // halaman tetap tampil dan kolom itu dianggap kosong, bukan menghasilkan 500. Pengguna bisa mengisi ulang di Ubah Profil.
    public function getAttribute($key)
    {
        if (in_array($key, ['telepon', 'kota'], true)) {
            try {
                return parent::getAttribute($key);
            } catch (DecryptException) {
                return null;
            }
        }

        return parent::getAttribute($key);
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
            'telepon' => 'encrypted',
            'kota' => 'encrypted',
            'nonaktif_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDokter(): bool
    {
        return $this->role === 'dokter' && $this->doctor_id !== null;
    }

    public function isApoteker(): bool
    {
        return $this->role === 'apoteker';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    // Dokter, apoteker, dan petugas masuk lewat Portal Staf, pasien lewat halaman Masuk.
    public function isStaf(): bool
    {
        return in_array($this->role, ['dokter', 'apoteker', 'petugas'], true);
    }

    public function isPasien(): bool
    {
        return $this->role === 'user';
    }

    // Nama depan untuk tombol akun di header.
    public function namaDepan(): string
    {
        return Str::limit(Str::before(trim($this->name), ' '), 14, '');
    }

    // Nomor telepon untuk tampilan daftar admin: empat digit awal dan akhir saja, sisanya disamarkan.
    public function teleponSamar(): ?string
    {
        $t = (string) $this->telepon;
        if ($t === '') {
            return null;
        }
        if (mb_strlen($t) <= 8) {
            return $t;
        }

        return mb_substr($t, 0, 4).' '.str_repeat('•', max(mb_strlen($t) - 8, 3)).' '.mb_substr($t, -4);
    }

    public function jenisKelaminLabel(): string
    {
        return self::JENIS_KELAMIN[$this->jenis_kelamin] ?? '-';
    }

    /**
     * Menyeragamkan nomor telepon ke format lokal (08xxxxxxxxxx).
     * +62 812-3456-7890, 62812..., dan 0812 3456 7890 semuanya menjadi 081234567890.
     * Masukan yang mengandung huruf dikembalikan apa adanya agar ditolak oleh validasi.
     */
    public static function normalisasiTelepon(?string $nilai): ?string
    {
        $nilai = trim((string) $nilai);
        if ($nilai === '') {
            return null;
        }
        if (preg_match('/[^0-9+\s\-().]/', $nilai)) {
            return $nilai;
        }

        $digit = preg_replace('/\D+/', '', $nilai);
        if (str_starts_with($digit, '62')) {
            $digit = '0'.substr($digit, 2);
        } elseif (! str_starts_with($digit, '0')) {
            $digit = '0'.$digit;
        }

        return $digit;
    }

    // Isi QR pribadi pasien. Token dibuat saat pertama dibutuhkan dan tidak memuat data pribadi.
    public function qrPasienTeks(): string
    {
        if (! $this->qr_pasien) {
            $this->perbaruiQrPasien();
        }

        return self::PREFIX_QR_PASIEN.$this->qr_pasien;
    }

    // Membuat token baru. QR lama langsung tidak berlaku.
    public function perbaruiQrPasien(): void
    {
        $this->forceFill(['qr_pasien' => bin2hex(random_bytes(32))])->save();
    }

    public function namaPeran(): string
    {
        return self::PERAN[$this->role] ?? 'Pengguna';
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    // Halaman utama setiap peran. Dipakai setelah masuk dan saat akses ditolak.
    public function beranda(): string
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'dokter' => route('dokter.index'),
            'apoteker' => route('apoteker.index'),
            'petugas' => route('petugas.index'),
            'user' => route('akun.index'),
            default => \App\Support\Tautan::beranda(),
        };
    }
}
