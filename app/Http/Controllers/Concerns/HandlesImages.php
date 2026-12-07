<?php

namespace App\Http\Controllers\Concerns;

use App\Models\BerkasGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesImages
{
    /**
     * Simpan gambar yang diunggah ke tabel berkas_gambar (database) dan kembalikan penanda 'db/{id}', atau null.
     */
    protected function simpanGambar(Request $request, string $folder, string $field = 'gambar'): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $berkas = $request->file($field);
        $isi = file_get_contents($berkas->getRealPath());

        $tersimpan = BerkasGambar::create([
            'folder' => $folder,
            'nama' => Str::limit($berkas->getClientOriginalName(), 250, ''),
            'mime' => \App\Support\Unggah::mime($berkas),
            'ukuran' => strlen($isi),
            'isi' => $isi,
        ]);

        return BerkasGambar::penanda($tersimpan->id);
    }

    /** Hapus gambar: baris di database jika berupa penanda 'db/{id}', selain itu file di storage. */
    protected function hapusGambar(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (BerkasGambar::adalahPenandaDb($path)) {
            BerkasGambar::whereKey(BerkasGambar::idDari($path))->delete();

            return;
        }

        Storage::disk('public')->delete($path);
    }

    /**
     * Atur posisi (fokus) dan zoom gambar agar selalu terisi nilai valid.
     *
     * Juga membuang kunci 'gambar' dari data tervalidasi. Saat form dikirim tanpa memilih file baru,
     * input file kosong tetap muncul sebagai 'gambar' => null di hasil validate(). Jika ikut dipakai
     * pada update(), kolom gambar di database terhapus (NULL) padahal file-nya masih ada di folder.
     * Path gambar hanya boleh diubah lewat simpanGambar() atau centang "hapus gambar".
     */
    protected function fokusGambar(array $data): array
    {
        unset($data['gambar']);

        $data['gambar_fokus_x'] = (int) ($data['gambar_fokus_x'] ?? 50);
        $data['gambar_fokus_y'] = (int) ($data['gambar_fokus_y'] ?? 50);
        $data['gambar_zoom'] = (int) ($data['gambar_zoom'] ?? 100);

        return $data;
    }

    protected function aturanFokus(): array
    {
        return [
            'gambar_fokus_x' => ['nullable', 'integer', 'min:0', 'max:100'],
            'gambar_fokus_y' => ['nullable', 'integer', 'min:0', 'max:100'],
            'gambar_zoom' => ['nullable', 'integer', 'min:100', 'max:300'],
        ];
    }

    protected function aturanGambar(): array
    {
        return \App\Support\Unggah::aturanGambar(2);
    }

    protected function baris(?string $teks): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $teks))));
    }

    protected function slugUnik(string $judul, string $model, ?string $abaikanId = null): string
    {
        $dasar = \Illuminate\Support\Str::slug($judul);
        $slug = $dasar;
        $n = 2;
        while ($model::where('slug', $slug)->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))->exists()) {
            $slug = $dasar.'-'.$n++;
        }

        return $slug;
    }
}
