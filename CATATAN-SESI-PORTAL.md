# Sesi Terpisah per Portal (Mode Satu Host)

## Masalah

Di mode satu host (semua portal di `127.0.0.1:8000` atau `sehatku.test`), pasien, dokter, petugas, dan admin
memakai cookie sesi yang sama: `sehatku-session` dengan path `/`. Akibatnya, login di satu tab menggantikan
sesi di tab lain. Contoh: dokter sudah masuk, lalu pasien login di tab lain. Saat dokter menekan **Buka detail**,
halaman itu menerima sesi pasien dan menolaknya dengan pesan *"Halaman itu tidak tersedia untuk akun Anda."*

## Perbaikan

`app/Http/Middleware/SesiPerPortal.php` memberi setiap portal cookie sesinya sendiri:

| Portal | Cookie | Path | Dipakai untuk |
|---|---|---|---|
| Pasien | `sehatku-session` | `/` | Situs umum, akun pasien |
| Staf (dokter, apoteker, petugas) | `sehatku-staf-session` | `/staf` | Portal Staf |
| Admin | `sehatku-admin-session` | `/admin` | Panel admin |

Middleware ini didaftarkan di awal grup `web` (`bootstrap/app.php`), sehingga berjalan sebelum sesi dimulai.

## Cara uji

1. Buka `http://127.0.0.1:8000/masuk` di tab pertama, masuk sebagai pasien.
2. Buka `http://127.0.0.1:8000/staf/masuk` di tab kedua, masuk sebagai dokter.
3. Kembali ke tab dokter, buka **Buka detail** pada janji. Halaman harus tampil.
4. Di tab pasien, halaman akun tetap terbuka sebagai pasien.
5. Keluar dari Portal Staf tidak mengeluarkan pasien, dan sebaliknya.

## Catatan

- Setelah perbaikan ini, semua pengguna harus masuk ulang sekali karena cookie lama tidak lagi dibaca.
- `SESSION_DOMAIN` harus tetap kosong. Jika diisi, cookie dibagikan antar host dan perbaikan ini tidak berlaku.
- Mode tiga subdomain (lihat `CATATAN-PEMISAHAN-PORTAL.md`) tetap berfungsi. Cookie per host sudah terpisah,
  dan cookie per path di dalamnya tidak mengganggu.
