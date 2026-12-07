<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

use Illuminate\Database\Eloquent\Model;

/**
 * Isi file gambar yang disimpan langsung di database.
 * Kolom `gambar` pada tabel konten berisi penanda 'db/{id}' yang menunjuk ke baris di sini.
 */
class BerkasGambar extends Model
{
    use HasUlids;

    /** Awalan penanda pada kolom gambar. */
    public const AWALAN = 'db/';

    protected $table = 'berkas_gambar';

    protected $fillable = ['folder', 'nama', 'mime', 'ukuran', 'isi'];

    public static function adalahPenandaDb(?string $path): bool
    {
        return $path !== null && str_starts_with($path, self::AWALAN);
    }

    /** Ambil id dari penanda 'db/{id}', atau null jika bukan penanda yang valid. */
    public static function idDari(?string $path): ?string
    {
        if (! self::adalahPenandaDb($path)) {
            return null;
        }

        $id = substr($path, strlen(self::AWALAN));

        // ULID: 26 karakter Crockford base32 (huruf dan angka, tanpa I, L, O, U).
        return preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/i', $id) ? $id : null;
    }

    public static function penanda(string $id): string
    {
        return self::AWALAN.$id;
    }
}
