<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Konsultasi;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Pencarian janji untuk check-in di loket. Dipakai bersama oleh meja operasional admin dan petugas.
// Kelas pemakai wajib punya properti $mandiri (CheckInMandiriService).
trait CariJanjiLoket
{
    // Menerima QR pribadi pasien, QR loket (SEHATKU|token), maupun kode konsultasi yang diketik manual.
    private function cariJanji(string $masukan): Konsultasi
    {
        if (str_starts_with($masukan, User::PREFIX_QR_PASIEN)) {
            return $this->janjiDariQrPasien(trim(substr($masukan, strlen(User::PREFIX_QR_PASIEN))));
        }

        $token = trim(Str::after($masukan, 'SEHATKU|'));
        $k = Konsultasi::where(fn ($q) => $q->where('qr_token', $token)->orWhere('kode', Str::upper($token)))->first();
        if (! $k) {
            throw ValidationException::withMessages(['qr' => 'QR Code atau kode konsultasi tidak dikenali.']);
        }

        return $k;
    }

    // QR pasien hanya mengenali pemilik akun. Petugas tetap memakai aturan check-in yang sama dengan loket.
    private function janjiDariQrPasien(string $token): Konsultasi
    {
        $pasien = $token !== '' ? User::where('qr_pasien', $token)->where('role', 'user')->first() : null;
        if (! $pasien) {
            throw ValidationException::withMessages(['qr' => 'QR pasien tidak dikenali. Minta pasien memperbarui QR di akun mereka.']);
        }

        $janji = $this->mandiri->janjiHariIni($pasien);
        $sudah = $janji->first(fn (Konsultasi $k) => in_array($k->status, ['check_in', 'dalam_konsultasi'], true));
        if ($sudah) {
            throw ValidationException::withMessages(['qr' => $pasien->name.' sudah check-in hari ini.']);
        }

        $terjadwal = $janji->where('status', 'terjadwal')->values();
        if ($terjadwal->isEmpty()) {
            throw ValidationException::withMessages(['qr' => $pasien->name.' tidak memiliki janji yang bisa di-check-in hari ini.']);
        }

        // Lebih dari satu janji: petugas tidak menebak. Pilih janji lewat kode konsultasi.
        if ($terjadwal->count() > 1) {
            throw ValidationException::withMessages(['qr' => $pasien->name.' memiliki lebih dari satu janji hari ini. Check-in lewat kode konsultasi.']);
        }

        return $terjadwal->first();
    }
}
