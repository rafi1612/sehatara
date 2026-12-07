<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\Konsultasi;
use App\Services\CheckInMandiriService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

class CheckInMandiriTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function mandiri(): CheckInMandiriService
    {
        return app(CheckInMandiriService::class);
    }

    public function test_token_berlaku_untuk_jendela_sekarang_dan_sebelumnya_lalu_kedaluwarsa(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $t = now()->getTimestamp();

        $this->assertTrue($this->mandiri()->tokenValid($this->mandiri()->tokenPada($t)));
        $this->assertTrue($this->mandiri()->tokenValid($this->mandiri()->tokenPada($t - 300)));
        $this->assertFalse($this->mandiri()->tokenValid($this->mandiri()->tokenPada($t - 600)));
        $this->assertFalse($this->mandiri()->tokenValid(str_repeat('a', 64)));
    }

    public function test_qr_yang_sudah_kedaluwarsa_ditolak_dan_pasien_diarahkan_ke_janji(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');
        $token = $this->mandiri()->tokenSekarang();

        $this->aturWaktu('2026-11-09 09:25'); // dua jendela kemudian
        $this->actingAs($p)->get(route('checkin.mandiri', $token))
            ->assertRedirect(route('akun.janji'))
            ->assertSessionHas('error');

        $this->assertSame('terjadwal', $k->fresh()->status);
    }

    public function test_satu_janji_dalam_jendela_langsung_check_in_dan_nomor_tampil(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');

        $this->actingAs($p)->get(route('checkin.mandiri', $this->mandiri()->tokenSekarang()))
            ->assertRedirect(route('akun.konsultasi', $k))
            ->assertSessionHas('success');

        $this->assertSame('check_in', $k->fresh()->status);
        $this->assertSame('K-001', $k->fresh()->antrean->label);

        $this->actingAs($p)->get(route('akun.konsultasi', $k))->assertOk()->assertSee('K-001');
    }

    public function test_janji_di_luar_jendela_check_in_ditolak_dengan_pesan_jelas(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '12:00'); // jendela baru dibuka pukul 11:00

        $this->actingAs($p)->get(route('checkin.mandiri', $this->mandiri()->tokenSekarang()))
            ->assertRedirect(route('akun.konsultasi', $k))
            ->assertSessionHas('error');

        $this->assertSame('terjadwal', $k->fresh()->status);
        $this->assertSame(0, Antrean::count());
    }

    public function test_sudah_check_in_menampilkan_nomor_lama_dan_tidak_membuat_nomor_baru(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');
        $token = $this->mandiri()->tokenSekarang();

        $this->actingAs($p)->get(route('checkin.mandiri', $token))->assertRedirect();

        $this->actingAs($p)->get(route('checkin.mandiri', $token))
            ->assertRedirect(route('akun.konsultasi', $k))
            ->assertSessionHas('success', 'Anda sudah check-in. Nomor antrean Anda: K-001.');

        $this->assertSame(1, Antrean::count());
    }

    public function test_tanpa_janji_hari_ini_pasien_diberi_tahu(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $p = $this->pasien();

        $this->actingAs($p)->get(route('checkin.mandiri', $this->mandiri()->tokenSekarang()))
            ->assertRedirect(route('akun.janji'))
            ->assertSessionHas('error');
    }

    public function test_lebih_dari_satu_janji_pasien_memilih_dan_hanya_jadwal_terpilih_yang_check_in(): void
    {
        $this->aturWaktu('2026-11-09 09:45');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k1 = $this->konsultasiPada($d, $p, today(), '10:00');
        $k2 = $this->konsultasiPada($d, $p, today(), '10:30');
        $token = $this->mandiri()->tokenSekarang();

        $this->actingAs($p)->get(route('checkin.mandiri', $token))
            ->assertOk()
            ->assertSee('Pilih jadwal check-in');

        $this->actingAs($p)->post(route('checkin.mandiri.simpan', $token), ['konsultasi' => $k2->id])
            ->assertRedirect(route('akun.konsultasi', $k2));

        $this->assertSame('terjadwal', $k1->fresh()->status);
        $this->assertSame('check_in', $k2->fresh()->status);
        $this->assertSame('K-001', $k2->fresh()->antrean->label);
    }

    public function test_check_in_ganda_oleh_mandiri_dan_admin_tidak_membuat_dua_nomor(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');

        $this->actingAs($p)->get(route('checkin.mandiri', $this->mandiri()->tokenSekarang()))->assertRedirect();

        $this->actingAs($this->akunRole('admin'))
            ->post(route('admin.operasional.checkin'), ['qr' => $k->kode])
            ->assertSessionHasErrors('qr');

        $this->assertSame(1, Antrean::count());
        $this->assertSame('K-001', $k->fresh()->antrean->label);
    }

    public function test_geofence_meminta_lokasi_menolak_di_luar_radius_dan_menerima_di_klinik(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        config([
            'sehatku.checkin_mandiri.geofence.aktif' => true,
            'sehatku.checkin_mandiri.geofence.lat' => -6.6000,
            'sehatku.checkin_mandiri.geofence.lng' => 106.8000,
            'sehatku.checkin_mandiri.geofence.radius_meter' => 150,
        ]);
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');
        $token = $this->mandiri()->tokenSekarang();

        // Tanpa lokasi, halaman meminta lokasi lebih dulu.
        $this->actingAs($p)->get(route('checkin.mandiri', $token))->assertOk()->assertViewIs('checkin.lokasi');

        // Sekitar 2 km dari klinik: ditolak.
        $this->actingAs($p)->post(route('checkin.mandiri.simpan', $token), [
            'konsultasi' => $k->id, 'lat' => -6.6180, 'lng' => 106.8000,
        ])->assertRedirect(route('akun.konsultasi', $k))->assertSessionHas('error');
        $this->assertSame('terjadwal', $k->fresh()->status);

        // Lokasi tidak dikirim sama sekali: ditolak dengan pesan meminta lokasi.
        $this->actingAs($p)->post(route('checkin.mandiri.simpan', $token), [
            'konsultasi' => $k->id, 'lat' => '', 'lng' => '',
        ])->assertSessionHas('error');
        $this->assertSame('terjadwal', $k->fresh()->status);

        // Sekitar 55 m dari klinik: diterima.
        $this->actingAs($p)->post(route('checkin.mandiri.simpan', $token), [
            'konsultasi' => $k->id, 'lat' => -6.6005, 'lng' => 106.8000,
        ])->assertSessionHas('success');
        $this->assertSame('check_in', $k->fresh()->status);
    }

    public function test_geofence_mati_secara_bawaan_sehingga_check_in_tidak_meminta_lokasi(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');

        $this->assertFalse($this->mandiri()->geofenceAktif());
        $this->actingAs($p)->get(route('checkin.mandiri', $this->mandiri()->tokenSekarang()))
            ->assertRedirect(route('akun.konsultasi', $k));
        $this->assertSame('check_in', $k->fresh()->status);
    }

    public function test_tombol_check_in_tanpa_qr_mati_secara_bawaan_dan_bisa_dihidupkan(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');

        $this->actingAs($p)->post(route('akun.checkin', $k))->assertNotFound();
        $this->assertSame('terjadwal', $k->fresh()->status);

        config(['sehatku.checkin_mandiri.tombol_tanpa_qr' => true]);

        $this->actingAs($p)->post(route('akun.checkin', $k))->assertRedirect(route('akun.konsultasi', $k));
        $this->assertSame('check_in', $k->fresh()->status);
    }

    public function test_tombol_check_in_tanpa_qr_hanya_untuk_pemilik_janji(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        config(['sehatku.checkin_mandiri.tombol_tanpa_qr' => true]);
        $d = $this->buatDokter();
        $k = $this->konsultasiPada($d, $this->pasien(), today(), '10:00');

        $this->actingAs($this->pasien('lain@example.test'))->post(route('akun.checkin', $k))->assertNotFound();
        $this->assertSame('terjadwal', $k->fresh()->status);
    }

    public function test_pasien_belum_login_diarahkan_ke_masuk_lalu_kembali_ke_halaman_qr(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $this->konsultasiPada($d, $p, today(), '10:00');
        $token = $this->mandiri()->tokenSekarang();

        $this->get(route('checkin.mandiri', $token))->assertRedirect(route('masuk'));

        $this->post(route('masuk.post'), ['email' => $p->email, 'password' => 'rahasia123'])
            ->assertRedirectContains('/checkin/'.$token);
    }
}
