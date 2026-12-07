<?php

namespace Tests\Feature;

use App\Models\Konsultasi;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

class JanjiTidakHadirPengingatTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function notifBerjudul($p, string $judul): int
    {
        return $p->notifications()->get()->filter(fn ($n) => ($n->data['judul'] ?? null) === $judul)->count();
    }

    public function test_janji_terjadwal_yang_lewat_menjadi_tidak_hadir_dan_slot_dilepas(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $this->jadwal($d, today()->dayOfWeekIso, '09:00', '12:00');
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');

        $this->aturWaktu('2026-11-09 10:45'); // jam selesai 10:30 sudah lewat
        $this->artisan('konsultasi:tandai-tidak-hadir')->assertSuccessful();

        $k->refresh();
        $this->assertSame('tidak_hadir', $k->status);
        $this->assertNull($k->slot_kunci);
        $this->assertNotNull($k->tidak_hadir_at);
        $this->assertSame(0, Konsultasi::where('doctor_id', $d->id)->whereNotNull('slot_kunci')->count());
        $this->assertSame(1, $this->notifBerjudul($p, 'Anda tidak hadir'));
    }

    public function test_menjalankan_perintah_dua_kali_tidak_mengirim_notifikasi_ganda(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $this->konsultasiPada($d, $p, today(), '10:00');

        $this->aturWaktu('2026-11-09 10:45');
        $this->artisan('konsultasi:tandai-tidak-hadir')->assertSuccessful();
        $this->artisan('konsultasi:tandai-tidak-hadir')->assertSuccessful();

        $this->assertSame(1, $this->notifBerjudul($p, 'Anda tidak hadir'));
    }

    public function test_janji_yang_belum_lewat_dan_yang_sudah_check_in_tidak_diubah(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $belumLewat = $this->konsultasiPada($d, $p, today(), '12:00');
        $sudahCheckIn = $this->konsultasiPada($d, $this->pasien('b@example.test'), today(), '10:00', 'check_in');

        $this->aturWaktu('2026-11-09 10:45');
        $this->artisan('konsultasi:tandai-tidak-hadir')->assertSuccessful();

        $this->assertSame('terjadwal', $belumLewat->fresh()->status);
        $this->assertSame('check_in', $sudahCheckIn->fresh()->status);
    }

    public function test_tab_batal_di_janji_saya_menampilkan_tidak_hadir(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '08:00', 'tidak_hadir');

        $this->actingAs($p)->get(route('akun.janji', ['status' => 'batal']))
            ->assertOk()
            ->assertSee($k->kode)
            ->assertSee('Tidak hadir');

        $this->actingAs($p)->get(route('akun.janji', ['status' => 'aktif']))->assertDontSee($k->kode);
    }

    public function test_pengingat_dikirim_sekali_sekitar_satu_jam_sebelum_jadwal(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $dekat = $this->konsultasiPada($d, $p, today(), '10:00');   // 45 menit lagi
        $jauh = $this->konsultasiPada($d, $p, today(), '13:00');    // hampir 4 jam lagi

        $this->artisan('konsultasi:kirim-pengingat')->assertSuccessful();

        $this->assertNotNull($dekat->fresh()->pengingat_at);
        $this->assertNull($jauh->fresh()->pengingat_at);
        $this->assertSame(1, $this->notifBerjudul($p, 'Pengingat konsultasi'));

        $this->artisan('konsultasi:kirim-pengingat')->assertSuccessful();
        $this->assertSame(1, $this->notifBerjudul($p, 'Pengingat konsultasi'));
    }

    public function test_pasien_hanya_bisa_membatalkan_sampai_batas_sebelum_jadwal(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        $d = $this->buatDokter();
        $p = $this->pasien();
        $dekat = $this->konsultasiPada($d, $p, today(), '10:00'); // batas 08:00, sudah lewat
        $jauh = $this->konsultasiPada($d, $p, today(), '14:00');  // batas 12:00, masih boleh

        $this->actingAs($p)->post(route('akun.batal', $dekat))->assertSessionHasErrors('status');
        $this->assertSame('terjadwal', $dekat->fresh()->status);

        $this->actingAs($p)->post(route('akun.batal', $jauh))->assertRedirect(route('akun.janji'));
        $this->assertSame('batal_pasien', $jauh->fresh()->status);
        $this->assertNull($jauh->fresh()->slot_kunci);
    }

    public function test_batas_pembatalan_pasien_dapat_diatur_dari_config(): void
    {
        $this->aturWaktu('2026-11-09 09:15');
        config(['sehatku.janji.batas_batal_pasien_menit' => 30]); // batas 09:30 untuk jadwal 10:00
        $d = $this->buatDokter();
        $p = $this->pasien();
        $k = $this->konsultasiPada($d, $p, today(), '10:00');

        $this->actingAs($p)->post(route('akun.batal', $k))->assertRedirect(route('akun.janji'));
        $this->assertSame('batal_pasien', $k->fresh()->status);
    }
}
