# Perbaikan Pemesanan Konsultasi

## 1. Masalah yang diperbaiki

| Yang terlihat pasien | Penyebab (hasil pemeriksaan kode) | Perbaikan |
|---|---|---|
| Setelah "Pesan jadwal ini", muncul error 500 (*Call to undefined method AkunController::konsultasi()*). | Rute `akun.konsultasi` dan view-nya ada, tetapi metodenya belum dibuat. Tiga test lama di `CheckInMandiriTest` juga gagal karena hal yang sama. | Metode `AkunController::konsultasi()` ditambahkan. Metode ini menyiapkan semua variabel yang dibutuhkan view. |
| Kotak "Tersedia / Dipilih / Sudah dipesan" terlihat seperti checkbox, dan pasien mengira jam bisa dicentang dari sana. | Kemungkinan penyebab: legenda memakai kotak dan kelihatan seperti checkbox. Jam yang sebenarnya dipilih berupa kartu, dan kartunya belum cukup jelas bisa diketuk. Ini belum direproduksi di browser. | Legenda diganti titik bulat dengan teks "Bisa dipilih". Kartu jam dibuat lebih besar, diberi tanda centang saat dipilih, dan seluruh area kartu bisa diketuk. |
| Header dokter terlihat menumpuk: "Dokter Umum" muncul dua kali, dan jadwal panjang dalam satu baris. | Bidang dan spesialis sama-sama ditulis, dan jadwal digabung dalam satu kalimat. | Spesialis hanya tampil bila berbeda dari bidang. Jadwal ditampilkan per hari dalam daftar yang rapi. |
| Avatar dokter menampilkan teks "user", "stethoscope", atau potongan teks seperti "stet". | Partial avatar mencetak nama ikon sebagai teks, bukan ikon SVG. | Ikon dirender sebagai SVG sesuai jenis dokter. Bila foto gagal dimuat, foto dihapus dan ikon langsung terlihat. |
| Setelah memesan, pasien mendarat di halaman profil yang berisi "QR Pasien Saya", sehingga QR tampak tidak berhubungan dengan janji. | Halaman detail janji belum berfungsi (lihat poin pertama). Di profil, QR pribadi tidak diberi keterangan. | Halaman detail janji sekarang menampilkan "QR check-in janji ini". Profil memberi keterangan bahwa QR pribadi berlaku untuk semua janji. |
| Daftar dokter spesialis sulit dicari bila banyak dokter. | Tidak ada cara memilih bidang atau mencari nama di dalam daftar. | Ditambahkan pilihan bidang beserta jumlah dokter, dan kolom cari. Penyaringan langsung di browser tanpa muat ulang. |

## 2. Berkas yang berubah

- `app/Http/Controllers/AkunController.php`: metode `konsultasi()` (baru).
- `app/Models/Doctor.php`: `jadwalPerHari()` (baru).
- `resources/views/partials/avatar.blade.php`: ikon SVG dan penanganan foto gagal.
- `resources/views/konsultasi/pesan.blade.php`: tata letak ulang, panduan 3 langkah, kartu jam, skrip baru.
- `resources/views/konsultasi/index.blade.php`: pilihan bidang, kolom cari, skrip filter.
- `resources/views/akun/konsultasi.blade.php`: judul dan keterangan QR check-in janji.
- `resources/views/akun/index.blade.php`: keterangan QR pribadi.
- `public/css/elegan.css`: gaya baru ditambahkan di akhir berkas. Aturan lama tidak dihapus.
- `tests/Feature/PemesananDetailTest.php`: 5 test baru.

## 3. Uji manual untuk pasien

1. Buka `/konsultasi`, pilih jenis dokter, lalu pilih satu dokter.
2. Di bagian atas profil dokter, pastikan jadwal tampil per hari dan tidak ada nama bidang yang tertulis dua kali.
3. Pilih tanggal. Angka di bawah tanggal menunjukkan jumlah jam kosong.
4. Ketuk salah satu kartu jam. Kartu itu harus berubah biru dan muncul tanda centang. Tombol "Pesan jadwal ini" menjadi aktif.
5. Tekan "Pesan jadwal ini". Anda harus diarahkan ke halaman janji dengan kode janji dan QR check-in.
6. Buka "Profil Saya". QR pribadi tampil dengan keterangan bahwa QR itu berlaku untuk semua janji.
7. Di daftar dokter, klik bidang tertentu, lalu coba ketik nama dokter di kolom cari. Daftar harus menyaring langsung.

## 4. Jika jam masih tidak bisa diketuk

Buka halaman pemesanan, tekan F12, lalu buka tab Console. Kirimkan isi error berwarna merah dan tangkapan layar area jam. Dengan informasi itu, penyebabnya bisa dipastikan. Perbaikan ini belum diuji langsung di browser.

## 5. Verifikasi yang sudah dan belum dilakukan

Sudah dilakukan: keseimbangan kurung PHP dan CSS, keseimbangan tag HTML pada view yang diubah, dan pengecekan variabel CSS yang dipakai.

Belum dilakukan: `php artisan test` dan pengujian di browser. Jalankan:

```
php artisan optimize:clear
php artisan test --filter=PemesananDetailTest
php artisan test --filter=CheckInMandiriTest
```
