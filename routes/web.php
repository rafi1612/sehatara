<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\OperasionalController;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\AntreanLayarController;
use App\Http\Controllers\CheckInMandiriController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CekGejalaController;
use App\Http\Controllers\CekKesehatanController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\KataSandiController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\NotifikasiStafController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PembaruanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PanelApotekerController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PanelDokterController;
use App\Http\Controllers\PermainanController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pemisahan portal
|--------------------------------------------------------------------------
| Tiga portal, masing-masing bisa berada di host (subdomain) sendiri:
|   publik : situs umum dan area pasien     (SEHATKU_HOST_PUBLIK, mis. sehatku.test)
|   staf   : Portal Staf untuk dokter dan apoteker (SEHATKU_HOST_STAF, mis. staf.sehatku.test)
|   admin  : Panel Admin                   (SEHATKU_HOST_ADMIN, mis. admin.sehatku.test)
|
| Jika host sebuah portal dikosongkan, rutenya tidak dibatasi host (mode satu host).
| Rute tetap bernama sama, sehingga route('...') otomatis menghasilkan URL ke host yang benar.
*/
$grupPortal = function (string $portal, Closure $isi): void {
    $host = config("sehatku.portal.host.{$portal}");

    $host ? Route::domain($host)->group($isi) : Route::group([], $isi);
};

// ===================== PUBLIK: situs umum dan pasien =====================
$grupPortal('publik', function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/cari', [HomeController::class, 'cari'])->name('cari');
    Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('media');

    Route::get('/artikel', [EdukasiController::class, 'artikel'])->name('artikel.index');
    Route::get('/artikel/{article}', [EdukasiController::class, 'artikelShow'])->name('artikel.show');
    Route::get('/resep', [EdukasiController::class, 'resep'])->name('resep.index');
    Route::get('/resep/{recipe}', [EdukasiController::class, 'resepShow'])->name('resep.show');
    Route::get('/obat', [EdukasiController::class, 'obat'])->name('obat.index');
    Route::get('/cek-kesehatan', [CekKesehatanController::class, 'index'])->name('cek.index');
    Route::get('/cek-gejala', [CekGejalaController::class, 'index'])->name('gejala.index');
    Route::get('/saran', [SaranController::class, 'index'])->name('saran.index');
    Route::prefix('permainan')->name('permainan.')->group(function () {
        Route::get('/', [PermainanController::class, 'index'])->name('index');
        Route::get('/kuis', [PermainanController::class, 'kuis'])->name('kuis');
        Route::get('/teka-teki', [PermainanController::class, 'tekaTeki'])->name('tts');
        Route::get('/cocokkan', [PermainanController::class, 'cocokkan'])->name('cocokkan');
    });
    Route::get('/jurnal', [JurnalController::class, 'index'])->name('jurnal.index');
    Route::get('/video', [VideoController::class, 'index'])->name('video.index');
    Route::get('/video/{video}', [VideoController::class, 'show'])->name('video.show');
    Route::get('/obat/{medicine}', [EdukasiController::class, 'obatShow'])->name('obat.show');
    Route::post('/cek-kesehatan/pdf', [\App\Http\Controllers\CekPdfController::class, 'unduh'])->middleware('throttle:60,1')->name('cek.pdf');

    // Konsultasi dokter: daftar dan jadwal bisa dilihat siapa saja, pemesanan memerlukan akun pasien.
    Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::get('/konsultasi/{doctor}', [KonsultasiController::class, 'jadwal'])->name('konsultasi.jadwal');

    // Layar antrean publik untuk TV ruang tunggu. Tanpa data pribadi, diperbarui otomatis.
    Route::get('/antrean/layar', [AntreanLayarController::class, 'index'])->name('antrean.layar');
    Route::get('/antrean/layar/data', [AntreanLayarController::class, 'data'])->middleware('throttle:60,1')->name('antrean.layar.data');

    // Masuk dan daftar khusus pasien. Akun staf dan admin ditolak di halaman ini.
    Route::get('/masuk', [AuthController::class, 'showMasuk'])->name('masuk');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:10,1')->name('masuk.post');
    Route::get('/daftar', [AuthController::class, 'showDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:6,1')->name('daftar.post');

    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Halaman khusus tentang Sehatara, bukan bagian di bawah beranda.
    Route::get('/tentang', fn () => view('tentang'))->name('tentang');

    // Indeks Layanan Utama: 12 layanan dikelompokkan menurut tujuannya.
    Route::get('/layanan', [\App\Http\Controllers\LayananController::class, 'index'])->name('layanan.index');

    // Halaman satu Layanan Utama (12 layanan), isinya di config/layanan.php.
    Route::get('/layanan/{slug}', [\App\Http\Controllers\LayananController::class, 'show'])
        ->where('slug', '[a-z0-9\-]+')->name('layanan.show');

    // Pembayaran online: notifikasi dari Midtrans. Tanpa login dan tanpa CSRF; tanda tangannya diperiksa di controller.
    Route::post('/pembayaran/notifikasi', [PembayaranController::class, 'notifikasi'])
        ->middleware('throttle:120,1')->name('pembayaran.notifikasi');

    // Masuk dan daftar dengan Google (khusus pasien).
    Route::get('/masuk/google', [GoogleAuthController::class, 'arahkan'])->middleware('throttle:20,1')->name('masuk.google');
    Route::get('/masuk/google/kembali', [GoogleAuthController::class, 'kembali'])->middleware('throttle:20,1')->name('masuk.google.kembali');

    // Lupa dan atur ulang kata sandi pasien.
    Route::get('/lupa-sandi', [PasswordResetController::class, 'lupa'])->name('sandi.lupa');
    Route::post('/lupa-sandi', [PasswordResetController::class, 'kirimTautan'])->middleware('throttle:5,1')->name('sandi.lupa.post');
    Route::get('/atur-sandi/{token}', [PasswordResetController::class, 'atur'])->name('sandi.atur');
    Route::post('/atur-sandi', [PasswordResetController::class, 'simpan'])->middleware('throttle:10,1')->name('sandi.atur.post');

    // Pasien.
    Route::middleware(['peran:user', AuthenticateSession::class])->group(function () {
        Route::post('/konsultasi/{doctor}', [KonsultasiController::class, 'pesan'])->name('konsultasi.pesan');

        // Check-in mandiri lewat QR loket. Token berganti tiap 5 menit (lihat CheckInMandiriService).
        Route::get('/checkin/{token}', [CheckInMandiriController::class, 'buka'])
            ->where('token', '[a-f0-9]{64}')->middleware('throttle:20,1')->name('checkin.mandiri');
        Route::post('/checkin/{token}', [CheckInMandiriController::class, 'simpan'])
            ->where('token', '[a-f0-9]{64}')->middleware('throttle:10,1')->name('checkin.mandiri.simpan');

        Route::prefix('akun')->name('akun.')->group(function () {
            Route::get('/', [AkunController::class, 'index'])->name('index');
            Route::get('/profil/ubah', [AkunController::class, 'ubahProfil'])->name('profil.ubah');
            Route::put('/profil', [AkunController::class, 'simpanProfil'])->name('profil.simpan');
            Route::get('/password', [KataSandiController::class, 'edit'])->name('password');
            Route::put('/password', [KataSandiController::class, 'update'])->middleware('throttle:5,1')->name('password.simpan');
            Route::post('/qr/perbarui', [AkunController::class, 'perbaruiQr'])->middleware('throttle:5,1')->name('qr.perbarui');
            Route::get('/janji', [AkunController::class, 'janji'])->name('janji');
            Route::post('/janji/sembunyikan', [AkunController::class, 'sembunyikanJanji'])->name('janji.sembunyikan');
            Route::post('/janji/tampilkan', [AkunController::class, 'tampilkanJanji'])->name('janji.tampilkan');
            Route::get('/resep-saya', [AkunController::class, 'resepSaya'])->name('resep-saya');
            Route::post('/resep-saya/sembunyikan', [AkunController::class, 'sembunyikanResep'])->name('resep-saya.sembunyikan');
            Route::post('/resep-saya/tampilkan', [AkunController::class, 'tampilkanResep'])->name('resep-saya.tampilkan');
            Route::get('/konsultasi/{konsultasi}', [AkunController::class, 'konsultasi'])->name('konsultasi');
            Route::post('/konsultasi/{konsultasi}/batal', [AkunController::class, 'batal'])->name('batal');
            Route::post('/konsultasi/{konsultasi}/checkin', [CheckInMandiriController::class, 'tanpaQr'])->middleware('throttle:10,1')->name('checkin');
            Route::post('/konsultasi/{konsultasi}/pembayaran', [\App\Http\Controllers\PembayaranController::class, 'pilih'])->middleware('throttle:10,1')->name('pembayaran.pilih');
            Route::post('/konsultasi/{konsultasi}/pembayaran/online', [PembayaranController::class, 'online'])
                ->middleware('throttle:10,1')->name('pembayaran.online');
            Route::post('/konsultasi/{konsultasi}/pembayaran/sinkron', [PembayaranController::class, 'sinkron'])
                ->middleware('throttle:20,1')->name('pembayaran.sinkron');
            Route::get('/konsultasi/{konsultasi}/jadwal-ulang', [AkunController::class, 'jadwalUlang'])->name('jadwal-ulang');
            Route::get('/konsultasi/{konsultasi}/jadwal-ulang/konfirmasi', [AkunController::class, 'konfirmasiUlang'])->name('jadwal-ulang.konfirmasi');
            Route::get('/konsultasi/{konsultasi}/jadwal-ulang/dokter/{doctor}', [AkunController::class, 'jadwalUlangDokter'])->name('jadwal-ulang.dokter');
            Route::post('/konsultasi/{konsultasi}/jadwal-ulang', [AkunController::class, 'simpanUlang'])->name('jadwal-ulang.simpan');
            Route::get('/antrean/{konsultasi}', [AkunController::class, 'antrean'])->name('antrean');
            Route::get('/resep/{resep}', [AkunController::class, 'resep'])->name('resep');
            Route::get('/resep/{resep}/cetak', [AkunController::class, 'cetakResep'])->name('resep.cetak');
            Route::post('/resep/{resep}/kirim-apotek', [AkunController::class, 'kirimApotek'])->name('resep.kirim');
            // Hubungkan atau lepas akun Google dari Profil Saya.
            Route::post('/nonaktifkan', [\App\Http\Controllers\AkunPengaturanController::class, 'nonaktifkan'])->name('nonaktifkan');
            Route::delete('/hapus', [\App\Http\Controllers\AkunPengaturanController::class, 'hapus'])->name('hapus');
            Route::get('/google/hubungkan', [GoogleAuthController::class, 'hubungkan'])->name('google.hubungkan');
            Route::post('/google/putus', [GoogleAuthController::class, 'putus'])->name('google.putus');
            Route::get('/notifikasi', [AkunController::class, 'notifikasi'])->name('notifikasi');
            Route::get('/notifikasi/{id}', [AkunController::class, 'bacaNotifikasi'])->name('notifikasi.baca');
            Route::post('/notifikasi/baca-semua', [AkunController::class, 'bacaSemua'])->name('notifikasi.semua');

            // Pengecekan berkala agar janji, resep, dan nomor antrean terbaru tampil tanpa muat ulang manual.
            Route::get('/pembaruan', PembaruanController::class)->name('pembaruan');
        });
    });
});

// ===================== STAF: dokter dan apoteker =====================
$grupPortal('staf', function () {
    Route::middleware('jaringan:staf')->group(function () {
        // Akar portal staf hanya didaftarkan jika host staf diatur. Di mode satu host, '/' sudah dipakai beranda,
        // dan Laravel menimpa rute dengan URI dan metode yang sama (yang terakhir menang).
        if (config('sehatku.portal.host.staf')) {
            Route::get('/', fn () => redirect(auth()->check() ? auth()->user()->beranda() : route('staf.masuk')))->name('staf.root');
        }

        // Portal Staf. Akun ini dibuat admin, tidak bisa lewat pendaftaran pasien.
        Route::get('/staf/masuk', [AuthController::class, 'showStafMasuk'])->name('staf.masuk');
        Route::post('/staf/masuk', [AuthController::class, 'stafMasuk'])->middleware('throttle:10,1')->name('staf.masuk.post');
        Route::post('/staf/keluar', [AuthController::class, 'stafKeluar'])->name('staf.keluar');

        // Ubah kata sandi dan notifikasi untuk dokter, apoteker, dan petugas.
        Route::middleware(['peran:dokter,apoteker,petugas', AuthenticateSession::class])->prefix('staf')->name('staf.')->group(function () {
            Route::get('/password', [KataSandiController::class, 'edit'])->name('password');
            Route::put('/password', [KataSandiController::class, 'update'])->middleware('throttle:5,1')->name('password.simpan');

            // Notifikasi di Portal Staf. Sebelumnya hanya pasien yang bisa membacanya.
            Route::get('/notifikasi', [NotifikasiStafController::class, 'index'])->name('notifikasi');
            Route::get('/notifikasi/{id}', [NotifikasiStafController::class, 'baca'])->name('notifikasi.baca');
            Route::post('/notifikasi/baca-semua', [NotifikasiStafController::class, 'semua'])->name('notifikasi.semua');

            // Pengecekan berkala agar panel memuat ulang data saat ada perubahan.
            Route::get('/pembaruan', PembaruanController::class)->name('pembaruan');
        });

        // Dokter.
        Route::middleware(['peran:dokter', AuthenticateSession::class])->prefix('staf/dokter')->name('dokter.')->group(function () {
            Route::get('/', [PanelDokterController::class, 'index'])->name('index');
            Route::get('/jadwal', [PanelDokterController::class, 'jadwal'])->name('jadwal');
            Route::post('/jadwal', [PanelDokterController::class, 'simpanJadwal'])->name('jadwal.simpan');
            Route::get('/jadwal/{jadwal}/ubah', [PanelDokterController::class, 'ubahJadwal'])->name('jadwal.ubah');
            Route::put('/jadwal/{jadwal}', [PanelDokterController::class, 'perbaruiJadwal'])->name('jadwal.perbarui');
            Route::patch('/jadwal/{jadwal}/toggle', [PanelDokterController::class, 'toggleJadwal'])->name('jadwal.toggle');
            Route::delete('/jadwal/{jadwal}', [PanelDokterController::class, 'hapusJadwal'])->name('jadwal.hapus');
            Route::get('/slot', [PanelDokterController::class, 'slot'])->name('slot');
            Route::post('/slot/tutup', [PanelDokterController::class, 'tutupSlot'])->name('slot.tutup');
            Route::delete('/slot/tutup/{libur}', [PanelDokterController::class, 'bukaSlot'])->name('slot.buka');
            Route::post('/slot/tambah', [PanelDokterController::class, 'tambahSlot'])->name('slot.tambah');
            Route::delete('/slot/tambah/{khusus}', [PanelDokterController::class, 'hapusSlotTambahan'])->name('slot.hapus');
            Route::patch('/terima-janji', [PanelDokterController::class, 'toggleTerimaJanji'])->name('terima-janji');
            Route::post('/panggil-berikutnya', [PanelDokterController::class, 'panggilBerikutnya'])->name('panggil');
            Route::post('/libur/konfirmasi', [PanelDokterController::class, 'konfirmasiLibur'])->name('libur.konfirmasi');
            Route::post('/libur', [PanelDokterController::class, 'simpanLibur'])->name('libur.simpan');
            Route::delete('/libur/{libur}', [PanelDokterController::class, 'hapusLibur'])->name('libur.hapus');
            Route::get('/konsultasi/{konsultasi}', [PanelDokterController::class, 'konsultasi'])->name('konsultasi');
            Route::post('/konsultasi/{konsultasi}/majukan', [PanelDokterController::class, 'majukan'])->name('majukan');
            Route::post('/konsultasi/{konsultasi}/status', [PanelDokterController::class, 'status'])->name('status');
            Route::post('/konsultasi/{konsultasi}/batal', [PanelDokterController::class, 'batal'])->name('batal');
            Route::post('/konsultasi/{konsultasi}/resep', [PanelDokterController::class, 'simpanResep'])->name('resep.simpan');
        });

        // Apoteker.
        Route::middleware(['peran:apoteker', AuthenticateSession::class])->prefix('staf/apoteker')->name('apoteker.')->group(function () {
            Route::get('/', [PanelApotekerController::class, 'index'])->name('index');
            Route::post('/resep/{resep}/status', [PanelApotekerController::class, 'status'])->name('status');
            Route::get('/resep/{resep}/cetak', [PanelApotekerController::class, 'cetak'])->name('resep.cetak');
            Route::get('/resep/{resep}/harga', [PanelApotekerController::class, 'harga'])->name('harga');
            Route::post('/resep/{resep}/harga', [PanelApotekerController::class, 'simpanHarga'])->name('harga.simpan');
        });

        // Petugas loket: check-in pasien lewat pemindai QR, kode konsultasi, atau tombol di daftar janji hari ini.
        Route::middleware(['peran:petugas', AuthenticateSession::class])->prefix('staf/petugas')->name('petugas.')->group(function () {
            Route::get('/', [PetugasController::class, 'index'])->name('index');
            Route::get('/pemindai', [PetugasController::class, 'pemindai'])->name('pemindai');
            Route::post('/check-in', [PetugasController::class, 'checkIn'])->middleware('throttle:120,1')->name('checkin');
            Route::post('/konsultasi/{konsultasi}/check-in', [PetugasController::class, 'checkInJanji'])->name('checkin.janji');
            Route::post('/pembayaran/{pembayaran}/lunas', [\App\Http\Controllers\PembayaranController::class, 'lunas'])->name('pembayaran.lunas');
        });
    });
});

// ===================== ADMIN: panel pengelola =====================
$grupPortal('admin', function () {
    Route::middleware('jaringan:admin')->group(function () {
        // Akar portal admin hanya didaftarkan jika host admin diatur. Di mode satu host, '/' adalah beranda situs
        // dan admin masuk lewat /admin/masuk. Tanpa pengaturan ini, akar admin menimpa beranda.
        if (config('sehatku.portal.host.admin')) {
            Route::get('/', fn () => redirect(auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('admin.masuk')))->name('admin.root');
        }

        // Pintu masuk khusus admin. Akun selain admin ditolak.
        Route::get('/admin/masuk', [AuthController::class, 'showAdminLogin'])->name('admin.masuk');
        Route::post('/admin/masuk', [AuthController::class, 'loginAdmin'])->middleware('throttle:10,1')->name('admin.masuk.post');
        Route::post('/admin/keluar', [AuthController::class, 'logoutAdmin'])->name('admin.keluar');

        Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('dasbor/data', [DashboardController::class, 'data'])->name('dashboard.data');
            Route::get('dasbor/laporan', [DashboardController::class, 'laporan'])->name('dashboard.laporan');
            Route::resource('articles', ArticleController::class)->except('show');
            Route::resource('recipes', RecipeController::class)->except('show');
            Route::resource('medicines', MedicineController::class)->except('show');
            Route::resource('kategori-obat', \App\Http\Controllers\Admin\KategoriObatController::class)->except('show')->parameters(['kategori-obat' => 'kategoriObat']);
            Route::resource('doctors', DoctorController::class)->except('show');
            Route::resource('jenis-dokter', \App\Http\Controllers\Admin\JenisDokterController::class)->except('show')->parameters(['jenis-dokter' => 'jenisDokter']);
            Route::resource('bidang-dokter', \App\Http\Controllers\Admin\BidangDokterController::class)->except(['index', 'show'])->parameters(['bidang-dokter' => 'bidangDokter']);
            Route::resource('videos', \App\Http\Controllers\Admin\VideoController::class)->except('show');
            Route::resource('metode-bayar', \App\Http\Controllers\Admin\MetodeBayarController::class)->except('show')->parameters(['metode-bayar' => 'metodeBayar']);
            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::post('users', [UserController::class, 'store'])->name('users.store');
            Route::patch('users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
            Route::get('kunjungan', [\App\Http\Controllers\Admin\KunjunganController::class, 'index'])->name('kunjungan.index');
            Route::get('kunjungan/aktif', [\App\Http\Controllers\Admin\KunjunganController::class, 'aktif'])->name('kunjungan.aktif');
            Route::get('kunjungan/aktif/data', [\App\Http\Controllers\Admin\KunjunganController::class, 'aktifData'])->name('kunjungan.aktif.data');
            Route::get('operasional', [OperasionalController::class, 'index'])->name('operasional.index');
            Route::get('operasional/pemindai', [OperasionalController::class, 'pemindai'])->name('operasional.pemindai');
            Route::get('operasional/qr', [OperasionalController::class, 'qr'])->name('operasional.qr');
            Route::get('operasional/qr/data', [OperasionalController::class, 'qrData'])->name('operasional.qr.data');
            Route::post('operasional/check-in', [OperasionalController::class, 'checkIn'])->name('operasional.checkin');
            Route::post('operasional/konsultasi/{konsultasi}/batal', [OperasionalController::class, 'batal'])->name('operasional.batal');
            Route::get('beranda', [\App\Http\Controllers\Admin\BerandaController::class, 'edit'])->name('beranda.edit');
            Route::put('beranda', [\App\Http\Controllers\Admin\BerandaController::class, 'update'])->name('beranda.update');
            Route::get('layanan-beranda', [\App\Http\Controllers\Admin\LayananBerandaController::class, 'edit'])->name('layanan-beranda.edit');
            Route::put('layanan-beranda', [\App\Http\Controllers\Admin\LayananBerandaController::class, 'update'])->name('layanan-beranda.update');
            Route::get('integrasi', [\App\Http\Controllers\Admin\IntegrasiController::class, 'edit'])->name('integrasi.edit');
            Route::put('integrasi', [\App\Http\Controllers\Admin\IntegrasiController::class, 'update'])->name('integrasi.update');
            Route::get('tampilan', [\App\Http\Controllers\Admin\TampilanController::class, 'edit'])->name('tampilan.edit');
            Route::put('tampilan', [\App\Http\Controllers\Admin\TampilanController::class, 'update'])->name('tampilan.update');
            // Menu lama "Logo & teks beranda" sudah digabung ke halaman Tampilan. Alamat lama dialihkan.
            Route::get('settings', fn () => redirect()->route('admin.tampilan.edit'))->name('settings.edit');
            Route::get('footer', [\App\Http\Controllers\Admin\FooterController::class, 'edit'])->name('footer.edit');
            Route::put('footer', [\App\Http\Controllers\Admin\FooterController::class, 'update'])->name('footer.update');
        });
    });
});
