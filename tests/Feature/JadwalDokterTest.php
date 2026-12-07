<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\JadwalLibur;
use App\Models\Konsultasi;
use App\Models\User;
use App\Services\AntreanService;
use App\Services\KonsultasiService;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class JadwalDokterTest extends TestCase
{
    use RefreshDatabase;

    private function buatDokter(array $o = []): Doctor
    {
        return Doctor::create(array_merge([
            'nama' => 'dr. Uji', 'spesialis' => 'Dokter Umum', 'bidang' => 'umum',
            'jadwal' => '-', 'durasi_menit' => 30, 'aktif' => true,
        ], $o))->fresh();
    }

    private function akunDokter(Doctor $d): User
    {
        return User::create([
            'name' => 'Akun '.$d->nama, 'email' => 'dok'.$d->id.'@example.test',
            'password' => 'rahasia123', 'role' => 'dokter', 'doctor_id' => $d->id,
        ]);
    }

    private function pasien(string $email = 'pasien@example.test'): User
    {
        return User::create(['name' => 'Pasien '.$email, 'email' => $email, 'password' => 'rahasia123', 'role' => 'user']);
    }

    private function jadwal(Doctor $d, int $hari, string $mulai = '09:00', string $selesai = '12:00', int $durasi = 30, bool $aktif = true): JadwalDokter
    {
        return $d->jadwalPraktik()->create([
            'hari' => $hari, 'jam_mulai' => $mulai, 'jam_selesai' => $selesai, 'durasi_menit' => $durasi, 'aktif' => $aktif,
        ]);
    }

    private function besok(): Carbon
    {
        return today()->addDay();
    }

    private function slot(Doctor $d): array
    {
        return app(SlotService::class)->slot($d->fresh(), $this->besok());
    }

    private function pesan(User $p, Doctor $d, string $jam = '09:00'): Konsultasi
    {
        return app(KonsultasiService::class)->pesan($p, $d->fresh(), $this->besok(), $jam);
    }

    private function konsultasiHariIni(Doctor $d, User $p, string $status, string $jam = '09:00'): Konsultasi
    {
        return Konsultasi::create([
            'kode' => Konsultasi::kodeBaru(), 'user_id' => $p->id, 'doctor_id' => $d->id,
            'tanggal' => today()->toDateString(), 'jam_mulai' => $jam.':00',
            'jam_selesai' => SlotService::jam(SlotService::menit($jam) + 30).':00',
            'status' => $status, 'qr_token' => Konsultasi::tokenBaru(),
        ]);
    }

    public function test_slot_dan_jam_selesai_memakai_durasi_tiap_jadwal(): void
    {
        $d = $this->buatDokter();
        $hari = $this->besok()->dayOfWeekIso;
        $this->jadwal($d, $hari, '09:00', '10:00', 30);
        $this->jadwal($d, $hari, '13:00', '14:00', 20);

        $this->assertSame(['09:00', '09:30', '13:00', '13:20', '13:40'], collect($this->slot($d))->pluck('jam')->all());

        $k = $this->pesan($this->pasien(), $d, '13:20');
        $this->assertSame('13:40:00', $k->jam_selesai);
    }

    public function test_janji_lama_tetap_aman_saat_durasi_diubah(): void
    {
        $d = $this->buatDokter();
        $hari = $this->besok()->dayOfWeekIso;
        $j = $this->jadwal($d, $hari, '09:00', '12:00', 30);
        $k = $this->pesan($this->pasien(), $d, '09:00');

        $this->actingAs($this->akunDokter($d))->put(route('dokter.jadwal.perbarui', $j), [
            'hari' => $hari, 'jam_mulai' => '09:00', 'jam_selesai' => '12:00', 'durasi_menit' => 20,
        ])->assertRedirect(route('dokter.jadwal'));

        $this->assertSame('terjadwal', $k->fresh()->status);
        $slot = collect($this->slot($d))->keyBy('jam');
        $this->assertSame('terisi', $slot['09:00']['status']);
        $this->assertSame('terisi', $slot['09:20']['status']); // bersinggungan dengan janji 09:00–09:30
        $this->assertSame('kosong', $slot['09:40']['status']);

        $this->expectException(ValidationException::class);
        $this->pesan($this->pasien('lain@example.test'), $d, '09:20');
    }

    public function test_jadwal_tumpang_tindih_ditolak_tetapi_berdempetan_boleh(): void
    {
        $d = $this->buatDokter();
        $this->jadwal($d, 1, '09:00', '12:00');
        $u = $this->akunDokter($d);

        $this->actingAs($u)->post(route('dokter.jadwal.simpan'), [
            'hari' => 1, 'jam_mulai' => '10:00', 'jam_selesai' => '11:00', 'durasi_menit' => 30,
        ])->assertSessionHasErrors('jam_mulai');
        $this->assertSame(1, $d->jadwalPraktik()->count());

        $this->actingAs($u)->post(route('dokter.jadwal.simpan'), [
            'hari' => 1, 'jam_mulai' => '12:00', 'jam_selesai' => '13:00', 'durasi_menit' => 30,
        ])->assertSessionHasNoErrors();
        $this->assertSame(2, $d->jadwalPraktik()->count());
    }

    public function test_dokter_tidak_bisa_mengatur_jadwal_dokter_lain(): void
    {
        $a = $this->buatDokter(['nama' => 'dr. A']);
        $b = $this->buatDokter(['nama' => 'dr. B']);
        $jb = $this->jadwal($b, 1);
        $akunA = $this->akunDokter($a);

        $this->actingAs($akunA)->get(route('dokter.jadwal.ubah', $jb))->assertNotFound();
        $this->actingAs($akunA)->put(route('dokter.jadwal.perbarui', $jb), [])->assertNotFound();
        $this->actingAs($akunA)->patch(route('dokter.jadwal.toggle', $jb))->assertNotFound();
        $this->actingAs($akunA)->delete(route('dokter.jadwal.hapus', $jb))->assertNotFound();
        $this->assertTrue($jb->fresh()->aktif);
    }

    public function test_menutup_dan_membuka_jadwal_mengatur_slot(): void
    {
        $d = $this->buatDokter();
        $j = $this->jadwal($d, $this->besok()->dayOfWeekIso);
        $u = $this->akunDokter($d);
        $this->assertNotEmpty($this->slot($d));

        $this->actingAs($u)->patch(route('dokter.jadwal.toggle', $j))->assertRedirect(route('dokter.jadwal'));
        $this->assertFalse($j->fresh()->aktif);
        $this->assertSame([], $this->slot($d));

        $this->actingAs($u)->patch(route('dokter.jadwal.toggle', $j))->assertRedirect(route('dokter.jadwal'));
        $this->assertTrue($j->fresh()->aktif);
        $this->assertNotEmpty($this->slot($d));
    }

    public function test_menutup_jadwal_berjanji_meminta_konfirmasi_dan_default_mempertahankan_janji(): void
    {
        $d = $this->buatDokter();
        $j = $this->jadwal($d, $this->besok()->dayOfWeekIso);
        $u = $this->akunDokter($d);
        $k = $this->pesan($this->pasien(), $d);

        $this->actingAs($u)->patch(route('dokter.jadwal.toggle', $j))
            ->assertOk()
            ->assertSee('1 janji aktif terdampak');
        $this->assertTrue($j->fresh()->aktif);

        $this->actingAs($u)->patch(route('dokter.jadwal.toggle', $j), ['konfirmasi' => 1, 'mode' => 'tetap'])
            ->assertRedirect(route('dokter.jadwal'));
        $this->assertFalse($j->fresh()->aktif);
        $this->assertSame('terjadwal', $k->fresh()->status);
    }

    public function test_menutup_jadwal_dengan_opsi_batalkan_membatalkan_janji_dan_memberi_tahu_pasien(): void
    {
        $d = $this->buatDokter();
        $j = $this->jadwal($d, $this->besok()->dayOfWeekIso);
        $p = $this->pasien();
        $k = $this->pesan($p, $d);

        $this->actingAs($this->akunDokter($d))
            ->patch(route('dokter.jadwal.toggle', $j), ['konfirmasi' => 1, 'mode' => 'batalkan'])
            ->assertRedirect(route('dokter.jadwal'));

        $this->assertFalse($j->fresh()->aktif);
        $this->assertSame('batal_dokter', $k->fresh()->status);
        $tautan = $p->notifications()->get()->pluck('data.url')->filter(fn ($u) => str_contains((string) $u, 'jadwal-ulang'));
        $this->assertCount(1, $tautan);
    }

    public function test_jadwal_yang_masih_punya_janji_tidak_bisa_dihapus(): void
    {
        $d = $this->buatDokter();
        $j = $this->jadwal($d, $this->besok()->dayOfWeekIso);
        $this->pesan($this->pasien(), $d);

        $this->actingAs($this->akunDokter($d))->delete(route('dokter.jadwal.hapus', $j))->assertSessionHasErrors('jadwal');
        $this->assertNotNull($j->fresh());
    }

    public function test_saklar_terima_janji_menjeda_pemesanan_tanpa_mengubah_janji_lama(): void
    {
        $d = $this->buatDokter();
        $this->jadwal($d, $this->besok()->dayOfWeekIso);
        $k = $this->pesan($this->pasien(), $d);

        $this->actingAs($this->akunDokter($d))->patch(route('dokter.terima-janji'))->assertRedirect();
        $this->assertFalse($d->fresh()->menerima_janji);
        $this->assertSame([], $this->slot($d));
        $this->assertSame('terjadwal', $k->fresh()->status);

        $this->get('/konsultasi?kategori=umum')->assertOk()->assertSee('Sementara tidak menerima janji');

        $this->expectException(ValidationException::class);
        $this->pesan($this->pasien('lain@example.test'), $d, '09:30');
    }

    public function test_libur_rentang_tanggal_dua_langkah_dengan_opsi_tutup_slot_kosong(): void
    {
        $d = $this->buatDokter();
        $this->jadwal($d, $this->besok()->dayOfWeekIso);
        $k = $this->pesan($this->pasien(), $d);
        $u = $this->akunDokter($d);
        $isi = [
            'tanggal' => $this->besok()->format('Y-m-d'),
            'tanggal_sampai' => today()->addDays(2)->format('Y-m-d'),
            'seharian' => '1',
            'alasan' => 'Cuti',
        ];

        $this->actingAs($u)->post(route('dokter.libur.konfirmasi'), $isi)->assertOk()->assertSee('1 janji aktif terdampak');
        $this->assertSame(0, JadwalLibur::count()); // langkah 1 belum menyimpan apa pun

        $this->actingAs($u)->post(route('dokter.libur.simpan'), $isi + ['mode' => 'tutup_kosong'])->assertRedirect(route('dokter.jadwal'));
        $this->assertSame(2, JadwalLibur::count());
        $this->assertSame('terjadwal', $k->fresh()->status);
    }

    public function test_libur_dengan_opsi_batalkan_membatalkan_janji_terdampak(): void
    {
        $d = $this->buatDokter();
        $this->jadwal($d, $this->besok()->dayOfWeekIso);
        $k = $this->pesan($this->pasien(), $d);

        $this->actingAs($this->akunDokter($d))->post(route('dokter.libur.simpan'), [
            'tanggal' => $this->besok()->format('Y-m-d'), 'seharian' => '1', 'mode' => 'batalkan',
        ])->assertRedirect(route('dokter.jadwal'));

        $this->assertSame(1, JadwalLibur::count());
        $this->assertSame('batal_dokter', $k->fresh()->status);
    }

    public function test_rentang_libur_lebih_dari_60_hari_ditolak(): void
    {
        $d = $this->buatDokter();

        $this->actingAs($this->akunDokter($d))->post(route('dokter.libur.konfirmasi'), [
            'tanggal' => today()->format('Y-m-d'),
            'tanggal_sampai' => today()->addDays(70)->format('Y-m-d'),
            'seharian' => '1',
        ])->assertSessionHasErrors('tanggal_sampai');
    }

    public function test_panggil_berikutnya_memilih_antrean_check_in_terkecil(): void
    {
        $d = $this->buatDokter();
        $u = $this->akunDokter($d);
        $kB = $this->konsultasiHariIni($d, $this->pasien('b@example.test'), 'check_in', '09:30');
        $kA = $this->konsultasiHariIni($d, $this->pasien('a@example.test'), 'check_in', '09:00');
        $kC = $this->konsultasiHariIni($d, $this->pasien('c@example.test'), 'terjadwal', '10:00');
        $antrean = app(AntreanService::class);
        $antrean->ambil(Antrean::loketDokter($d->id), 'K', today(), ['konsultasi_id' => $kB->id]); // nomor 1
        $antrean->ambil(Antrean::loketDokter($d->id), 'K', today(), ['konsultasi_id' => $kA->id]); // nomor 2

        $this->actingAs($u)->post(route('dokter.panggil'))->assertRedirect(route('dokter.konsultasi', $kB));
        $this->assertSame('dalam_konsultasi', $kB->fresh()->status);
        $this->assertSame('check_in', $kA->fresh()->status);
        $this->assertSame('terjadwal', $kC->fresh()->status);

        // Selama ada konsultasi berjalan, pasien berikutnya belum bisa dipanggil.
        $this->actingAs($u)->post(route('dokter.panggil'))->assertSessionHasErrors('status');
        $this->assertSame('check_in', $kA->fresh()->status);
    }

    public function test_pasien_yang_belum_check_in_tidak_bisa_dipanggil(): void
    {
        $d = $this->buatDokter();
        $k = $this->konsultasiHariIni($d, $this->pasien(), 'terjadwal');

        $this->actingAs($this->akunDokter($d))->post(route('dokter.panggil'))->assertSessionHasErrors('status');
        $this->assertSame('terjadwal', $k->fresh()->status);
    }

    public function test_dasbor_menampilkan_ringkasan_hari_ini(): void
    {
        $d = $this->buatDokter();
        $p = $this->pasien();
        $this->konsultasiHariIni($d, $p, 'terjadwal', '09:00');
        $this->konsultasiHariIni($d, $p, 'terjadwal', '09:30');
        $this->konsultasiHariIni($d, $p, 'check_in', '10:00');
        $this->konsultasiHariIni($d, $p, 'dalam_konsultasi', '10:30');
        $this->konsultasiHariIni($d, $p, 'selesai', '11:00');

        $this->actingAs($this->akunDokter($d))->get(route('dokter.index'))
            ->assertOk()
            ->assertDontSee('Panggil berikutnya')
            ->assertDontSee('Konsultasi mendatang')
            ->assertViewHas('ringkasan', fn ($r) => $r === ['terjadwal' => 2, 'check_in' => 1, 'dalam_konsultasi' => 1, 'selesai' => 1]);
    }

    public function test_klik_status_maju_bertahap_sampai_selesai(): void
    {
        $d = $this->buatDokter();
        $akun = $this->akunDokter($d);
        $k = $this->konsultasiHariIni($d, $this->pasien(), 'terjadwal', '09:00');

        foreach (['check_in', 'dalam_konsultasi', 'selesai'] as $urutan) {
            $this->actingAs($akun)->post(route('dokter.majukan', $k))->assertRedirect();
            $this->assertSame($urutan, $k->fresh()->status);
        }

        // Status akhir tidak bisa dimajukan lagi.
        $this->actingAs($akun)->post(route('dokter.majukan', $k))->assertSessionHasErrors('status');
        $this->assertSame('selesai', $k->fresh()->status);
    }

    public function test_tidak_bisa_mulai_konsultasi_kedua_saat_masih_ada_yang_berjalan(): void
    {
        $d = $this->buatDokter();
        $akun = $this->akunDokter($d);
        $this->konsultasiHariIni($d, $this->pasien(), 'dalam_konsultasi', '09:00');
        $kedua = $this->konsultasiHariIni($d, $this->pasien(), 'check_in', '09:30');

        $this->actingAs($akun)->post(route('dokter.majukan', $kedua))->assertSessionHasErrors('status');
        $this->assertSame('check_in', $kedua->fresh()->status);
    }

    public function test_dasbor_bisa_melihat_janji_tanggal_lain_tapi_tidak_bisa_diproses(): void
    {
        $d = $this->buatDokter();
        $akun = $this->akunDokter($d);
        $p = $this->pasien();
        $besok = today()->addDays(2);
        $k = Konsultasi::create([
            'kode' => Konsultasi::kodeBaru(), 'user_id' => $p->id, 'doctor_id' => $d->id,
            'tanggal' => $besok->toDateString(), 'jam_mulai' => '09:00:00', 'jam_selesai' => '09:30:00',
            'status' => 'terjadwal', 'slot_kunci' => $d->id.'|'.$besok->toDateString().' 09:00', 'qr_token' => Konsultasi::tokenBaru(),
        ]);

        $this->actingAs($akun)->get(route('dokter.index', ['tanggal' => $besok->format('Y-m-d')]))
            ->assertOk()->assertSee($k->kode)->assertSee('Hanya dilihat');

        $this->actingAs($akun)->post(route('dokter.majukan', $k))->assertNotFound();
        $this->assertSame('terjadwal', $k->fresh()->status);
    }
}
