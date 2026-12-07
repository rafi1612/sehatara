# Prompt 5: Dasbor Statistik langsung dan perbaikannya

## Kenapa angkanya tidak muncul

1. **Ada bug yang tidak tampil sebagai error.** Perhitungan dokter umum mengubah ID dokter menjadi angka dengan `(int)`. Sejak ID diganti ke ULID, hasilnya selalu 0. Akibatnya, kunjungan dokter umum, frekuensi, pasien paling sering, dan grafik per dokter selalu kosong, walaupun ada datanya. Sudah diperbaiki di `StatistikKlinik::dokterUmumIds()`.
2. **Database baru memang belum punya kunjungan.** Seeder hanya membuat dokter, artikel, dan obat. Itu sebabnya angkanya nol. Ini perilaku yang benar.
3. **Dasbor memeriksa data setiap 3 detik** (status "Langsung"). Setelah ada data, perubahan terlihat dalam sekitar 3 detik.

## Cara uji langsung

    php artisan dasbor:isi-contoh --pasien=40
    php artisan dasbor:simulasi-live --jumlah=30 --jeda=3

Buka Dasbor Statistik sebelum menjalankan perintah kedua. Setiap 3 detik, angka dan baris aktivitas akan berubah. Untuk menghapus data contoh:

    php artisan dasbor:isi-contoh --hapus --pasien=0

Kedua perintah menolak dijalankan di production.

## Desain baru

- **Hari ini:** empat angka utama dan bilah alur yang menunjukkan sebaran status janji (terjadwal, check-in, konsultasi, selesai, batal, tidak hadir).
- **Ringkasan periode:** pasien berobat, kunjungan dokter umum, dan rata-rata per pasien. Setiap angka dibandingkan dengan periode sebelumnya dalam persen.
- **Grafik utama:** kunjungan harian (dokter umum dibanding spesialis) dan status konsultasi dengan daftar angka dan persen.
- **Tiga kartu:** frekuensi kunjungan, peringkat 10 pasien teratas, dan kunjungan per dokter umum.
- **Aktivitas terbaru:** tabel delapan janji terakhir. Baris yang baru berubah menyala sebentar. Di HP, tabel berubah menjadi daftar kartu.
- **Kondisi kosong:** setiap grafik punya penjelasan dan banner muncul jika belum ada data sama sekali.
- **Responsif:** empat kolom di layar lebar, dua kolom di tablet, satu kolom di HP. Gerakan dimatikan bagi pengguna yang memilih mengurangi animasi.

## Perbaikan v10

### Kenapa dasbor tidak berubah
Statistik hanya menghitung janji dengan tanggal hari ini atau sebelumnya. Janji yang tanggalnya besok (24 Nov) tidak masuk "hari ini", periode, maupun grafik sampai tanggalnya tiba. Kartu "Akan datang" sekarang menampilkan janji untuk 7 hari ke depan.

### Riwayat perubahan
Setiap pembuatan janji dan setiap perubahan status tercatat otomatis di tabel `riwayat_janji`. Riwayat tidak bisa diubah atau dihapus (dijaga di model `RiwayatJanji`). Statistik dan tab "Riwayat perubahan" membaca dari sini.

### Pasien: sembunyikan dari daftar
- Janji Saya: pilih satu atau banyak janji, lalu "Sembunyikan dari daftar". Janji yang masih aktif tidak bisa dipilih.
- Resep Saya: pilih resep yang sudah diambil, lalu sembunyikan.
- Menyembunyikan hanya mengisi `disembunyikan_pasien_at`. Data tidak dihapus dan tetap dipakai untuk statistik.

### Lupa kata sandi tidak terkirim
Surat tidak terkirim karena `MAIL_MAILER=log`: email hanya ditulis ke `storage/logs/laravel.log`. Cari tautan `atur-sandi` di file itu untuk mengatur ulang sekarang. Untuk mengirim email sungguhan, isi di `.env`:

    MAIL_MAILER=smtp
    MAIL_HOST=smtp.gmail.com
    MAIL_PORT=587
    MAIL_USERNAME=alamat-gmail-anda
    MAIL_PASSWORD=kata-sandi-aplikasi-16-karakter
    MAIL_ENCRYPTION=tls
    MAIL_FROM_ADDRESS=alamat-gmail-anda
    MAIL_FROM_NAME="SehatKu"

Kata sandi aplikasi dibuat di akun Google: Keamanan, lalu Verifikasi dua langkah, lalu Kata sandi aplikasi.

### Tautan "Pelajari lebih lanjut"
Mengarah ke halaman tersendiri `/tentang`, bukan ke bagian di bawah beranda. Ini juga menghilangkan lompatan layar yang tampak seperti kedipan.

### Menu Pengaturan
Enam menu pengaturan kini satu item sidebar, "Pengaturan Situs", dengan tab di atas: Teks beranda, Isi beranda, Slide & tampilan, Metode pembayaran, Integrasi login & bayar, Footer & sosial.

### Migrasi
Tabel dan kolom baru ditambahkan ke berkas migrasi konsolidasi `2026_10_11_000003_skema_konsultasi_dan_resep`. Jalankan ulang dengan `php artisan migrate:fresh --seed`.
