<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VideoController extends Controller
{
    public function index()
    {
        return view('admin.videos.index', ['items' => Video::latest()->get()]);
    }

    public function create()
    {
        return view('admin.videos.form', ['item' => new Video()]);
    }

    public function store(Request $request)
    {
        Video::create($this->validasi($request));

        return redirect()->route('admin.videos.index')->with('success', 'Video edukasi berhasil ditambahkan.');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.form', ['item' => $video]);
    }

    public function update(Request $request, Video $video)
    {
        $video->update($this->validasi($request));

        return redirect()->route('admin.videos.index')->with('success', 'Video edukasi berhasil diperbarui.');
    }

    public function destroy(Video $video)
    {
        $video->delete();

        return redirect()->route('admin.videos.index')->with('success', 'Video dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'url' => ['required', 'string', 'max:255', function ($attr, $value, $fail) {
                if (! Video::ambilId($value)) {
                    $fail('Masukkan tautan YouTube yang valid, misalnya https://youtu.be/xxxxxxxxxxx.');
                }
            }],
            'ringkasan' => ['required', 'string', 'max:500'],
            'kelompok' => ['required', Rule::in(array_keys(Article::KELOMPOK))],
            'tag' => ['nullable', 'string', 'max:60'],
            'peninjau' => ['required', 'string', 'max:100'],
            'durasi_menit' => ['nullable', 'integer', 'min:1', 'max:600'],
        ]);

        $data['video_id'] = Video::ambilId($data['url']);
        $data['tag'] = ($data['tag'] ?? null) ?: null;

        return $data;
    }
}
