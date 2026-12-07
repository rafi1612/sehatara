# Login dan Daftar Khusus Pasien

## Kondisi sebelumnya
Halaman Masuk (`/masuk`) dan Daftar (`/daftar`) khusus pasien sudah ada, terpisah dari Portal Staf dan Panel Admin.
Yang kurang: (1) di header tidak ada tombol yang jelas untuk Masuk dan Daftar, (2) formulir daftar hanya meminta
nama, email, telepon, dan kata sandi, padahal data diri pasien (tanggal lahir, jenis kelamin, kota) sudah ada di
profil, dan (3) halaman Daftar tidak menampilkan pesan galat per kolom.

## Yang berubah
- **Header situs:** tamu melihat dua tombol, **Masuk** dan **Daftar**, di sisi kanan header (di samping tombol
  mode gelap). Di layar sempit (di bawah 560 px), keduanya pindah ke dalam menu agar header tidak sesak.
  Pasien yang sudah masuk tetap melihat menu akunnya.
- **Daftar pasien:** formulir kini meminta tanggal lahir (wajib), jenis kelamin (wajib), nomor HP dan kota
  (opsional), serta persetujuan penggunaan data (wajib). Data itu langsung tampil di Profil Saya.
  Pesan galat muncul di bawah tiap kolom.
- **Masuk pasien:** tetap khusus pasien. Ditambah tautan "Masuk di Portal Staf" untuk dokter dan apoteker yang
  tidak sengaja membuka halaman pasien. Halaman Daftar juga memuat tautan yang sama.
- Akun yang dibuat lewat Daftar selalu berperan **pasien**. Peran tidak bisa dipilih dari formulir.

## Pasang
1. Ekstrak zip ini menimpa folder proyek. Berkas yang diganti:
   - `app/Http/Controllers/AuthController.php`
   - `resources/views/partials/header.blade.php`
   - `resources/views/auth/daftar.blade.php`
   - `resources/views/auth/masuk.blade.php`
   - `tests/Feature/AkunTest.php`
2. Jalankan `php artisan optimize:clear`. Tidak ada migrasi baru, karena kolom tanggal lahir, jenis kelamin,
   dan kota sudah ada.
3. Buka `/` (tombol Masuk dan Daftar di header) dan `/daftar` untuk mencoba.

Opsional, untuk menjalankan test: `php artisan test --filter=AkunTest`. Test pendaftaran lama sudah disesuaikan,
dan ada tiga test baru: data wajib dan persetujuan, peran tidak bisa dipilih, dan tombol header tamu.

Berkas dibuat dari versi proyek terbaru Anda (`sehatku4_4.zip`). Bila kelima berkas itu sudah Anda ubah sendiri
setelahnya, gabungkan perubahannya secara manual.

## Akun pasien yang sudah ada
Tidak terpengaruh. Pasien lama tetap bisa masuk, dan data diri yang kosong bisa dilengkapi di Profil Saya.
