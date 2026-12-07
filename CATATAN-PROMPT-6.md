# Catatan Prompt 6: Beranda, Layanan Utama, dan Tampilan

## Yang sekarang bisa diatur admin

| Bagian di beranda | Diatur di | Keterangan |
|---|---|---|
| Layanan Utama (12 kartu) | Pengaturan Situs > Layanan & panduan | Nama, keterangan, ikon, warna, kelompok, urutan, tampil/sembunyi |
| Panduan Penggunaan (3 langkah) | Pengaturan Situs > Layanan & panduan | Judul dan tujuan langkah |
| Akses Cepat (4 tombol di sidebar) | Pengaturan Situs > Slide & tampilan | Label, tujuan, ikon, warna |
| Kartu FKUI (promo) | Pengaturan Situs > Slide & tampilan | Judul, teks, tombol |
| Tentang Sehatara (4 badge) | Pengaturan Situs > Isi beranda | Ikon, judul, keterangan |
| Artikel | Menu Artikel | Judul, tag, peninjau, gambar |
| Tim Medis | Menu Tim Medis | Nama, spesialisasi, foto, jadwal, tarif |

## Aturan
- Layanan Utama: minimal satu layanan harus tampil. Urutan terkecil tampil paling awal.
- Tujuan panduan: awali dengan `/` (path internal, contoh `/artikel`), `#` (anchor di halaman, contoh `#layanan`), atau `https://`.
- Halaman detail layanan (`/layanan/{slug}`) tetap mengikuti data bawaan di `config/layanan.php`. Yang bisa diubah admin: nama, keterangan, ikon, warna, kelompok, urutan, dan tampil.
- Layanan yang disembunyikan tidak tampil di beranda dan halaman indeks, dan halaman detailnya memberi 404.

## Penyimpanan
- Pengaturan admin disimpan di tabel `settings` sebagai JSON:
  - `beranda_layanan`: daftar override layanan (kunci: slug)
  - `beranda_panduan`: daftar langkah panduan
- Jika belum pernah disimpan, sistem memakai nilai bawaan dari `config/layanan.php` dan `App\Services\Beranda::panduan() (bawaan)`.
- Mengembalikan ke bawaan: hapus baris `beranda_layanan` dan `beranda_panduan` di tabel `settings`.

## Tata letak
- Artikel dan Tim Medis tampil sebagai satu baris yang bisa digeser (scroll horizontal) dengan kartu seragam.
- Akses Cepat dan Panduan dirapikan agar label tidak terpotong.
- Kartu FKUI memakai tombol penuh di perangkat kecil.

## Pemeriksaan sebelum rilis
1. Buka Pengaturan Situs > Layanan & panduan, ubah satu nama layanan, simpan, lalu cek beranda.
2. Matikan tampil satu layanan, lalu pastikan kartunya hilang dari beranda dan indeks Layanan.
3. Isi tujuan panduan dengan `/artikel` dan `#layanan`, lalu cek hasilnya di beranda.
