<?php

namespace Tests\Feature;

use App\Models\Resep;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

// Tagihan obat: resep tidak disiapkan dan tidak bisa dicetak sebelum pasien melunasi,
// harga terkunci setelah lunas, dan notifikasi Midtrans dengan tanda tangan salah ditolak.
class TagihanObatTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // Resep diterbitkan dan diteruskan ke apotek. Mengembalikan resep yang sudah diteruskan.
    private function resepDiteruskan(): Resep
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $k = $this->konsultasiPada($d, $this->pasien(), today(), '10:00', 'selesai');

        $this->actingAs($this->akunDokter($d))->post(route('dokter.resep.simpan', $k), [
            'obat' => [['nama' => 'Paracetamol', 'dosis' => '500 mg', 'aturan' => '3x sehari sesudah makan', 'jumlah' => 10]],
            'teruskan' => '1',
        ])->assertRedirect();

        return Resep::where('konsultasi_id', $k->id)->firstOrFail();
    }

    private function harga(Resep $resep, int $nilai = 5000): array
    {
        return ['harga' => [$resep->items->first()->id => $nilai], 'biaya_layanan' => 0, 'diskon' => 0];
    }

    public function test_resep_tidak_bisa_disiapkan_sebelum_tagihan_obat_lunas(): void
    {
        $resep = $this->resepDiteruskan();
        $apoteker = $this->akunRole('apoteker');

        $this->actingAs($apoteker)->post(route('apoteker.harga.simpan', $resep), $this->harga($resep))->assertRedirect();
        $this->actingAs($apoteker)->post(route('apoteker.status', $resep), ['status' => 'sedang_disiapkan'])
            ->assertSessionHasErrors('status');

        $this->assertSame('diteruskan_apotek', $resep->fresh()->status);
    }

    public function test_resep_tidak_bisa_dicetak_pasien_sebelum_tagihan_obat_lunas(): void
    {
        $resep = $this->resepDiteruskan();
        $this->actingAs($this->akunRole('apoteker'))->post(route('apoteker.harga.simpan', $resep), $this->harga($resep))->assertRedirect();

        $this->actingAs($resep->user)->get(route('akun.resep.cetak', $resep))->assertForbidden();
    }

    public function test_harga_terkunci_setelah_tagihan_obat_lunas(): void
    {
        $resep = $this->resepDiteruskan();
        $apoteker = $this->akunRole('apoteker');
        $this->actingAs($apoteker)->post(route('apoteker.harga.simpan', $resep), $this->harga($resep))->assertRedirect();

        $tagihan = $resep->fresh()->tagihan;
        $this->actingAs($this->akunRole('petugas'))
            ->post(route('petugas.pembayaran.lunas', $tagihan), ['metode' => 'tunai'])
            ->assertRedirect();

        $this->actingAs($apoteker)->post(route('apoteker.harga.simpan', $resep), $this->harga($resep, 9000))
            ->assertSessionHasErrors('harga');
        $this->assertSame(50000, (int) $tagihan->fresh()->jumlah);
    }

    public function test_notifikasi_midtrans_dengan_tanda_tangan_salah_ditolak(): void
    {
        $this->postJson(route('pembayaran.notifikasi'), [
            'order_id' => 'SHT1-ABCDEFGH',
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'salah',
        ])->assertForbidden();
    }
}
