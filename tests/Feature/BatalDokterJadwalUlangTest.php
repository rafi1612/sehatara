<?php

namespace Tests\Feature;

use App\Models\Konsultasi;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

// Dokter membatalkan dengan alasan dan rekomendasi, lalu pasien memilih jadwal ulang atau dokter lain.
class BatalDokterJadwalUlangTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_dokter_membatalkan_dengan_alasan_dan_rekomendasi_lalu_pasien_diberi_alasan_dan_tautan(): void
    {
        $this->aturWaktu('2026-11-09 08:00');
        $asal = $this->buatDokter(['nama' => 'dr. Asal']);
        $rekom = $this->buatDokter(['nama' => 'dr. Rekom']);
        $p = $this->pasien();
        $k = $this->konsultasiPada($asal, $p, today(), '10:00');

        $this->actingAs($this->akunDokter($asal))->post(route('dokter.batal', $k), [
            'alasan_kode' => 'berhalangan',
            'alasan' => 'Ada tugas mendadak',
            'doctor_rekomendasi_id' => $rekom->id,
        ])->assertRedirect(route('dokter.index'));

        $k->refresh();
        $this->assertSame('batal_dokter', $k->status);
        $this->assertSame('berhalangan', $k->alasan_kode);
        $this->assertSame($rekom->id, $k->doctor_rekomendasi_id);
        $this->assertNull($k->slot_kunci);

        $notif = $p->notifications()->latest()->first();
        $this->assertStringContainsString('Dokter berhalangan: Ada tugas mendadak', $notif->data['pesan']);
        $this->assertStringContainsString('dr. Rekom', $notif->data['pesan']);
        $this->assertStringContainsString('/jadwal-ulang', $notif->data['url']);
    }

    public function test_alasan_lainnya_wajib_diisi_dan_dokter_tidak_boleh_merekomendasikan_dirinya(): void
    {
        $this->aturWaktu('2026-11-09 08:00');
        $asal = $this->buatDokter();
        $k = $this->konsultasiPada($asal, $this->pasien(), today(), '10:00');
        $dokter = $this->akunDokter($asal);

        $this->actingAs($dokter)->post(route('dokter.batal', $k), ['alasan_kode' => 'lainnya'])
            ->assertSessionHasErrors('alasan');

        $this->actingAs($dokter)->post(route('dokter.batal', $k), [
            'alasan_kode' => 'berhalangan', 'doctor_rekomendasi_id' => $asal->id,
        ])->assertSessionHasErrors('doctor_rekomendasi_id');

        $this->assertSame('terjadwal', $k->fresh()->status);
    }

    public function test_dokter_tidak_bisa_membatalkan_konsultasi_yang_sedang_berjalan(): void
    {
        $this->aturWaktu('2026-11-09 08:00');
        $asal = $this->buatDokter();
        $k = $this->konsultasiPada($asal, $this->pasien(), today(), '10:00', 'dalam_konsultasi');

        $this->actingAs($this->akunDokter($asal))->post(route('dokter.batal', $k), [
            'alasan_kode' => 'berhalangan',
        ])->assertSessionHasErrors('status');

        $this->assertSame('dalam_konsultasi', $k->fresh()->status);
    }

    public function test_halaman_jadwal_ulang_menampilkan_rekomendasi_paling_atas_dan_bidang_lain_hanya_bila_perlu(): void
    {
        $this->aturWaktu('2026-11-09 08:00');
        $asal = $this->buatDokter(['nama' => 'dr. Asal', 'bidang' => 'umum', 'spesialis' => 'Dokter Umum']);
        $sebidang = $this->buatDokter(['nama' => 'dr. Sebidang', 'bidang' => 'umum']);
        $rekom = $this->buatDokter(['nama' => 'dr. Rekom', 'bidang' => 'umum']);
        $jantung = $this->buatDokter(['nama' => 'dr. Jantung', 'bidang' => 'kardiologi', 'spesialis' => 'Dokter Jantung']);
        foreach ([$asal, $sebidang, $rekom, $jantung] as $d) {
            $this->jadwalSetiapHari($d);
        }
        $p = $this->pasien();
        $k = $this->konsultasiPada($asal, $p, today(), '10:00', 'batal_dokter', 'berhalangan', $rekom->id);

        // Berhalangan dan bidang yang sama masih punya jadwal: bidang lain disembunyikan.
        $this->actingAs($p)->get(route('akun.jadwal-ulang', $k))
            ->assertOk()
            ->assertSeeInOrder(['dr. Rekom', 'Disarankan dokter', 'Dokter yang sama, tanggal lain', 'Dokter lain di bidang yang sama', 'dr. Sebidang'])
            ->assertDontSee('Bidang lain')
            ->assertDontSee('dr. Jantung');

        // Alasan di luar keahlian: bidang lain ditampilkan.
        $k->update(['alasan_kode' => 'di_luar_keahlian']);
        $this->actingAs($p)->get(route('akun.jadwal-ulang', $k))
            ->assertOk()
            ->assertSee('Bidang lain')
            ->assertSee('dr. Jantung');
    }

    public function test_bidang_lain_muncul_bila_bidang_yang_sama_tidak_punya_slot(): void
    {
        $this->aturWaktu('2026-11-09 08:00');
        $asal = $this->buatDokter(['nama' => 'dr. Asal', 'bidang' => 'umum']);
        $jantung = $this->buatDokter(['nama' => 'dr. Jantung', 'bidang' => 'kardiologi', 'spesialis' => 'Dokter Jantung']);
        $this->jadwalSetiapHari($jantung);
        // Dokter asal tidak punya jadwal praktik sama sekali, dan tidak ada dokter umum lain.
        $p = $this->pasien();
        $k = $this->konsultasiPada($asal, $p, today(), '10:00', 'batal_dokter', 'berhalangan');

        $this->actingAs($p)->get(route('akun.jadwal-ulang', $k))
            ->assertOk()
            ->assertSee('Bidang lain')
            ->assertSee('dr. Jantung');
    }

    public function test_lihat_semua_jadwal_membuka_kalender_dan_konfirmasi_tetap_memakai_alur_yang_sama(): void
    {
        $this->aturWaktu('2026-11-09 08:00');
        $asal = $this->buatDokter(['nama' => 'dr. Asal']);
        $sebidang = $this->buatDokter(['nama' => 'dr. Sebidang']);
        $this->jadwalSetiapHari($asal);
        $this->jadwalSetiapHari($sebidang);
        $p = $this->pasien();
        $k = $this->konsultasiPada($asal, $p, today(), '10:00', 'batal_dokter', 'berhalangan');
        $tgl = today()->addDay()->format('Y-m-d');

        $this->actingAs($p)->get(route('akun.jadwal-ulang.dokter', ['konsultasi' => $k, 'doctor' => $sebidang->id, 'tanggal' => $tgl]))
            ->assertOk()
            ->assertSee(route('akun.jadwal-ulang.konfirmasi', ['konsultasi' => $k, 'doctor' => $sebidang->id, 'tanggal' => $tgl, 'jam' => '09:00']));

        $this->actingAs($p)->get(route('akun.jadwal-ulang.konfirmasi', ['konsultasi' => $k, 'doctor' => $sebidang->id, 'tanggal' => $tgl, 'jam' => '09:00']))
            ->assertOk()
            ->assertSee('Konfirmasi jadwal baru');

        $this->actingAs($p)->post(route('akun.jadwal-ulang.simpan', $k), [
            'doctor' => $sebidang->id, 'tanggal' => $tgl, 'jam' => '09:00',
        ])->assertRedirect();

        $this->assertSame('dijadwal_ulang', $k->fresh()->status);
        $baru = Konsultasi::where('jadwal_ulang_dari_id', $k->id)->firstOrFail();
        $this->assertSame($sebidang->id, $baru->doctor_id);
        $this->assertSame('terjadwal', $baru->status);

        // Klik kedua pada tautan yang sama tidak membuat jadwal kedua.
        $this->actingAs($p)->post(route('akun.jadwal-ulang.simpan', $k), [
            'doctor' => $sebidang->id, 'tanggal' => $tgl, 'jam' => '09:00',
        ])->assertNotFound();
        $this->assertSame(1, Konsultasi::where('jadwal_ulang_dari_id', $k->id)->count());
    }

    public function test_jadwal_ulang_hanya_untuk_pemilik_dan_hanya_untuk_janji_yang_dibatalkan_dokter(): void
    {
        $this->aturWaktu('2026-11-09 08:00');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $batal = $this->konsultasiPada($d, $p, today(), '10:00', 'batal_dokter', 'berhalangan');
        $terjadwal = $this->konsultasiPada($d, $p, today(), '11:00');

        $this->actingAs($this->pasien('lain@example.test'))->get(route('akun.jadwal-ulang', $batal))->assertNotFound();
        $this->actingAs($p)->get(route('akun.jadwal-ulang', $terjadwal))->assertNotFound();
    }
}
