<?php

namespace App\Services;

use App\Models\Konsultasi;
use App\Models\Pembayaran;
use App\Models\RiwayatAkun;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Nonaktifkan, aktifkan kembali, dan hapus akun pasien.
// Akun baru harus berumur 7 hari sebelum bisa dihapus. Menonaktifkan tidak dibatasi.
class AkunService
{
    public const TUNGGU_HAPUS_HARI = 7;

    // Menentukan apakah akun boleh dihapus sekarang, dan alasannya bila belum.
    public static function statusHapus(User $u): array
    {
        $bisaSejak = $u->created_at->copy()->addDays(self::TUNGGU_HAPUS_HARI);
        $alasan = [];

        if (now()->lt($bisaSejak)) {
            $alasan[] = 'Akun baru bisa dihapus mulai '.$bisaSejak->translatedFormat('d F Y').'.';
        }
        if (Konsultasi::where('user_id', $u->id)->whereIn('status', ['terjadwal', 'check_in', 'dalam_konsultasi'])->exists()) {
            $alasan[] = 'Masih ada janji yang akan datang atau sedang berjalan. Batalkan janji itu dulu.';
        }
        if (Pembayaran::whereHas('konsultasi', fn ($q) => $q->where('user_id', $u->id))
            ->where('status', '!=', 'lunas')->where('jumlah', '>', 0)->exists()) {
            $alasan[] = 'Masih ada tagihan yang belum lunas. Lunasi atau batalkan dulu.';
        }

        return ['bisa' => $alasan === [], 'sejak' => $bisaSejak, 'alasan' => $alasan];
    }

    public function nonaktifkan(User $u): void
    {
        DB::transaction(function () use ($u) {
            $u->forceFill(['nonaktif_at' => now()])->save();
            $this->catat($u, 'nonaktifkan', 'Akun dinonaktifkan oleh pemilik.');
        });
    }

    // Dipanggil saat pemilik masuk lagi. Akun nonaktif kembali aktif.
    public function aktifkanUlang(User $u): void
    {
        if ($u->nonaktif_at === null) {
            return;
        }

        DB::transaction(function () use ($u) {
            $u->forceFill(['nonaktif_at' => null])->save();
            $this->catat($u, 'aktifkan_ulang', 'Akun diaktifkan kembali saat masuk.');
        });
    }

    // Menghapus akun. Konsultasi, resep, dan pembayaran tetap tersimpan dengan user_id = NULL.
    public function hapus(User $u, string $konfirmasiEmail): void
    {
        if (! $u->isPasien()) {
            throw ValidationException::withMessages(['hapus' => 'Akun ini tidak bisa dihapus dari halaman ini.']);
        }
        if (mb_strtolower(trim($konfirmasiEmail)) !== mb_strtolower((string) $u->email)) {
            throw ValidationException::withMessages(['konfirmasi_email' => 'Email tidak sama dengan email akun Anda.']);
        }

        $status = self::statusHapus($u);
        if (! $status['bisa']) {
            throw ValidationException::withMessages(['hapus' => implode(' ', $status['alasan'])]);
        }

        DB::transaction(function () use ($u) {
            // Dicatat dulu. Baris riwayat ini ikut menjadi NULL saat akun dihapus, tanpa identitas.
            $this->catat($u, 'hapus', 'Akun dihapus oleh pemilik.');
            DB::table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $u->id)
                ->delete();
            DB::table('password_reset_tokens')->where('email', $u->email)->delete();
            $u->delete();
        });
    }

    public function catat(?User $u, string $aksi, ?string $keterangan = null): void
    {
        RiwayatAkun::create([
            'user_id' => $u?->id,
            'peran' => $u?->role,
            'aksi' => $aksi,
            'keterangan' => $keterangan,
            'dicatat_at' => now(),
        ]);
    }
}
