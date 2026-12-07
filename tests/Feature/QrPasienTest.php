<?php

namespace Tests\Feature;

use App\Models\Konsultasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

class QrPasienTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_qr_pasien_dibuat_sekali_dan_tetap_sama(): void
    {
        $p = $this->pasien();

        $this->actingAs($p)->get(route('akun.index'))->assertOk()->assertSee('QR Pasien Saya');
        $token = $p->fresh()->qr_pasien;

        $this->assertNotNull($token);
        $this->assertSame(64, strlen($token));

        $this->actingAs($p)->get(route('akun.index'))->assertOk();
        $this->assertSame($token, $p->fresh()->qr_pasien);
    }

    public function test_petugas_check_in_lewat_qr_pasien_dan_nomor_antrean_terbit(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');
        $qr = $p->qrPasienTeks();

        $this->actingAs($this->akunRole('admin'))
            ->postJson(route('admin.operasional.checkin'), ['qr' => $qr])
            ->assertOk()
            ->assertJson(['ok' => true, 'pasien' => $p->name]);

        $this->assertSame('check_in', $k->fresh()->status);
    }

    public function test_qr_lama_tidak_berlaku_setelah_dibuat_ulang(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $this->konsultasiPada($d, $p, today(), '10:00');
        $lama = $p->qrPasienTeks();

        $this->actingAs($p)->post(route('akun.qr.perbarui'))->assertRedirect(route('akun.index'));
        $baru = $p->fresh()->qrPasienTeks();
        $this->assertNotSame($lama, $baru);

        $admin = $this->akunRole('admin');
        $this->actingAs($admin)->postJson(route('admin.operasional.checkin'), ['qr' => $lama])
            ->assertStatus(422)->assertJsonPath('ok', false);
        $this->actingAs($admin)->postJson(route('admin.operasional.checkin'), ['qr' => $baru])
            ->assertOk()->assertJsonPath('ok', true);
    }

    public function test_pasien_tanpa_janji_hari_ini_ditolak(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $p = $this->pasien();

        $this->actingAs($this->akunRole('admin'))
            ->postJson(route('admin.operasional.checkin'), ['qr' => $p->qrPasienTeks()])
            ->assertStatus(422)
            ->assertJsonPath('pesan', $p->name.' tidak memiliki janji yang bisa di-check-in hari ini.');
    }

    public function test_pasien_dengan_dua_janji_hari_ini_tidak_ditebak(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $this->konsultasiPada($d, $p, today(), '10:00');
        $this->konsultasiPada($d, $p, today(), '11:00');

        $this->actingAs($this->akunRole('admin'))
            ->postJson(route('admin.operasional.checkin'), ['qr' => $p->qrPasienTeks()])
            ->assertStatus(422)->assertJsonPath('ok', false);

        $this->assertSame(0, Konsultasi::where('status', 'check_in')->count());
    }

    public function test_token_pasien_tidak_dikenali_dan_qr_loket_tetap_berfungsi(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $admin = $this->akunRole('admin');

        $this->actingAs($admin)->postJson(route('admin.operasional.checkin'), ['qr' => 'SEHATKU-PASIEN|'.str_repeat('a', 64)])
            ->assertStatus(422)->assertJsonPath('ok', false);

        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');

        $this->actingAs($admin)->postJson(route('admin.operasional.checkin'), ['qr' => $k->qr_token])
            ->assertOk()->assertJsonPath('ok', true);
    }

    public function test_akun_dokter_tidak_bisa_dipakai_sebagai_qr_pasien(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $dokter = $this->akunRole('dokter');
        $token = $dokter->qrPasienTeks();

        $this->actingAs($this->akunRole('admin', 'admin2@example.test'))
            ->postJson(route('admin.operasional.checkin'), ['qr' => $token])
            ->assertStatus(422)->assertJsonPath('ok', false);
    }
}
