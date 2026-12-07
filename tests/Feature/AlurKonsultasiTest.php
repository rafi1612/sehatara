<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\JadwalLibur;
use App\Models\Konsultasi;
use App\Models\Resep;
use App\Services\CheckInMandiriService;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

// Verifikasi alur ujung ke ujung: pesan, check-in, periksa, resep, apotek, dan kasus batas.
class AlurKonsultasiTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function obat(): array
    {
        return ['obat' => [['nama' => 'Paracetamol', 'dosis' => '500 mg', 'aturan' => '3x sehari sesudah makan', 'jumlah' => 10]]];
    }

    private function hargaObat(Resep $resep): array
    {
        return ['harga' => [$resep->items->first()->id => 5000], 'biaya_layanan' => 0, 'diskon' => 0];
    }

    public function test_alur_lengkap_pesan_check_in_periksa_resep_dan_obat_diserahkan_apoteker(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter(['nama' => 'dr. Rina']);
        $this->jadwal($d, today()->dayOfWeekIso, '09:00', '12:00');
        $p = $this->pasien();
        $dokter = $this->akunDokter($d);
        $apoteker = $this->akunRole('apoteker');

        // 1. Pasien memesan jadwal.
        $this->actingAs($p)->post(route('konsultasi.pesan', $d), [
            'tanggal' => today()->format('Y-m-d'), 'jam' => '10:00', 'keluhan' => 'Demam dua hari',
        ])->assertRedirect();
        $k = Konsultasi::where('user_id', $p->id)->firstOrFail();
        $this->assertSame('terjadwal', $k->status);

        // 2. Pasien check-in mandiri lewat QR loket.
        $token = app(CheckInMandiriService::class)->tokenSekarang();
        $this->actingAs($p)->get(route('checkin.mandiri', $token))->assertRedirect(route('akun.konsultasi', $k));
        $this->assertSame('check_in', $k->fresh()->status);
        $this->assertSame('K-001', $k->fresh()->antrean->label);

        // 3. Dokter memanggil pasien, lalu menyelesaikan pemeriksaan.
        $this->actingAs($dokter)->post(route('dokter.panggil'))->assertRedirect();
        $this->assertSame('dalam_konsultasi', $k->fresh()->status);

        $this->actingAs($dokter)->post(route('dokter.status', $k), [
            'status' => 'selesai', 'catatan_dokter' => 'Istirahat cukup',
        ])->assertRedirect();
        $this->assertSame('selesai', $k->fresh()->status);

        // 4. Resep terbit dan langsung diteruskan ke apotek (centang bawaan aktif).
        $this->actingAs($dokter)->post(route('dokter.resep.simpan', $k), $this->obat() + ['teruskan' => '1'])
            ->assertRedirect();

        $resep = Resep::where('konsultasi_id', $k->id)->firstOrFail();
        $this->assertSame('diteruskan_apotek', $resep->status);
        $this->assertSame('A-001', $resep->antrean->label);

        // 5. Apoteker menetapkan harga, pasien melunasi tagihan obat, lalu apoteker memproses sampai obat diserahkan.
        $this->actingAs($apoteker)->post(route('apoteker.harga.simpan', $resep), $this->hargaObat($resep))->assertRedirect();
        $tagihanObat = $resep->fresh()->tagihan;
        $this->assertSame('belum_bayar', $tagihanObat->status);
        $this->actingAs($this->akunRole('petugas'))->post(route('petugas.pembayaran.lunas', $tagihanObat), ['metode' => 'tunai'])->assertRedirect();
        $this->assertSame('lunas', $tagihanObat->fresh()->status);

        foreach (['sedang_disiapkan', 'siap_diambil', 'diambil'] as $status) {
            $this->actingAs($apoteker)->post(route('apoteker.status', $resep), ['status' => $status])->assertRedirect();
        }
        $this->assertSame('diambil', $resep->fresh()->status);
        $this->assertSame('selesai', $resep->fresh()->antrean->status);
    }

    public function test_dua_pasien_tidak_bisa_memesan_slot_yang_sama(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $this->jadwal($d, today()->dayOfWeekIso, '09:00', '12:00');
        $a = $this->pasien('a@example.test');
        $b = $this->pasien('b@example.test');
        $data = ['tanggal' => today()->format('Y-m-d'), 'jam' => '10:00'];

        $this->actingAs($a)->post(route('konsultasi.pesan', $d), $data)->assertRedirect();
        $this->actingAs($b)->post(route('konsultasi.pesan', $d), $data)->assertSessionHasErrors('jam');

        $this->assertSame(1, Konsultasi::where('doctor_id', $d->id)->count());
        $slot = collect(app(SlotService::class)->slot($d->fresh(), today()))->firstWhere('jam', '10:00');
        $this->assertSame('terisi', $slot['status']);
    }

    public function test_unique_index_slot_kunci_menolak_dua_janji_di_slot_yang_sama(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $this->konsultasiPada($d, $this->pasien('a@example.test'), today(), '10:00');

        $this->expectException(QueryException::class);
        $this->konsultasiPada($d, $this->pasien('b@example.test'), today(), '10:00');
    }

    public function test_slot_yang_sudah_lewat_tidak_tampil_dan_tidak_bisa_dipesan(): void
    {
        $this->aturWaktu('2026-11-09 10:00');
        $d = $this->buatDokter();
        $this->jadwal($d, today()->dayOfWeekIso, '08:00', '12:00');
        $p = $this->pasien();

        $jam = collect(app(SlotService::class)->slot($d->fresh(), today()))->pluck('jam');
        $this->assertFalse($jam->contains('09:30'));
        $this->assertFalse($jam->contains('10:00')); // slot yang mulai tepat pada saat ini sudah dianggap lewat
        $this->assertTrue($jam->contains('10:30'));

        $this->actingAs($p)->post(route('konsultasi.pesan', $d), [
            'tanggal' => today()->format('Y-m-d'), 'jam' => '09:30',
        ])->assertSessionHasErrors('jam');

        $this->actingAs($p)->post(route('konsultasi.pesan', $d), [
            'tanggal' => today()->subDay()->format('Y-m-d'), 'jam' => '09:00',
        ])->assertSessionHasErrors('tanggal');
    }

    public function test_libur_sebagian_jam_hanya_menutup_slot_yang_bersinggungan(): void
    {
        $this->aturWaktu('2026-11-09 07:00');
        $d = $this->buatDokter();
        $this->jadwal($d, today()->dayOfWeekIso, '09:00', '12:00');
        JadwalLibur::create([
            'doctor_id' => $d->id, 'tanggal' => today()->toDateString(),
            'jam_mulai' => '10:00', 'jam_selesai' => '11:00', 'alasan' => 'Rapat',
        ]);
        $p = $this->pasien();

        $this->assertSame(
            ['09:00', '09:30', '11:00', '11:30'],
            collect(app(SlotService::class)->slot($d->fresh(), today()))->pluck('jam')->all(),
        );

        $this->actingAs($p)->post(route('konsultasi.pesan', $d), [
            'tanggal' => today()->format('Y-m-d'), 'jam' => '10:30',
        ])->assertSessionHasErrors('jam');

        $this->actingAs($p)->post(route('konsultasi.pesan', $d), [
            'tanggal' => today()->format('Y-m-d'), 'jam' => '11:00',
        ])->assertRedirect();
    }

    public function test_resep_sebelum_konsultasi_selesai_ditolak(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $dokter = $this->akunDokter($d);
        $p = $this->pasien();

        foreach (['terjadwal' => '10:00', 'check_in' => '11:00', 'dalam_konsultasi' => '12:00'] as $status => $jam) {
            $k = $this->konsultasiPada($d, $p, today(), $jam, $status);

            $this->actingAs($dokter)->post(route('dokter.resep.simpan', $k), $this->obat())
                ->assertSessionHasErrors('resep');
            $this->assertFalse($k->fresh()->resep()->exists());
        }

        $this->assertSame(0, Resep::count());
    }

    public function test_resep_tidak_diteruskan_bila_centang_dilepas_dan_pasien_bisa_meneruskan_sendiri(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $dokter = $this->akunDokter($d);
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00', 'selesai');

        $this->actingAs($dokter)->post(route('dokter.resep.simpan', $k), $this->obat())->assertRedirect();

        $resep = Resep::where('konsultasi_id', $k->id)->firstOrFail();
        $this->assertSame('diterbitkan', $resep->status);
        $this->assertSame(0, Antrean::where('loket', Antrean::LOKET_APOTEK)->count());

        $this->actingAs($p)->post(route('akun.resep.kirim', $resep))->assertRedirect();
        $this->assertSame('diteruskan_apotek', $resep->fresh()->status);
        $this->assertSame('A-001', $resep->fresh()->antrean->label);

        // Klik kedua tidak membuat antrean apotek kedua.
        $this->actingAs($p)->post(route('akun.resep.kirim', $resep))->assertSessionHasErrors('resep');
        $this->assertSame(1, Antrean::where('loket', Antrean::LOKET_APOTEK)->count());
    }

    public function test_resep_tidak_bisa_diterbitkan_dua_kali(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $dokter = $this->akunDokter($d);
        $k = $this->konsultasiPada($d, $this->pasien(), today(), '10:00', 'selesai');

        $this->actingAs($dokter)->post(route('dokter.resep.simpan', $k), $this->obat())->assertRedirect();
        $this->actingAs($dokter)->post(route('dokter.resep.simpan', $k), $this->obat())->assertSessionHasErrors('resep');
        $this->assertSame(1, Resep::count());
    }

    public function test_centang_teruskan_ke_apotek_aktif_secara_bawaan_di_halaman_dokter(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $k = $this->konsultasiPada($d, $this->pasien(), today(), '10:00', 'selesai');

        $this->actingAs($this->akunDokter($d))->get(route('dokter.konsultasi', $k))
            ->assertOk()
            ->assertSee('name="teruskan" value="1" checked', false);
    }
}
