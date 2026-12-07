<?php

namespace Tests\Feature;

use App\Models\BidangDokter;
use App\Models\Doctor;
use App\Models\JenisDokter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

class JenisDokterTest extends TestCase
{
    use DataKonsultasi, RefreshDatabase;

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'rahasia123', 'role' => 'admin']);
    }

    public function test_data_awal_berisi_jenis_umum_dan_spesialis(): void
    {
        $this->assertEqualsCanonicalizing(['umum', 'spesialis'], JenisDokter::pluck('slug')->all());
        $this->assertSame('spesialis', BidangDokter::where('slug', 'kardiologi')->first()->jenis->slug);
    }

    public function test_admin_menambah_jenis_baru_dan_langsung_tampil_di_halaman_pasien(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.jenis-dokter.store'), [
            'nama' => 'Psikolog & Konselor', 'label' => 'Kesehatan mental',
            'deskripsi' => 'Untuk stres, cemas, dan masalah tidur.', 'ikon' => 'smile', 'urutan' => 3, 'aktif' => '1',
        ])->assertRedirect();
        $jenis = JenisDokter::where('nama', 'Psikolog & Konselor')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.bidang-dokter.store'), [
            'jenis_dokter_id' => $jenis->id, 'nama' => 'Konseling Keluarga', 'contoh' => 'Konflik rumah tangga', 'aktif' => '1',
        ])->assertRedirect(route('admin.jenis-dokter.index'));
        $bidang = BidangDokter::where('nama', 'Konseling Keluarga')->firstOrFail();

        $this->buatDokter(['nama' => 'Bu Konselor', 'spesialis' => 'Konselor', 'bidang' => $bidang->slug]);

        $this->get(route('konsultasi.index'))->assertOk()->assertSee('Psikolog &amp; Konselor', false)->assertSee('Kesehatan mental');
        $this->get(route('konsultasi.index', ['kategori' => $jenis->slug]))->assertOk()
            ->assertSee('Bu Konselor')->assertSee('Konseling Keluarga');
    }

    public function test_bidang_baru_bisa_dipilih_pada_tim_medis(): void
    {
        $admin = $this->admin();
        $spesialis = JenisDokter::where('slug', 'spesialis')->firstOrFail();
        $bidang = BidangDokter::create(['jenis_dokter_id' => $spesialis->id, 'slug' => 'tht', 'nama' => 'THT', 'urutan' => 20, 'aktif' => true]);

        $this->actingAs($admin)->post(route('admin.doctors.store'), [
            'nama' => 'dr. Telinga, Sp.THT', 'spesialis' => 'Spesialis THT', 'bidang' => 'tht', 'durasi_menit' => 30, 'aktif' => '1',
        ])->assertRedirect(route('admin.doctors.index'));

        $this->assertSame('THT', Doctor::where('nama', 'dr. Telinga, Sp.THT')->firstOrFail()->namaBidang());
        $this->actingAs($admin)->post(route('admin.doctors.store'), [
            'nama' => 'dr. Salah', 'spesialis' => 'X', 'bidang' => 'tidak-ada', 'durasi_menit' => 30,
        ])->assertSessionHasErrors('bidang');
    }

    public function test_jenis_atau_bidang_yang_disembunyikan_tidak_tampil_di_situs(): void
    {
        $d = $this->buatDokter(['nama' => 'dr. Jantung Uji', 'spesialis' => 'Spesialis Jantung', 'bidang' => 'kardiologi']);

        $this->get(route('konsultasi.index', ['kategori' => 'spesialis']))->assertSee('dr. Jantung Uji');

        BidangDokter::where('slug', 'kardiologi')->update(['aktif' => false]);
        $this->get(route('konsultasi.index', ['kategori' => 'spesialis']))->assertDontSee('dr. Jantung Uji');

        BidangDokter::where('slug', 'kardiologi')->update(['aktif' => true]);
        JenisDokter::where('slug', 'spesialis')->update(['aktif' => false]);
        $this->get(route('konsultasi.index'))->assertDontSee('Dokter Spesialis');
    }

    public function test_semua_dokter_satu_jenis_langsung_tampil_tanpa_pilih_bidang(): void
    {
        $this->buatDokter(['nama' => 'dr. Anak Uji', 'spesialis' => 'Spesialis Anak', 'bidang' => 'anak']);
        $this->buatDokter(['nama' => 'dr. Mata Uji', 'spesialis' => 'Spesialis Mata', 'bidang' => 'mata']);
        $this->buatDokter(['nama' => 'dr. Umum Uji', 'bidang' => 'umum']);

        $this->get(route('konsultasi.index', ['kategori' => 'spesialis']))
            ->assertOk()->assertSee('dr. Anak Uji')->assertSee('dr. Mata Uji')
            ->assertDontSee('dr. Umum Uji')->assertDontSee('Pilih bidang Dokter Spesialis');

        $this->get(route('konsultasi.index', ['kategori' => 'umum']))
            ->assertOk()->assertSee('dr. Umum Uji')->assertDontSee('Pilih bidang Dokter Umum');
    }

    public function test_admin_menambah_dokter_spesialis_dengan_akun_dan_jadwal_awal(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.doctors.store'), [
            'nama' => 'dr. Baru, Sp.JP', 'spesialis' => 'Spesialis Jantung', 'bidang' => 'kardiologi', 'durasi_menit' => 30, 'aktif' => '1',
            'akun_email' => 'baru@example.test', 'akun_password' => 'rahasia123',
        ])->assertRedirect(route('admin.doctors.index'));

        $dokter = Doctor::where('nama', 'dr. Baru, Sp.JP')->firstOrFail();
        $this->assertSame(5, $dokter->jadwalPraktik()->count());
        $akun = User::where('email', 'baru@example.test')->firstOrFail();
        $this->assertSame('dokter', $akun->role);
        $this->assertSame($dokter->id, $akun->doctor_id);

        $this->get(route('konsultasi.index', ['kategori' => 'spesialis']))->assertSee('dr. Baru, Sp.JP');
    }

    public function test_admin_menambah_dokter_umum_dan_bidang_baru_sekaligus(): void
    {
        $admin = $this->admin();
        $spesialis = JenisDokter::where('slug', 'spesialis')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.doctors.store'), [
            'nama' => 'dr. Telinga, Sp.THT', 'spesialis' => 'Spesialis THT', 'bidang_baru' => 'THT', 'bidang_baru_jenis' => $spesialis->id,
            'durasi_menit' => 30, 'aktif' => '1',
        ])->assertRedirect(route('admin.doctors.index'));

        $this->assertSame('tht', Doctor::where('nama', 'dr. Telinga, Sp.THT')->firstOrFail()->bidang);
        $this->assertSame($spesialis->id, BidangDokter::where('slug', 'tht')->firstOrFail()->jenis_dokter_id);
        $this->assertSame(0, User::where('role', 'dokter')->count());
    }

    public function test_admin_mengubah_nama_bidang_dan_akun_dokter(): void
    {
        $admin = $this->admin();
        $d = $this->buatDokter(['nama' => 'dr. Lama', 'bidang' => 'umum']);
        $akun = $this->akunDokter($d);

        $this->actingAs($admin)->put(route('admin.doctors.update', $d), [
            'nama' => 'dr. Lama Diubah, Sp.A', 'spesialis' => 'Spesialis Anak', 'bidang' => 'anak', 'durasi_menit' => 30, 'aktif' => '1',
            'akun_email' => 'lama-baru@example.test', 'akun_password' => '',
        ])->assertRedirect(route('admin.doctors.index'));

        $this->assertSame('anak', $d->fresh()->bidang);
        $this->assertSame('dr. Lama Diubah, Sp.A', $akun->fresh()->name);
        $this->assertSame('lama-baru@example.test', $akun->fresh()->email);
    }

    public function test_email_akun_dokter_tidak_boleh_kembar(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.doctors.store'), [
            'nama' => 'dr. Kembar', 'spesialis' => 'Dokter Umum', 'bidang' => 'umum', 'durasi_menit' => 30,
            'akun_email' => 'admin@example.test', 'akun_password' => 'rahasia123',
        ])->assertSessionHasErrors('akun_email');
    }

    public function test_hapus_dilindungi_bila_masih_dipakai(): void
    {
        $admin = $this->admin();
        $this->buatDokter(['bidang' => 'kardiologi', 'spesialis' => 'Jantung']);
        $kardio = BidangDokter::where('slug', 'kardiologi')->firstOrFail();
        $umum = BidangDokter::where('slug', 'umum')->firstOrFail();
        $spesialis = JenisDokter::where('slug', 'spesialis')->firstOrFail();

        $this->actingAs($admin)->delete(route('admin.bidang-dokter.destroy', $kardio))->assertSessionHas('error');
        $this->actingAs($admin)->delete(route('admin.bidang-dokter.destroy', $umum))->assertSessionHas('error');
        $this->actingAs($admin)->delete(route('admin.jenis-dokter.destroy', $spesialis))->assertSessionHas('error');
        $this->assertTrue(BidangDokter::where('slug', 'kardiologi')->exists());
    }

    public function test_hanya_admin_bisa_mengelola_jenis_dokter(): void
    {
        $pasien = User::create(['name' => 'P', 'email' => 'p@example.test', 'password' => 'rahasia123', 'role' => 'user']);

        $this->actingAs($pasien)->get(route('admin.jenis-dokter.index'))->assertRedirect();
        $this->get(route('admin.jenis-dokter.index'))->assertRedirect();
    }
}
