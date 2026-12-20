<?php

namespace Tests\Feature;

use App\Models\Konsultasi;
use App\Models\RiwayatAkun;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\DataKonsultasi;
use Tests\TestCase;

// Nonaktifkan dan hapus akun pasien: aturan 7 hari, konfirmasi email, dan riwayat yang tetap tersimpan tanpa identitas.
class AkunPengaturanTest extends TestCase
{
    use RefreshDatabase, DataKonsultasi;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function pasienBaru(int $umurHari = 0): User
    {
        $u = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@contoh.test',
            'password' => 'rahasia-kuat-123',
            'role' => 'user',
        ]);
        $u->forceFill(['created_at' => now()->subDays($umurHari)])->save();

        return $u->refresh();
    }

    public function test_akun_baru_belum_bisa_dihapus(): void
    {
        $u = $this->pasienBaru(0);

        $this->actingAs($u)->delete(route('akun.hapus'), [
            'konfirmasi_email' => 'budi@contoh.test',
            'setuju' => '1',
        ])->assertSessionHasErrors('hapus');

        $this->assertNotNull(User::find($u->id));
    }

    public function test_akun_berumur_tujuh_hari_bisa_dihapus_dan_riwayatnya_tetap_ada(): void
    {
        $u = $this->pasienBaru(8);
        $d = $this->buatDokter();
        $k = $this->konsultasiPada($d, $u, today(), '10:00', 'selesai');

        $this->actingAs($u)->delete(route('akun.hapus'), [
            'konfirmasi_email' => 'budi@contoh.test',
            'setuju' => '1',
        ])->assertRedirect(route('masuk'));

        $this->assertNotNull(User::find($u->id), 'baris akun tetap ada');
        $this->assertSame('Akun dihapus', User::find($u->id)->name, 'nama dihapus');
        $this->assertNull(User::find($u->id)->telepon, 'telepon dihapus');
        $this->assertNotNull(User::find($u->id)->dihapus_at, 'ditandai sudah dihapus');
        $this->assertNotNull(Konsultasi::find($k->id), 'riwayat konsultasi tetap ada');
        $this->assertNull(Konsultasi::find($k->id)->user_id, 'tautan ke identitas menjadi NULL');
        $this->assertTrue(RiwayatAkun::where('aksi', 'hapus')->whereNull('user_id')->exists());
    }

    public function test_hapus_ditolak_bila_email_konfirmasi_salah(): void
    {
        $u = $this->pasienBaru(8);

        $this->actingAs($u)->delete(route('akun.hapus'), [
            'konfirmasi_email' => 'lain@contoh.test',
            'setuju' => '1',
        ])->assertSessionHasErrors('konfirmasi_email');

        $this->assertNotNull(User::find($u->id));
    }

    public function test_nonaktifkan_lalu_masuk_lagi_mengaktifkan_akun(): void
    {
        $u = $this->pasienBaru(0);

        $this->actingAs($u)->post(route('akun.nonaktifkan'))->assertRedirect(route('masuk'));
        $this->assertNotNull(User::find($u->id)->nonaktif_at);

        $this->post(route('masuk.post'), [
            'email' => 'budi@contoh.test',
            'password' => 'rahasia-kuat-123',
        ])->assertRedirect();

        $this->assertNull(User::find($u->id)->nonaktif_at);
    }
}
