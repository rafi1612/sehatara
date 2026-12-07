# Prompt 2: Konsultasi end-to-end, check-in mandiri, dan janji tidak hadir

Zip ini berisi proyek lengkap yang sudah diperbarui. Salin isi folder `sehatku4/` ke proyek Anda
(pilih "Replace" untuk berkas yang sama). Berkas `.env` tidak disentuh.

## Pasang

    composer install
    php artisan migrate
    php artisan optimize:clear
    php artisan test

Migrasi baru: `2026_11_07_000001_tambah_alasan_checkin_dan_pengingat`
(kolom `alasan_kode`, `doctor_rekomendasi_id`, `pengingat_at`, `tidak_hadir_at` pada tabel `konsultasi`).

## Jadwal otomatis (wajib untuk tidak_hadir dan pengingat)

Perintah berikut terdaftar di `routes/console.php` dan berjalan tiap 10 menit:

- `konsultasi:tandai-tidak-hadir`: janji terjadwal yang jam selesainya sudah lewat diubah menjadi `tidak_hadir`,
  slot dilepas, dan pasien diberi notifikasi.
- `konsultasi:kirim-pengingat`: pengingat sekitar satu jam sebelum jadwal. Setiap janji hanya diingatkan sekali.

Agar berjalan, jadwalkan `php artisan schedule:run` setiap menit:
- Windows (Laragon): Task Scheduler, jalankan tiap menit `php artisan schedule:run` di folder proyek.
- Linux: `* * * * * cd /path/ke/sehatku4 && php artisan schedule:run >> /dev/null 2>&1`

Uji manual: `php artisan konsultasi:tandai-tidak-hadir` dan `php artisan konsultasi:kirim-pengingat`.

## Pengaturan opsional (.env, semuanya mati secara bawaan)

| Variabel | Fungsi | Bawaan |
|---|---|---|
| `SEHATKU_CHECKIN_TANPA_QR` | Tombol "Check-in" di halaman konsultasi pasien | `false` |
| `SEHATKU_GEOFENCE_AKTIF` | Pembatasan lokasi check-in | `false` |
| `SEHATKU_KLINIK_LAT`, `SEHATKU_KLINIK_LNG` | Koordinat klinik (wajib bila geofence aktif) | `0` |
| `SEHATKU_GEOFENCE_RADIUS` | Radius dalam meter | `150` |

Batas pembatalan pasien ada di `config/sehatku.php` (`janji.batas_batal_pasien_menit`, bawaan 120 menit).
Pengingat ada di `janji.pengingat_menit` (bawaan 60).

Geolokasi di HP hanya berjalan lewat HTTPS (atau localhost). Di Laragon gunakan HTTPS lokal bila geofence diaktifkan.

## Yang berubah

**Check-in mandiri**
- Admin membuka **Admin > Check-in & Antrean > QR Loket**. QR berisi `/checkin/{token}`, token berganti tiap 5 menit,
  dan berlaku untuk jendela sekarang dan sebelumnya. QR di layar diperbarui otomatis tiap 15 detik.
- Pasien memindai QR dengan kamera HP. Jika belum login, pasien diarahkan ke Masuk lalu kembali ke halaman QR (intended).
- Kasus: sudah check-in (nomor lama ditampilkan, tidak dibuat nomor baru), tidak ada janji, lebih dari satu janji
  (pasien memilih), token kedaluwarsa. Rute dipasangi throttle.
- Pemindaian admin tetap ada sebagai cadangan.

**Layar antrean**: `/antrean/layar` (publik, untuk TV). Menampilkan nomor yang sedang dipanggil per dokter dan apotek,
diperbarui tiap 5 detik. Hanya label antrean dan nama dokter, tanpa data pribadi.

**Janji tidak hadir**: status baru `tidak_hadir`, tampil di tab Batal pada Janji Saya.

**Dokter membatalkan**
- Pilihan alasan: berhalangan, di luar keahlian, atau lainnya (wajib diisi keterangan).
- Dokter dapat menyarankan satu dokter lain.
- Halaman jadwal ulang pasien: "Disarankan dokter" paling atas, lalu dokter yang sama (tanggal lain),
  dokter lain di bidang yang sama, dan bidang lain (tampil bila alasannya di luar keahlian atau bidang yang sama tidak punya slot).
- "Lihat semua jadwal" membuka kalender dokter. Pemesanan tetap lewat halaman konfirmasi, lalu simpan.
- Notifikasi pasien menyebut alasan dan tautan jadwal ulang.

**Resep**
- Tetap terbit hanya setelah konsultasi selesai.
- Centang "teruskan ke apotek" aktif secara bawaan. Pasien tetap dapat meneruskan manual.
- Halaman cetak resep untuk pasien (`/akun/resep/{id}/cetak`) dan apoteker (`/staf/apoteker/resep/{id}/cetak`).
  Bisa dicetak atau disimpan sebagai PDF lewat dialog cetak peramban.

## Bug yang diperbaiki
1. Setelah login, pasien selalu dikirim ke beranda dan URL tujuan diabaikan (`AuthController::masuk`, `daftar`).
2. Check-in bisa menghasilkan dua nomor antrean bila dilakukan bersamaan (QR mandiri dan admin). Kini status diperiksa ulang di dalam kunci baris.
3. Dua panggilan "berikutnya" bersamaan bisa memanggil dua pasien. Kini baris dokter dikunci.
4. Dokter atau admin bisa membatalkan konsultasi yang sedang berjalan, sehingga nomor "dipanggil" tertinggal. Sekarang ditolak.
5. Klik ganda pada "Kirim ke apotek", "Terbitkan resep", atau "Konfirmasi jadwal baru" bisa membuat data ganda. Kini dikunci dan diperiksa ulang.

## Yang belum terverifikasi (penting)

Lingkungan tempat perubahan ini dibuat tidak memiliki PHP, sehingga **test tidak sempat dijalankan**.
Yang sudah dilakukan: pemeriksaan keseimbangan kurung pada seluruh berkas PHP, dan keseimbangan direktif Blade.
Jalankan `php artisan test` dan periksa hasilnya sebelum dipakai.

Dua test lama (`AkunTest::test_peran_selain_pasien_tidak_bisa_membuka_halaman_akun_pasien` dan
`JadwalDokterTest::test_panggil_berikutnya_memilih_antrean_check_in_terkecil`) tercatat tidak lulos pada cache hasil test
di zip sebelumnya. Keduanya belum saya telusuri penyebabnya. Jika masih gagal, periksa dulu sebelum menganggap perubahan ini bermasalah.

Catatan desain:
- Check-in lewat QR dilakukan saat halaman dibuka (sesuai permintaan). Keamanannya bergantung pada token yang berganti,
  login, dan throttle, bukan pada konfirmasi tambahan.
- Geofence memakai lokasi yang dikirim peramban. Ini mencegah kesalahan biasa, tetapi bukan jaminan kuat terhadap pemalsuan lokasi.
- `database/sql/sehatku.sql` (dump) belum diperbarui. Gunakan migrasi.
- Folder `-Force` di root proyek adalah artefak dari zip sebelumnya dan tidak dipakai. Boleh dihapus.

## Daftar uji manual
1. Admin: buka Check-in & Antrean > QR Loket. Pastikan QR tampil dan berganti tiap 5 menit.
2. Pasien (HP): pindai QR. Jika belum login, masuk lalu pastikan kembali ke halaman check-in dan nomor antrean tampil.
3. Buka `/antrean/layar` di layar lain. Panggil pasien dari panel dokter dan pastikan nomor berubah dalam 5 detik.
4. Dokter: batalkan jadwal dengan alasan "di luar keahlian" dan sarankan dokter lain. Masuk sebagai pasien dan periksa urutan pilihan jadwal ulang.
5. Pasien: buka "Lihat semua jadwal" lalu konfirmasi jadwal baru.
6. Jalankan `konsultasi:tandai-tidak-hadir` setelah jam selesai janji lewat, lalu cek tab Batal.
7. Dokter: terbitkan resep dengan centang "teruskan" aktif. Apoteker membuka dan mencetak resep.
