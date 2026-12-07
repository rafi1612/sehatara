<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\KategoriObat;
use App\Models\Medicine;
use App\Models\Recipe;
use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    public function artikel(Request $request)
    {
        $kelompok = array_key_exists($request->query('kelompok'), Article::KELOMPOK) ? $request->query('kelompok') : null;

        // Topik yang tidak sesuai kelompok usia (mis. Anak & Balita untuk Dewasa) disembunyikan.
        $semuaTopik = collect(\App\Services\Beranda::topik())
            ->filter(fn ($t) => ! $kelompok || empty($t['kelompok']) || in_array($kelompok, $t['kelompok']))
            ->values();
        $topik = $semuaTopik->firstWhere('slug', $request->query('topik'));

        $query = Article::latest();
        if ($topik) {
            $query->whereIn('tag', $topik['tags']);
        }
        if ($kelompok) {
            $query->where('kelompok', $kelompok);
        }

        return view('artikel.index', [
            'artikel' => $query->get(),
            'topik' => $topik,
            'semuaTopik' => $semuaTopik,
            'kelompok' => $kelompok,
            'semuaKelompok' => Article::KELOMPOK,
        ]);
    }

    public function artikelShow(Article $article)
    {
        // Setiap artikel selalu mendapat video: yang sesuai topik lebih dulu, lalu yang sesuai kelompok usia, lalu video lain.
        $videoTerkait = \App\Models\Video::orderByRaw('tag = ? DESC', [$article->tag])
            ->orderByRaw('kelompok = ? DESC', [$article->kelompok])
            ->latest()->take(4)->get();

        return view('artikel.show', [
            'article' => $article,
            'lainnya' => Article::where('id', '!=', $article->id)->latest()->take(3)->get(),
            'videoTerkait' => $videoTerkait,
            'cocokTopik' => $videoTerkait->isNotEmpty() && $videoTerkait->first()->tag === $article->tag,
        ]);
    }

    public function resep(Request $request)
    {
        $q = $this->kataCari($request);

        $semuaKategori = Recipe::selectRaw('kategori, count(*) as total')
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->pluck('total', 'kategori');

        $param = $request->query('kategori');
        $kategori = is_string($param) && $semuaKategori->has($param) ? $param : null;

        $query = Recipe::orderBy('judul');
        if ($kategori) {
            $query->where('kategori', $kategori);
        }
        if ($q !== '') {
            $query->cari($q);
        }

        return view('resep.index', [
            'resep' => $query->get(),
            'q' => $q,
            'kategori' => $kategori,
            'semuaKategori' => $semuaKategori,
            'total' => Recipe::count(),
        ]);
    }

    public function resepShow(Recipe $recipe) { return view('resep.show', ['recipe' => $recipe]); }

    public function obat(Request $request)
    {
        $q = $this->kataCari($request);

        // Hanya kategori yang sudah punya obat yang ditampilkan sebagai filter.
        $semuaKategori = KategoriObat::withCount('obat')
            ->orderBy('urutan')->orderBy('nama')
            ->get()
            ->filter(fn ($k) => $k->obat_count > 0)
            ->keyBy('slug');

        $param = $request->query('kategori');
        $kategori = is_string($param) && $semuaKategori->has($param) ? $param : null;

        $query = Medicine::orderBy('nama');
        if ($kategori) {
            $query->where('kategori', $kategori);
        }
        if ($q !== '') {
            $query->cari($q);
        }

        return view('obat.index', [
            'obat' => $query->get(),
            'q' => $q,
            'kategori' => $kategori,
            'semuaKategori' => $semuaKategori,
            'total' => Medicine::count(),
        ]);
    }

    public function obatShow(Medicine $medicine) { return view('obat.show', ['medicine' => $medicine]); }

    // Kata cari: dipotong 80 karakter, tanda % dan _ dibuang agar tidak mengubah pola LIKE.
    private function kataCari(Request $request): string
    {
        $q = mb_substr(trim((string) $request->query('q', '')), 0, 80);

        return trim(preg_replace('/[%_]/', ' ', $q));
    }
}
