<?php

namespace Tests\Feature;

use App\Models\BidangDokter;
use App\Models\JenisDokter;
use App\Models\Konsultasi;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

// Perbaikan pemesanan: halaman detail janji setelah memesan, jadwal dan jam di halaman pesan, dan filter dokter.
class PemesananDetailTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_setelah_pesan_pasien_diarahkan_ke_detail_janji_dengan_qr_check_in(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter(['nama' => 'dr. Rina, Sp.A', 'spesialis' => 'Spesialis Anak', 'bidang' => 'anak']);
        $this->jadwalSetiapHari($d);
        $p = $this->pasien();

        $this->actingAs($p)->post(route('konsultasi.pesan', $d), [
            'tanggal' => today()->format('Y-m-d'), 'jam' => '10:00', 'keluhan' => 'Demam dua hari',
        ]);

        $k = Konsultasi::where('user_id', $p->id)->firstOrFail();

        // Dulu tujuan ini menghasilkan 500 (metode konsultasi() belum ada). Sekarang harus tampil.
        $this->actingAs($p)->get(route('akun.konsultasi', $k))
            ->assertOk()
            ->assertSee($k->kode)
            ->assertSee('QR check-in janji ini')
            ->assertSee('Profil Saya');
    }

    public function test_pasien_lain_tidak_bisa_membuka_detail_janji_orang_lain(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $this->jadwalSetiapHari($d);
        $pemilik = $this->pasien('pemilik@example.test');
        $lain = $this->pasien('lain@example.test');
        $k = $this->konsultasiPada($d, $pemilik, today(), '10:00');

        $this->actingAs($lain)->get(route('akun.konsultasi', $k))->assertNotFound();
    }

    public function test_halaman_pesan_menampilkan_jadwal_per_hari_dan_kartu_jam(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $this->jadwal($d, 1, '08:00', '12:00'); // Senin
        $p = $this->pasien();

        $this->actingAs($p)->get(route('konsultasi.jadwal', ['doctor' => $d, 'tanggal' => '2026-11-09']))
            ->assertOk()
            ->assertSee('Jadwal praktik')
            ->assertSee('Senin')
            ->assertSee('08:00–12:00')
            ->assertSee('name="jam"', false)
            ->assertSee('Ketuk salah satu kartu jam', false)
            // Avatar tanpa foto harus menampilkan ikon SVG, bukan nama ikon sebagai teks.
            ->assertDontSee('>stethoscope<', false);
    }

    public function test_jadwal_per_hari_mengembalikan_satu_baris_per_hari(): void
    {
        $d = $this->buatDokter();
        $this->jadwal($d, 1, '08:00', '12:00', 20);
        $this->jadwal($d, 3, '14:00', '17:00', 20);

        $this->assertSame([
            ['hari' => 'Senin', 'jam' => '08:00–12:00', 'durasi' => 20],
            ['hari' => 'Rabu', 'jam' => '14:00–17:00', 'durasi' => 20],
        ], $d->jadwalPerHari());
    }

    public function test_daftar_dokter_punya_pilihan_bidang_dan_kolom_cari(): void
    {
        $jenis = JenisDokter::create([
            'slug' => 'spesialis', 'nama' => 'Dokter Spesialis', 'label' => 'Spesialis',
            'deskripsi' => 'Untuk keluhan yang membutuhkan pemeriksaan lanjutan.', 'ikon' => 'stethoscope', 'urutan' => 2, 'aktif' => true,
        ]);
        BidangDokter::create(['jenis_dokter_id' => $jenis->id, 'slug' => 'saraf', 'nama' => 'Saraf', 'urutan' => 1, 'aktif' => true]);
        BidangDokter::create(['jenis_dokter_id' => $jenis->id, 'slug' => 'anak', 'nama' => 'Anak', 'urutan' => 2, 'aktif' => true]);
        $this->buatDokter(['nama' => 'dr. Agus, Sp.N', 'spesialis' => 'Spesialis Saraf', 'bidang' => 'saraf']);
        $this->buatDokter(['nama' => 'dr. Maya, Sp.A', 'spesialis' => 'Spesialis Anak', 'bidang' => 'anak']);

        $this->get(route('konsultasi.index', ['kategori' => 'spesialis']))
            ->assertOk()
            ->assertSee('id="filterDokter"', false)
            ->assertSee('Pilih bidang spesialis')
            ->assertSee('data-bidang="saraf"', false)
            ->assertSee('data-bidang="anak"', false)
            ->assertSee('dr. Agus, Sp.N');
    }
}
