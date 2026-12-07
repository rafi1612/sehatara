# Memindahkan Proyek ke Perangkat Lain Beserta Gambarnya

## Mengapa gambar tidak muncul
File gambar memang ikut di dalam proyek (folder `storage/app/public/uploads`), tetapi **keterangan gambar mana
milik artikel, dokter, atau obat mana** tersimpan di database MySQL `sehatku` (`DB_CONNECTION=mysql` di `.env`).
Database itu berada di perangkat lama dan tidak ikut di dalam zip. Berkas `database/database.sqlite` dan
`database/sql/sehatku.sql` di dalam zip adalah salinan lama tanpa data gambar.

Jadi di perangkat baru, aplikasi membaca database kosong atau lama, tidak tahu gambar mana yang dipakai, lalu
menampilkan ikon cadangan.

## Langkah di perangkat lama
1. Buka terminal Laragon (**Menu > Terminal**) di folder proyek.
2. Ekspor database (data dan gambar ikut):
   ```
   mysqldump -u root sehatku > database\sql\sehatku.sql
   ```
   Atau lewat HeidiSQL/phpMyAdmin: pilih database `sehatku`, Export, format SQL, struktur dan data.
3. Zip seluruh folder proyek. Pastikan `storage\app\public\uploads` ikut, dan `database\sql\sehatku.sql` adalah
   hasil ekspor terbaru.

## Langkah di perangkat baru
1. Ekstrak proyek, lalu pasang PHP, Composer, dan MySQL (Laragon sudah memuatnya).
2. Buat database kosong bernama `sehatku`, lalu impor `database\sql\sehatku.sql` (HeidiSQL: File > Load SQL file,
   atau `mysql -u root sehatku < database\sql\sehatku.sql`).
3. Cocokkan `DB_USERNAME` dan `DB_PASSWORD` di `.env` dengan MySQL perangkat baru.
4. Jalankan `php artisan optimize:clear`, lalu `php artisan serve`.

## Cek hasilnya
Di MySQL jalankan: `SELECT COUNT(*) FROM articles WHERE gambar IS NOT NULL;`
Angkanya harus sama dengan di perangkat lama. Bila angkanya 0, database yang dibaca bukan hasil ekspor.

## Catatan
- Jangan menjalankan `php artisan db:seed` di perangkat baru setelah mengimpor. Seeder membuat data teks tanpa
  gambar, dan tidak bisa mencocokkan gambar lama secara otomatis karena nama filenya acak.
- Symlink `public/storage` tidak diperlukan. Gambar dilayani lewat rute `/media/...`.
- Berkas `.env` berisi pengaturan perangkat (database, `APP_URL`). Sesuaikan di perangkat baru.
