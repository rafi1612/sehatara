<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AkunTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $role = 'user', array $lebih = []): User
    {
        return User::create(array_merge([
            'name' => 'Rafi Robbani',
            'email' => $role.'@example.test',
            'password' => 'rahasia123',
            'role' => $role,
        ], $lebih));
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/akun')->assertRedirect(route('masuk'));
    }

    public function test_pasien_melihat_profil_dan_menu_akun_di_header(): void
    {
        $this->actingAs($this->buatUser())
            ->get('/akun')
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Rafi Robbani')
            ->assertSee('id="userMenu"', false)
            ->assertSee('Ubah Password');
    }

    public function test_peran_selain_pasien_tidak_bisa_membuka_halaman_akun_pasien(): void
    {
        $this->actingAs($this->buatUser('admin'))->get('/akun')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($this->buatUser('apoteker'))->get('/akun')->assertRedirect(route('apoteker.index'));
    }

    public function test_pasien_bisa_mengubah_profil_dan_telepon_diseragamkan(): void
    {
        $user = $this->buatUser();

        $this->actingAs($user)->put('/akun/profil', [
            'name' => 'Rafi Baru',
            'telepon' => '+62 812-3456-7890',
            'tanggal_lahir' => '1986-12-16',
            'jenis_kelamin' => 'L',
            'kota' => 'Jakarta Timur',
        ])->assertRedirect(route('akun.index'));

        $user->refresh();
        $this->assertSame('Rafi Baru', $user->name);
        $this->assertSame('081234567890', $user->telepon);
        $this->assertSame('1986-12-16', $user->tanggal_lahir->format('Y-m-d'));
        $this->assertSame('L', $user->jenis_kelamin);
        $this->assertSame('Jakarta Timur', $user->kota);
    }

    public function test_email_tidak_bisa_diubah_lewat_ubah_profil(): void
    {
        $user = $this->buatUser();

        $this->actingAs($user)->put('/akun/profil', ['name' => 'Rafi', 'email' => 'orang-lain@example.test']);

        $this->assertSame('user@example.test', $user->fresh()->email);
    }

    public function test_tanggal_lahir_di_masa_depan_dan_telepon_tidak_valid_ditolak(): void
    {
        $user = $this->buatUser();

        $this->actingAs($user)->put('/akun/profil', [
            'name' => 'Rafi',
            'tanggal_lahir' => now()->addDay()->format('Y-m-d'),
            'telepon' => '0812abc',
        ])->assertSessionHasErrors(['tanggal_lahir', 'telepon']);
    }

    public function test_foto_profil_bisa_diunggah_dan_dihapus(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('Ekstensi GD tidak aktif.');
        }
        Storage::fake('public');
        $user = $this->buatUser();

        $this->actingAs($user)->put('/akun/profil', [
            'name' => 'Rafi',
            'avatar' => UploadedFile::fake()->image('foto.jpg', 200, 200),
        ])->assertRedirect(route('akun.index'));

        $path = $user->fresh()->avatar;
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);

        $this->actingAs($user->fresh())->put('/akun/profil', ['name' => 'Rafi', 'hapus_avatar' => '1']);

        $this->assertNull($user->fresh()->avatar);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_password_lama_yang_salah_ditolak(): void
    {
        $user = $this->buatUser();

        $this->actingAs($user)->put('/akun/password', [
            'password_lama' => 'salah-total',
            'password_baru' => 'barubaru1',
            'password_baru_confirmation' => 'barubaru1',
        ])->assertSessionHasErrors('password_lama');

        $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
    }

    public function test_password_baru_tidak_boleh_sama_dengan_yang_lama_dan_harus_dikonfirmasi(): void
    {
        $user = $this->buatUser();

        $this->actingAs($user)->put('/akun/password', [
            'password_lama' => 'rahasia123',
            'password_baru' => 'rahasia123',
            'password_baru_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('password_baru');

        $this->actingAs($user)->put('/akun/password', [
            'password_lama' => 'rahasia123',
            'password_baru' => 'barubaru1',
            'password_baru_confirmation' => 'beda-sekali',
        ])->assertSessionHasErrors('password_baru');

        $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
    }

    public function test_password_berhasil_diganti_dan_notifikasi_dibuat(): void
    {
        $user = $this->buatUser();

        $this->actingAs($user)->put('/akun/password', [
            'password_lama' => 'rahasia123',
            'password_baru' => 'barubaru1',
            'password_baru_confirmation' => 'barubaru1',
        ])->assertRedirect(route('akun.password'))->assertSessionHas('success');

        $this->assertTrue(Hash::check('barubaru1', $user->fresh()->password));
        $this->assertSame(1, $user->fresh()->notifications()->count());
    }

    public function test_pasien_tidak_bisa_membuka_halaman_password_staf(): void
    {
        $this->actingAs($this->buatUser())->get('/staf/password')->assertRedirect(route('akun.index'));
    }

    public function test_apoteker_bisa_mengganti_password_lewat_halaman_staf(): void
    {
        $apoteker = $this->buatUser('apoteker');

        $this->actingAs($apoteker)->get('/staf/password')->assertOk()->assertSee('Ubah password');

        $this->actingAs($apoteker)->put('/staf/password', [
            'password_lama' => 'rahasia123',
            'password_baru' => 'barubaru1',
            'password_baru_confirmation' => 'barubaru1',
        ])->assertRedirect(route('staf.password'));

        $this->assertTrue(Hash::check('barubaru1', $apoteker->fresh()->password));
    }

    public function test_janji_saya_menampilkan_keadaan_kosong(): void
    {
        $this->actingAs($this->buatUser())
            ->get('/akun/janji')
            ->assertOk()
            ->assertSee('Belum Pernah Janji Konsultasi')
            ->assertSee('Cari Dokter Sekarang');
    }

    public function test_daftar_menyeragamkan_nomor_telepon_dan_login_pasien_berjalan(): void
    {
        $this->post('/daftar', [
            'name' => 'Pasien Baru',
            'email' => 'baru@example.test',
            'telepon' => '+62 812-0000-1111',
            'tanggal_lahir' => '1995-05-17',
            'jenis_kelamin' => 'P',
            'kota' => 'Depok',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'setuju' => '1',
        ])->assertRedirect(route('akun.index'));

        $this->assertSame('081200001111', User::where('email', 'baru@example.test')->value('telepon'));

        // Data diri pasien ikut tersimpan dan akunnya selalu berperan pasien.
        $pasien = User::where('email', 'baru@example.test')->first();
        $this->assertSame('1995-05-17', $pasien->tanggal_lahir->format('Y-m-d'));
        $this->assertSame('P', $pasien->jenis_kelamin);
        $this->assertSame('Depok', $pasien->kota);
        $this->assertSame('user', $pasien->role);
    }

    public function test_daftar_pasien_wajib_tanggal_lahir_jenis_kelamin_dan_persetujuan(): void
    {
        $this->post('/daftar', [
            'name' => 'Pasien Tanpa Data',
            'email' => 'kurang@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors(['tanggal_lahir', 'jenis_kelamin', 'setuju']);

        $this->assertDatabaseMissing('users', ['email' => 'kurang@example.test']);

        // Tanggal lahir di masa depan ditolak.
        $this->post('/daftar', [
            'name' => 'Pasien Masa Depan',
            'email' => 'depan@example.test',
            'tanggal_lahir' => now()->addDay()->format('Y-m-d'),
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'setuju' => '1',
        ])->assertSessionHasErrors(['tanggal_lahir']);
    }

    public function test_pendaftaran_tidak_bisa_memilih_peran_admin(): void
    {
        $this->post('/daftar', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.test',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'setuju' => '1',
            'role' => 'admin',
        ]);

        $this->assertSame('user', User::where('email', 'penyusup@example.test')->value('role'));
    }

    public function test_header_tamu_menampilkan_tombol_masuk_dan_daftar_pasien(): void
    {
        $this->get('/konsultasi')
            ->assertOk()
            ->assertSee('nav-auth', false)
            ->assertSee(route('masuk'), false)
            ->assertSee(route('daftar'), false);
    }

    public function test_sesi_kedaluwarsa_diarahkan_ke_halaman_masuk_bukan_error(): void
    {
        $pasien = $this->buatUser();

        // Hash kata sandi di sesi tidak cocok (kata sandi berubah atau data direset): akun dikeluarkan.
        $this->actingAs($pasien)->withSession(['password_hash_web' => 'tidak-cocok'])
            ->get('/akun')->assertRedirect(route('masuk'));

        $staf = $this->buatUser('dokter', ['email' => 'dokter-sesi@example.test']);
        $this->actingAs($staf)->withSession(['password_hash_web' => 'tidak-cocok'])
            ->get('/staf/password')->assertRedirect(route('staf.masuk'));
    }
}
