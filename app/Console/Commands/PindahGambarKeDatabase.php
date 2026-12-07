<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\BerkasGambar;
use App\Models\Doctor;
use App\Models\KategoriObat;
use App\Models\Medicine;
use App\Models\Recipe;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PindahGambarKeDatabase extends Command
{
    protected $signature = 'gambar:pindah-ke-database {--hapus-file : Hapus file lama di storage setelah berhasil dipindah}';

    protected $description = 'Memindahkan gambar artikel, obat, resep, tim medis, dan kategori dari storage ke database';

    /** Model yang memakai kolom gambar konten. */
    private const MODEL = [Article::class, Medicine::class, Recipe::class, Doctor::class, KategoriObat::class];

    public function handle(): int
    {
        $hapusFile = (bool) $this->option('hapus-file');
        $disk = Storage::disk('public');

        $pindah = 0;
        $sudah = 0;
        $hilang = 0;
        $dihapus = 0;
        $terhubung = [];

        foreach (self::MODEL as $model) {
            $tabel = (new $model)->getTable();
            $this->line("Memeriksa tabel {$tabel}...");

            $model::query()
                ->whereNotNull('gambar')
                ->where('gambar', '!=', '')
                ->orderBy('id')
                ->chunkById(100, function ($baris) use ($tabel, $disk, $hapusFile, &$pindah, &$sudah, &$hilang, &$dihapus, &$terhubung) {
                    foreach ($baris as $row) {
                        $path = $row->gambar;

                        if (BerkasGambar::adalahPenandaDb($path)) {
                            $sudah++;

                            continue;
                        }

                        $terhubung[$path] = true;

                        if (! $disk->exists($path)) {
                            $hilang++;
                            $this->warn("  [{$tabel} #{$row->id}] file tidak ditemukan: {$path}");

                            continue;
                        }

                        $isi = $disk->get($path);
                        $mime = $disk->mimeType($path) ?: 'image/jpeg';

                        DB::transaction(function () use ($tabel, $row, $path, $isi, $mime) {
                            $berkas = BerkasGambar::create([
                                'folder' => basename(dirname($path)),
                                'nama' => basename($path),
                                'mime' => $mime,
                                'ukuran' => strlen($isi),
                                'isi' => $isi,
                            ]);

                            DB::table($tabel)->where('id', $row->id)->update([
                                'gambar' => BerkasGambar::penanda($berkas->id),
                            ]);
                        });

                        $pindah++;

                        if ($hapusFile) {
                            $disk->delete($path);
                            $dihapus++;
                        }
                    }
                });
        }

        // File di uploads/ yang tidak lagi dirujuk data mana pun (biasanya dari baris yang sudah hilang).
        $yatim = collect($disk->allFiles('uploads'))
            ->reject(fn ($f) => isset($terhubung[$f]))
            ->count();

        $this->newLine();
        $this->info("Dipindah ke database : {$pindah}");
        $this->info("Sudah di database    : {$sudah}");

        if ($hilang > 0) {
            $this->warn("Baris dengan file hilang : {$hilang}");
        }

        if ($hapusFile) {
            $this->info("File lama dihapus    : {$dihapus}");
        } else {
            $this->line('File lama di storage masih disimpan. Tambahkan --hapus-file jika sudah yakin.');
        }

        if ($yatim > 0) {
            $this->warn("Ada {$yatim} file di storage/uploads yang tidak terhubung ke data mana pun.");
            $this->line('File seperti ini tidak bisa dipasangkan otomatis. Unggah ulang gambarnya dari panel admin.');
        }

        return self::SUCCESS;
    }
}
