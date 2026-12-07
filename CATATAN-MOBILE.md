# Perbaikan tampilan ponsel

## Akar masalah
Di layar HP halaman bisa digeser ke samping (lebar halaman 745px di layar 390px). Penyebabnya `.sx-page`
memakai `align-items:start`, sehingga kolom bawah (layanan, artikel, tim medis) melebar mengikuti isinya.

## Berkas
Baru: `public/css/mobile.css` (hanya aktif di layar kecil; desktop tidak berubah).
Diubah: `layouts/app.blade.php` (tautan CSS dan navigasi bawah), `partials/header.blade.php`,
`partials/bottom-nav.blade.php` (ditulis ulang), `home.blade.php` (geser jari di sorotan).

## Yang berubah di HP
- Tidak ada lagi geser samping; satu lapis gutter 16px (sebelumnya dobel).
- Header: baris atas hanya merek, notifikasi, akun, menu. "Aa" dan mode gelap pindah ke dalam menu.
  Header bersembunyi saat menggulir turun dan muncul saat menggulir naik.
- Menu: baris besar berikon, ada latar redup, menutup saat mengetuk di luar, menekan Esc, atau memilih tautan.
- Sorotan: tinggi mengikuti isi, teks tidak lagi bertumpuk saat berganti slide, bisa digeser dengan jari.
- Layanan Utama: 3 kolom. Artikel dan Tim Medis: geser mendatar dengan kartu berikutnya terlihat sebagian.
- Halaman daftar (artikel, resep, obat): kartu jadi baris ringkas; chip filter satu baris yang bisa digeser.
- Navigasi bawah: Beranda, Dokter, Cek, Artikel, Akun (Masuk bila belum login). Menyingkir saat papan ketik terbuka.
- Isian formulir 16px (mencegah zoom otomatis di iPhone), target sentuh minimal 44px.
- Mode huruf besar punya aturan sendiri di HP.

## Cara pasang
Timpa berkas di folder proyek, lalu jalankan `php artisan view:clear`. Tidak ada migrasi.

## Belum disentuh
Layout admin, staf, dan halaman masuk/daftar (`layouts/admin`, `layouts/staf`, `layouts/auth`).
