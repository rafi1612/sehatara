<?php

namespace App\Services;

use App\Models\Setting;

// Isi halaman depan yang bisa diatur admin: sorotan, akses cepat, kartu FKUI, popup, institusi, dan info pembayaran.
// Disimpan sebagai JSON di tabel settings. Jika belum diatur, memakai nilai bawaan di sini.
class TampilanSitus
{
    public static function sorotan(): array
    {
        $hero = Hero::ambil();
        $bawaan = [
            [
                'kicker' => 'Kolaborasi Sehatara × FKUI',
                'judul' => $hero['judul'] ?: 'Pahami kesehatan Anda dengan informasi terpercaya',
                'teks' => $hero['deskripsi'] ?: 'Akses layanan kesehatan, edukasi medis, dan konsultasi dari para ahli Fakultas Kedokteran UI.',
                'cta' => 'Jelajahi layanan',
                'url' => '#layanan',
            ],
            [
                'kicker' => 'Konsultasi dokter',
                'judul' => 'Konsultasi dengan dokter, lebih mudah dan terjadwal',
                'teks' => 'Pilih dokter, tanggal, dan jam. Saat datang, cukup tunjukkan QR di loket.',
                'cta' => 'Buat janji',
                'url' => '/konsultasi',
            ],
            [
                'kicker' => 'Cek mandiri',
                'judul' => 'Ketahui kondisi kesehatan Anda sejak dini',
                'teks' => 'Hitung IMT, kebutuhan kalori, dan risiko diabetes. Hasilnya bersifat edukatif.',
                'cta' => 'Mulai cek kesehatan',
                'url' => '/cek-kesehatan',
            ],
        ];

        // Jumlah slide bebas (1 sampai 6). Setiap slide boleh punya gambar. Field yang kosong memakai bawaan.
        $json = Setting::get('beranda_sorotan');
        $data = $json ? json_decode($json, true) : null;
        if (! is_array($data) || $data === []) {
            return $bawaan;
        }

        $hasil = [];
        foreach (array_slice(array_values($data), 0, 6) as $i => $item) {
            $hasil[] = array_merge(
                ['kicker' => '', 'judul' => '', 'teks' => '', 'cta' => 'Selengkapnya', 'url' => '/', 'gambar' => ''],
                $bawaan[$i] ?? [],
                is_array($item) ? $item : []
            );
        }

        return $hasil;
    }

    // Empat tombol akses cepat. Nama, tautan, ikon, warna, dan gambar ikon semuanya bisa diubah admin.
    // Bila "gambar" diisi (hasil unggahan), gambar itu dipakai menggantikan ikon bawaan.
    public static function akses(): array
    {
        $bawaan = [
            ['nama' => 'Cek Kesehatan', 'url' => '/cek-kesehatan', 'ikon' => 'stethoscope', 'warna' => '#0E7A4D', 'gambar' => ''],
            ['nama' => 'Janji Dokter FKUI', 'url' => '/konsultasi', 'ikon' => 'calendar', 'warna' => '#2F6FB5', 'gambar' => ''],
            ['nama' => 'Edukasi Kesehatan', 'url' => '/artikel', 'ikon' => 'book', 'warna' => '#E9AE12', 'gambar' => ''],
            ['nama' => 'Rekam Medis', 'url' => '/akun', 'ikon' => 'folder', 'warna' => '#0EA5C6', 'gambar' => ''],
        ];

        return array_map(function (array $a) {
            $a['gambar_url'] = ! empty($a['gambar']) ? url('media/'.$a['gambar']) : null;

            return $a;
        }, self::ambil('beranda_akses', $bawaan, 4));
    }

    public static function fkui(): array
    {
        return self::ambil('beranda_fkui', [
            'judul' => 'Sehatara untuk masyarakat sehat',
            'teks' => 'Inovasi, edukasi, dan pelayanan kesehatan terbaik dari para ahli Fakultas Kedokteran UI.',
            'cta' => 'Pelajari lebih lanjut',
            'url' => '/tentang',
        ]);
    }

    // Popup pemberitahuan. "versi" berubah setiap isinya diubah, sehingga pasien yang sudah menutup akan melihatnya lagi.
    public static function popup(): array
    {
        $p = self::ambil('beranda_popup', [
            'aktif' => false,
            'judul' => '',
            'teks' => '',
            'tombol' => '',
            'url' => '',
        ]);
        $p['aktif'] = (bool) ($p['aktif'] ?? false);
        $p['versi'] = md5(json_encode([$p['judul'] ?? '', $p['teks'] ?? '', $p['tombol'] ?? '', $p['url'] ?? '']));

        return $p;
    }

    public static function institusi(): array
    {
        $i = self::ambil('institusi', [
            'nama' => 'UNIVERSITAS INDONESIA',
            'sub' => 'Veritas · Probitas · Iustitia',
            'tautan' => 'https://ui.ac.id',
            'logo' => '',
        ]);

        return $i;
    }

    public static function pembayaran(): array
    {
        return self::ambil('pembayaran_info', [
            'bank' => '',
            'rekening' => '',
            'atas_nama' => '',
            'qris' => '',
            'catatan' => 'Setelah membayar, pilih metode yang sesuai lalu tunggu konfirmasi petugas.',
        ]);
    }

    public static function simpan(string $kunci, array $data): void
    {
        Setting::updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]
        );
    }

    // Membaca JSON dan menyatukannya dengan bawaan. Bila jumlah item tetap (mis. 3 sorotan), dipaksa sesuai jumlah itu.
    private static function ambil(string $kunci, array $bawaan, ?int $jumlah = null): array
    {
        $json = Setting::get($kunci);
        $data = $json ? json_decode($json, true) : null;
        if (! is_array($data)) {
            return $bawaan;
        }

        if ($jumlah !== null) {
            $data = array_values($data);
            // Item yang belum ada di database memakai bawaan.
            for ($i = 0; $i < $jumlah; $i++) {
                $data[$i] = array_merge($bawaan[$i] ?? [], $data[$i] ?? []);
            }

            return array_slice($data, 0, $jumlah);
        }

        return array_merge($bawaan, $data);
    }
}
