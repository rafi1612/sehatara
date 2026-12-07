<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class RecipeController extends Controller
{
    use HandlesImages;

    public function index()
    {
        return view('admin.recipes.index', ['items' => Recipe::latest()->get()]);
    }

    public function create()
    {
        return view('admin.recipes.form', ['item' => new Recipe(['porsi' => 2])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->slugUnik($data['judul'], Recipe::class);
        $data['gambar'] = $this->simpanGambar($request, 'recipes');

        Recipe::create(Arr::except($data, ['hapus_gambar']));

        return redirect()->route('admin.recipes.index')->with('success', 'Makanan sehat berhasil dibuat.');
    }

    public function edit(Recipe $recipe)
    {
        return view('admin.recipes.form', ['item' => $recipe]);
    }

    public function update(Request $request, Recipe $recipe)
    {
        $data = $this->validasi($request);
        $baru = $this->simpanGambar($request, 'recipes');
        if ($baru || $request->boolean('hapus_gambar')) {
            $this->hapusGambar($recipe->gambar);
            $data['gambar'] = $baru;
        }

        $recipe->update(Arr::except($data, ['hapus_gambar']));

        return redirect()->route('admin.recipes.index')->with('success', 'Makanan sehat berhasil diperbarui.');
    }

    public function destroy(Recipe $recipe)
    {
        $this->hapusGambar($recipe->gambar);
        $recipe->delete();

        return redirect()->route('admin.recipes.index')->with('success', 'Makanan sehat dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'ikon' => ['nullable', 'string', 'max:16'],
            'kategori' => ['required', 'string', 'max:60'],
            'tujuan' => ['required', 'string', 'max:200'],
            'waktu_menit' => ['required', 'integer', 'min:1', 'max:600'],
            'porsi' => ['required', 'integer', 'min:1', 'max:20'],
            'bahan' => ['required', 'string'],
            'langkah' => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
            'gambar' => $this->aturanGambar(),
            'hapus_gambar' => ['nullable', 'boolean'],
        ] + $this->aturanFokus());

        $data['ikon'] = $data['ikon'] ?: '🍽️';
        $data['bahan'] = $this->baris($data['bahan']);
        $data['langkah'] = $this->baris($data['langkah']);

        return $this->fokusGambar($data);
    }
}
