<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Beranda;
use App\Services\Hero;
use App\Services\Logo;
use App\Services\TampilanSitus;
use App\Support\Unggah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Satu halaman admin untuk seluruh tampilan beranda:
 * logo dan ikon tab browser, institusi, judul dan gambar beranda, slide sorotan,
 * akses cepat (lengkap dengan ikon), banner informasi, kartu FKUI, dan popup.
 * Halaman ini menggantikan dua menu lama "Logo & teks beranda" dan "Slide & akses cepat".
 */
class TampilanController extends Controller
{
    public function edit()
    {
        return view('admin.tampilan.edit', [
            'logo' => Logo::ambil(),
            'ikonLogo' => Logo::IKON,
            'favicon' => Logo::favicon(),
            'institusi' => TampilanSitus::institusi(),
            'hero' => Hero::ambil(),
            'nilai' => Setting::pluck('nilai', 'kunci'),
            'sorotan' => TampilanSitus::sorotan(),
            'akses' => TampilanSitus::akses(),
            'ikonKartu' => Beranda::IKON_KARTU,
            'fkui' => TampilanSitus::fkui(),
            'popup' => TampilanSitus::popup(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            // 1. Logo, ikon tab, dan institusi
            'logo_ikon' => ['required', Rule::in(array_keys(Logo::IKON))],
            'logo_depan' => ['required', 'string', 'max:30'],
            'logo_belakang' => ['nullable', 'string', 'max:30'],
            'logo_slogan' => ['nullable', 'string', 'max:80'],
            'logo_file' => Unggah::aturanGambar(1),
            'hapus_logo_gambar' => ['nullable', 'boolean'],
            'favicon_file' => Unggah::aturanGambar(1),
            'hapus_favicon' => ['nullable', 'boolean'],

            'institusi_nama' => ['required', 'string', 'max:60'],
            'institusi_sub' => ['nullable', 'string', 'max:80'],
            'institusi_tautan' => ['required', 'string', 'max:255'],
            'institusi_file' => Unggah::aturanGambar(1),
            'hapus_institusi_logo' => ['nullable', 'boolean'],

            // 2. Saran pencarian (judul utama beranda = judul besar slide 1)
            'hero_chips' => ['nullable', 'string', 'max:500'],

            // 3. Gambar beranda
            'hero_bg_file' => Unggah::aturanGambar(2),
            'hapus_hero_bg' => ['nullable', 'boolean'],
            'hero_gambar_file' => Unggah::aturanGambar(2),
            'hapus_hero_gambar' => ['nullable', 'boolean'],

            // 4. Slide sorotan
            'sorotan' => ['required', 'array', 'min:1', 'max:6'],
            'sorotan.*.kicker' => ['required', 'string', 'max:60'],
            'sorotan.*.judul' => ['required', 'string', 'max:140'],
            'sorotan.*.teks' => ['required', 'string', 'max:260'],
            'sorotan.*.cta' => ['required', 'string', 'max:40'],
            'sorotan.*.url' => ['required', 'string', 'max:255'],
            'sorotan.*.gambar' => ['nullable', 'string', 'max:255'],
            'sorotan.*.gambar_file' => Unggah::aturanGambar(2),
            'sorotan.*.hapus_gambar' => ['nullable', 'boolean'],

            // 5. Akses cepat: nama, tautan, ikon, warna, dan gambar ikon sendiri
            'akses' => ['required', 'array', 'size:4'],
            'akses.*.nama' => ['required', 'string', 'max:40'],
            'akses.*.url' => ['required', 'string', 'max:255'],
            'akses.*.ikon' => ['required', Rule::in(array_keys(Beranda::IKON_KARTU))],
            'akses.*.warna' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'akses.*.ikon_file' => Unggah::aturanGambar(1),
            'akses.*.hapus_ikon' => ['nullable', 'boolean'],

            // 6. Banner informasi
            'banner_judul' => ['nullable', 'string', 'max:500'],
            'banner_teks' => ['nullable', 'string', 'max:500'],
            'banner_link' => ['nullable', 'string', 'max:500'],
            'banner_link_text' => ['nullable', 'string', 'max:500'],

            // 7. Kartu FKUI
            'fkui_judul' => ['required', 'string', 'max:120'],
            'fkui_teks' => ['required', 'string', 'max:220'],
            'fkui_cta' => ['required', 'string', 'max:40'],
            'fkui_url' => ['required', 'string', 'max:255'],

            // 8. Popup pemberitahuan
            'popup_aktif' => ['nullable', 'boolean'],
            'popup_judul' => ['nullable', 'string', 'max:120'],
            'popup_teks' => ['nullable', 'string', 'max:400'],
            'popup_tombol' => ['nullable', 'string', 'max:40'],
            'popup_url' => ['nullable', 'string', 'max:255'],
        ], [
            'akses.*.warna.regex' => 'Warna ikon akses cepat harus berbentuk #RRGGBB.',
            'akses.*.ikon.in' => 'Ikon akses cepat yang dipilih tidak tersedia.',
        ], [
            'logo_depan' => 'nama merek (bagian biasa)',
            'logo_belakang' => 'nama merek (bagian berwarna)',
            'logo_slogan' => 'slogan di bawah nama',
            'logo_file' => 'gambar logo',
            'favicon_file' => 'ikon tab browser',
            'institusi_nama' => 'nama institusi',
            'institusi_tautan' => 'tautan institusi',
            'institusi_file' => 'logo institusi',
            'hero_bg_file' => 'gambar latar beranda',
            'hero_gambar_file' => 'gambar ilustrasi beranda',
            'akses.*.nama' => 'nama akses cepat',
            'akses.*.url' => 'tautan akses cepat',
            'akses.*.ikon_file' => 'gambar ikon akses cepat',
            'sorotan.*.kicker' => 'label kecil slide',
            'sorotan.*.judul' => 'judul slide',
            'sorotan.*.teks' => 'teks slide',
            'sorotan.*.cta' => 'tombol slide',
            'sorotan.*.url' => 'tautan slide',
            'sorotan.*.gambar_file' => 'gambar slide',
        ]);

        // ===== 1. Logo, ikon tab, dan institusi =====
        // Gambar logo hanya menggantikan kotak ikon; nama dan slogan tetap tampil di header.
        Setting::updateOrCreate(['kunci' => 'logo_ikon_merek'], ['nilai' => $data['logo_ikon']]);
        Setting::updateOrCreate(['kunci' => 'logo_depan'], ['nilai' => $data['logo_depan']]);
        Setting::updateOrCreate(['kunci' => 'logo_belakang'], ['nilai' => $data['logo_belakang'] ?? '']);
        Setting::updateOrCreate(['kunci' => 'logo_slogan'], ['nilai' => $data['logo_slogan'] ?? '']);
        $this->gantiGambar('logo_gambar', $request->file('logo_file'), $request->boolean('hapus_logo_gambar'), 'logo');
        $this->gantiGambar('favicon_gambar', $request->file('favicon_file'), $request->boolean('hapus_favicon'), 'logo');

        $inst = TampilanSitus::institusi();
        $inst['nama'] = $data['institusi_nama'];
        $inst['sub'] = $data['institusi_sub'] ?? '';
        $inst['tautan'] = $data['institusi_tautan'];
        $inst['logo'] = $this->gantiFile((string) ($inst['logo'] ?? ''), $request->file('institusi_file'), $request->boolean('hapus_institusi_logo'), 'logo');
        TampilanSitus::simpan('institusi', $inst);

        // ===== 2 dan 3. Saran pencarian dan gambar beranda =====
        Setting::updateOrCreate(['kunci' => 'hero_chips'], ['nilai' => $data['hero_chips'] ?? '']);
        $this->gantiGambar('hero_bg', $request->file('hero_bg_file'), $request->boolean('hapus_hero_bg'), 'hero');
        $this->gantiGambar('hero_gambar', $request->file('hero_gambar_file'), $request->boolean('hapus_hero_gambar'), 'hero');

        // ===== 4. Slide sorotan =====
        // Gambar tiap slide bisa diganti, diubah, atau dihapus. File yang tidak dipakai lagi dihapus dari disk.
        $lamaGambar = array_filter(array_column(TampilanSitus::sorotan(), 'gambar'));
        $sorotanBaru = [];
        foreach ($data['sorotan'] as $kunci => $item) {
            $gambar = (string) ($item['gambar'] ?? '');
            if ($request->boolean("sorotan.$kunci.hapus_gambar")) {
                $gambar = '';
            }
            if ($file = $request->file("sorotan.$kunci.gambar_file")) {
                $gambar = Unggah::simpan($file, 'sorotan');
            }
            $sorotanBaru[] = [
                'kicker' => $item['kicker'],
                'judul' => $item['judul'],
                'teks' => $item['teks'],
                'cta' => $item['cta'],
                'url' => $item['url'],
                'gambar' => $gambar,
            ];
        }
        $dipakai = array_filter(array_column($sorotanBaru, 'gambar'));
        foreach ($lamaGambar as $path) {
            if (! in_array($path, $dipakai, true) && str_starts_with($path, 'sorotan/')) {
                Storage::disk('public')->delete($path);
            }
        }
        TampilanSitus::simpan('beranda_sorotan', $sorotanBaru);

        // ===== 5. Akses cepat =====
        $aksesLama = TampilanSitus::akses();
        $aksesBaru = [];
        foreach (array_values($data['akses']) as $i => $a) {
            $gambar = $this->gantiFile(
                (string) ($aksesLama[$i]['gambar'] ?? ''),
                $request->file("akses.$i.ikon_file"),
                $request->boolean("akses.$i.hapus_ikon"),
                'ikon'
            );
            $aksesBaru[] = [
                'nama' => $a['nama'],
                'url' => $a['url'],
                'ikon' => $a['ikon'],
                'warna' => strtoupper($a['warna']),
                'gambar' => $gambar,
            ];
        }
        TampilanSitus::simpan('beranda_akses', $aksesBaru);

        // ===== 6. Banner informasi =====
        foreach (['banner_judul', 'banner_teks', 'banner_link', 'banner_link_text'] as $k) {
            Setting::updateOrCreate(['kunci' => $k], ['nilai' => $data[$k] ?? '']);
        }

        // ===== 7. Kartu FKUI =====
        TampilanSitus::simpan('beranda_fkui', [
            'judul' => $data['fkui_judul'],
            'teks' => $data['fkui_teks'],
            'cta' => $data['fkui_cta'],
            'url' => $data['fkui_url'],
        ]);

        // ===== 8. Popup pemberitahuan =====
        // Versi berubah otomatis saat isinya diubah, sehingga pasien melihatnya lagi.
        TampilanSitus::simpan('beranda_popup', [
            'aktif' => $request->boolean('popup_aktif'),
            'judul' => $data['popup_judul'] ?? '',
            'teks' => $data['popup_teks'] ?? '',
            'tombol' => $data['popup_tombol'] ?? '',
            'url' => $data['popup_url'] ?? '',
        ]);

        return redirect()->route('admin.tampilan.edit')
            ->with('success', 'Semua pengaturan tampilan beranda berhasil disimpan dan langsung tampil di situs.');
    }

    // Menyimpan atau menghapus gambar dan mengembalikan path barunya. Path lama dihapus dari disk.
    private function gantiFile(string $lama, $file, bool $hapus, string $folder): string
    {
        if (! $file && ! $hapus) {
            return $lama;
        }

        if ($lama !== '' && str_starts_with($lama, $folder.'/')) {
            Storage::disk('public')->delete($lama);
        }

        return $file ? Unggah::simpan($file, $folder) : '';
    }

    // Untuk gambar yang path-nya disimpan langsung di satu kunci setting (logo, favicon, gambar beranda).
    private function gantiGambar(string $kunci, $file, bool $hapus, string $folder): void
    {
        $lama = (string) Setting::get($kunci, '');
        $baru = $this->gantiFile($lama, $file, $hapus, $folder);

        if ($baru !== $lama || ! Setting::where('kunci', $kunci)->exists()) {
            Setting::updateOrCreate(['kunci' => $kunci], ['nilai' => $baru]);
        }
    }
}
