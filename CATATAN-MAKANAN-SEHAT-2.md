# Makanan Sehat Tambahan (Gelombang 2)

Menambah **20 resep baru** menu Makanan Sehat, berbeda dari 20 resep di `data/resep.json`.
Semua **belum memiliki gambar**. Tiap kategori (Sarapan, Makan Utama, Makan Siang, Camilan, Minuman)
mendapat 4 resep. Jika semua gelombang terpasang, Makanan Sehat bertambah 40 resep.

## Pasang
1. Ekstrak zip ini menimpa folder proyek (menambah/menimpa `DatabaseSeeder.php`,
   `MakananSehatTambahanSeeder.php`, dan `data/resep_tambahan.json`).
2. Jalankan:
   ```
   php artisan db:seed --class=MakananSehatTambahanSeeder
   php artisan optimize:clear
   ```
3. Buka `/admin/recipes`, klik **Ubah** pada tiap resep, lalu unggah gambarnya.

## Perilaku seeder
- Resep yang slug atau namanya sudah ada **dilewati**, jadi data yang pernah Anda ubah dan gambar yang
  sudah diunggah tidak tertimpa. Aman dijalankan berulang.
- Tanggal buat resep baru sengaja dibuat 3 bulan lebih lama agar beranda (yang menampilkan 6 resep
  terbaru) tidak tergeser. Di panel admin, resep baru berada di bagian bawah daftar.

## Catatan
- `DatabaseSeeder.php` di zip ini juga memanggil `ArtikelBaruSeeder` dan `MakananSehatSeeder` dari zip
  konten sebelumnya. Pasang zip tersebut lebih dulu bila ingin menjalankan `php artisan db:seed` penuh.
  Menjalankan seeder ini sendiri dengan `--class=` tidak bergantung pada zip tersebut.
