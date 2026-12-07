<?php

namespace App\Support;

use Closure;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

// Pemeriksaan dan penyimpanan unggahan gambar yang tidak bergantung pada ekstensi PHP fileinfo.
// Jenis gambar dibaca dari isi file (getimagesize), bukan dari nama file atau tebakan MIME.
class Unggah
{
    private const FORMAT = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];

    /**
     * Aturan validasi untuk unggahan gambar. $maksMb adalah batas ukuran dalam megabyte.
     * Pesan dibuat spesifik: menyebut ukuran file dan format yang diterima.
     */
    public static function aturanGambar(float $maksMb = 2): array
    {
        return [
            'nullable',
            'file',
            function (string $atribut, mixed $nilai, Closure $gagal) use ($maksMb) {
                if (! $nilai instanceof UploadedFile) {
                    return;
                }

                if (! $nilai->isValid()) {
                    $gagal('Unggahan gagal. Pilih file lain lalu coba unggah lagi.');

                    return;
                }

                $ukuranMb = $nilai->getSize() / 1048576;
                if ($ukuranMb > $maksMb) {
                    $gagal('Ukuran gambar maksimal '.self::angka($maksMb).' MB. File ini '
                        .self::angka($ukuranMb).' MB. Kecilkan ukurannya lalu unggah lagi.');

                    return;
                }

                if (self::jenis($nilai) === null) {
                    $gagal('Format gambar belum didukung. Gunakan JPG, PNG, atau WEBP.');
                }
            },
        ];
    }

    /** Ekstensi gambar (jpg, png, webp) berdasarkan isi file, atau null jika bukan gambar yang didukung. */
    public static function jenis(UploadedFile $berkas): ?string
    {
        $info = @getimagesize($berkas->getRealPath());
        if ($info === false) {
            return null;
        }

        return self::FORMAT[$info[2]] ?? null;
    }

    /** Tipe MIME untuk disimpan di database, misalnya image/jpeg. */
    public static function mime(UploadedFile $berkas): string
    {
        $jenis = self::jenis($berkas);

        return $jenis ? 'image/'.($jenis === 'jpg' ? 'jpeg' : $jenis) : 'application/octet-stream';
    }

    /** Simpan ke disk public dengan nama acak yang aman. Mengembalikan path relatif seperti store(). */
    public static function simpan(UploadedFile $berkas, string $folder): string
    {
        $nama = Str::ulid().'.'.(self::jenis($berkas) ?? 'bin');

        return $berkas->storeAs($folder, $nama, 'public');
    }

    private static function angka(float $nilai): string
    {
        return rtrim(rtrim(number_format($nilai, 1, ',', '.'), '0'), ',');
    }
}
