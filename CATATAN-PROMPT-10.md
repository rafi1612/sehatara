# Catatan Prompt 10: Unggah Foto Gagal (fileinfo)

## Penyebab
Error "Unable to guess the MIME type ... php_fileinfo extension" terjadi karena ekstensi PHP `fileinfo` tidak aktif di Laragon. Laravel memakai fileinfo untuk aturan `image`, `mimes`, dan `store()`. Kalau fileinfo mati, semua unggahan foto gagal dengan error 500.

## Yang sudah diperbaiki di kode
- `app/Support/Unggah.php` baru. Jenis gambar dibaca langsung dari isi file, tanpa fileinfo.
- Foto profil pasien, foto dokter, artikel, obat, kategori, logo, banner, metode bayar, dan ikon footer memakai helper ini.
- Pesan kesalahan menyebut ukuran file dan format yang diterima, misalnya: "Ukuran gambar maksimal 2 MB. File ini 3,4 MB. Kecilkan ukurannya lalu unggah lagi."

## Aktifkan fileinfo di Laragon (disarankan)
1. Buka `C:\laragon\bin\php\php-8.3.25-Win32-vs16-x64\php.ini` dengan Notepad.
2. Tekan Ctrl+F, cari `extension=fileinfo`.
3. Hapus tanda `;` di depan baris itu, lalu simpan.
4. Di Laragon klik **Stop All**, lalu **Start All**.
5. Cek di terminal Laragon: `php -m` lalu cari `fileinfo` di daftar.

Langkah ini tidak wajib setelah perbaikan kode, tetapi tetap disarankan karena beberapa fitur Laravel lain juga memakainya.

## Uji setelah perbaikan
- Profil pasien: ubah profil, unggah foto JPG, PNG, atau WEBP di bawah 2 MB.
- Admin > Tim Medis: ubah dokter, unggah foto, lalu simpan.
- Coba foto lebih dari 2 MB atau file PDF untuk melihat pesan kesalahannya.
