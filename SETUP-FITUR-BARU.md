# SehatKu — Fitur Konsultasi, Antrean, dan Resep

## 1. Pasang
1. Ekstrak zip ini menimpa folder proyek Anda (Laragon). Berkas `.env` tidak berubah.
2. Jalankan:
   ```
   composer install
   php artisan migrate
   php artisan db:seed --class=OperasionalSeeder
   php artisan optimize:clear
   ```
3. Jika data dokter sudah ada, jalankan ulang seeder agar bidang dokter (umum/spesialis) diperbarui.
   Migrasi `2026_11_02` juga memperbarui bidang dokter yang tersimpan.
4. Akun contoh (password `password123`):
   - Dokter: dokter@sehatku.test
   - Apoteker: apoteker@sehatku.test
   - Pasien: pasien@sehatku.test
   - Admin tetap: admin@sehatku.test / admin12345 (login di /admin/masuk)

## 1b. Menjalankan dengan npm
Setelah `package.json` tersedia, `npm run dev` menjalankan `php artisan serve` (alamat http://127.0.0.1:8000).
Di Laragon, pakai http://sehatku.test seperti biasa.

## 2. Alur uji
1. Pasien: buka /daftar atau masuk sebagai pasien, lalu /konsultasi, pilih dokter, tanggal, dan jam.
   Jam yang sudah dipesan tampil "Terisi" dan tidak bisa dipilih.
2. Pasien melihat QR di halaman konsultasi. Admin membuka /admin/operasional, lalu memindai QR
   atau mengetik kode KNS-XXXXXX. Check-in hanya bisa dilakukan 60 menit sebelum jadwal dan pada hari yang sama.
3. Dokter (/panel-dokter): panggil pasien, selesaikan konsultasi, lalu terbitkan resep.
   Centang "Teruskan ke apotek" untuk membuat nomor antrean apotek otomatis.
4. Apoteker (/panel-apoteker): ubah status resep sampai "Sudah diambil".
5. Pembatalan: dokter atau admin membatalkan jadwal, atau dokter menambahkan libur di /panel-dokter/jadwal.
   Pasien menerima notifikasi dan dapat memilih jadwal ulang di dokter sebidang, lalu mengonfirmasinya.

## 3. Peran dan dashboard
| Peran     | Masuk ke            | Dashboard                    |
|-----------|---------------------|------------------------------|
| Pasien    | /masuk (daftar di /daftar) | /akun                 |
| Dokter    | /staf/masuk         | /staf/dokter                 |
| Apoteker  | /staf/masuk         | /staf/apoteker               |
| Admin     | /admin/masuk        | /admin (menu Check-in & Antrean) |

Admin mengatur peran pengguna di menu Pengguna. Peran Dokter wajib dihubungkan ke profil dokter.

## 4. Catatan teknis
- Slot dihitung otomatis dari jadwal praktik dikurangi libur dan booking aktif. Batas pemesanan 14 hari.
- Anti double booking dijamin oleh unique index `konsultasi.slot_kunci`, sehingga tetap aman saat dua pasien memesan bersamaan.
- Nomor antrean dikunci per loket dan per hari (`antrean.loket`, `antrean.nomor`).
- QR Code dibuat di browser dengan qrcodejs (cdnjs). Pemindaian kamera memakai html5-qrcode (cdnjs).
  Jika CDN tidak bisa diakses, pasien tetap bisa menyebut kode konsultasi.
- Notifikasi tersimpan di tabel `notifications` dan tampil di dashboard. Belum ada pengiriman email atau WhatsApp.
- Halaman Konsultasi Dokter dan panel dokter mengambil jadwal dari jadwal praktik. Kartu tim medis di beranda (home.blade.php) masih menampilkan teks lama `doctors.jadwal`, yang perlu diisi manual atau diubah ke ringkasJadwal() bila ingin disinkronkan.
- Informasi obat di halaman obat diberi label "Informasi Umum · Penanganan Awal" dan keterangan bukan resep resmi.
