# Catatan Prompt 7: Pesan Validasi Formulir

## Apa yang berubah
- Tanda peringatan bawaan browser ("Please fill out this field") tidak lagi tampil. Pesan spesifik muncul di bawah kolom yang bermasalah, dengan gaya yang sama dengan pesan dari server.
- Pesan dari server (Laravel) memakai bahasa Indonesia yang spesifik. File: `lang/id/validation.php`.
- Skrip klien: `public/js/validasi.js`. Dimuat di layout app, auth, staf, dan admin.

## Contoh pesan
- Email kosong: "Email belum diisi. Masukkan alamat email yang aktif, misalnya nama@email.com."
- Email salah format: "Format email belum benar. Contoh: nama@email.com."
- Kata sandi kosong: "Kata sandi belum diisi. Masukkan kata sandi Anda."
- Kata sandi kurang dari 8 karakter: "Kata sandi minimal 8 karakter. Saat ini 5 karakter."
- Pilihan kosong: "Pilih kota dari daftar terlebih dahulu."

## Cara menambah pesan untuk kolom baru
1. Tambahkan nama kolom ke `attributes` di `lang/id/validation.php`.
2. Untuk pesan khusus, tambahkan di `custom` dengan format `'nama_kolom' => ['required' => '...']`.
3. Di formulir HTML, beri `<label for="id">` yang jelas. Teks label itulah yang dipakai sebagai nama kolom di pesan browser.
4. Untuk pesan kustom di sisi klien, tambahkan atribut `data-pesan` (pola tidak cocok) atau `data-galat`.
5. Untuk dua kolom yang harus sama (contoh konfirmasi kata sandi), tambahkan `data-cocok="#id_kolom_asal"`.

## Catatan
- Kolom tersembunyi yang wajib diisi akan menampilkan pesan di bagian atas formulir, agar tidak diam-diam menghalangi pengiriman.
