# Konten Tambahan: Kategori (Artikel) dan Makanan Sehat

Menambah **20 artikel** (menu Kategori) dan **20 makanan sehat**. Semua **belum memiliki gambar**.

## Pasang
1. Ekstrak zip ini menimpa folder proyek (menambah/menimpa `DatabaseSeeder.php`,
   `ArtikelBaruSeeder.php`, `MakananSehatSeeder.php`, `data/artikel.json`, dan `data/resep.json`).
2. Jalankan:
   ```
   php artisan db:seed --class=ArtikelBaruSeeder
   php artisan db:seed --class=MakananSehatSeeder
   php artisan optimize:clear
   ```
3. Buka `/admin/articles` dan `/admin/recipes`, klik **Ubah** pada tiap data, lalu unggah gambarnya.

## Perilaku seeder
- Data yang slug atau judulnya sudah ada **dilewati**, jadi data yang pernah Anda ubah dan gambar yang
  sudah diunggah tidak tertimpa. Aman dijalankan berulang.
- Tanggal buat data baru sengaja dibuat 2 bulan lebih lama. Beranda menampilkan 6 artikel dan 6 resep
  terbaru, sehingga konten Anda yang sudah bergambar tidak tergeser. Di panel admin, data baru berada
  di bagian bawah daftar.
- Instalasi baru (`php artisan db:seed`) otomatis memanggil kedua seeder.

## Isi
Artikel: 7 untuk anak, 9 untuk dewasa, 4 untuk lansia. Tag memakai 6 topik bawaan: Penyakit pada Anak (3),
Imunisasi (2), Flu (4), Kebugaran (3), Gaya Hidup (5), Mental (3).

Makanan sehat: Sarapan, Makan Utama, Makan Siang, Camilan, dan Minuman masing-masing 4 resep.

## Yang perlu Anda cek
- **Peninjau medis** memakai placeholder seperti artikel bawaan (misalnya `dr. Nama Dokter, Sp.A`).
  Halaman artikel menampilkan "Ditinjau oleh ...", jadi ganti dengan nama peninjau sebenarnya sebelum
  dipublikasikan, dan minta mereka meninjau isinya.
- Jika Anda mengubah daftar topik di pengaturan beranda, pastikan tag artikel (misalnya "Imunisasi")
  masih ada di salah satu topik agar artikel tampil pada filter topiknya.
