# Prompt 1: Kelola Akun (hasil perubahan)

Zip ini berisi HANYA berkas yang baru atau berubah. Salin isi folder `sehatku-laragon/` di dalam zip ke folder proyek Anda
(pilih "Replace" untuk berkas yang sama). Berkas `.env` tidak disentuh.

## Pasang
    php artisan migrate
    php artisan optimize:clear
    php artisan test

Catatan: `php artisan test` memakai SQLite di memori (lihat phpunit.xml). Pastikan ekstensi `pdo_sqlite` aktif di PHP Laragon.
Test unggah foto otomatis dilewati jika ekstensi GD tidak aktif.

## Yang berubah
- Header: tombol avatar + nama depan dengan menu (Profil Saya, Janji Saya, Resep Saya, Ubah Password, Keluar).
  Dokter/apoteker melihat Dasbor + Ubah Password + Keluar; admin melihat Panel Admin + Keluar.
- Profil Saya (tampilan mengikuti referensi): tombol "Ubah", tanggal lahir, jenis kelamin, kota/kabupaten.
- Ubah Profil: nama, telepon (diseragamkan ke 08xxxxxxxxxx), tanggal lahir, jenis kelamin, kota, foto profil. Email tidak bisa diubah. Tanpa NIK/KTP.
- Ubah Password (pasien di /akun/password, dokter/apoteker di /staf/password): wajib kata sandi lama, minimal 8 karakter,
  tidak boleh sama dengan yang lama, throttle 5x/menit, perangkat lain otomatis keluar, notifikasi "Kata sandi diubah".
- Janji Saya: pagination 10 per halaman, penanda dan tombol "Pilih jadwal ulang" untuk janji yang dibatalkan dokter.
- Throttle pada masuk (pasien, staf, admin) dan daftar.
- Perbaikan: pesan sukses sebelumnya tampil dobel di halaman akun (layouts.akun dan layouts.app); kini hanya satu.
- Nomor telepon saat daftar juga diseragamkan dan divalidasi.
- Menu "Ubah PIN" dipertahankan (dipakai untuk konfirmasi pembatalan janji).

## Berkas lama yang tidak dipakai (boleh dihapus manual, tidak saya sertakan karena zip tidak bisa menghapus)
- app/Http/Controllers/ProfileController.php dan resources/views/profil/  (merujuk route `profil.update` dan `profil.sandi` yang tidak ada)
- resources/views/auth/register.blade.php  (tidak dipakai route/controller mana pun)
- app/Http/Controllers/DasborController.php dan resources/views/dasbor/  (tidak ada route; view merujuk route `profil` yang tidak ada)

## Uji manual di browser
1. Masuk sebagai pasien, klik avatar di header, buka tiap menu.
2. Profil Saya, lalu Ubah, isi semua kolom dan unggah foto, lalu pastikan tampil di profil dan di header.
3. Ubah Password: coba sandi lama salah, sandi baru sama dengan lama, lalu yang benar. Buka browser kedua yang sudah login:
   setelah ganti password, halaman berikutnya di browser kedua akan meminta masuk lagi.
4. Masuk sebagai dokter/apoteker (/staf/masuk), cek menu Ubah Password.
5. Uji tampilan di HP dan mode gelap.
