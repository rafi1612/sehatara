<?php

return [
    'banner' => [
        'text' => 'Kenali gejala depresi setelah melahirkan sejak dini.',
        'link_text' => 'Baca selengkapnya',
        'link' => '/cari?q=depresi',
    ],

    // Topik edukasi. "tags" mencocokkan kolom tag pada artikel.
    // "kelompok" membatasi topik ke kelompok usia tertentu (kosong = semua usia).
    'topik' => [
        ['slug' => 'anak', 'ikon' => 'users', 'nama' => 'Anak & Balita', 'tags' => ['Penyakit pada Anak', 'Imunisasi'], 'kelompok' => ['anak']],
        ['slug' => 'infeksi', 'ikon' => 'shield', 'nama' => 'Flu & Infeksi', 'tags' => ['Flu']],
        ['slug' => 'kebugaran', 'ikon' => 'activity', 'nama' => 'Kebugaran', 'tags' => ['Kebugaran']],
        ['slug' => 'gaya-hidup', 'ikon' => 'leaf', 'nama' => 'Gaya Hidup', 'tags' => ['Gaya Hidup']],
        ['slug' => 'mental', 'ikon' => 'smile', 'nama' => 'Kesehatan Mental', 'tags' => ['Mental']],
    ],

    // Menu cepat di beranda.
    'menu' => [
        ['ikon' => 'book', 'nama' => 'Kategori', 'url' => '/artikel'],
        ['ikon' => 'apple', 'nama' => 'Makanan Sehat', 'url' => '/resep'],
        ['ikon' => 'pill', 'nama' => 'Resep Obat', 'url' => '/obat'],
        ['ikon' => 'stethoscope', 'nama' => 'Cek Kesehatan', 'url' => '/cek-kesehatan'],
        ['ikon' => 'user', 'nama' => 'Tim Medis', 'url' => '/#tim'],
        ['ikon' => 'alert', 'nama' => 'Cek Gejala', 'url' => '/cek-gejala'],
        ['ikon' => 'activity', 'nama' => 'Kalkulator BMI', 'url' => '/cek-kesehatan#imt'],
        ['ikon' => 'flame', 'nama' => 'Kebutuhan Kalori', 'url' => '/cek-kesehatan#kalori'],
        ['ikon' => 'droplet', 'nama' => 'Risiko Diabetes', 'url' => '/cek-kesehatan#diabetes'],
        ['ikon' => 'leaf', 'nama' => 'Saran Olahraga', 'url' => '/saran#olahraga'],
        ['ikon' => 'pill', 'nama' => 'Saran Obat', 'url' => '/saran#obat'],
        ['ikon' => 'gamepad', 'nama' => 'Games Kesehatan', 'url' => '/permainan'],
        ['ikon' => 'file', 'nama' => 'Cari Jurnal', 'url' => '/jurnal'],
        ['ikon' => 'play', 'nama' => 'Video Edukasi', 'url' => '/video'],
    ],

    'komitmen' => [
        ['ikon' => 'flask', 'judul' => 'Sumber berbasis riset', 'ket' => 'Rujukan studi kredibel'],
        ['ikon' => 'stethoscope', 'judul' => 'Ditinjau tenaga medis', 'ket' => 'Dicek sebelum terbit'],
        ['ikon' => 'refresh', 'judul' => 'Diperbarui berkala', 'ket' => 'Selalu mutakhir'],
        ['ikon' => 'shieldcheck', 'judul' => 'Bebas promosi', 'ket' => 'Tanpa iklan produk'],
    ],

    // ===== Cek Gejala: edukatif, bukan diagnosis =====
    // "bahaya" = gejala yang langsung diminta segera ditangani.
    'gejala' => [
        'demam' => ['label' => 'Demam', 'bahaya' => false],
        'batuk' => ['label' => 'Batuk', 'bahaya' => false],
        'pilek' => ['label' => 'Pilek atau hidung tersumbat', 'bahaya' => false],
        'sakit_tenggorokan' => ['label' => 'Sakit tenggorokan', 'bahaya' => false],
        'sakit_kepala' => ['label' => 'Sakit kepala', 'bahaya' => false],
        'badan_pegal' => ['label' => 'Badan pegal atau nyeri otot', 'bahaya' => false],
        'ruam' => ['label' => 'Ruam atau bintik merah di kulit', 'bahaya' => false],
        'diare' => ['label' => 'Diare', 'bahaya' => false],
        'mual_muntah' => ['label' => 'Mual atau muntah', 'bahaya' => false],
        'nyeri_perut' => ['label' => 'Nyeri atau kembung di perut', 'bahaya' => false],
        'nyeri_ulu_hati' => ['label' => 'Perih di ulu hati atau rasa panas di dada', 'bahaya' => false],
        'pucat' => ['label' => 'Wajah atau kulit pucat', 'bahaya' => false],
        'lemas' => ['label' => 'Lemas atau mudah lelah', 'bahaya' => false],
        'pusing' => ['label' => 'Pusing', 'bahaya' => false],
        'haus_kencing' => ['label' => 'Sering haus dan sering buang air kecil', 'bahaya' => false],
        'mata_merah' => ['label' => 'Mata merah', 'bahaya' => false],
        'sesak_napas' => ['label' => 'Sesak napas', 'bahaya' => true],
        'nyeri_dada' => ['label' => 'Nyeri dada', 'bahaya' => true],
        'perdarahan' => ['label' => 'Perdarahan (gusi, hidung, atau bintik perdarahan)', 'bahaya' => true],
    ],

    // urgensi: biasa | segera | darurat
    'kondisi' => [
        'flu' => ['nama' => 'Flu (infeksi virus saluran napas)', 'kelompok' => ['anak', 'dewasa', 'lansia'], 'urgensi' => 'biasa',
            'gejala' => ['demam', 'batuk', 'pilek', 'sakit_kepala', 'badan_pegal'],
            'saran' => 'Istirahat cukup dan minum banyak. Periksakan diri jika gejala berat, berlangsung lebih dari 3 hari, atau pada kelompok rentan.'],
        'pilek' => ['nama' => 'Pilek biasa', 'kelompok' => ['anak', 'dewasa', 'lansia'], 'urgensi' => 'biasa',
            'gejala' => ['pilek', 'sakit_tenggorokan', 'batuk'],
            'saran' => 'Biasanya membaik sendiri dalam 1 hingga 2 minggu. Jaga cairan dan istirahat.'],
        'radang_tenggorokan' => ['nama' => 'Radang tenggorokan', 'kelompok' => ['anak', 'dewasa', 'lansia'], 'urgensi' => 'biasa',
            'gejala' => ['sakit_tenggorokan', 'demam', 'batuk'],
            'saran' => 'Sering disebabkan virus. Periksakan diri jika sulit menelan, ada bercak putih di tenggorokan, atau demam lebih dari 3 hari.'],
        'dbd' => ['nama' => 'Demam berdarah dengue (DBD)', 'kelompok' => ['anak', 'dewasa', 'lansia'], 'urgensi' => 'segera',
            'gejala' => ['demam', 'ruam', 'badan_pegal', 'sakit_kepala', 'mual_muntah', 'perdarahan'],
            'saran' => 'Demam tinggi disertai nyeri otot atau bintik merah perlu diperiksa segera. Jangan menunda, dan jangan minum obat antinyeri tanpa saran dokter.'],
        'diare' => ['nama' => 'Diare atau infeksi lambung', 'kelompok' => ['anak', 'dewasa', 'lansia'], 'urgensi' => 'biasa',
            'gejala' => ['diare', 'mual_muntah', 'nyeri_perut'],
            'saran' => 'Utamakan cairan dan oralit untuk mencegah dehidrasi. Periksakan diri jika ada darah dalam tinja, tanda dehidrasi, atau diare lebih dari 2 hari.'],
        'campak' => ['nama' => 'Campak (waspada pada anak)', 'kelompok' => ['anak'], 'urgensi' => 'segera',
            'gejala' => ['demam', 'ruam', 'batuk', 'pilek', 'mata_merah'],
            'saran' => 'Ruam disertai demam pada anak perlu diperiksa dokter. Beri tahu petugas kesehatan terlebih dahulu agar penularan bisa dicegah.'],
        'gerd' => ['nama' => 'Maag atau asam lambung (GERD)', 'kelompok' => ['dewasa', 'lansia'], 'urgensi' => 'biasa',
            'gejala' => ['nyeri_ulu_hati', 'mual_muntah', 'nyeri_perut'],
            'saran' => 'Coba kurangi makanan pemicu dan makan dengan porsi kecil. Periksakan diri jika sering kambuh, sulit menelan, atau berat badan turun.'],
        'anemia' => ['nama' => 'Kurang darah (anemia)', 'kelompok' => ['dewasa', 'lansia'], 'urgensi' => 'biasa',
            'gejala' => ['pucat', 'lemas', 'pusing'],
            'saran' => 'Penyebabnya bisa kekurangan zat besi atau hal lain. Pemeriksaan darah diperlukan untuk memastikan.'],
        'diabetes' => ['nama' => 'Diabetes (gula darah tinggi)', 'kelompok' => ['dewasa', 'lansia'], 'urgensi' => 'biasa',
            'gejala' => ['haus_kencing', 'lemas'],
            'saran' => 'Pemeriksaan gula darah diperlukan untuk memastikan. Segera periksa jika ada riwayat diabetes di keluarga.'],
        'hipertensi' => ['nama' => 'Tekanan darah tinggi (hipertensi)', 'kelompok' => ['dewasa', 'lansia'], 'urgensi' => 'biasa',
            'gejala' => ['sakit_kepala', 'pusing'],
            'saran' => 'Sering tidak menimbulkan gejala. Ukur tekanan darah untuk memastikan.'],
        'pneumonia' => ['nama' => 'Pneumonia (radang paru)', 'kelompok' => ['anak', 'dewasa', 'lansia'], 'urgensi' => 'segera',
            'gejala' => ['demam', 'batuk', 'sesak_napas'],
            'saran' => 'Demam dengan batuk dan sesak napas perlu pemeriksaan segera di fasilitas kesehatan.'],
        'serangan_jantung' => ['nama' => 'Gangguan jantung (serangan jantung)', 'kelompok' => ['dewasa', 'lansia'], 'urgensi' => 'darurat',
            'gejala' => ['nyeri_dada', 'sesak_napas', 'pusing'],
            'saran' => 'Nyeri dada yang menjalar atau disertai sesak perlu penanganan darurat. Hubungi 112 atau datang ke IGD sekarang.'],
    ],

    // ===== Saran olahraga (umum, bukan program medis) =====
    'olahraga' => [
        'turun-berat' => ['nama' => 'Menurunkan berat badan',
            'pemula' => ['Jalan cepat 20 sampai 30 menit, 4 sampai 5 kali seminggu', 'Latihan kekuatan ringan seperti duduk-berdiri dari kursi, 2 set 10 kali, 2 kali seminggu', 'Kurangi minuman manis dan atur porsi makan. Konsultasikan dengan ahli gizi jika perlu'],
            'menengah' => ['Jogging ringan atau jalan cepat 30 sampai 45 menit, 5 kali seminggu', 'Latihan kekuatan seluruh tubuh seperti squat, push-up dinding, dan plank, 3 kali seminggu', 'Selingi 1 menit jalan cepat dan 2 menit santai selama sesi jalan']],
        'jantung' => ['nama' => 'Kebugaran jantung dan stamina',
            'pemula' => ['Jalan santai 15 sampai 20 menit setiap hari', 'Naik turun tangga pelan selama 5 menit, 3 kali seminggu', 'Tambah durasi sedikit demi sedikit setiap minggu'],
            'menengah' => ['Jalan cepat atau bersepeda santai 30 menit, 5 kali seminggu', 'Interval ringan: 2 menit cepat dan 2 menit santai, ulangi 6 sampai 8 kali', 'Lakukan pemanasan dan pendinginan 5 menit setiap sesi']],
        'otot' => ['nama' => 'Kekuatan otot',
            'pemula' => ['Squat ke kursi, 2 set 8 sampai 10 kali, 3 kali seminggu', 'Push-up dinding atau ke meja, 2 set 8 sampai 10 kali', 'Beri waktu istirahat sehari di antara sesi latihan'],
            'menengah' => ['Squat, lunge, dan push-up, 3 set 10 sampai 12 kali', 'Latihan tarik dengan resistance band atau handuk, 3 set 10 kali', 'Latih seluruh tubuh 3 kali seminggu dengan istirahat sehari di antaranya']],
        'lansia' => ['nama' => 'Keseimbangan dan kelenturan (lansia)',
            'pemula' => ['Berdiri dengan satu kaki sambil berpegangan selama 10 detik, bergantian kiri dan kanan', 'Peregangan betis dan paha selama 5 menit setiap hari', 'Jalan pelan di area yang aman, dengan pendamping jika perlu'],
            'menengah' => ['Berdiri dengan satu kaki tanpa pegangan selama 15 detik, bergantian', 'Berjalan tumit ke jari kaki sepanjang 10 langkah, 2 kali', 'Yoga atau tai chi ringan selama 20 menit, 3 kali seminggu']],
        'punggung' => ['nama' => 'Punggung dan postur',
            'pemula' => ['Peregangan kucing-sapi (cat-cow) 8 sampai 10 kali', 'Jembatan panggul (glute bridge), 2 set 10 kali', 'Jalan santai 15 menit setiap hari'],
            'menengah' => ['Plank dengan lutut atau siku, 3 set 20 sampai 30 detik', 'Bird dog, 2 set 8 kali di tiap sisi', 'Peregangan dada dan pinggul setiap hari']],
    ],

    // ===== Saran obat umum (edukatif, tanpa dosis) =====
    'keluhan_obat' => [
        ['keluhan' => 'Demam dan nyeri ringan', 'umum' => 'Paracetamol', 'catatan' => 'Ikuti dosis pada label. Untuk anak, pilih sediaan dan dosis sesuai usia atau berat badan, lalu tanyakan apoteker. Jangan memberi aspirin kepada anak.'],
        ['keluhan' => 'Nyeri dan peradangan', 'umum' => 'Ibuprofen', 'catatan' => 'Sebaiknya diminum setelah makan. Hati-hati jika punya maag, gangguan ginjal, atau tekanan darah tinggi. Tanyakan dokter terlebih dahulu.'],
        ['keluhan' => 'Perih di ulu hati', 'umum' => 'Antasida', 'catatan' => 'Gunakan sesuai label. Jika keluhan sering kambuh, periksakan diri.'],
        ['keluhan' => 'Diare', 'umum' => 'Oralit', 'catatan' => 'Pengganti cairan adalah prioritas utama. Diare pada anak, atau yang disertai darah, perlu pemeriksaan dokter.'],
        ['keluhan' => 'Alergi atau bersin-bersin', 'umum' => 'Loratadin (antihistamin)', 'catatan' => 'Sebagian orang bisa mengantuk. Tanyakan apoteker jika sedang minum obat lain.'],
        ['keluhan' => 'Kebutuhan gizi tambahan', 'umum' => 'Vitamin C atau suplemen', 'catatan' => 'Makanan seimbang lebih utama. Suplemen tidak menggantikan pemeriksaan atau pengobatan.'],
    ],

    // ===== Riwayat hasil (disimpan di browser pengunjung, tanpa akun) =====
    'riwayat' => [
        'jenis' => ['imt' => 'IMT', 'kalori' => 'Kebutuhan kalori', 'diabetes' => 'Risiko diabetes', 'gejala' => 'Cek gejala'],
        'label' => [
            'tinggi_cm' => 'Tinggi badan (cm)', 'berat_kg' => 'Berat badan (kg)', 'imt' => 'IMT', 'kategori' => 'Kategori',
            'jenis_kelamin' => 'Jenis kelamin', 'usia' => 'Usia', 'aktivitas' => 'Tingkat aktivitas',
            'kebutuhan_kkal' => 'Kebutuhan harian (kkal)', 'bmr' => 'BMR (kkal)', 'skor' => 'Skor',
            'tingkat_risiko' => 'Tingkat risiko', 'gejala' => 'Gejala',
        ],
    ],

    // ===== Janji konsultasi: pembatalan pasien dan pengingat =====
    'janji' => [
        // Pasien dapat membatalkan janji sampai sekian menit sebelum jadwal.
        'batas_batal_pasien_menit' => 120,
        // Pengingat dikirim sekian menit sebelum jadwal.
        'pengingat_menit' => 60,
    ],

    // ===== Pemisahan portal (pasien, staf, admin) =====
    // Setiap host kosong = portal itu tidak dibatasi host (mode satu host, seperti sebelumnya).
    // Isi ketiganya untuk memisahkan: contoh sehatku.test, staf.sehatku.test, admin.sehatku.test.
    // Setiap host punya sesi (cookie) sendiri, jadi pasien, staf, dan admin bisa masuk bersamaan di tab berbeda.
    'portal' => [
        'host' => [
            'publik' => env('SEHATKU_HOST_PUBLIK') ?: null,
            'staf' => env('SEHATKU_HOST_STAF') ?: null,
            'admin' => env('SEHATKU_HOST_ADMIN') ?: null,
        ],
        // Pembatasan jaringan: daftar IP atau CIDR yang boleh membuka portal. Kosong = tidak dibatasi.
        // Contoh: 192.168.10.0/24,10.8.0.0/16
        'izin_ip' => [
            'staf' => array_values(array_filter(array_map('trim', explode(',', (string) env('SEHATKU_IZIN_IP_STAF', ''))))),
            'admin' => array_values(array_filter(array_map('trim', explode(',', (string) env('SEHATKU_IZIN_IP_ADMIN', ''))))),
        ],
    ],

    // ===== Check-in mandiri (QR loket dan tombol tanpa QR) =====
    'checkin_mandiri' => [
        // Pembatasan lokasi: pasien harus berada dalam radius klinik. Default MATI.
        'geofence' => [
            'aktif' => filter_var(env('SEHATKU_GEOFENCE_AKTIF', false), FILTER_VALIDATE_BOOLEAN),
            'lat' => (float) env('SEHATKU_KLINIK_LAT', 0),
            'lng' => (float) env('SEHATKU_KLINIK_LNG', 0),
            'radius_meter' => (int) env('SEHATKU_GEOFENCE_RADIUS', 150),
        ],
        // Tombol "Check-in" di halaman konsultasi, sebagai cadangan bila QR tidak bisa dipindai. Default MATI.
        'tombol_tanpa_qr' => filter_var(env('SEHATKU_CHECKIN_TANPA_QR', false), FILTER_VALIDATE_BOOLEAN),
    ],
];
