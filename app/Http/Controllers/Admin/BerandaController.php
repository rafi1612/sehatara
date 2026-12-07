<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Beranda;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BerandaController extends Controller
{
    public function edit()
    {
        return view('admin.beranda.edit', [
            'menu' => Beranda::menu(),
            'topik' => Beranda::topik(),
            'komitmen' => Beranda::komitmen(),
            'ikon' => Beranda::IKON,
            'kelompok' => Beranda::KELOMPOK,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'menu' => ['nullable', 'array', 'max:12'],
            'menu.*.nama' => ['required', 'string', 'max:40'],
            'menu.*.ikon' => ['required', Rule::in(array_keys(Beranda::IKON))],
            'menu.*.url' => ['required', 'string', 'max:200', 'regex:~^(/|https?://)~'],

            'topik' => ['nullable', 'array', 'max:12'],
            'topik.*.slug' => ['nullable', 'string', 'max:60'],
            'topik.*.nama' => ['required', 'string', 'max:60'],
            'topik.*.ikon' => ['required', Rule::in(array_keys(Beranda::IKON))],
            'topik.*.tags' => ['required', 'string', 'max:300'],
            'topik.*.kelompok' => ['nullable', Rule::in(array_keys(Beranda::KELOMPOK))],

            'komitmen' => ['nullable', 'array', 'max:8'],
            'komitmen.*.judul' => ['required', 'string', 'max:60'],
            'komitmen.*.ket' => ['required', 'string', 'max:100'],
            'komitmen.*.ikon' => ['required', Rule::in(array_keys(Beranda::IKON))],
        ], [], [
            'menu.*.nama' => 'nama menu', 'menu.*.ikon' => 'ikon menu', 'menu.*.url' => 'tautan menu',
            'topik.*.nama' => 'nama topik', 'topik.*.ikon' => 'ikon topik', 'topik.*.tags' => 'tag topik',
            'komitmen.*.judul' => 'judul komitmen', 'komitmen.*.ket' => 'keterangan komitmen', 'komitmen.*.ikon' => 'ikon komitmen',
        ]);

        Beranda::simpan('beranda_menu', $data['menu'] ?? []);
        Beranda::simpan('beranda_komitmen', $data['komitmen'] ?? []);

        $sudahAda = [];
        $topik = [];
        foreach ($data['topik'] ?? [] as $t) {
            $slug = Beranda::slugTopik($t['nama'], $sudahAda, $t['slug'] ?? null);
            $sudahAda[] = $slug;
            $topik[] = [
                'slug' => $slug,
                'ikon' => $t['ikon'],
                'nama' => $t['nama'],
                'tags' => array_values(array_filter(array_map('trim', explode(',', $t['tags'])))),
                'kelompok' => ! empty($t['kelompok']) ? [$t['kelompok']] : [],
            ];
        }
        Beranda::simpan('beranda_topik', $topik);

        return redirect()->route('admin.beranda.edit')->with('success', 'Isi beranda berhasil disimpan dan langsung tampil di situs.');
    }
}
