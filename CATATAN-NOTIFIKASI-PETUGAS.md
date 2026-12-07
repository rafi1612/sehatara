# Notifikasi Dokter dan Apoteker, Akun Petugas, dan Antrean Obat

Dokumen ini menjelaskan apa yang diperbaiki, siapa menerima notifikasi apa, dan cara mengujinya.

## 1. Mengapa notifikasi dokter tidak masuk

Ada dua penyebab yang berdiri sendiri:

1. **Dokter belum punya akun login.** Notifikasi dokter dikirim ke akun pengguna yang `doctor_id`-nya
   menunjuk ke profil dokter itu. Dokter yang dibuat tanpa akun (kolom *Akun login* bertuliskan
   "Belum ada akun") tidak punya tujuan notifikasi. Sekarang peringatan ini ditampilkan di daftar dokter
   admin, dan setiap notifikasi yang gagal terkirim karena alasan ini dicatat di log (`storage/logs/laravel.log`).
2. **Panel dokter dan apoteker tidak punya halaman notifikasi.** Notifikasi tersimpan di database, tetapi
   hanya menu akun pasien yang menampilkannya. Sekarang Portal Staf memiliki menu **Notifikasi** dengan
   jumlah yang belum dibaca.

## 2. Siapa menerima notifikasi

| Kejadian | Pasien | Dokter | Apoteker | Petugas |
|---|:---:|:---:|:---:|:---:|
| Pasien memesan konsultasi | ✓ | ✓ | | ✓ |
| Pasien membatalkan janji | | ✓ | | ✓ |
| Dokter membatalkan janji | ✓ | | | |
| Check-in (QR, kode, atau tombol petugas) | ✓ | ✓ | | |
| Dokter memanggil pasien | ✓ | | | |
| Konsultasi selesai | ✓ | | | |
| Resep diterbitkan | ✓ | | | |
| Resep diteruskan ke apotek (nomor antrean obat) | ✓ | | ✓ | |
| Status resep diperbarui (disiapkan, siap diambil, diambil) | ✓ | | | |

Dokter dan apoteker hanya menerima notifikasi jika punya akun login. Apoteker menerima notifikasi resep
baru untuk **semua** akun berperan apoteker.

## 3. Akun petugas

Petugas melakukan check-in pasien di loket. Akun ini masuk lewat **Portal Staf**, sama seperti dokter dan apoteker.

**Membuat akun:** Admin → Pengguna → isi form *Buat akun petugas* (nama, email, telepon opsional, kata sandi
minimal 8 karakter). Petugas tidak perlu mendaftar sebagai pasien lebih dulu.

**Yang bisa dilakukan petugas:**
- Halaman **Check-in pasien** menampilkan semua janji hari ini dengan tombol **Check-in** per janji.
- Kolom **Kode konsultasi atau isi QR** untuk pasien yang tidak membawa QR.
- Menu **Pemindai QR** membuka kamera untuk memindai QR pasien atau QR loket. Halaman ini sama dengan
  pemindai di meja operasional admin.
- Menu **Notifikasi** dan **Ubah password**.

Aturan check-in sama dengan check-in mandiri pasien: dibuka 60 menit sebelum jadwal dan ditutup saat jadwal
berakhir. Pasien yang belum check-in akan ditandai tidak hadir setelah jadwal berakhir.

## 4. Alur setelah konsultasi selesai

1. Dokter menekan status **Selesai** di panel. Pasien melihat "Konsultasi selesai" di akun, dan langkah
   *Selesai* menyebutkan resep dan nomor antrean obat.
2. Dokter menerbitkan resep dari halaman konsultasi. Kotak *Teruskan ke apotek sekarang* sudah tercentang
   secara bawaan.
3. Sistem langsung membuat **nomor antrean obat** (contoh `A-001`), memberi tahu pasien, dan memberi tahu
   semua akun apoteker.
4. Di halaman konsultasi pasien, kartu *Resep obat* menampilkan nomor antrean obat beserta statusnya.
   Jika resep belum diteruskan, kartu menampilkan pesan bahwa resep belum punya nomor antrean.
5. Apoteker memperbarui status resep di Portal Staf. Setiap perubahan dikirim ke pasien.

## 5. Langkah pengujian

Siapkan: satu akun dokter (dengan akun login), satu akun apoteker, satu akun petugas, dan satu akun pasien.

1. **Akun dokter.** Admin → Dokter. Pastikan kolom *Akun login* terisi email. Jika tertulis "Belum ada akun",
   klik Ubah dan isi email serta kata sandi.
2. **Notifikasi pemesanan.** Pasien memesan konsultasi dengan dokter tersebut. Masuk ke Portal Staf dengan akun
   dokter. Menu *Notifikasi* menampilkan angka, dan judulnya *Jadwal konsultasi baru*.
3. **Check-in oleh petugas.** Masuk dengan akun petugas. Di *Check-in pasien*, tekan **Check-in** pada janji
   hari ini. Pasien menerima nomor antrean dan dokter menerima notifikasi *Pasien sudah check-in*.
   (Pada tanggal yang sama, jendela waktu check-in harus sudah dibuka.)
4. **Selesai dan resep.** Dokter memanggil dan menyelesaikan pasien, lalu menerbitkan resep dengan kotak
   teruskan tercentang. Pasien melihat nomor antrean obat di akun konsultasi. Akun apoteker menerima
   notifikasi *Resep baru masuk*.
5. **Pemeriksaan log.** Jika ada dokter yang tidak menerima notifikasi, cek `storage/logs/laravel.log` dan cari
   kata *belum memiliki akun login*.

## 6. Yang belum tercakup

- Notifikasi hanya ada di dalam aplikasi, belum lewat WhatsApp atau email.
- Petugas menerima notifikasi pemesanan baru dan pembatalan oleh pasien, dikirim ke semua akun berperan petugas
  lewat `KonsultasiService::beritahuPetugas()`. Jika belum ada akun petugas, peringatan dicatat di log.
- Daftar notifikasi staf menampilkan 100 notifikasi terbaru.

## 7. Cara scan QR pasien (untuk petugas)

1. Masuk ke Portal Staf dengan akun petugas, lalu tekan **Buka pemindai QR**.
2. Tekan **Nyalakan kamera**, lalu izinkan akses kamera di browser.
3. Minta pasien menunjukkan QR dari menu **Profil Saya** (QR pribadi) atau dari halaman janji (QR janji ini).
4. Arahkan kamera ke QR. Layar menampilkan *Check-in berhasil* beserta nomor antrean. Setiap QR yang sama
   diabaikan selama 5 detik supaya tidak tercatat dua kali.

Catatan:
- Browser hanya mengizinkan kamera di `http://127.0.0.1:8000` atau `localhost`, atau di alamat HTTPS.
  Jika membuka dari alamat IP lain (mis. `http://192.168.1.5:8000`), kamera tidak akan aktif.
- Pasien yang punya lebih dari satu janji hari itu tidak bisa di-check-in lewat QR pribadi. Gunakan kolom
  kode konsultasi di halaman petugas.
- Check-in dibuka 60 menit sebelum jadwal, sama seperti check-in mandiri pasien.

## 8. Pembaruan otomatis (tanpa muat ulang manual)

Halaman berikut mengecek perubahan data setiap **10 detik**:

| Halaman | Yang diperbarui otomatis |
|---|---|
| Dokter: Antrean hari ini | Pasien yang check-in, dipanggil, selesai, atau dibatalkan |
| Apoteker: Antrean apotek | Resep baru yang diteruskan, dan perubahan status obat |
| Petugas: Check-in pasien | Janji yang sudah di-check-in, dan ringkasan jumlah per status |
| Pasien: Akun dan konsultasi | Status janji, nomor antrean, dan resep |
| Semua halaman staf | Angka notifikasi di menu *Notifikasi* |

Cara kerjanya:
- Jika ada perubahan, halaman dimuat ulang sendiri agar data terbaru tampil.
- Jika kamu sedang mengisi kolom (mis. kolom tanggal atau catatan), halaman **tidak** dimuat ulang. Muncul tombol
  "Ada pembaruan. Ketuk untuk memuat ulang" di bawah layar. Isian kamu tidak akan hilang.
- Saat tab browser tidak sedang dibuka, pengecekan dijeda.

Catatan: pemindai QR tidak ikut diperbarui otomatis, supaya kamera tidak terganggu saat memindai.
