# Catatan: Gambar Disimpan di Database

Gambar artikel, makanan sehat (resep), resep obat (kategori & obat), dan tim medis (dokter) sekarang
disimpan langsung di tabel `berkas_gambar` di database, bukan lagi di folder `storage`.

## File yang berubah / baru
- `database/migrations/2026_11_21_000001_create_berkas_gambar_table.php` (baru)
- `app/Models/BerkasGambar.php` (baru)
- `app/Console/Commands/PindahGambarKeDatabase.php` (baru)
- `app/Http/Controllers/Concerns/HandlesImages.php` (diubah: upload baru masuk ke database)
- `app/Http/Controllers/MediaController.php` (diubah: gambar dari database ikut disajikan)

## Langkah pemasangan
1. Ekstrak zip ini ke folder proyek `sehatku4` (menimpa file yang sama).
2. Jalankan migrasi:
   ```
   php artisan migrate
   ```
3. Pindahkan gambar lama dari storage ke database:
   ```
   php artisan gambar:pindah-ke-database
   ```
   Perintah ini aman dijalankan berulang kali. Baris yang sudah di database akan dilewati.
4. Bersihkan cache lalu buka website:
   ```
   php artisan optimize:clear
   ```
5. Periksa halaman artikel, makanan sehat, obat, dan tim medis. Foto seharusnya tampil kembali.
6. (Opsional) Setelah yakin semuanya tampil, hapus file lama di storage:
   ```
   php artisan gambar:pindah-ke-database --hapus-file
   ```

## Hal yang perlu diperhatikan
- Jika perintah melaporkan **"file tidak ditemukan"**, berarti baris di database masih menunjuk ke
  file yang tidak ada. Gambar itu perlu diunggah ulang dari panel admin.
- Jika perintah melaporkan **file yatim**, artinya ada file di `storage/app/public/uploads` yang tidak
  lagi terhubung ke data mana pun. File ini tidak bisa dipasangkan otomatis. Unggah ulang lewat admin.
- Gambar logo, banner beranda (hero), dan ikon media sosial tetap disimpan di storage seperti sebelumnya.
- Upload baru dibatasi 2 MB, format JPG, PNG, atau WEBP, sama seperti sebelumnya.
