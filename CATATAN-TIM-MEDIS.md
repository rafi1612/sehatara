# Panduan Tim Medis untuk Admin

## 1. Tombol Ubah tidak bisa dibuka dan muncul "Halaman ini hanya untuk admin"

Penyebabnya adalah sesi login. Panel Admin hanya bisa dibuka oleh akun admin yang masuk lewat
**Masuk Admin** (`/admin/masuk`). Jika di browser yang sama Anda masih masuk sebagai pasien, atau sesi admin
sudah berakhir, tombol Ubah akan menolak dan mengarahkan Anda ke halaman Masuk Admin.

Cara memperbaiki:

1. Buka `http://127.0.0.1:8000/admin/masuk`.
2. Masuk dengan email dan kata sandi akun admin.
3. Buka menu **Tim Medis**, lalu tekan **Ubah** pada dokter yang diinginkan.

Jika halaman Masuk Admin menampilkan pesan merah "Anda sedang masuk sebagai Pasien", itu berarti akun yang
Anda pakai bukan admin. Keluar dari akun itu, lalu masuk dengan akun admin.

## 2. Arti setiap kolom di daftar Tim Medis

| Kolom | Arti |
|---|---|
| **Foto** | Foto dokter, atau ikon cadangan bila foto belum diunggah. |
| **Nama** | Nama lengkap dan keterangan spesialis yang tampil di kartu dokter. |
| **Bidang** | Bidang dokter, misalnya Dokter Umum atau Saraf & Otak. Di bawahnya ada jenis dokternya. |
| **Akun login** | Email untuk masuk ke Portal Staf. Jika tertulis "Belum ada akun", dokter tidak akan menerima notifikasi pemesanan dan check-in. |
| **Praktik konsultasi** | *Membuka praktik*: tampil dan bisa dipesan pasien. *Tidak membuka praktik*: tersimpan, tetapi tidak bisa dipesan. |
| **Aksi** | *Ubah* untuk mengedit. *Hapus* untuk menghapus dokter beserta akun loginnya. |

## 3. Profil apoteker di daftar Tim Medis

Profil apoteker (keterangan spesialis berisi kata "apoteker") bisa tampil di Tim Medis, tetapi:

- Selalu ditandai *Tidak bisa dipesan*.
- Tidak perlu akun di form ini. Akun apoteker dibuat di menu **Pengguna**, lalu peran diubah menjadi **Apoteker**.

## 4. Menambah atau mengubah dokter

**Tambah dokter:** tekan **+ Tambah dokter**. Isi nama, keterangan spesialis, bidang, dan durasi per konsultasi.
Isi juga email dan kata sandi akun jika dokter perlu masuk ke Portal Staf. Dokter baru otomatis mendapat jadwal
Senin sampai Jumat pukul 09.00 sampai 12.00. Dokter dapat mengubahnya sendiri di panelnya.

**Ubah dokter:** tekan **Ubah**. Semua kolom bisa diubah.

- *Membuka praktik konsultasi*: centang agar dokter bisa dipesan. Hilangkan centang untuk menutup pemesanan
  tanpa menghapus dokter.
- *Kata sandi akun*: kosongkan jika tidak ingin mengubahnya.
- *Bidang spesialis baru*: isi hanya jika bidangnya belum ada di daftar. Bidang baru langsung dipakai dokter ini.

## 5. Dokter yang belum punya akun

Dokter tanpa akun tetap bisa tampil dan dipesan pasien, tetapi tidak menerima notifikasi pemesanan, pembatalan,
dan check-in. Untuk membuat akunnya:

1. Tekan **Ubah** pada dokter tersebut.
2. Isi **Email akun** dan **Kata sandi** (minimal 8 karakter).
3. Tekan **Simpan**.

Setelah itu dokter bisa masuk di Portal Staf dengan email dan kata sandi tersebut.
