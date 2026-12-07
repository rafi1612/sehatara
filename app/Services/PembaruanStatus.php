<?php

namespace App\Services;

use App\Models\Antrean;
use App\Models\Konsultasi;
use App\Models\User;
use Carbon\Carbon;

// Sidik jari data yang sedang ditampilkan kepada setiap peran.
// Halaman mengecek sidik jari ini secara berkala. Jika berubah, halaman dimuat ulang sehingga data terbaru tampil.
// Sidik jari hanya memuat status dan nomor antrean, bukan data pribadi lengkap.
class PembaruanStatus
{
    public function sig(User $user, ?string $tanggal = null): string
    {
        $data = [
            'notif' => $user->unreadNotifications()->count(),
            'notif_id' => $user->notifications()->latest()->value('id'),
        ];

        if ($user->isDokter()) {
            $data['janji'] = $this->janjiDokter($user->doctor_id, $this->hari($tanggal));
        } elseif ($user->isApoteker()) {
            $data['apotek'] = $this->antreanApotek();
        } elseif ($user->isPetugas()) {
            $data['janji'] = $this->janjiPetugas();
        } elseif ($user->isPasien()) {
            $data['janji'] = $this->janjiPasien($user->id);
        }

        return md5(json_encode($data));
    }

    private function hari(?string $tanggal): Carbon
    {
        if ($tanggal && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return Carbon::parse($tanggal)->startOfDay();
        }

        return today();
    }

    private function janjiDokter(string $doctorId, Carbon $hari): array
    {
        return $this->ringkas(
            Konsultasi::where('doctor_id', $doctorId)->whereDate('tanggal', $hari)
        );
    }

    private function janjiHari(Carbon $hari): array
    {
        return $this->ringkas(
            Konsultasi::whereDate('tanggal', $hari)
        );
    }

    // Petugas melihat janji hari ini sampai 14 hari ke depan, karena pasien bisa memesan jauh-jauh hari.
    private function janjiPetugas(): array
    {
        return $this->ringkas(
            Konsultasi::whereBetween('tanggal', [today()->toDateString(), today()->addDays(14)->toDateString()])
        );
    }

    private function janjiPasien(string $userId): array
    {
        return $this->ringkas(
            Konsultasi::where('user_id', $userId)->orderByDesc('id')->limit(50)
        );
    }

    // Status janji, nomor antrean dokter, dan status resep. Dipakai untuk dokter, petugas, dan pasien.
    private function ringkas($query): array
    {
        return $query
            ->with(['antrean:id,konsultasi_id,label,status', 'resep:id,konsultasi_id,status', 'resep.tagihan:id,resep_id,status', 'pembayaran:id,konsultasi_id,status'])
            ->orderBy('id')
            ->get(['id', 'status'])
            ->map(fn (Konsultasi $k) => [
                $k->id,
                $k->status,
                $k->antrean?->label,
                $k->antrean?->status,
                $k->resep?->status,
                $k->resep?->tagihan?->status,
                $k->pembayaran?->status,
            ])
            ->values()
            ->all();
    }

    // Antrean apotek hari ini beserta status resepnya.
    private function antreanApotek(): array
    {
        return Antrean::with(['resep:id,status,apoteker_id,harga_diatur_at', 'resep.tagihan:id,resep_id,status'])
            ->where('loket', Antrean::LOKET_APOTEK)
            ->whereDate('tanggal', today())
            ->orderBy('id')
            ->get(['id', 'label', 'status', 'resep_id'])
            ->map(fn (Antrean $a) => [$a->id, $a->label, $a->status, $a->resep?->status, $a->resep?->apoteker_id, $a->resep?->tagihan?->status, $a->resep?->harga_diatur_at?->timestamp])
            ->values()
            ->all();
    }
}
