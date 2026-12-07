<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ArticleController extends Controller
{
    use HandlesImages;

    public function index()
    {
        return view('admin.articles.index', ['items' => Article::latest()->get()]);
    }

    public function create()
    {
        return view('admin.articles.form', ['item' => new Article()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['ikon'] = $data['ikon'] ?: '📄';
        $data['slug'] = $this->slugUnik($data['judul'], Article::class);
        $data['gambar'] = $this->simpanGambar($request, 'articles');

        Article::create(Arr::except($data, ['hapus_gambar']));

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', ['item' => $article]);
    }

    public function update(Request $request, Article $article)
    {
        $data = $this->validasi($request);
        $baru = $this->simpanGambar($request, 'articles');
        if ($baru || $request->boolean('hapus_gambar')) {
            $this->hapusGambar($article->gambar);
            $data['gambar'] = $baru;
        }

        $article->update(Arr::except($data, ['hapus_gambar']));

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $this->hapusGambar($article->gambar);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'tag' => ['required', 'string', 'max:60'],
            'kelompok' => ['required', 'string', 'in:anak,dewasa,lansia'],
            'ikon' => ['nullable', 'string', 'max:16'],
            'ringkasan' => ['required', 'string', 'max:300'],
            'isi' => ['required', 'string'],
            'peninjau' => ['required', 'string', 'max:100'],
            'gambar' => $this->aturanGambar(),
            'hapus_gambar' => ['nullable', 'boolean'],
        ] + $this->aturanFokus());

        return $this->fokusGambar($data);
    }
}
