<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $kelompok = array_key_exists($request->query('kelompok'), Article::KELOMPOK) ? $request->query('kelompok') : null;

        return view('video.index', [
            'video' => Video::query()->when($kelompok, fn ($q) => $q->where('kelompok', $kelompok))->latest()->get(),
            'kelompok' => $kelompok,
            'semuaKelompok' => Article::KELOMPOK,
        ]);
    }

    public function show(Video $video)
    {
        $terkait = Video::where('id', '!=', $video->id)
            ->orderByRaw('tag = ? DESC', [$video->tag])
            ->latest()
            ->take(3)
            ->get();

        return view('video.show', ['video' => $video, 'terkait' => $terkait]);
    }
}
