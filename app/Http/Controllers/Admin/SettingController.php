<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Hero;
use App\Services\Logo;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    private array $kunci = [
        'banner_judul' => 'Judul banner (singkat)',
        'banner_teks' => 'Isi banner (1 sampai 2 kalimat)',
        'banner_link' => 'Tautan banner (contoh: /artikel?topik=mental)',
        'banner_link_text' => 'Teks tombol banner',
        'hero_judul' => 'Judul beranda',
        'hero_deskripsi' => 'Deskripsi beranda',
        'hero_chips' => 'Pilihan cepat di bawah pencarian (pisahkan dengan koma, maksimal 8)',
    ];

    private array $kunciLogo = ['logo_ikon', 'logo_depan', 'logo_belakang'];

    // Gambar yang bisa diunggah: kunci setting => field form, field hapus, folder, batas ukuran (KB).
    private array $gambar = [
        'logo_gambar' => ['field' => 'logo_file', 'hapus' => 'hapus_logo_gambar', 'folder' => 'logo', 'maks' => 1024],
        'hero_bg' => ['field' => 'hero_bg_file', 'hapus' => 'hapus_hero_bg', 'folder' => 'hero', 'maks' => 2048],
        'hero_gambar' => ['field' => 'hero_gambar_file', 'hapus' => 'hapus_hero_gambar', 'folder' => 'hero', 'maks' => 2048],
    ];

    public function edit()
    {
        return view('admin.settings.edit', [
            'kunci' => $this->kunci,
            'nilai' => Setting::pluck('nilai', 'kunci'),
            'logo' => Logo::ambil(),
            'ikonLogo' => Logo::IKON,
            'hero' => Hero::ambil(),
        ]);
    }

    public function update(Request $request)
    {
        $aturan = [
            'logo_ikon' => ['nullable', Rule::in(array_keys(Logo::IKON))],
            'logo_depan' => ['nullable', 'string', 'max:30'],
            'logo_belakang' => ['nullable', 'string', 'max:30'],
        ];
        foreach ($this->gambar as $slot) {
            $aturan[$slot['field']] = \App\Support\Unggah::aturanGambar($slot['maks'] / 1024);
            $aturan[$slot['hapus']] = ['nullable', 'boolean'];
        }
        foreach (array_keys($this->kunci) as $k) {
            $aturan[$k] = ['nullable', 'string', 'max:500'];
        }
        $data = $request->validate($aturan);

        foreach (Arr::only($data, array_merge(array_keys($this->kunci), $this->kunciLogo)) as $k => $v) {
            Setting::updateOrCreate(['kunci' => $k], ['nilai' => $v ?? '']);
        }

        foreach ($this->gambar as $kunci => $slot) {
            $file = $request->file($slot['field']);
            if (! $file && ! $request->boolean($slot['hapus'])) {
                continue;
            }

            $lama = Setting::get($kunci);
            if ($lama && str_starts_with($lama, $slot['folder'].'/')) {
                Storage::disk('public')->delete($lama);
            }
            Setting::updateOrCreate(
                ['kunci' => $kunci],
                ['nilai' => $file ? \App\Support\Unggah::simpan($file, $slot['folder']) : '']
            );
        }

        return back()->with('success', 'Logo, bagian utama, dan teks beranda berhasil disimpan.');
    }
}
