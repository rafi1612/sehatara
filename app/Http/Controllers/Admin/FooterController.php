<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Footer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FooterController extends Controller
{
    public function edit()
    {
        return view('admin.footer.edit', ['f' => Footer::ambil(), 'sosial' => Footer::SOSIAL]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'footer_deskripsi' => ['nullable', 'string', 'max:500'],
            'footer_disclaimer' => ['nullable', 'string', 'max:600'],
            'kolom' => ['nullable', 'array', 'max:2'],
            'kolom.*.judul' => ['nullable', 'string', 'max:40'],
            'kolom.*.tautan' => ['nullable', 'array', 'max:6'],
            'kolom.*.tautan.*.nama' => ['nullable', 'string', 'max:40'],
            'kolom.*.tautan.*.url' => ['nullable', 'string', 'max:255', 'regex:~^(/|https?://)~'],
            'sosial' => ['nullable', 'array'],
            'sosial.*.url' => ['nullable', 'string', 'max:255', 'regex:~^https?://~'],
            'sosial.*.ikon' => \App\Support\Unggah::aturanGambar(0.5),
            'sosial.*.hapus' => ['nullable', 'boolean'],
        ]);

        Setting::updateOrCreate(['kunci' => 'footer_deskripsi'], ['nilai' => $data['footer_deskripsi'] ?? '']);
        Setting::updateOrCreate(['kunci' => 'footer_disclaimer'], ['nilai' => $data['footer_disclaimer'] ?? '']);

        // Kolom kosong (tanpa judul dan tautan) tidak disimpan.
        $kolom = [];
        foreach ($data['kolom'] ?? [] as $k) {
            $tautan = [];
            foreach ($k['tautan'] ?? [] as $t) {
                if (filled($t['nama'] ?? null) && filled($t['url'] ?? null)) {
                    $tautan[] = ['nama' => trim($t['nama']), 'url' => trim($t['url'])];
                }
            }
            $judul = trim((string) ($k['judul'] ?? ''));
            if ($judul === '' && $tautan === []) {
                continue;
            }
            $kolom[] = ['judul' => $judul, 'tautan' => $tautan];
        }
        Setting::updateOrCreate(['kunci' => 'footer_kolom'], ['nilai' => json_encode($kolom, JSON_UNESCAPED_UNICODE)]);

        foreach (array_keys(Footer::SOSIAL) as $p) {
            $baris = $data['sosial'][$p] ?? [];
            Setting::updateOrCreate(['kunci' => 'sosial_'.$p], ['nilai' => trim((string) ($baris['url'] ?? ''))]);

            $file = $request->file("sosial.$p.ikon");
            if (! $file && empty($baris['hapus'])) {
                continue;
            }

            $kunci = 'sosial_'.$p.'_ikon';
            $lama = Setting::get($kunci);
            if ($lama && str_starts_with($lama, 'sosial/')) {
                Storage::disk('public')->delete($lama);
            }
            Setting::updateOrCreate(['kunci' => $kunci], ['nilai' => $file ? \App\Support\Unggah::simpan($file, 'sosial') : '']);
        }

        return back()->with('success', 'Footer dan media sosial berhasil disimpan.');
    }
}
