# Sehatara: Panduan Menjalankan dan Fitur Baru

Dokumen ini menjelaskan tampilan baru (beranda, dasbor admin, mode huruf besar), cara menjalankan aplikasi, dan cara kerja pembaruan otomatis.

## 1. Yang berubah

| Bagian | Perubahan |
|---|---|
| Beranda | Tata letak baru mengikuti desain Sehatara: sorotan (carousel), Akses Cepat, Informasi Penting, Panduan Penggunaan, Layanan Utama (12 layanan), Artikel & Berita Terbaru, Tim Medis, dan Tentang. |
| Header semua halaman publik | Merek **Sehatara**, pencarian di baris atas, menu di baris bawah, tombol **Aa** (huruf besar), dan notifikasi pasien. |
| Dasbor admin | Dasbor statistik: kartu angka, grafik kunjungan harian, status konsultasi, frekuensi berobat ke dokter umum, pasien paling sering berobat, kunjungan per dokter, dan tabel aktivitas terbaru. |
| Pembaruan otomatis | Halaman staf dan pasien mengecek perubahan tiap **3 detik** (sebelumnya 10 detik). Dasbor admin memperbarui grafik tanpa memuat ulang halaman. |
| Menu admin | Dikelompokkan menjadi Ringkasan, Pelayanan, Konten, dan Pengaturan. Semua menu lama tetap ada. |

Berkas baru: `public/css/sehatara.css`, `app/Services/StatistikKlinik.php`, dan dokumen ini.
Berkas yang diubah: `home.blade.php`, `admin/dashboard.blade.php`, `layouts/*.blade.php`, `partials/header.blade.php`, `partials/realtime.blade.php`, `partials/icon.blade.php`, `partials/footer.blade.php`, `Admin/DashboardController.php`, `Services/Logo.php`, dan `routes/web.php` (satu rute baru).

Tidak ada migrasi database baru. Data lama tetap dipakai.

## 2. Cara menjalankan

### a. Di Laragon (Windows)
1. Ekstrak zip ke folder proyek (menimpa berkas lama). Berkas `.env` tidak perlu diubah.
2. Buka terminal di folder proyek (klik kanan folder, lalu *Open Terminal*, atau gunakan *Terminal* dari Laragon).
3. Jalankan:
   ```
   composer install
   php artisan migrate
   php artisan optimize:clear
   php artisan view:clear
   ```
4. Buka **http://sehatku.test** (atau alamat yang sudah Anda atur di Laragon).

### b. Lewat terminal (Linux/macOS, atau tanpa Laragon)
```
composer install
cp .env.example .env        # hanya jika .env belum ada
php artisan key:generate    # hanya jika APP_KEY masih kosong
php artisan migrate
php artisan optimize:clear
php artisan serve
```
Lalu buka **http://127.0.0.1:8000**.

Jika database perlu diisi data contoh: `php artisan db:seed --class=OperasionalSeeder`.

### c. Pengingat dan tanda tidak hadir (opsional tapi disarankan)
Jadwalkan `php artisan schedule:run` setiap menit (Task Scheduler di Windows, cron di Linux). Lihat `CATATAN-PROMPT-2.md`.

## 3. Akun uji

| Peran | Masuk di | Email | Kata sandi |
|---|---|---|---|
| Admin | `/admin/masuk` | admin@sehatku.test | admin12345 |
| Dokter | `/staf/masuk` | dokter@sehatku.test | password123 |
| Apoteker | `/staf/masuk` | apoteker@sehatku.test | password123 |
| Pasien | `/masuk` | pasien@sehatku.test | password123 |

Petugas loket dibuat admin lewat menu **Pengguna**. Petugas masuk di `/staf/masuk`.

## 4. Dasbor admin: cara membaca

Buka **Panel Admin > Dasbor Statistik**. Pilih rentang waktu di pojok kanan atas: 7 hari, 30 hari, 3 bulan, atau 1 tahun.

- **Kartu angka**: janji hari ini, pasien yang menunggu dipanggil, selesai hari ini, jumlah pasien yang berobat, total kunjungan ke dokter umum, dan rata-rata kunjungan per pasien.
- **Kunjungan harian**: batang hijau untuk dokter umum, batang kuning untuk dokter spesialis.
- **Berapa kali pasien berobat ke dokter umum**: jumlah pasien yang datang 1x, 2x, 3x, 4–5x, dan 6x atau lebih. Ringkasan di bawahnya menghitung berapa persen pasien yang kembali lebih dari sekali.
- **Pasien paling sering berobat**: 10 pasien teratas. Data ini hanya untuk admin.
- **Kunjungan per dokter umum**: beban kerja setiap dokter umum.

Aturan perhitungan:
- Yang dihitung sebagai "berobat" hanya janji dengan status **Sudah check-in**, **Sedang konsultasi**, atau **Selesai**. Janji yang dibatalkan, tidak hadir, atau dijadwal ulang tidak dihitung.
- Dokter umum adalah dokter yang bidangnya **Dokter Umum** (atau bidang di bawah jenis dokter bernama "umum" di menu *Jenis Dokter*).

Titik hijau berdenyut di pojok atas berarti data sedang diperbarui otomatis. Jika koneksi terputus, titik berubah merah dan dasbor mencoba lagi.

## 5. Pembaruan otomatis: cara kerja

Saat pasien memesan atau check-in, atau saat dokter dan petugas mengubah status:
1. Halaman staf dan pasien yang sedang terbuka mengecek perubahan tiap 3 detik.
2. Jika ada perubahan, muncul catatan kecil "Ada data baru. Memperbarui halaman…" lalu halaman dimuat ulang sendiri.
3. Jika pengguna sedang mengetik di kolom, halaman **tidak** dimuat ulang. Muncul tombol "Ada pembaruan. Ketuk untuk memuat ulang" agar isian tidak hilang.
4. Dasbor admin memperbarui angka dan grafik tanpa memuat ulang halaman.

Catatan: pengecekan dijeda saat tab browser tidak sedang dibuka dan langsung dijalankan lagi saat tab dibuka kembali. Pemindai QR tidak ikut dimuat ulang agar kamera tidak terganggu.

Jika ingin pembaruan benar-benar instan (kurang dari 1 detik), gunakan Laravel Reverb. Itu memerlukan instalasi tambahan dan tidak termasuk dalam paket ini.

## 6. Mode huruf besar (untuk lansia)

Tekan tombol **Aa** di header. Teks menjadi lebih besar, tombol lebih lebar, dan jarak antarbaris lebih lega. Pilihan ini tersimpan di browser masing-masing. Tekan lagi untuk kembali ke ukuran biasa.

Mode gelap dapat diubah lewat tombol bulan/matahari di header.

## 7. Mengganti nama, logo, dan teks

- **Nama merek**: admin mengatur logo dan nama di menu **Teks Beranda** (bagian Logo). Nama bawaan sekarang **Sehatara**. Jika database sudah berisi nama lama (SehatKu), ubah di sana.
- **Lencana institusi** (kanan logo): saat ini berupa lencana sederhana. Untuk memakai logo resmi UI/FKUI, ganti bagian `<span class="sx-emblem">` di `resources/views/partials/header.blade.php` dengan `<img>` yang berisi logo resmi.
- **Pengumuman (Informasi Penting)**: diatur di **Teks Beranda**. Kotak ini hanya muncul jika teks pengumuman diisi.
- **Sorotan hero**: judul dan deskripsi diatur di **Teks Beranda**. Gambar latar bisa diunggah di sana juga.
- **Topik kesehatan** dan **Tim Medis** di beranda diambil dari data admin, jadi perubahan langsung tampil.

## 8. Uji cepat

1. **Beranda**: buka `/` di ponsel dan di laptop. Sorotan berganti sendiri, tombol panah dan titik bisa diklik.
2. **Mode huruf besar**: tekan **Aa**, lalu buka beberapa halaman. Pilihan tetap aktif setelah halaman dimuat ulang.
3. **Pembaruan pasien ke petugas**:
   - Buka halaman petugas di satu browser (`/staf/petugas`).
   - Di browser lain, masuk sebagai pasien dan pesan janji hari ini (atau check-in lewat admin).
   - Halaman petugas memuat ulang sendiri dalam beberapa detik.
4. **Dasbor admin**: buka `/admin`. Lakukan satu check-in lewat menu Check-in & Antrean. Angka dan tabel berubah tanpa refresh.
5. **Dokter**: panggil dan selesaikan pasien. Halaman dokter dan pasien ikut diperbarui.

Setelah mengganti berkas, bersihkan cache tampilan dengan `php artisan view:clear`.

## 9. Catatan penting

- Perubahan ini dibuat tanpa menjalankan PHP, sehingga **tes otomatis belum dijalankan**. Jalankan `php artisan test` dan lakukan uji cepat di atas sebelum dipakai untuk pasien.
- Dua tes lama (`AkunTest` dan `JadwalDokterTest`) sudah tercatat gagal pada cache hasil sebelumnya. Lihat `CATATAN-PROMPT-2.md`.
- Grafik memakai Chart.js dari cdnjs. Jika internet tidak tersedia, grafik diganti pesan "belum bisa dimuat", tetapi angka kartu tetap tampil.
- Font yang dipakai: Plus Jakarta Sans (dari Google Fonts). Jika offline, browser memakai font sistem.

---

## 10. Revisi terbaru (wajib dijalankan)

Revisi ini menambah dua migrasi baru. Jalankan:

```
php artisan migrate
php artisan optimize:clear
php artisan view:clear
```

Jangan pakai `migrate:fresh` kecuali data lokal memang boleh dihapus.

### a. Pengaturan tampilan (Admin > Tampilan & Pembayaran)
Semua isi berikut bisa diubah tanpa menyentuh kode:
- **Merek**: nama (dua bagian) dan logo gambar. Nama ini juga dipakai di header dan footer.
- **Institusi**: nama, keterangan kecil, tautan saat diklik (boleh ke situs lain), dan logo. Jika logo kosong, lencana bawaan dipakai.
- **Sorotan beranda** (3 slide): label, judul, teks, tombol, dan tautan.
- **Akses cepat** (4 tombol): nama dan tautan.
- **Kartu FKUI**: judul, teks, tombol, dan tautan. Seluruh kartu bisa diklik.
- **Popup pemberitahuan**: aktifkan, judul, isi, dan tombol opsional. Pasien yang sudah menutup popup tidak melihatnya lagi, kecuali isinya diubah. Setiap perubahan isi memunculkan popup lagi untuk semua pasien.
- **Pembayaran**: nama bank, nomor rekening, atas nama, catatan, dan gambar QRIS.

### b. Tarif dokter
Admin > Tim Medis > ubah dokter > **Tarif konsultasi (Rp)**. Isi 0 jika gratis.

### c. Alur pembayaran setelah konsultasi
1. Dokter menandai konsultasi **Selesai**. Sistem membuat tagihan sebesar tarif dokter pada saat itu. Jika tarif 0, tidak ada tagihan dan pasien melihat "Konsultasi ini gratis".
2. Pasien menerima notifikasi. Di halaman konsultasi, pasien memilih cara bayar: **Tunai di loket**, **QRIS**, atau **Transfer bank**. Untuk QRIS dan transfer, rekening atau QRIS dari menu Tampilan ditampilkan.
3. Status menjadi **Menunggu konfirmasi petugas**. Semua akun petugas menerima notifikasi.
4. Petugas membuka **Check-in & pembayaran**, memastikan uang atau transfer sudah masuk, lalu menekan **Tandai lunas**. Pasien menerima notifikasi dan halaman konsultasinya berubah menjadi Lunas tanpa muat ulang.
5. Tagihan yang sudah lunas tidak bisa diubah. Resep tetap bisa diteruskan ke apotek tanpa menunggu pembayaran.

### d. Daftar janji petugas
Petugas melihat janji hari ini sampai 14 hari ke depan, dikelompokkan per tanggal. Tombol Check-in aktif kapan saja untuk janji berstatus terjadwal (tanpa menunggu jendela waktu); hanya janji pada tanggal yang sudah lewat yang ditolak. Check-in mandiri pasien tetap memakai jendela 60 menit sebelum jadwal. Janji untuk hari lain menampilkan kapan check-in dibuka.

### e. Notifikasi pasien
Notifikasi sekarang berada di halaman **Notifikasi** sendiri (menu akun dan ikon lonceng di header), tidak lagi di halaman Profil.

### f. Apoteker
- Setiap resep ditangani satu apoteker. Kolom **Ditangani** menunjukkan nama apoteker yang memegang resep.
- Apoteker lain tidak bisa mengubah status resep yang sedang ditangani. Tombol akan berganti menjadi "Ditangani apoteker lain".
- Buat akun apoteker terpisah untuk setiap orang di Admin > Pengguna. Setiap akun masuk dengan email sendiri, sehingga nama penangan selalu jelas.
- Perbaikan: tombol status apoteker sebelumnya memanggil layanan dengan argumen yang kurang sehingga gagal. Sudah diperbaiki.

### g. Pembaruan otomatis
Halaman petugas dan apoteker memperbarui diri setiap 3 detik ketika ada janji, pembayaran, atau antrean resep yang berubah.

### h. Yang belum tercakup
- Tidak ada integrasi pembayaran otomatis (payment gateway). Konfirmasi dilakukan petugas secara manual.
- Tidak ada kwitansi cetak untuk pembayaran. Bisa ditambahkan sebagai langkah berikutnya.
