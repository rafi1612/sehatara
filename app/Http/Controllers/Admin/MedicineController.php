<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class MedicineController extends Controller
{
    use HandlesImages;

    public function index()
    {
        return view('admin.medicines.index', ['items' => Medicine::orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('admin.medicines.form', ['item' => new Medicine()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->slugUnik($data['nama'], Medicine::class);
        $data['gambar'] = $this->simpanGambar($request, 'medicines');

        Medicine::create(Arr::except($data, ['hapus_gambar']));

        return redirect()->route('admin.medicines.index')->with('success', 'Resep obat berhasil dibuat.');
    }

    public function edit(Medicine $medicine)
    {
        return view('admin.medicines.form', ['item' => $medicine]);
    }

    public function update(Request $request, Medicine $medicine)
    {
        $data = $this->validasi($request);
        $baru = $this->simpanGambar($request, 'medicines');
        if ($baru || $request->boolean('hapus_gambar')) {
            $this->hapusGambar($medicine->gambar);
            $data['gambar'] = $baru;
        }

        $medicine->update(Arr::except($data, ['hapus_gambar']));

        return redirect()->route('admin.medicines.index')->with('success', 'Resep obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine)
    {
        $this->hapusGambar($medicine->gambar);
        $medicine->delete();

        return redirect()->route('admin.medicines.index')->with('success', 'Resep obat dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'kategori' => ['required', Rule::exists('kategori_obat', 'slug')],
            'jenis' => ['required', 'string', 'max:150'],
            'untuk' => ['required', 'string'],
            'cara_pakai' => ['required', 'string'],
            'perhatian' => ['required', 'string'],
            'kapan_ke_dokter' => ['required', 'string'],
            'gambar' => $this->aturanGambar(),
            'hapus_gambar' => ['nullable', 'boolean'],
        ] + $this->aturanFokus());

        $data['perhatian'] = $this->baris($data['perhatian']);

        return $this->fokusGambar($data);
    }
}
