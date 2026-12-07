<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Konsultasi;
use App\Models\User;
use App\Services\KonsultasiService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

class NotifikasiPetugasTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function judulNotifikasi(User $u, string $judul): int
    {
        return $u->notifications()->get()->filter(fn ($n) => ($n->data['judul'] ?? null) === $judul)->count();
    }

    public function test_pemesanan_baru_memberi_tahu_semua_akun_petugas(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $this->jadwalSetiapHari($d);
        $p = $this->pasien();
        $petugasA = $this->akunRole('petugas', 'petugas1@example.test');
        $petugasB = $this->akunRole('petugas', 'petugas2@example.test');

        app(KonsultasiService::class)->pesan($p, $d->fresh(), Carbon::parse('2026-11-10'), '10:00');

        $this->assertSame(1, $this->judulNotifikasi($petugasA, 'Jadwal konsultasi baru'));
        $this->assertSame(1, $this->judulNotifikasi($petugasB, 'Jadwal konsultasi baru'));
    }

    public function test_pembatalan_oleh_pasien_memberi_tahu_petugas(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $petugas = $this->akunRole('petugas');
        $k = $this->konsultasiPada($d, $p, Carbon::parse('2026-11-10'), '10:00');

        app(KonsultasiService::class)->batalkan($k, 'pasien');

        $this->assertSame(1, $this->judulNotifikasi($petugas, 'Pasien membatalkan konsultasi'));
    }

    public function test_notifikasi_petugas_bisa_dibaca_halaman_staf(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $this->jadwalSetiapHari($d);
        $petugas = $this->akunRole('petugas');

        app(KonsultasiService::class)->pesan($this->pasien(), $d->fresh(), Carbon::parse('2026-11-10'), '10:00');

        $this->actingAs($petugas)->get(route('staf.notifikasi'))
            ->assertOk()
            ->assertSee('Jadwal konsultasi baru');
    }
}
