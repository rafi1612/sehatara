<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LayananController;
use App\Services\Beranda;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LayananBerandaController extends Controller
{
    public function edit()
    {
        return view('admin.layanan-beranda.edit', [
            'layanan' => Beranda::layanan(),
            'panduan' => Beranda::panduan(),
            'ikon' => Beranda::LAYANAN_IKON,
            'kelompok' => array_keys(LayananController::KELOMPOK),
        ]);
    }

    public function update(Request $request)
    {
        $slugValid = collect(config('layanan.daftar'))->pluck('slug')->all();
        $kelompokValid = array_keys(LayananController::KELOMPOK);

        $data = $request->validate([
            'layanan' => ['required', 'array', 'size:'.count($slugValid)],
            'layanan.*.slug' => ['required', 'distinct', Rule::in($slugValid)],
            'layanan.*.nama' => ['required', 'string', 'max:40'],
            'layanan.*.sub' => ['nullable', 'string', 'max:70'],
            'layanan.*.ikon' => ['required', Rule::in(Beranda::LAYANAN_IKON)],
            'layanan.*.warna' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'layanan.*.kelompok' => ['required', Rule::in($kelompokValid)],
            'layanan.*.urutan' => ['required', 'integer', 'min:1', 'max:99'],
            'layanan.*.tampil' => ['nullable', 'boolean'],
            'panduan' => ['required', 'array', 'min:1', 'max:5'],
            'panduan.*.judul' => ['required', 'string', 'max:90'],
            'panduan.*.url' => ['required', 'string', 'max:200', 'regex:/^(\/|#|https:\/\/)\S*$/'],
        ], [
            'layanan.*.nama.required' => 'Nama layanan tidak boleh kosong.',
            'layanan.*.warna.regex' => 'Warna harus berbentuk #RRGGBB.',
            'layanan.*.urutan.min' => 'Urutan minimal 1.',
            'panduan.*.judul.required' => 'Judul panduan tidak boleh kosong.',
            'panduan.*.url.regex' => 'Tujuan harus diawali / (contoh /artikel), # (contoh #layanan), atau https://.',
        ]);

        $layanan = collect($data['layanan'])->map(fn ($r) => [
            'slug' => $r['slug'],
            'nama' => trim($r['nama']),
            'sub' => trim((string) ($r['sub'] ?? '')),
            'ikon' => $r['ikon'],
            'warna' => strtoupper($r['warna']),
            'kelompok' => $r['kelompok'],
            'urutan' => (int) $r['urutan'],
            'tampil' => (bool) ($r['tampil'] ?? false),
        ])->values()->all();

        if (! collect($layanan)->contains('tampil', true)) {
            return back()->withInput()->withErrors(['layanan' => 'Minimal satu layanan harus ditampilkan di beranda.']);
        }

        $panduan = array_values(array_map(fn ($p) => [
            'judul' => trim($p['judul']),
            'url' => trim($p['url']),
        ], $data['panduan']));

        Beranda::simpan('beranda_layanan', $layanan);
        Beranda::simpan('beranda_panduan', $panduan);

        return redirect()->route('admin.layanan-beranda.edit')
            ->with('success', 'Layanan dan panduan beranda berhasil disimpan. Perubahan langsung tampil di situs.');
    }
}
