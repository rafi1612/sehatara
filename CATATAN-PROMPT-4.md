# Prompt 4: ID ULID, enkripsi, akun (nonaktif dan hapus), Login Google, metode pembayaran, dan cetak resep

## Penting: baca dulu sebelum memasang

Versi ini mengubah semua kunci utama dari angka berurutan (auto-increment) menjadi ULID.
Migrasi tidak bisa mengubah tipe kunci di database yang sudah berisi data. Karena itu:

1. Cadangkan database lama:
       mysqldump -u USER -p NAMA_DB > cadangan-sebelum-v4.sql
2. Simpan APP_KEY dari `.env` lama. Data terenkripsi (nomor HP, kota, catatan medis, nomor rekening) hanya bisa dibaca dengan kunci ini.
3. Pasang kode baru, lalu bangun ulang database:
       php artisan migrate:fresh
       php artisan optimize:clear
4. Data lama tidak ikut. Input ulang pengguna dan dokter, atau impor data dengan cara yang Anda pilih. Tabel `settings` juga kosong, jadi kredensial Google dan Midtrans harus diisi ulang (langkah 2 di bawah).

Tidak ada paket Composer baru.

## 1. Langkah pertama setelah migrasi (admin)

Buka **Integrasi Login & Bayar** di sidebar, lalu isi:

- **Login Google**: Client ID dan Client Secret (lihat panduan di halaman itu). Salin Redirect URI yang tertera ke Google Cloud Console.
- **Pembayaran online**: Client Key, Server Key, dan notification URL Midtrans. Mulai dari sandbox. Centang mode produksi hanya setelah uji coba berhasil.

Rahasia disimpan terenkripsi. Kolom rahasia yang dikosongkan tidak mengubah nilai yang sudah tersimpan.

## 2. Metode pembayaran (rekening, dompet, QRIS)

Buka **Metode Pembayaran** di sidebar, lalu klik **+ Tambah metode**.

Contoh pengisian:

| Nama | Jenis | Nomor | Atas nama | Keterangan |
|---|---|---|---|---|
| BCA | Rekening bank | 1234567890 | Klinik SehatKu | Tulis nama pasien di berita transfer |
| Mandiri | Rekening bank | 0987654321 | Klinik SehatKu | |
| GoPay | Dompet digital | 081234567890 | Klinik SehatKu | |
| QRIS Klinik | QRIS | (kosong) | Klinik SehatKu | Unggah gambar QRIS |

- Centang **Tampilkan** agar metode muncul di halaman pembayaran pasien.
- **Urutan**: angka kecil tampil lebih dulu.
- Nonaktifkan untuk menyembunyikan tanpa menghapus.
- Mengubah atau menghapus metode tidak mengubah riwayat pembayaran lama. Setiap pembayaran menyimpan salinan rekening tujuannya.

Pasien memilih rekening di kartu tagihan. Petugas loket melihat tujuan transfer yang dipilih, lalu menandai lunas di menu Check-in & pembayaran.

## 3. Login Google (pasien)

- Tombol **Masuk dengan Google** dan **Daftar dengan Google** selalu tampil di halaman pasien.
- Klik tombol, pilih akun Google, dan akun SehatKu langsung dibuat lalu masuk. Tidak ada langkah tambahan.
- Akun pasien yang sudah ada dengan email yang sama ditautkan otomatis. Syaratnya, email Google sudah diverifikasi.
- Akun staf dan admin tidak bisa masuk dengan Google.
- Hubungkan atau lepas akun Google di **Profil Saya > Login dengan Google**.

## 4. Nonaktifkan dan hapus akun (pasien)

Di **Profil Saya > Kelola akun**:

- **Nonaktifkan**: kapan saja. Pasien langsung keluar di semua perangkat. Akun aktif lagi saat pasien masuk kembali.
- **Hapus**: hanya setelah akun berumur 7 hari. Pasien harus mengetik email akun dan mencentang persetujuan. Penghapusan diblokir jika masih ada janji yang akan datang atau tagihan yang belum lunas. Pesannya menjelaskan apa yang harus dilakukan.

Saat akun dihapus:

- Data pribadi (nama, email, nomor HP, tanggal lahir, kota) dan notifikasi dihapus.
- Riwayat konsultasi, resep, pembayaran, dan pemeriksaan mandiri tetap tersimpan, dengan `user_id` = NULL. Tidak ada identitas yang tersisa di sana.
- Tabel `riwayat_akun` mencatat kejadian (daftar, nonaktifkan, aktifkan ulang, hapus) tanpa nama atau email.

Di halaman admin atau petugas, riwayat dari akun yang dihapus tampil sebagai "Akun dihapus".

## 5. Enkripsi data

Yang dienkripsi di level aplikasi (kolom terenkripsi, dibaca dan ditulis otomatis):

- Nomor HP, kota (tabel `users`)
- Keluhan dan catatan dokter (tabel `konsultasi`)
- Catatan resep (tabel `resep`)
- Ringkasan dan data pemeriksaan mandiri (tabel `riwayat_cek`)
- Nomor rekening (tabel `metode_bayar`) dan salinan rekening tujuan (tabel `pembayaran`)
- Client Secret Google dan Server Key Midtrans (tabel `settings`)

Yang tidak dienkripsi, dan alasannya:

- **Email** dan **nama**: dipakai untuk login dan pencarian. Enkripsi membutuhkan indeks terpisah yang belum dibuat.
- **Tanggal lahir**: dipakai untuk tampilan dan perhitungan usia.
- **Kata sandi**: sudah di-hash (bcrypt), tidak bisa dibaca kembali.

Enkripsi di level server (penyimpanan database) harus diaktifkan di server MySQL atau hosting. Aplikasi tidak bisa menyalakannya dari migrasi:

- Aktifkan enkripsi disk pada server, atau
- Pakai keyring InnoDB lalu jalankan `ALTER TABLE NAMA_TABEL ENCRYPTION='Y';` untuk tiap tabel.
- Aktifkan TLS untuk koneksi aplikasi ke database.

## 6. Kunci ULID

- Semua tabel memakai ULID (26 karakter, berurutan menurut waktu). Tidak ada auto-increment, sehingga ID di URL tidak bisa ditebak.
- Notifikasi memakai UUID bawaan Laravel.

## 7. Perbaikan lain

- **Pelajari lebih lanjut** di kartu FKUI beranda sekarang mengarah ke `/#tentang`. Sebelumnya `#tentang` hanya berfungsi di beranda, dan pasien di halaman lain tidak diarahkan ke mana pun. Admin juga bisa mengubah tautannya di Tampilan & Pembayaran.
- Dokter tidak bisa lagi menulis nama obat yang hanya berisi angka (seperti "2"). Nama obat harus mengandung huruf.
- Cetak resep menampilkan **harga**, **biaya layanan**, **diskon**, dan **struktur pembayaran** (tarif konsultasi dan tagihan obat, status, dan cara bayar). Tulisan "Dokter Umum · Dokter Umum" yang berulang sudah diperbaiki.
- Halaman masuk pasien tidak lagi menampilkan tautan Portal Staf. Dokter dan apoteker masuk lewat alamat portal staf.

## 8. Uji manual

1. Buka halaman masuk pasien. Tombol Google tampil, dan tautan staf sudah hilang.
2. Klik **Masuk dengan Google** dengan akun baru. Akun langsung dibuat dan Anda masuk. Setelahnya, Profil Saya menampilkan status Google.
3. Di Profil Saya, nonaktifkan akun. Anda keluar. Masuk lagi, dan akun aktif kembali.
4. Akun baru: tombol hapus menampilkan tanggal bisa dihapus. Akun berumur 7 hari (atau lebih) bisa dihapus setelah email dan persetujuan diisi. Setelahnya, cek di database bahwa `konsultasi.user_id` menjadi NULL dan `riwayat_akun` punya baris `hapus`.
5. Di Metode Pembayaran, tambahkan BCA dan Mandiri. Di tagihan pasien, keduanya muncul sebagai pilihan transfer.
6. Pasien memilih transfer BCA. Di menu Check-in & pembayaran, petugas melihat "Transfer ke BCA a.n. ...".
7. Cetak resep setelah obat dibayar. Harga, subtotal, dan struktur pembayaran tampil.
8. Coba isi nama obat dengan angka saja. Form menolak.

## 9. Yang belum diverifikasi (penting)

- Lingkungan pembuatan tidak punya PHP dan tidak bisa mengakses internet. **`php artisan test` belum dijalankan.** Jalankan dulu, terutama `AkunPengaturanTest`, `TagihanObatTest`, `AlurKonsultasiTest`, dan `LayarQrCetakTest`.
- Migrasi dan perubahan tipe ID belum diuji di MySQL. Jalankan di salinan database dulu.
- Integrasi Google dan Midtrans belum diuji dengan kredensial sungguhan.
- Kunci ULID: periksa halaman yang menampilkan ID di URL atau JavaScript.

## Perbaikan v5: `migrate:fresh --seed` gagal di 2026_10_11_000007

Penyebab: beberapa migrasi menulis data awal dengan `DB::table(...)->insert()` atau `insertGetId()`. Insert mentah tidak membuat ULID seperti model Eloquent, sehingga kolom `id` kosong.

Perbaikan: ID ULID dibuat eksplisit di tiga migrasi:
- `2026_10_11_000007_update_banner_default` (pengaturan banner)
- `2026_10_11_000008_create_kategori_obat_table` (kategori obat)
- `2026_11_07_000002_create_jenis_dan_bidang_dokter` (jenis dan bidang dokter)

Jalankan ulang:

    php artisan migrate:fresh --seed

## Perbaikan v6: migrasi digabung menjadi 4 berkas

Riwayat migrasi yang berjumlah 33 berkas kini digabung menjadi 4 berkas, sesuai urutan ketergantungan tabel:

1. `2026_10_11_000001_skema_pengguna_dan_konten`: users, settings, notifications, riwayat akun dan pemeriksaan, berkas gambar, artikel, makanan sehat, obat, kategori obat, video.
2. `2026_10_11_000002_skema_dokter_dan_jadwal`: jenis dan bidang dokter, dokter, jadwal mingguan, libur, dan jam tambahan.
3. `2026_10_11_000003_skema_konsultasi_dan_resep`: konsultasi, resep dan rincian obat, antrean.
4. `2026_10_11_000004_skema_pembayaran`: metode pembayaran dan tagihan.

Skema akhirnya sama dengan sebelumnya. Data awal (kategori obat, jenis dan bidang dokter, banner beranda) tetap ada di migrasi yang sesuai.

Jalankan dari awal:

    php artisan migrate:fresh --seed

## Perbaikan v8: slide beranda dan tipe ID

- Slide beranda sekarang 1 sampai 6, bisa ditambah dan dihapus di Tampilan & Pembayaran.
- Setiap slide punya gambar sendiri. Pilih file untuk mengganti, centang Hapus gambar untuk menghapus, dan lihat pratinjau langsung. Gambar yang tidak dipakai lagi dihapus dari server.
- Di layar kecil, gambar slide tampil sebagai latar yang disamarkan di belakang teks.
- Parameter ID yang masih bertipe `int` (Antrean, BerkasGambar, batalkan, bentrok, slugUnik) diubah menjadi `string`.
