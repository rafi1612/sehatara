<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Str;

// Isi beranda yang bisa diatur admin: menu cepat, kategori topik, dan badge komitmen.
// Disimpan sebagai JSON di tabel settings. Jika belum pernah diatur, memakai config/sehatku.php.
class Beranda
{
    // Pilihan ikon SVG (nama => keterangan) untuk admin.
    public const IKON = [
        'book' => 'Buku', 'apple' => 'Apel (makanan)', 'pill' => 'Pil (obat)', 'stethoscope' => 'Stetoskop',
        'user' => 'Orang', 'users' => 'Beberapa orang', 'search' => 'Cari', 'alert' => 'Peringatan',
        'activity' => 'Denyut', 'leaf' => 'Daun', 'grid' => 'Kotak', 'file' => 'Dokumen', 'play' => 'Putar (video)',
        'clock' => 'Jam', 'home' => 'Rumah', 'flask' => 'Labu riset', 'refresh' => 'Perbarui',
        'shieldcheck' => 'Perisai centang', 'shield' => 'Perisai', 'smile' => 'Senyum', 'info' => 'Info',
        'utensils' => 'Peralatan makan', 'megaphone' => 'Pengumuman', 'thermometer' => 'Termometer',
        'flame' => 'Api', 'wind' => 'Angin', 'droplet' => 'Tetesan', 'sun' => 'Matahari',
        'heart' => 'Hati', 'syringe' => 'Suntik', 'moon' => 'Bulan', 'gamepad' => 'Permainan',
    ];

    public const KELOMPOK = ['anak' => 'Anak', 'dewasa' => 'Dewasa', 'lansia' => 'Lansia'];

    public static function menu(): array
    {
        return self::ambil('beranda_menu', config('sehatku.menu'));
    }

    public static function topik(): array
    {
        return array_map(function (array $t) {
            // Kelompok disimpan sebagai daftar agar cocok dengan logika filter artikel.
            $kelompok = $t['kelompok'] ?? [];
            $t['kelompok'] = array_values(array_filter((array) $kelompok));

            return $t;
        }, self::ambil('beranda_topik', config('sehatku.topik')));
    }

    public static function komitmen(): array
    {
        return self::ambil('beranda_komitmen', config('sehatku.komitmen'));
    }

    // Semua tag artikel dari seluruh topik, dipakai di form artikel dan video.
    public static function semuaTag(): array
    {
        $tag = collect(self::topik())->flatMap(fn ($t) => $t['tags'] ?? [])->unique()->values()->all();

        return $tag ?: ['Penyakit pada Anak', 'Imunisasi', 'Flu', 'Kebugaran', 'Gaya Hidup', 'Mental'];
    }

    public static function simpan(string $kunci, array $baris): void
    {
        Setting::updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => json_encode(array_values($baris), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]
        );
    }

    // Membuat slug stabil untuk topik baru, dengan akhiran jika bentrok.
    public static function slugTopik(string $nama, array $sudahAda, ?string $slugLama = null): string
    {
        if ($slugLama) {
            return $slugLama;
        }
        $dasar = Str::slug($nama) ?: 'topik';
        $slug = $dasar;
        $n = 2;
        while (in_array($slug, $sudahAda, true)) {
            $slug = $dasar.'-'.$n++;
        }

        return $slug;
    }

    private static function ambil(string $kunci, array $default): array
    {
        $json = Setting::get($kunci);
        if ($json === null || $json === '') {
            return $default;
        }
        $data = json_decode($json, true);

        return is_array($data) ? $data : $default;
    }

    /* ===== Layanan Utama dan Panduan Penggunaan: bisa diatur admin ===== */

    // Ikon yang tersedia untuk kartu layanan. Semuanya ada di partials/icon.
    public const LAYANAN_IKON = ['stethoscope', 'calendar', 'flask', 'folder', 'syringe', 'book', 'activity', 'apple', 'flame', 'smile', 'monitor', 'grid'];

    // Pilihan ikon bawaan untuk kartu Layanan Utama dan Akses Cepat di admin (kunci => nama Indonesia).
    // Semua kunci ada di partials/icon. Admin juga boleh mengunggah gambar sendiri sebagai pengganti ikon.
    public const IKON_KARTU = [
        'stethoscope' => 'Stetoskop', 'calendar' => 'Kalender', 'flask' => 'Labu lab', 'folder' => 'Map berkas',
        'syringe' => 'Suntikan', 'book' => 'Buku', 'activity' => 'Denyut nadi', 'apple' => 'Apel',
        'flame' => 'Api', 'smile' => 'Senyum', 'monitor' => 'Layar', 'grid' => 'Kotak-kotak',
        'heart' => 'Hati', 'pill' => 'Pil', 'thermometer' => 'Termometer', 'shieldcheck' => 'Perisai sehat',
        'user' => 'Orang', 'users' => 'Beberapa orang', 'clock' => 'Jam', 'home' => 'Rumah',
        'leaf' => 'Daun', 'droplet' => 'Tetesan', 'wind' => 'Angin', 'sun' => 'Matahari',
        'file' => 'Dokumen', 'phone' => 'Telepon', 'bell' => 'Lonceng', 'chart' => 'Grafik',
        'info' => 'Info', 'search' => 'Cari', 'play' => 'Putar', 'gamepad' => 'Permainan',
    ];

    /** Semua layanan, dengan pengaturan admin diterapkan, diurutkan menurut urutan. */
    public static function layanan(): array
    {
        $atur = collect(self::ambil('beranda_layanan', []))->keyBy('slug');

        return collect(config('layanan.daftar'))
            ->map(function (array $l, int $i) use ($atur) {
                $o = $atur->get($l['slug'], []);

                return array_merge($l, [
                    'nama' => $o['nama'] ?? $l['nama'],
                    'sub' => $o['sub'] ?? $l['sub'],
                    'ikon' => $o['ikon'] ?? $l['ikon'],
                    'warna' => $o['warna'] ?? $l['warna'],
                    'kelompok' => $o['kelompok'] ?? $l['kelompok'],
                    'urutan' => (int) ($o['urutan'] ?? ($i + 1)),
                    'tampil' => (bool) ($o['tampil'] ?? true),
                    // Gambar ikon unggahan admin (path di storage) dan alamat siapnya. Kosong = pakai ikon bawaan.
                    'ikon_gambar' => (string) ($o['ikon_gambar'] ?? ''),
                    'ikon_gambar_url' => ! empty($o['ikon_gambar']) ? url('media/'.$o['ikon_gambar']) : null,
                ]);
            })
            ->sortBy('urutan')
            ->values()
            ->all();
    }

    /** Hanya layanan yang diberi tanda tampil. Dipakai beranda dan halaman indeks. */
    public static function layananTampil(): array
    {
        return array_values(array_filter(self::layanan(), fn ($l) => $l['tampil']));
    }

    /** Langkah panduan di kolom kanan beranda: judul dan tujuan (path atau #anchor). */
    public static function panduan(): array
    {
        return self::ambil('beranda_panduan', self::bawaanPanduan());
    }

    private static function bawaanPanduan(): array
    {
        return [
            ['judul' => 'Cara mengakses layanan di Sehatara', 'url' => '#layanan'],
            ['judul' => 'Tips menjaga kesehatan ala FKUI', 'url' => self::jalur('artikel.index')],
            ['judul' => 'Konsultasi dengan dokter FKUI', 'url' => self::jalur('konsultasi.index')],
        ];
    }

    // Path saja (tanpa domain), supaya bisa diedit admin dan tetap cocok dengan validasi.
    private static function jalur(string $rute): string
    {
        return parse_url(route($rute), PHP_URL_PATH) ?: '/';
    }
}

