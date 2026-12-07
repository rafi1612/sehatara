<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureIzinJaringan;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * Memastikan tiga portal benar-benar terpisah per host.
 * Host diatur lewat variabel lingkungan sebelum aplikasi dibuat, karena rute didaftarkan saat boot.
 */
class PemisahanPortalTest extends TestCase
{
    private const HOST = [
        'SEHATKU_HOST_PUBLIK' => 'sehatku.test',
        'SEHATKU_HOST_STAF' => 'staf.sehatku.test',
        'SEHATKU_HOST_ADMIN' => 'admin.sehatku.test',
    ];

    protected function setUp(): void
    {
        $this->aturLingkungan(self::HOST);
        parent::setUp();
    }

    protected function tearDown(): void
    {
        // Kembalikan ke mode satu host agar test lain tidak terpengaruh.
        $this->aturLingkungan(array_fill_keys(array_keys(self::HOST), ''));
        parent::tearDown();
    }

    private function aturLingkungan(array $nilai): void
    {
        foreach ($nilai as $kunci => $isi) {
            putenv("{$kunci}={$isi}");
            $_ENV[$kunci] = $isi;
            $_SERVER[$kunci] = $isi;
        }
    }

    public function test_halaman_masuk_admin_hanya_ada_di_host_admin(): void
    {
        $this->get('http://admin.sehatku.test/admin/masuk')->assertOk();
        $this->get('http://sehatku.test/admin/masuk')->assertNotFound();
        $this->get('http://staf.sehatku.test/admin/masuk')->assertNotFound();
    }

    public function test_portal_staf_tidak_ada_di_host_publik_dan_admin(): void
    {
        $this->get('http://staf.sehatku.test/staf/masuk')->assertOk();
        $this->get('http://sehatku.test/staf/masuk')->assertNotFound();
        $this->get('http://admin.sehatku.test/staf/masuk')->assertNotFound();
    }

    public function test_masuk_pasien_hanya_ada_di_host_publik(): void
    {
        $this->get('http://sehatku.test/masuk')->assertOk();
        $this->get('http://staf.sehatku.test/masuk')->assertNotFound();
        $this->get('http://admin.sehatku.test/masuk')->assertNotFound();
    }

    public function test_tamu_yang_membuka_panel_admin_diarahkan_ke_masuk_admin(): void
    {
        $this->get('http://admin.sehatku.test/admin')->assertRedirect(route('admin.masuk'));
    }

    public function test_tamu_yang_membuka_akun_pasien_diarahkan_ke_masuk_pasien(): void
    {
        $this->get('http://sehatku.test/akun')->assertRedirect(route('masuk'));
    }

    public function test_akar_host_staf_dan_admin_mengarah_ke_halaman_masuknya(): void
    {
        $this->get('http://staf.sehatku.test/')->assertRedirect(route('staf.masuk'));
        $this->get('http://admin.sehatku.test/')->assertRedirect(route('admin.masuk'));
    }

    public function test_url_rute_mengikuti_host_tujuannya(): void
    {
        // Tautan lintas portal harus absolut ke host yang benar, bukan path relatif di host yang salah.
        $this->assertStringStartsWith('http://admin.sehatku.test/', route('admin.masuk'));
        $this->assertStringStartsWith('http://staf.sehatku.test/', route('staf.masuk'));
        $this->assertStringStartsWith('http://sehatku.test/', route('masuk'));

        // QR check-in dibuat dari panel admin, tetapi harus menunjuk ke host pasien.
        $token = str_repeat('a', 64);
        $this->assertStringStartsWith('http://sehatku.test/checkin/', route('checkin.mandiri', $token));
    }

    public function test_izin_ip_kosong_membolehkan_semua_alamat(): void
    {
        config(['sehatku.portal.izin_ip.admin' => []]);

        $permintaan = Request::create('http://admin.sehatku.test/admin/masuk', 'GET', [], [], [], ['REMOTE_ADDR' => '203.0.113.9']);
        $hasil = (new EnsureIzinJaringan)->handle($permintaan, fn () => response('ok'), 'admin');

        $this->assertSame('ok', $hasil->getContent());
    }

    public function test_ip_di_luar_rentang_ditolak_dengan_403(): void
    {
        config(['sehatku.portal.izin_ip.admin' => ['192.168.10.0/24']]);

        $permintaan = Request::create('http://admin.sehatku.test/admin/masuk', 'GET', [], [], [], ['REMOTE_ADDR' => '203.0.113.9']);

        try {
            (new EnsureIzinJaringan)->handle($permintaan, fn () => response('ok'), 'admin');
            $this->fail('Permintaan dari luar jaringan seharusnya ditolak.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }
    }

    public function test_ip_dalam_rentang_diizinkan(): void
    {
        config(['sehatku.portal.izin_ip.staf' => ['192.168.10.0/24', '10.8.0.5']]);

        $dalam = Request::create('http://staf.sehatku.test/staf/masuk', 'GET', [], [], [], ['REMOTE_ADDR' => '192.168.10.42']);
        $tepat = Request::create('http://staf.sehatku.test/staf/masuk', 'GET', [], [], [], ['REMOTE_ADDR' => '10.8.0.5']);

        $this->assertSame('ok', (new EnsureIzinJaringan)->handle($dalam, fn () => response('ok'), 'staf')->getContent());
        $this->assertSame('ok', (new EnsureIzinJaringan)->handle($tepat, fn () => response('ok'), 'staf')->getContent());
    }
}
