<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\Pembayaran;
use App\Models\Resep;
use App\Services\AntreanService;
use App\Services\CheckInMandiriService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

// QR loket, layar antrean publik, dan cetak resep untuk pasien dan apoteker.
class LayarQrCetakTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_qr_loket_hanya_bisa_dibuka_admin(): void
    {
        $this->actingAs($this->pasien())->get(route('admin.operasional.qr'))->assertRedirect(\App\Support\Tautan::beranda());

        $this->actingAs($this->akunRole('admin'))->get(route('admin.operasional.qr'))
            ->assertOk()
            ->assertSee('qr-loket');
    }

    public function test_qr_json_berisi_url_check_in_yang_berganti_dan_token_lama_kedaluwarsa(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $admin = $this->akunRole('admin');

        $json = $this->actingAs($admin)->getJson(route('admin.operasional.qr.data'))->assertOk()->json();
        $this->assertStringContainsString('/checkin/', $json['url']);
        $token = Str::afterLast($json['url'], '/');
        $this->assertTrue(app(CheckInMandiriService::class)->tokenValid($token));

        // Dua jendela (10 menit) kemudian: token pertama sudah tidak berlaku.
        $this->aturWaktu('2026-11-09 09:25');
        $this->assertFalse(app(CheckInMandiriService::class)->tokenValid($token));
        $baru = $this->actingAs($admin)->getJson(route('admin.operasional.qr.data'))->json('url');
        $this->assertNotSame($json['url'], $baru);
    }

    public function test_antrean_layar_menampilkan_nomor_dipanggil_tanpa_data_pribadi(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter(['nama' => 'dr. Rina']);
        $p = $this->pasien('rahasia@example.test', 'Budi Rahasia');
        $k = $this->konsultasiPada($d, $p, today(), '10:00', 'dalam_konsultasi');

        $antrean = app(AntreanService::class)->ambil(Antrean::loketDokter($d->id), 'K', today(), ['konsultasi_id' => $k->id]);
        $antrean->update(['status' => 'dipanggil']);

        $apotek = app(AntreanService::class)->ambil(Antrean::LOKET_APOTEK, 'A', today());
        $apotek->update(['status' => 'dipanggil']);

        $this->getJson(route('antrean.layar.data'))
            ->assertOk()
            ->assertJsonPath('dokter.0.nama', 'dr. Rina')
            ->assertJsonPath('dokter.0.antrean', 'K-001')
            ->assertJsonPath('apotek.antrean', 'A-001')
            ->assertDontSee('Budi Rahasia')
            ->assertDontSee('rahasia@example.test');

        $this->get(route('antrean.layar'))
            ->assertOk()
            ->assertSee('dr. Rina')
            ->assertDontSee('Budi Rahasia')
            ->assertDontSee('rahasia@example.test');
    }

    public function test_antrean_layar_tidak_menampilkan_nomor_yang_belum_dipanggil(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter(['nama' => 'dr. Rina']);
        $k = $this->konsultasiPada($d, $this->pasien(), today(), '10:00', 'check_in');
        app(AntreanService::class)->ambil(Antrean::loketDokter($d->id), 'K', today(), ['konsultasi_id' => $k->id]);

        $this->getJson(route('antrean.layar.data'))
            ->assertOk()
            ->assertJsonPath('dokter.0.antrean', null)
            ->assertJsonPath('apotek.antrean', null);
    }

    public function test_cetak_resep_untuk_pemilik_dan_apoteker_tetapi_tidak_untuk_orang_lain(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter(['nama' => 'dr. Cetak']);
        $p = $this->pasien('cetak@example.test', 'Siti Cetak');
        $lain = $this->pasien('lain-cetak@example.test');
        $k = $this->konsultasiPada($d, $p, today(), '10:00', 'selesai');

        $resep = Resep::create([
            'kode' => Resep::kodeBaru(), 'konsultasi_id' => $k->id, 'user_id' => $p->id,
            'doctor_id' => $d->id, 'catatan' => 'Minum air putih', 'status' => 'diterbitkan',
        ]);
        $resep->items()->create([
            'nama_obat' => 'Paracetamol', 'dosis' => '500 mg', 'aturan_pakai' => '3x sehari', 'jumlah' => 10,
        ]);

        // Resep baru bisa dicetak setelah tagihan obatnya lunas.
        $this->actingAs($p)->get(route('akun.resep.cetak', $resep))->assertForbidden();
        Pembayaran::create([
            'konsultasi_id' => $k->id, 'jenis' => 'obat', 'resep_id' => $resep->id,
            'jumlah' => 0, 'status' => 'lunas', 'metode' => 'gratis', 'lunas_at' => now(),
        ]);

        $this->actingAs($p)->get(route('akun.resep.cetak', $resep))
            ->assertOk()
            ->assertSee($resep->kode)
            ->assertSee('Paracetamol')
            ->assertSee('Resep Obat');

        $this->actingAs($lain)->get(route('akun.resep.cetak', $resep))->assertNotFound();

        $this->actingAs($this->akunRole('apoteker'))->get(route('apoteker.resep.cetak', $resep))
            ->assertOk()
            ->assertSee('Siti Cetak');
    }

    public function test_check_in_admin_sebagai_cadangan_tetap_berjalan_dengan_kode_konsultasi(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $k = $this->konsultasiPada($d, $this->pasien(), today(), '10:00');

        $this->actingAs($this->akunRole('admin'))
            ->post(route('admin.operasional.checkin'), ['qr' => $k->kode])
            ->assertSessionHas('success');

        $this->assertSame('check_in', $k->fresh()->status);
        $this->assertSame('K-001', $k->fresh()->antrean->label);
    }
}
