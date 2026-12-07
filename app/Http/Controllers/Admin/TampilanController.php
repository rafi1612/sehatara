<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Logo;
use App\Services\TampilanSitus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Pengaturan tampilan beranda dan pembayaran: merek, institusi, sorotan, akses cepat, kartu FKUI, popup, dan rekening.
class TampilanController extends Controller
{
    public function edit()
    {
        return view('admin.tampilan.edit', [
            'logo' => Logo::ambil(),
            'institusi' => TampilanSitus::institusi(),
            'sorotan' => TampilanSitus::sorotan(),
            'akses' => TampilanSitus::akses(),
            'fkui' => TampilanSitus::fkui(),
            'popup' => TampilanSitus::popup(),
            'bayar' => TampilanSitus::pembayaran(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'logo_depan' => ['required', 'string', 'max:30'],
            'logo_belakang' => ['nullable', 'string', 'max:30'],
            'logo_file' => \App\Support\Unggah::aturanGambar(1),
            'hapus_logo_gambar' => ['nullable', 'boolean'],

            'institusi_nama' => ['required', 'string', 'max:60'],
            'institusi_sub' => ['nullable', 'string', 'max:80'],
            'institusi_tautan' => ['required', 'string', 'max:255'],
            'institusi_file' => \App\Support\Unggah::aturanGambar(1),
            'hapus_institusi_logo' => ['nullable', 'boolean'],

            'sorotan' => ['required', 'array', 'min:1', 'max:6'],
            'sorotan.*.kicker' => ['required', 'string', 'max:60'],
            'sorotan.*.judul' => ['required', 'string', 'max:140'],
            'sorotan.*.teks' => ['required', 'string', 'max:260'],
            'sorotan.*.cta' => ['required', 'string', 'max:40'],
            'sorotan.*.url' => ['required', 'string', 'max:255'],
            'sorotan.*.gambar' => ['nullable', 'string', 'max:255'],
            'sorotan.*.gambar_file' => \App\Support\Unggah::aturanGambar(2),
            'sorotan.*.hapus_gambar' => ['nullable', 'boolean'],

            'akses' => ['required', 'array', 'size:4'],
            'akses.*.nama' => ['required', 'string', 'max:40'],
            'akses.*.url' => ['required', 'string', 'max:255'],

            'fkui_judul' => ['required', 'string', 'max:120'],
            'fkui_teks' => ['required', 'string', 'max:220'],
            'fkui_cta' => ['required', 'string', 'max:40'],
            'fkui_url' => ['required', 'string', 'max:255'],

            'popup_aktif' => ['nullable', 'boolean'],
            'popup_judul' => ['nullable', 'string', 'max:120'],
            'popup_teks' => ['nullable', 'string', 'max:400'],
            'popup_tombol' => ['nullable', 'string', 'max:40'],
            'popup_url' => ['nullable', 'string', 'max:255'],

        ]);

        // Merek: nama dan logo memakai kunci yang sama dengan Teks Beranda.
        Setting::updateOrCreate(['kunci' => 'logo_depan'], ['nilai' => $data['logo_depan']]);
        Setting::updateOrCreate(['kunci' => 'logo_belakang'], ['nilai' => $data['logo_belakang'] ?? '']);
        $this->gantiGambar('logo_gambar', $request->file('logo_file'), $request->boolean('hapus_logo_gambar'), 'logo');

        // Institusi.
        $inst = TampilanSitus::institusi();
        $inst['nama'] = $data['institusi_nama'];
        $inst['sub'] = $data['institusi_sub'] ?? '';
        $inst['tautan'] = $data['institusi_tautan'];
        $inst['logo'] = $this->gantiFile($inst['logo'] ?? '', $request->file('institusi_file'), $request->boolean('hapus_institusi_logo'), 'logo');
        TampilanSitus::simpan('institusi', $inst);

        // Sorotan, akses cepat, dan kartu FKUI.
        // Gambar tiap slide bisa diganti, diubah, atau dihapus. File yang tidak dipakai lagi dihapus dari disk.
        $lamaGambar = array_filter(array_column(TampilanSitus::sorotan(), 'gambar'));
        $sorotanBaru = [];
        foreach ($data['sorotan'] as $kunci => $item) {
            $gambar = (string) ($item['gambar'] ?? '');
            if ($request->boolean("sorotan.$kunci.hapus_gambar")) {
                $gambar = '';
            }
            if ($file = $request->file("sorotan.$kunci.gambar_file")) {
                $gambar = \App\Support\Unggah::simpan($file, 'sorotan');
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
        TampilanSitus::simpan('beranda_akses', array_values(array_map(
            fn ($a) => ['nama' => $a['nama'], 'url' => $a['url']],
            $data['akses']
        )));
        TampilanSitus::simpan('beranda_fkui', [
            'judul' => $data['fkui_judul'],
            'teks' => $data['fkui_teks'],
            'cta' => $data['fkui_cta'],
            'url' => $data['fkui_url'],
        ]);

        // Popup pemberitahuan. Versi berubah otomatis saat isinya diubah, sehingga pasien melihatnya lagi.
        TampilanSitus::simpan('beranda_popup', [
            'aktif' => $request->boolean('popup_aktif'),
            'judul' => $data['popup_judul'] ?? '',
            'teks' => $data['popup_teks'] ?? '',
            'tombol' => $data['popup_tombol'] ?? '',
            'url' => $data['popup_url'] ?? '',
        ]);

        // Rekening, dompet, dan QRIS sekarang dikelola di menu Metode Pembayaran.

        return back()->with('success', 'Tampilan beranda dan pembayaran berhasil disimpan.');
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

        return $file ? \App\Support\Unggah::simpan($file, $folder) : '';
    }

    // Untuk logo di Teks Beranda, path disimpan langsung di kunci logo_gambar.
    private function gantiGambar(string $kunci, $file, bool $hapus, string $folder): void
    {
        $lama = Setting::get($kunci, '');
        $baru = $this->gantiFile((string) $lama, $file, $hapus, $folder);
        Setting::updateOrCreate(['kunci' => $kunci], ['nilai' => $baru]);
    }
}
