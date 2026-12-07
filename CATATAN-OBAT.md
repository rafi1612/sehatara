# Katalog Resep Obat Tambahan

Menambah 138 obat baru (total 144 bersama 6 obat awal) dalam 18 kategori. Setiap obat berisi:
nama obat, jenis, kategori, untuk apa, cara pakai umum (tanpa angka dosis), hal yang perlu
diperhatikan (satu poin per baris), dan kapan harus ke dokter. Semua **belum memiliki gambar**.

## Pasang
1. Ekstrak zip ini menimpa folder proyek (hanya menambah/menimpa `DatabaseSeeder.php`,
   `ObatSeeder.php`, dan `data/obat.json`).
2. Jalankan:
   ```
   php artisan db:seed --class=ObatSeeder
   php artisan optimize:clear
   ```
3. Buka `/admin/medicines`, lalu klik **Ubah** pada tiap obat untuk mengunggah gambar.

## Perilaku seeder
- Obat yang slug atau namanya sudah ada **dilewati**, jadi teks yang pernah Anda ubah dan gambar
  yang sudah diunggah tidak ikut tertimpa. Aman dijalankan berulang.
- Kategori baru ditambahkan hanya bila belum ada. Nama dan gambar kategori lama tidak diubah.
- Instalasi baru (`php artisan db:seed`) otomatis memanggil ObatSeeder.
- Mengubah isi obat: edit lewat panel admin (data di database), bukan lewat `obat.json`.
  Untuk menambah obat lewat berkas, tambahkan entri di `obat.json` lalu jalankan seeder lagi.

## Kategori baru
Batuk, pilek & flu · Sembelit, mual & pencernaan · Obat kulit · P3K & antiseptik ·
Nyeri otot, sendi & asam urat · Mata & telinga · Mulut, gigi & tenggorokan · Asma & pernapasan ·
Herbal & tradisional · Jantung & tekanan darah · Diabetes & kolesterol · Antibiotik & antiinfeksi.
Ikon tiap kategori dapat diganti di menu Kategori Obat.

## Catatan isi
- Obat keras (antibiotik, obat jantung, diabetes, steroid, dan sejenisnya) ikut dimasukkan karena
  daftar obat juga menjadi saran saat dokter menerbitkan resep. Teks pada obat tersebut menegaskan
  bahwa penggunaannya hanya atas resep dokter.
- Teks bersifat informasi umum. Sebelum dipublikasikan, sebaiknya ditinjau apoteker atau dokter
  mitra SehatKu.
