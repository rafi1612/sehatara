<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\KategoriObat;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class KategoriObatController extends Controller
{
    use HandlesImages;

    public function index()
    {
        return view('admin.kategori-obat.index', [
            'items' => KategoriObat::withCount('obat')->orderBy('urutan')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.kategori-obat.form', ['item' => new KategoriObat(['ikon' => 'pill', 'urutan' => 0]), 'ikon' => KategoriObat::IKON]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->slugUnik($data['nama'], KategoriObat::class);
        $data['gambar'] = $this->simpanGambar($request, 'kategori-obat');

        KategoriObat::create(Arr::except($data, ['hapus_gambar']));

        return redirect()->route('admin.kategori-obat.index')->with('success', 'Kategori obat berhasil ditambahkan.');
    }

    public function edit(KategoriObat $kategoriObat)
    {
        return view('admin.kategori-obat.form', ['item' => $kategoriObat, 'ikon' => KategoriObat::IKON]);
    }

    public function update(Request $request, KategoriObat $kategoriObat)
    {
        // Slug tidak diubah agar obat yang sudah memakai kategori ini tetap terhubung.
        $data = $this->validasi($request);
        $baru = $this->simpanGambar($request, 'kategori-obat');
        if ($baru || $request->boolean('hapus_gambar')) {
            $this->hapusGambar($kategoriObat->gambar);
            $data['gambar'] = $baru;
        }

        $kategoriObat->update(Arr::except($data, ['hapus_gambar']));

        return redirect()->route('admin.kategori-obat.index')->with('success', 'Kategori obat berhasil diperbarui.');
    }

    public function destroy(KategoriObat $kategoriObat)
    {
        $jumlah = $kategoriObat->obat()->count();
        if ($jumlah > 0) {
            return redirect()->route('admin.kategori-obat.index')
                ->with('error', "Kategori ini masih dipakai {$jumlah} obat. Pindahkan obat tersebut ke kategori lain dulu.");
        }

        $this->hapusGambar($kategoriObat->gambar);
        $kategoriObat->delete();

        return redirect()->route('admin.kategori-obat.index')->with('success', 'Kategori obat dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60'],
            'ikon' => ['required', Rule::in(array_keys(KategoriObat::IKON))],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'gambar' => $this->aturanGambar(),
            'hapus_gambar' => ['nullable', 'boolean'],
        ] + $this->aturanFokus(), [], ['nama' => 'nama kategori', 'ikon' => 'ikon', 'urutan' => 'urutan']);

        $data['urutan'] = $data['urutan'] ?? 0;

        return $this->fokusGambar($data);
    }
}
