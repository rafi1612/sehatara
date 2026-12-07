# Pemisahan Portal: Pasien, Staf, dan Admin

Dokumen ini menjelaskan apa yang dipisah, cara memasangnya, dan cara mengujinya.

## 1. Masalah sebelum perubahan

Semua peran berjalan di satu host (`sehatku.test`) dan satu cookie sesi:

- **Satu sesi untuk semua tab.** Browser hanya punya satu cookie sesi per host. Jika admin masuk di tab kedua,
  `session()->regenerate()` mengganti sesi, dan tab pertama yang berisi pasien ikut berubah identitas.
  Keluar di satu tab juga memutus semua tab lain.
- **Menu lintas peran di situs publik.** `partials/header.blade.php` memakai `partials/menu-akun.blade.php`, yang
  menampilkan "Panel Admin" dan "Dasbor" staf di header yang dipakai semua peran.
- **Tidak ada pembatasan jaringan.** `/admin` dan `/staf` bisa dibuka dari alamat IP mana pun.
- **Tombol Keluar admin** (`layouts/admin.blade.php`) memakai rute `logout` publik. Setelah host dipisah, rute itu
  tidak lagi ada di host admin, sehingga admin tidak bisa keluar. Sudah diperbaiki (lihat bagian 3).

## 2. Hasil akhir

| Portal | Host (contoh) | Siapa | Path | Pembatasan IP | Sesi |
|---|---|---|---|---|---|
| Publik | `sehatku.test` | Tamu dan pasien | `/`, `/masuk`, `/daftar`, `/akun`, `/konsultasi`, `/antrean/layar`, `/checkin/{token}` | Tidak | Cookie sendiri |
| Staf | `staf.sehatku.test` | Dokter dan apoteker | `/staf/masuk`, `/staf/dokter`, `/staf/apoteker` | `SEHATKU_IZIN_IP_STAF` | Cookie sendiri |
| Admin | `admin.sehatku.test` | Admin | `/admin/masuk`, `/admin` | `SEHATKU_IZIN_IP_ADMIN` | Cookie sendiri |

Setiap host punya cookie sesi sendiri, karena cookie tidak dibagikan antar host selama `SESSION_DOMAIN` kosong.
Akibatnya, Anda bisa membuka tiga tab dan masuk sebagai pasien, dokter, dan admin **bersamaan**, tanpa saling mengganggu.

Perilaku lintas host:

- `/admin` di host publik menghasilkan 404 (portal tidak ada di sana).
- Tamu yang membuka `/admin` di host admin diarahkan ke `/admin/masuk` di host admin.
- Halaman masuk pasien punya tautan "Masuk di Portal Staf" yang mengarah ke host staf.
- Header situs publik hanya menampilkan menu akun untuk pasien.
- QR check-in di layar loket admin tetap menunjuk ke host publik (`/checkin/{token}`), karena rute itu didaftarkan
  di grup publik dan `route()` otomatis membuat URL ke host tersebut.

## 3. Berkas yang berubah

| Berkas | Perubahan |
|---|---|
| `config/sehatku.php` | Blok baru `portal`: host tiap portal dan daftar IP yang diizinkan. |
| `app/Http/Middleware/EnsureIzinJaringan.php` | **Baru.** Membatasi portal ke IP atau CIDR tertentu. |
| `bootstrap/app.php` | Alias middleware `jaringan`. |
| `routes/web.php` | Rute dibungkus tiga grup portal (`publik`, `staf`, `admin`). Nama rute tidak berubah. Ditambah `staf.root`, `admin.root`, dan `admin.keluar`. |
| `app/Http/Controllers/AuthController.php` | Metode baru `logoutAdmin` (hanya mengakhiri sesi admin). |
| `resources/views/layouts/admin.blade.php` | Tombol Keluar memakai `admin.keluar`. |
| `resources/views/partials/header.blade.php` | Menu akun hanya untuk pasien. |
| `resources/views/auth/masuk.blade.php` | Tautan ke Portal Staf. |
| `phpunit.xml` | Variabel host dikosongkan agar test lama tetap berjalan dalam mode satu host. |
| `.env.example` | Variabel baru, dengan `SESSION_DOMAIN` wajib kosong. |
| `tests/Feature/PemisahanPortalTest.php` | **Baru.** 10 test untuk pemisahan host dan pembatasan IP. |

Berkas lain tidak diubah, termasuk controller, model, dan view panel dokter, apoteker, dan admin.

## 4. Mode konfigurasi

**A. Satu host (perilaku lama).** Biarkan semua variabel `SEHATKU_HOST_*` kosong. Tidak ada pembatasan host.

**B. Tiga subdomain (disarankan, lokal dan produksi).** Isi `.env`:

```
APP_URL=http://sehatku.test
SEHATKU_HOST_PUBLIK=sehatku.test
SEHATKU_HOST_STAF=staf.sehatku.test
SEHATKU_HOST_ADMIN=admin.sehatku.test
SEHATKU_IZIN_IP_STAF=
SEHATKU_IZIN_IP_ADMIN=
SESSION_DOMAIN=
```

**C. Tiga subdomain dengan pembatasan jaringan.** Sama seperti B, dengan daftar IP:

```
SEHATKU_IZIN_IP_STAF=192.168.10.0/24
SEHATKU_IZIN_IP_ADMIN=10.0.0.0/24
```

Setelah mengubah `.env`, jalankan:

```
php artisan optimize:clear
php artisan route:list --path=admin
```

Kolom **Domain** di `route:list` harus menampilkan `admin.sehatku.test` untuk rute admin, `staf.sehatku.test` untuk rute staf, dan `sehatku.test` untuk rute publik.

## 5. Pasang di lokal (Laragon, Windows)

1. Tambahkan baris berikut ke `C:\Windows\System32\drivers\etc\hosts` (buka Notepad sebagai Administrator):

   ```
   127.0.0.1 sehatku.test
   127.0.0.1 staf.sehatku.test
   127.0.0.1 admin.sehatku.test
   ```

2. Pastikan ketiga host mengarah ke folder `sehatku4\public` yang sama. Di Laragon, vhost biasanya dibuat otomatis
   untuk `sehatku.test`. Tambahkan alias pada file konfigurasi vhost tersebut (cari file `.conf` yang memuat
   `DocumentRoot` folder `sehatku4\public`, biasanya di `C:\laragon\etc\apache2\sites-enabled`):

   ```
   ServerAlias staf.sehatku.test admin.sehatku.test
   ```

   Lalu restart Apache dari Laragon. Jika nama file atau struktur berbeda di versi Laragon Anda, tujuannya sama:
   ketiga host melayani folder `public` yang sama.

3. Isi `.env` (mode B), lalu jalankan `php artisan optimize:clear`.
4. Buka `http://admin.sehatku.test/admin/masuk`. Jika muncul 404 atau halaman Laragon, periksa langkah 1 dan 2.

## 6. Pasang di produksi (Nginx)

Ketiga server block memakai root yang sama. Pembatasan IP dilakukan di level web server sebagai lapis pertama,
dan di aplikasi sebagai lapis kedua.

```nginx
# Publik dan pasien
server {
    listen 443 ssl http2;
    server_name sehatku.example.com;
    root /var/www/sehatku4/public;
    index index.php;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;   # sesuaikan versi PHP
    }
}

# Staf: hanya dari jaringan klinik
server {
    listen 443 ssl http2;
    server_name staf.sehatku.example.com;
    root /var/www/sehatku4/public;
    index index.php;
    allow 192.168.10.0/24;
    deny all;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
}

# Admin: hanya dari jaringan internal atau VPN, dan hanya lewat IP internal server
server {
    listen 10.0.0.10:443 ssl http2;   # IP internal, bukan IP publik
    server_name admin.sehatku.example.com;
    root /var/www/sehatku4/public;
    index index.php;
    allow 10.0.0.0/24;
    deny all;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
}
```

Catatan produksi:

- **Sertifikat:** gunakan sertifikat wildcard `*.sehatku.example.com`, atau sertifikat terpisah per host.
- **DNS:** `admin.` sebaiknya hanya diselesaikan di DNS internal, sehingga tidak terlihat dari internet.
- **Cookie:** saat HTTPS, isi `SESSION_SECURE_COOKIE=true` di `.env`.
- **Di belakang reverse proxy atau load balancer:** `$request->ip()` akan berisi IP proxy, bukan IP klien.
  Pembatasan `SEHATKU_IZIN_IP_*` jadi salah sasaran. Konfigurasikan trusted proxy sesuai dokumentasi Laravel
  sebelum memakai pembatasan di aplikasi.
- **Database:** ketiga portal masih memakai satu database. Pemisahan database butuh perubahan tersendiri
  (akun database terbatas per portal) dan belum termasuk di sini.

## 7. Uji manual (wajib)

Buka tiga tab di satu browser:

1. **Tab 1, pasien:** `http://sehatku.test/masuk`, masuk sebagai pasien, lalu buka `/akun`. Pastikan menu akun di header tampil.
2. **Tab 2, dokter:** `http://staf.sehatku.test/staf/masuk`, masuk sebagai dokter, lalu buka `/staf/dokter`.
   Pastikan Tab 1 masih sebagai pasien (muat ulang untuk memastikan).
3. **Tab 3, admin:** `http://admin.sehatku.test/admin/masuk`, masuk sebagai admin, lalu buka `/admin`.
   Pastikan Tab 1 dan Tab 2 masih sesuai peran masing-masing.
4. **Keluar di Tab 3:** tombol Keluar di panel admin harus mengembalikan Tab 3 ke halaman masuk admin.
   Tab 1 dan Tab 2 harus tetap masuk.
5. **Keluar di Tab 2:** hanya dokter yang keluar. Tab 1 tetap masuk.
6. **Uji salah portal:**
   - `http://sehatku.test/admin` dan `http://sehatku.test/staf/masuk` harus 404.
   - Akun pasien di `staf.sehatku.test/staf/masuk` harus ditolak dengan pesan "Email atau kata sandi salah".
   - Akun dokter di `sehatku.test/masuk` juga harus ditolak.
7. **QR check-in:** di `admin.sehatku.test/admin/operasional/qr`, pindai QR dengan HP yang sudah masuk sebagai pasien.
   Pastikan URL pada QR menunjuk ke `sehatku.test/checkin/...`, lalu check-in berhasil.
8. **Layar antrean:** buka `sehatku.test/antrean/layar` di layar lain dan pastikan nomor berubah setelah dipanggil dari panel dokter.
9. **Pembatasan IP (mode C):** isi `SEHATKU_IZIN_IP_ADMIN` dengan rentang yang tidak mencakup perangkat Anda.
   Buka `admin.sehatku.test` harus mendapat 403. Kembalikan ke rentang yang benar, lalu ulangi.

## 8. Verifikasi yang sudah dan belum dilakukan

Sudah dilakukan:

- Keseimbangan kurung dan blade pada semua berkas PHP dan blade yang diubah.
- Semua 106 nama rute lama tetap ada. Yang bertambah: `staf.root`, `admin.root`, `admin.keluar`.
- `phpunit.xml` tetap well-formed.
- Pencarian path relatif yang hardcoded di JavaScript dan view. Tidak ditemukan.

**Belum dilakukan:** lingkungan pembuatan tidak memiliki PHP, sehingga `php artisan test` dan `php artisan route:list`
**belum dijalankan**. Jalankan keduanya sebelum dipakai:

```
php artisan optimize:clear
php artisan test
php artisan test --filter=PemisahanPortalTest
php artisan route:list --path=admin
```

Jika ada test yang gagal, kirimkan outputnya.

## 9. Batasan dan langkah lanjutan

- Pembatasan IP di aplikasi menggunakan `REMOTE_ADDR`. Di balik proxy, konfigurasikan trusted proxy lebih dulu.
- Pemisahan database, audit log per portal, dan autentikasi dua faktor untuk admin tidak termasuk di sini.
- Jika ingin admin di server terpisah, pastikan kedua server memakai database dan folder sesi yang sama.
  Jika tidak, sesi tidak akan terbaca lintas server.
