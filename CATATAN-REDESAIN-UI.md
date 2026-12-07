# Redesain UI/UX SehatKu: Elegan, Jelas, Spesifik

Salin isi folder ke proyek (Replace). Tidak ada migrasi dan tidak ada perubahan logika/route.
Setelah menyalin: `php artisan view:clear`.

## Yang baru
- `public/css/elegan.css`: lapisan desain baru (dimuat paling akhir di semua layout). Semua warna lewat token, mode gelap tetap berfungsi.
  Huruf judul Fraunces (serif), isi Plus Jakarta Sans (dimuat dari Google Fonts di layout).
- Ikon baru di `partials/icon`: calendar, check, arrowright, lock.

## Halaman yang diubah markup-nya
- Konsultasi (`konsultasi/index`): stepper 3 langkah, kartu jenis dokter, kartu dokter dengan foto, jadwal, durasi.
- Pesan jadwal (`konsultasi/pesan`): tanggal dengan jumlah slot, jam dikelompokkan Pagi/Siang/Sore, legenda warna,
  ringkasan janji yang ikut berubah saat jam dipilih, tombol aktif hanya setelah jam dipilih.
- Janji Saya (`akun/janji`): blok tanggal, status berlabel, keadaan kosong yang jelas.
- Jadwal ulang & Atur slot dokter: jajaran tanggal baru, ringkasan jumlah slot (kosong/dipesan/ditutup).
- Beranda: kicker, tombol aksi utama (Konsultasi, Cek kesehatan).

Halaman lain (admin, auth, artikel, dll.) mendapat tampilan baru lewat `elegan.css` tanpa perubahan markup.

## Layar pemindai check-in (jendela terpisah)
- Baru: `Admin > Check-in & Antrean > Buka layar pemindai` (route `admin.operasional.pemindai`, `/admin/operasional/pemindai`).
  Buka di monitor/tablet lain: kamera memindai QR pasien, tombol Nyalakan/Matikan kamera, pilih kamera, layar penuh,
  hasil check-in langsung tampil tanpa pindah halaman, serta daftar check-in terbaru.
- Tombol kamera di halaman Check-in dan operasional kini juga bisa dimatikan.
- `OperasionalController@checkIn` membalas JSON bila diminta lewat fetch; formulir biasa tidak berubah.
