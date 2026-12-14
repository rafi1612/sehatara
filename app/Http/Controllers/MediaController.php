<?php

namespace App\Http\Controllers;

use App\Models\BerkasGambar;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /** Folder di disk public yang boleh disajikan: gambar konten, logo, ikon tab, latar hero, gambar slide, ikon kartu, dan ikon media sosial. */
    private const FOLDER_BOLEH = ['uploads/', 'logo/', 'hero/', 'sosial/', 'pembayaran/', 'sorotan/', 'ikon/'];

    /** Menyajikan file upload langsung dari storage, tanpa bergantung pada symlink public/storage. */
    public function show(string $path)
    {
        if (BerkasGambar::adalahPenandaDb($path)) {
            return $this->tampilkanDariDatabase($path);
        }

        $boleh = false;
        foreach (self::FOLDER_BOLEH as $awalan) {
            if (str_starts_with($path, $awalan)) {
                $boleh = true;
                break;
            }
        }

        if (! $boleh || str_contains($path, '..') || ! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->response($path, null, ['Cache-Control' => 'public, max-age=86400']);
    }

    /** Menyajikan gambar yang isinya tersimpan di tabel berkas_gambar. */
    private function tampilkanDariDatabase(string $path)
    {
        $id = BerkasGambar::idDari($path);
        $berkas = $id ? BerkasGambar::select(['id', 'mime', 'isi'])->find($id) : null;

        if (! $berkas) {
            abort(404);
        }

        return response($berkas->isi, 200, [
            'Content-Type' => $berkas->mime,
            'Content-Length' => strlen($berkas->isi),
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
