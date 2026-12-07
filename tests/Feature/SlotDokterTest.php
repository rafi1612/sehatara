<?php

namespace Tests\Feature;

use App\Models\JadwalKhusus;
use App\Models\JadwalLibur;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

// Dokter mengatur slot per tanggal: tutup atau buka satu slot, dan menambah jam praktik khusus satu tanggal.
class SlotDokterTest extends TestCase
{
    use DataKonsultasi, RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function siap(): array
    {
        // Senin pagi. Jadwal mingguan dokter: Senin 09:00-12:00, 30 menit per pasien (6 slot).
        $this->aturWaktu('2026-11-09 07:00');
        $dokter = $this->buatDokter();
        $this->jadwal($dokter, 1, '09:00', '12:00', 30);

        return [$dokter, $this->akunDokter($dokter)];
    }

    public function test_dokter_menutup_dan_membuka_satu_slot(): void
    {
        [$dokter, $akun] = $this->siap();
        $svc = app(SlotService::class);

        $this->actingAs($akun)->post(route('dokter.slot.tutup'), ['tanggal' => '2026-11-09', 'jam' => '09:00'])
            ->assertRedirect(route('dokter.slot', ['tanggal' => '2026-11-09']));

        $this->assertCount(5, $svc->kosong($dokter, today()));
        $status = collect($svc->slot($dokter, today(), true))->firstWhere('jam', '09:00')['status'];
        $this->assertSame('ditutup', $status);

        $libur = JadwalLibur::where('doctor_id', $dokter->id)->firstOrFail();
        $this->actingAs($akun)->delete(route('dokter.slot.buka', $libur))->assertRedirect();

        $this->assertCount(6, $svc->kosong($dokter, today()));
    }

    public function test_slot_yang_sudah_dipesan_tidak_bisa_ditutup(): void
    {
        [$dokter, $akun] = $this->siap();
        $this->konsultasiPada($dokter, $this->pasien(), today(), '09:30');

        $this->actingAs($akun)->post(route('dokter.slot.tutup'), ['tanggal' => '2026-11-09', 'jam' => '09:30'])
            ->assertSessionHasErrors('slot');

        $this->assertSame(0, JadwalLibur::count());
    }

    public function test_dokter_menambah_jam_praktik_khusus_di_hari_tanpa_jadwal(): void
    {
        [$dokter, $akun] = $this->siap();
        $svc = app(SlotService::class);
        $sabtu = Carbon::parse('2026-11-14');

        $this->assertCount(0, $svc->kosong($dokter, $sabtu));

        $this->actingAs($akun)->post(route('dokter.slot.tambah'), [
            'tanggal' => '2026-11-14', 'jam_mulai' => '13:00', 'jam_selesai' => '15:00', 'durasi_menit' => 30,
        ])->assertRedirect(route('dokter.slot', ['tanggal' => '2026-11-14']));

        $this->assertCount(4, $svc->kosong($dokter, $sabtu));
        $this->assertSame(1, JadwalKhusus::count());
        // Hari lain tidak ikut berubah.
        $this->assertCount(0, $svc->kosong($dokter, Carbon::parse('2026-11-21')));
    }

    public function test_jam_tambahan_tidak_boleh_bertabrakan_dengan_jadwal_mingguan(): void
    {
        [$dokter, $akun] = $this->siap();

        $this->actingAs($akun)->post(route('dokter.slot.tambah'), [
            'tanggal' => '2026-11-16', 'jam_mulai' => '11:00', 'jam_selesai' => '13:00', 'durasi_menit' => 30,
        ])->assertSessionHasErrors('jam_mulai');

        $this->assertSame(0, JadwalKhusus::count());
    }

    public function test_dokter_menghapus_jam_tambahan_yang_belum_ada_janji(): void
    {
        [$dokter, $akun] = $this->siap();
        $k = JadwalKhusus::create(['doctor_id' => $dokter->id, 'tanggal' => '2026-11-14', 'jam_mulai' => '13:00', 'jam_selesai' => '15:00', 'durasi_menit' => 30]);

        $this->actingAs($akun)->delete(route('dokter.slot.hapus', $k))->assertRedirect();

        $this->assertSame(0, JadwalKhusus::count());
    }

    public function test_dokter_lain_tidak_bisa_membuka_slot_milik_dokter_ini(): void
    {
        [$dokter] = $this->siap();
        $libur = JadwalLibur::create(['doctor_id' => $dokter->id, 'tanggal' => '2026-11-09', 'jam_mulai' => '09:00', 'jam_selesai' => '09:30']);

        $lain = $this->buatDokter(['nama' => 'dr. Lain']);
        $akunLain = $this->akunDokter($lain);

        $this->actingAs($akunLain)->delete(route('dokter.slot.buka', $libur))->assertNotFound();
    }

    public function test_halaman_atur_slot_tampil_untuk_dokter(): void
    {
        [$dokter, $akun] = $this->siap();

        $this->actingAs($akun)->get(route('dokter.slot'))->assertOk()->assertSee('Atur slot per tanggal')->assertSee('09:00');
    }
}
