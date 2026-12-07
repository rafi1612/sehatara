# Prompt 3: Tagihan obat, pembayaran online, dasbor langsung + PDF, masuk Google, lupa kata sandi

Zip ini berisi proyek lengkap. Salin isi folder `sehatku4/` ke proyek Anda (pilih "Replace").
Berkas `.env` tidak disentuh.

## Pasang

    php artisan migrate
    php artisan optimize:clear
    php artisan view:clear
    php artisan test

Tidak ada paket Composer baru, jadi `composer install` tidak wajib dijalankan ulang.

Migrasi baru:
- `2026_11_23_000003_pembayaran_obat_dan_online` (tagihan obat, kolom pembayaran online, harga per obat)
- `2026_11_23_000004_google_dan_reset_sandi` (kolom `google_id`, tabel `password_reset_tokens`)

## 1. Alur pembayaran (baru)

Satu konsultasi sekarang bisa punya dua tagihan:

1. **Tarif konsultasi** (tarif dokter) muncul setelah dokter menandai konsultasi selesai. Pasien bisa bayar online, tunai, atau transfer.
2. Dokter menerbitkan resep dan meneruskannya ke apotek.
3. **Apoteker** membuka **Atur harga** dari antrean apotek. Harga satuan setiap obat diisi, dengan biaya layanan dan diskon opsional. Total menjadi **tagihan obat**. Harga bisa diubah selama belum lunas. Jika pasien sedang membayar online, transaksi itu dibatalkan lebih dulu.
4. Pasien melunasi tagihan obat. Setelah lunas:
   - apoteker baru bisa menekan "Mulai siapkan" (dicek di server, bukan hanya di tombol);
   - pasien bisa melihat dan mencetak resep.
   Sebelum lunas, halaman resep pasien terkunci dan cetak ditolak (403).
5. **Pembayaran online** lewat Midtrans Snap: VA bank, QRIS, e-wallet, kartu, dan gerai ritel. Status lunas datang otomatis dari notifikasi Midtrans. Tombol "Periksa status" dan saat pasien kembali dari halaman pembayaran juga memeriksa langsung ke Midtrans.
6. **Tunai** dan **transfer bank** tetap tersedia. Petugas loket menandai lunas dari menu Check-in & pembayaran.

## 2. Pengaturan .env (opsional, semuanya mati secara bawaan)

| Variabel | Fungsi |
|---|---|
| `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY` | Kunci API Midtrans. Kosong = pembayaran online nonaktif. |
| `MIDTRANS_IS_PRODUCTION` | `false` untuk sandbox (bawaan), `true` untuk produksi. |
| `MIDTRANS_METODE` | Opsional. Metode yang tampil, dipisah koma (mis. `credit_card,bca_va,gopay,qris,cstore`). Kosong = semua metode aktif. |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` | Kredensial OAuth Google. Kosong = tombol Google disembunyikan. |
| `GOOGLE_REDIRECT_URI` | Opsional. Kosong = `/masuk/google/kembali` pada host aplikasi. |
| `MAIL_MAILER` dan `MAIL_*` | Pengiriman email lupa kata sandi. Bawaan `log`: tautan dicatat di `storage/logs/laravel.log`. |

Contoh lengkap ada di `.env.example`.

## 3. Midtrans

1. Buat akun Midtrans dan ambil Server Key dan Client Key (mulai dari sandbox).
2. Di dashboard Midtrans, isi **Payment Notification URL**: `https://DOMAIN-ANDA/pembayaran/notifikasi`.
3. Notifikasi ditolak (403) bila tanda tangan SHA512 tidak cocok. Rute ini dikecualikan dari CSRF di `bootstrap/app.php`.
4. Nominal notifikasi harus sama dengan tagihan. Jika tidak, status tidak diubah dan dicatat di log.

## 4. Masuk dengan Google

1. Google Cloud Console > APIs & Services > Credentials > OAuth client ID (Web application).
2. Authorized redirect URI: `https://DOMAIN-ANDA/masuk/google/kembali`. Untuk lokal: `http://sehatku.test/masuk/google/kembali`.
3. Aturan:
   - Hanya akun pasien yang bisa memakai Google. Akun staf dan admin ditolak.
   - Email Google harus sudah diverifikasi.
   - Akun pasien lama dengan email yang sama ditautkan otomatis.
   - Akun Google baru dibuat sebagai pasien. Pasien diarahkan melengkapi tanggal lahir dan jenis kelamin di Profil Saya.
4. Hubungkan dan lepas akun Google ada di **Profil Saya > Akun Google**.

## 5. Lupa kata sandi

- Tautan "Lupa kata sandi?" ada di halaman masuk pasien. Halaman lupa kata sandi dan atur ulang memakai gaya yang sama.
- Hanya akun pasien yang menerima tautan. Balasannya selalu sama, terdaftar atau tidak.
- Tautan berlaku 60 menit. Setelah kata sandi diganti, sesi di perangkat lain keluar.
- Akun yang hanya masuk dengan Google bisa membuat kata sandi lewat fitur ini.

## 6. Dasbor: pembaruan langsung dan PDF

- Dasbor memeriksa data setiap **3 detik** (sebelumnya 5 detik). Angka yang berubah disorot sebentar. Grafik tanpa data menampilkan keterangan, bukan area kosong.
- Ini pembaruan berkala, bukan push. Selisih maksimal sekitar 3 detik. Cara ini sama dengan halaman lain di SehatKu dan tidak memerlukan server WebSocket.
- Tombol **Simpan sebagai PDF** membuka laporan siap cetak: ringkasan, grafik, dan tabel rincian untuk setiap bagian. Di dialog cetak, pilih "Simpan sebagai PDF".

## 7. Berkas yang berubah

Baru:
- Migrasi: `2026_11_23_000003_pembayaran_obat_dan_online`, `2026_11_23_000004_google_dan_reset_sandi`
- Layanan: `app/Services/MidtransGateway.php`
- Kontroler: `GoogleAuthController`, `PasswordResetController`
- Provider: `AppServiceProvider` (email lupa kata sandi)
- Tampilan: `partials/tagihan-satu`, `apoteker/harga`, `auth/lupa-sandi`, `auth/reset-sandi`, `admin/dasbor-laporan`
- Test: `tests/Feature/TagihanObatTest.php`

Diubah (ringkas):
- Model: `Pembayaran`, `Resep`, `ResepObat`, `Konsultasi` (relasi `pembayaran`), `User` (`google_id`)
- Layanan: `PembayaranService`, `ResepService` (harga, gerbang lunas), `PembaruanStatus`
- Kontroler: `PembayaranController`, `PanelApotekerController`, `AkunController`, `PetugasController`, `Admin/DashboardController`
- Tampilan: `partials/kartu-pembayaran`, `akun/resep`, `akun/konsultasi`, `akun/index`, `apoteker/index`, `petugas/index`, `auth/masuk`, `auth/daftar`, `admin/dashboard`, `admin/tampilan/edit` (catatan status Midtrans)
- Konfigurasi: `config/services.php`, `routes/web.php`, `bootstrap/app.php`, `.env.example`
- CSS: blok baru di akhir `public/css/elegan.css` (bagian 11)
- Test: `AlurKonsultasiTest` (alur apotek kini butuh harga dan pelunasan), `LayarQrCetakTest` (cetak pasien setelah lunas)

## 8. Uji manual

1. **Tagihan konsultasi**: selesaikan konsultasi berbiaya. Di halaman janji pasien muncul tagihan dengan tombol Bayar online dan pilihan tunai atau transfer.
2. **Atur harga**: masuk sebagai dokter, terbitkan resep dengan "teruskan ke apotek". Masuk sebagai apoteker, buka Atur harga, isi harga, dan lihat total berubah saat mengetik.
3. **Gerbang resep**: sebelum lunas, "Mulai siapkan" tidak tersedia. Pasien tidak bisa mencetak resep (buka `/akun/resep/{id}/cetak`, hasilnya 403).
4. **Bayar online (sandbox)**: klik Bayar online, selesaikan pembayaran di Midtrans, lalu kembali ke halaman janji. Status harus berubah menjadi Lunas (lewat pemeriksaan langsung atau notifikasi).
5. **Tunai**: pilih tunai, lalu masuk sebagai petugas dan tandai lunas di Check-in & pembayaran.
6. **Ubah harga setelah pasien memulai pembayaran online**: harga bisa disimpan, dan transaksi Midtrans sebelumnya dibatalkan.
7. **Google**: masuk dengan Google dengan akun baru (harus diarahkan ke Profil Saya) dan akun pasien lama (langsung masuk). Coba juga dengan email akun staf (harus ditolak).
8. **Lupa kata sandi**: masukkan email pasien, lalu cek `storage/logs/laravel.log` (mode log) atau kotak masuk. Atur kata sandi baru, lalu masuk.
9. **Dasbor**: buka dasbor, buat kunjungan baru dari halaman lain, dan lihat angka berubah dalam sekitar 3 detik. Klik Simpan sebagai PDF dan pastikan grafik serta tabel tampil di pratinjau cetak.
10. Coba di HP (layar sempit) dan mode gelap.

## 9. Yang belum diverifikasi (penting)

- Lingkungan tempat perubahan ini dibuat tidak punya PHP dan tidak bisa mengakses internet. **`php artisan test` belum dijalankan.** Jalankan dulu, dan periksa `TagihanObatTest`, `AlurKonsultasiTest`, dan `LayarQrCetakTest`.
- Integrasi Midtrans dan Google belum diuji dengan kunci sungguhan. Uji di sandbox sebelum produksi.
- Keputusan desain yang perlu dikonfirmasi:
  - Dua tagihan terpisah (konsultasi dan obat), bukan satu pembayaran gabungan.
  - Resep terkunci sampai tagihan obat lunas, termasuk cetak.
  - Melepas Google tidak meminta kata sandi. Pasien diarahkan memakai "Lupa kata sandi" bila belum pernah membuat kata sandi.
