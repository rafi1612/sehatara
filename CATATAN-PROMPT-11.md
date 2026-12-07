# Catatan Prompt 11: Janji & Resep Disembunyikan Bisa Ditampilkan Kembali

## Yang berubah
- Janji Saya dan Resep Saya punya dua tab: **Daftar saya** dan **Disembunyikan (n)**.
- Di tab Disembunyikan, pilih satu atau banyak item, lalu klik **Tampilkan kembali**. Item kembali ke Daftar saya.
- Menyembunyikan hanya mengisi kolom `disembunyikan_pasien_at`. Data tidak dihapus, dan tetap dihitung untuk statistik klinik dan riwayat admin.

## Aturan
- Janji: hanya janji yang sudah selesai atau dibatalkan yang bisa disembunyikan. Janji aktif (terjadwal, check-in, sedang konsultasi) tidak bisa dipilih.
- Resep: hanya resep berstatus diambil yang bisa disembunyikan.
- Pasien hanya bisa mengubah janji dan resep miliknya sendiri.

## Rute baru
- `POST /akun/janji/tampilkan` (`akun.janji.tampilkan`)
- `POST /akun/resep-saya/tampilkan` (`akun.resep-saya.tampilkan`)

## Pengujian
1. Sembunyikan satu janji yang sudah selesai, lalu cek bahwa ia hilang dari Daftar saya dan muncul di tab Disembunyikan dengan label "Disembunyikan".
2. Pilih janji di tab Disembunyikan, klik Tampilkan kembali, lalu cek bahwa ia kembali ke Daftar saya.
3. Lakukan hal yang sama untuk resep yang sudah diambil.
