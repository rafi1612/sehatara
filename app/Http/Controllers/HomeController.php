<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Recipe;
use App\Models\Video;
use App\Services\Hero;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'banner' => config('sehatku.banner'),
            'topik' => \App\Services\Beranda::topik(),
            'menu' => \App\Services\Beranda::menu(),
            'artikel' => Article::latest()->take(6)->get(),
            'resep' => Recipe::latest()->take(6)->get(),
            'obat' => Medicine::orderBy('nama')->take(6)->get(),
            'pakar' => Doctor::all(),
            'komitmen' => \App\Services\Beranda::komitmen(),
        ]);
    }

    public function cari(Request $request)
    {
        $q = mb_substr(trim((string) $request->query('q', '')), 0, 80);
        $q = trim(preg_replace('/[%_]/', ' ', $q));
        $like = '%'.$q.'%';
        $ada = $q !== '';

        return view('cari', [
            'q' => $q,
            'artikel' => ! $ada ? collect() : Article::where(fn ($w) => $w->where('judul', 'like', $like)
                ->orWhere('ringkasan', 'like', $like)->orWhere('tag', 'like', $like))->orderBy('judul')->get(),
            'video' => ! $ada ? collect() : Video::where(fn ($w) => $w->where('judul', 'like', $like)
                ->orWhere('ringkasan', 'like', $like)->orWhere('tag', 'like', $like))->latest()->get(),
            'resep' => ! $ada ? collect() : Recipe::cari($q)->orderBy('judul')->get(),
            'obat' => ! $ada ? collect() : Medicine::cari($q)->orderBy('nama')->get(),
            'saran' => Hero::ambil()['chips'],
        ]);
    }
}
