-- =====================================================================
-- SehatKu - Database lengkap (skema + data contoh) untuk Laragon/MySQL
-- Dibuat otomatis oleh Claude berdasarkan migrations & seeders proyek.
-- Import file ini lewat phpMyAdmin/HeidiSQL Laragon ke database `sehatku`.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `sehatku` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sehatku`;

-- ---------------------------------------------------------------
-- Tabel: users
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'user',
  `avatar` VARCHAR(255) NULL,
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`name`,`email`,`password`,`role`,`avatar`,`remember_token`,`created_at`,`updated_at`) VALUES ('Administrator','admin@sehatku.test','$2b$10$34dh4XW2b9wc/39CzJs.HO.nEGUuGkhOJTkVDkBcAthUFjZkUUqbK','admin',NULL,NULL,'2026-10-12 08:00:00','2026-10-12 08:00:00');

-- ---------------------------------------------------------------
-- Tabel: articles
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `articles`;
CREATE TABLE `articles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(255) NOT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `tag` VARCHAR(255) NOT NULL,
  `kelompok` VARCHAR(12) NOT NULL DEFAULT 'dewasa',
  `ikon` VARCHAR(16) NOT NULL DEFAULT '📄',
  `ringkasan` TEXT NOT NULL,
  `isi` LONGTEXT NOT NULL,
  `peninjau` VARCHAR(255) NOT NULL,
  `gambar` VARCHAR(255) NULL,
  `gambar_fokus_x` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_fokus_y` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_zoom` SMALLINT UNSIGNED NOT NULL DEFAULT 100,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `articles` (`slug`,`judul`,`tag`,`kelompok`,`ikon`,`ringkasan`,`isi`,`peninjau`,`gambar`,`gambar_fokus_x`,`gambar_fokus_y`,`gambar_zoom`,`created_at`,`updated_at`) VALUES
('demam-pada-anak','Demam pada Anak: Kapan Cukup Dirawat di Rumah dan Kapan ke Dokter','Penyakit pada Anak','anak','🌡️','Demam sering membuat orang tua panik. Pahami tanda yang bisa dirawat di rumah dan tanda bahaya yang perlu segera diperiksa.','Demam adalah cara tubuh melawan infeksi, bukan penyakit itu sendiri. Pada sebagian besar kasus, demam ringan pada anak akan membaik dalam beberapa hari dengan istirahat yang cukup, minum yang memadai, dan pakaian yang tidak terlalu tebal.

Perawatan di rumah yang umum: memberikan cairan lebih sering, mengompres dengan air hangat (bukan air dingin atau alkohol), dan memberi obat penurun demam sesuai aturan pada label atau anjuran tenaga kesehatan. Hindari memberi aspirin pada anak.

Segera bawa anak ke fasilitas kesehatan jika ada kejang, sesak napas, bibir atau kulit membiru, tidak mau minum atau muntah terus-menerus, tampak sangat lemas, ruam yang tidak hilang saat ditekan, atau demam yang bertahan lebih dari tiga hari. Bayi di bawah tiga bulan dengan demam perlu diperiksa dokter meski tampak baik-baik saja.','dr. Nama Dokter, Sp.A',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('flu-dan-pilek','Flu dan Pilek: Bedanya Apa dan Cara Menanganinya','Flu','dewasa','🤧','Keduanya sama-sama disebabkan virus, tetapi gejalanya berbeda. Kenali bedanya agar penanganannya tepat.','Pilek dan flu sama-sama disebabkan virus dan sering tertukar. Pilek biasanya datang perlahan dengan hidung tersumbat, bersin, dan tenggorokan gatal, sementara gejala flu lebih mendadak, disertai demam tinggi, nyeri otot, dan badan terasa sangat lemas.

Karena disebabkan virus, antibiotik tidak membantu. Perawatan berfokus pada meredakan gejala: istirahat, cairan yang cukup, larutan garam untuk hidung, dan obat pereda gejala sesuai kemasan. Berhati-hatilah memilih obat kombinasi karena bisa mengandung bahan yang sama dengan obat lain.

Segera periksakan diri jika sesak napas, nyeri dada, demam lebih dari tiga hari, atau gejala membaik lalu memburuk lagi. Lansia, ibu hamil, dan penderita penyakit kronis termasuk kelompok yang perlu lebih waspada.','dr. Nama Dokter',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('vaksin-influenza','Mengenal Vaksin Influenza: Manfaat dan Efek Samping yang Umum','Imunisasi','anak','💉','Vaksin influenza membantu mengurangi risiko sakit berat, terutama bagi kelompok rentan. Berikut penjelasan singkatnya.','Vaksin influenza diperbarui setiap tahun karena virus flu terus berubah. Tujuannya bukan selalu mencegah sakit sama sekali, tetapi mengurangi risiko sakit berat, rawat inap, dan komplikasi, terutama pada anak kecil, lansia, ibu hamil, dan penderita penyakit kronis.

Efek samping yang umum biasanya ringan dan singkat: nyeri atau kemerahan di lokasi suntikan, demam ringan, atau pegal selama satu sampai dua hari. Reaksi berat sangat jarang, tetapi tetap perlu diwaspadai.

Tanyakan kepada dokter atau tenaga kesehatan sebelum vaksinasi jika Anda memiliki alergi berat terhadap bahan vaksin, sedang demam tinggi, atau pernah mengalami reaksi berat setelah vaksin sebelumnya.','dr. Nama Dokter, Sp.A',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('badan-pegal-setelah-olahraga','Badan Pegal Setelah Olahraga: Penyebab dan Cara Mengatasinya','Kebugaran','dewasa','💪','Nyeri otot yang muncul sehari setelah berolahraga umumnya normal. Ketahui cara meredakannya dan kapan harus waspada.','Nyeri otot yang muncul 24 hingga 72 jam setelah olahraga disebut DOMS (delayed onset muscle soreness). Kondisi ini normal, terutama saat memulai latihan baru atau menambah intensitas secara mendadak.

Untuk meredakannya: lakukan pemanasan dan pendinginan, tetap bergerak ringan, istirahat yang cukup, minum air, dan konsumsi protein serta karbohidrat dari makanan sehari-hari. Peregangan ringan dan kompres hangat sering membantu rasa tidak nyaman.

Segera periksa bila nyeri sangat hebat, otot terasa bengkak atau keras, urine berwarna gelap seperti teh atau cola, atau disertai lemas berat. Kondisi ini bisa menjadi tanda kerusakan otot yang perlu penanganan medis.','dr. Nama Dokter',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('gula-darah-tanpa-gejala','Gula Darah Tinggi Tanpa Gejala: Kenali Faktor Risikonya','Gaya Hidup','dewasa','🩸','Banyak orang tidak merasakan apa-apa saat gula darahnya mulai naik. Ketahui faktor risiko dan kapan sebaiknya diperiksa.','Prediabetes dan diabetes tipe 2 sering berkembang tanpa gejala yang jelas. Karena itu, pemeriksaan gula darah penting, terutama bagi orang dengan riwayat keluarga diabetes, berat badan berlebih, kurang aktivitas fisik, atau tekanan darah tinggi.

Perubahan gaya hidup yang terbukti membantu: mengurangi minuman manis, memilih karbohidrat utuh seperti nasi merah atau oat, rutin bergerak minimal 30 menit hampir setiap hari, dan menjaga berat badan yang sehat.

Jika Anda sering haus, sering buang air kecil, mudah lelah, atau luka yang lama sembuh, konsultasikan ke dokter untuk pemeriksaan lebih lanjut.','dr. Nama Dokter',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('stres-kerja-berkepanjangan','Stres Kerja yang Tak Kunjung Reda: Tanda yang Perlu Diperhatikan','Mental','dewasa','😟','Stres sesekali itu wajar. Tetapi jika berlangsung lama dan mengganggu tidur, makan, dan fungsi harian, sudah saatnya mencari bantuan.','Stres adalah respons alami tubuh terhadap tekanan. Masalahnya muncul ketika tekanan terus berlangsung tanpa jeda, sehingga memengaruhi tidur, nafsu makan, konsentrasi, dan hubungan dengan orang lain.

Beberapa langkah yang bisa dicoba: membuat batas jam kerja, istirahat singkat setiap beberapa jam, berbicara dengan orang yang dipercaya, dan melakukan aktivitas yang menenangkan seperti jalan kaki atau latihan napas dalam.

Cari bantuan profesional jika rasa cemas atau sedih berlangsung lebih dari dua minggu, muncul pikiran menyakiti diri sendiri, atau aktivitas harian terganggu. Psikolog dan psikiater dapat membantu. Dalam kondisi darurat, segera hubungi layanan darurat atau orang terdekat.','Nama, S.Psi., M.Psi.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('diare-pada-anak','Diare pada Anak: Cegah Dehidrasi Sejak Awal','Penyakit pada Anak','anak','📄','Diare pada anak sering sembuh sendiri, tetapi dehidrasi bisa berbahaya. Kenali tanda dehidrasi dan kapan harus ke fasilitas kesehatan.','Diare adalah buang air besar cair lebih sering dari biasanya. Pada anak, bahaya utamanya bukan diarenya, melainkan kehilangan cairan atau dehidrasi.

Berikan cairan lebih sering dari biasanya, terutama oralit. ASI tetap diberikan, dan anak yang sudah makan dapat melanjutkan makanannya sesuai kemampuan. Hindari minuman manis berlebihan karena dapat memperburuk diare.

Tanda dehidrasi yang perlu diwaspadai: mulut dan bibir kering, air mata berkurang, jarang buang air kecil, mengantuk atau rewel berlebihan, dan ubun-ubun cekung pada bayi.

Segera periksakan anak jika ada darah dalam tinja, muntah terus-menerus, tidak mau minum, demam tinggi, atau diare yang tidak membaik dalam beberapa hari.','dr. Nama Dokter, Sp.A',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('batuk-pada-balita','Batuk pada Balita: Kapan Cukup Dirawat di Rumah','Penyakit pada Anak','anak','📄','Batuk sering muncul bersama pilek. Pahami cara merawatnya di rumah dan tanda yang berarti anak perlu segera diperiksa.','Batuk adalah cara tubuh membersihkan saluran napas. Pada balita, batuk ringan bersama pilek umumnya membaik dalam 1 hingga 2 minggu.

Di rumah, pastikan anak cukup minum dan istirahat. Membersihkan hidung dengan larutan garam dapat membantu. Jangan memberikan obat batuk tanpa petunjuk dokter atau apoteker, dan selalu ikuti aturan pada label kemasan.

Periksakan anak jika napasnya cepat atau tampak berat, ada tarikan dinding dada saat bernapas, bibir atau kuku tampak kebiruan, demam tinggi yang tidak turun, atau batuk yang makin parah.

Jika ragu, lebih baik periksakan lebih cepat daripada menunggu.','dr. Nama Dokter, Sp.A',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('tekanan-darah-tinggi','Tekanan Darah Tinggi: Sering Tanpa Gejala, Tetap Perlu Diwaspadai','Gaya Hidup','dewasa','📄','Hipertensi sering tidak menimbulkan keluhan, tetapi bisa merusak jantung dan ginjal secara diam-diam. Cek rutin adalah kuncinya.','Hipertensi adalah kondisi ketika tekanan darah terus berada di atas normal. Banyak orang tidak merasakan gejala, sehingga kondisi ini sering disebut pembunuh senyap.

Satu-satunya cara memastikannya adalah mengukur tekanan darah. Lakukan pengukuran berkala, terutama jika Anda berusia di atas 30 tahun, memiliki keluarga dengan hipertensi, atau kelebihan berat badan.

Upaya yang dapat membantu: kurangi garam dan makanan olahan, perbanyak sayur dan buah, aktif bergerak, cukup tidur, dan tidak merokok. Menurunkan sedikit berat badan pun dapat membantu menurunkan tekanan darah.

Jika tekanan darah sering tinggi, jangan menghentikan atau mengubah obat sendiri. Konsultasikan dengan dokter untuk rencana pengobatan yang sesuai.','dr. Nama Dokter, Sp.PD',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('maag-dan-asam-lambung','Maag dan Asam Lambung: Pemicu yang Sering Diabaikan','Gaya Hidup','dewasa','📄','Perih di ulu hati atau rasa panas di dada sering dikaitkan dengan asam lambung. Kenali pemicunya dan kebiasaan yang bisa membantu.','Asam lambung yang naik ke kerongkongan (GERD) dapat menimbulkan rasa terbakar di dada, perih di ulu hati, atau rasa asam di mulut. Keluhan ini sering memburuk setelah makan berporsi besar atau berbaring tidak lama setelah makan.

Beberapa pemicu yang umum: makanan berlemak dan pedas, kopi, minuman bersoda, cokelat, dan alkohol. Setiap orang bereaksi berbeda, jadi catat makanan yang memperburuk keluhan Anda.

Kebiasaan yang membantu: makan dengan porsi lebih kecil tetapi lebih sering, tidak langsung berbaring sebelum 2 hingga 3 jam setelah makan, dan menaikkan sedikit kepala tempat tidur. Menurunkan berat badan juga dapat meredakan keluhan.

Segera ke dokter jika nyeri dada menjalar ke lengan, rahang, atau punggung, disertai sesak napas atau keringat dingin. Gejala seperti itu tidak boleh dianggap sekadar maag.','dr. Nama Dokter, Sp.PD',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('mencegah-jatuh-pada-lansia','Mencegah Jatuh pada Lansia di Rumah','Gaya Hidup','lansia','📄','Jatuh adalah penyebab cedera serius pada lansia. Sebagian besar bisa dicegah dengan penataan rumah dan latihan keseimbangan.','Jatuh pada lansia dapat menyebabkan patah tulang dan membuat seseorang takut bergerak, yang justru memperlemah otot. Karena itu pencegahan penting dilakukan sejak dini.

Mulai dari rumah: pastikan lantai tidak licin, tidak ada kabel atau karpet yang mudah tersandung, pasang pegangan di kamar mandi, dan gunakan lampu malam di jalur ke kamar mandi.

Latihan keseimbangan dan kekuatan kaki, misalnya berdiri sambil berpegangan atau berjalan pelan di tempat yang aman, dapat membantu. Lakukan dengan pendampingan jika diperlukan.

Periksakan diri jika pernah jatuh, sering pusing saat berdiri, atau penglihatan menurun. Tinjau juga obat yang diminum bersama dokter atau apoteker, karena beberapa obat dapat menyebabkan pusing.','dr. Nama Dokter, Sp.PD-KGer',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('diabetes-pada-lansia','Diabetes pada Lansia: Pantau Gula Darah dan Pola Makan','Gaya Hidup','lansia','📄','Pada lansia, gula darah perlu dipantau dengan lebih hati-hati. Kenali tanda gula darah tinggi dan risiko gula darah turun terlalu rendah.','Diabetes sering terjadi pada lansia dan kadang tidak disadari. Tanda yang perlu diwaspadai antara lain sering haus, sering buang air kecil, lemas, atau luka yang lama sembuh.

Target gula darah pada lansia bisa berbeda dari orang dewasa muda, sehingga pengobatannya sebaiknya disesuaikan oleh dokter. Gula darah yang terlalu rendah juga berbahaya, terutama bagi lansia yang tinggal sendiri.

Pola makan yang membantu: pilih karbohidrat kompleks, perbanyak sayur, batasi minuman manis, dan jaga porsi. Aktivitas fisik ringan yang rutin, seperti jalan kaki, juga bermanfaat sesuai kemampuan.

Jangan mengubah atau menghentikan obat diabetes tanpa petunjuk dokter. Bawa catatan gejala dan hasil pemeriksaan saat kontrol.','dr. Nama Dokter, Sp.PD-KGer',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00');

-- ---------------------------------------------------------------
-- Tabel: recipes
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `recipes`;
CREATE TABLE `recipes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(255) NOT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `ikon` VARCHAR(16) NOT NULL DEFAULT '🍽️',
  `kategori` VARCHAR(255) NOT NULL,
  `tujuan` VARCHAR(255) NOT NULL,
  `waktu_menit` SMALLINT UNSIGNED NOT NULL,
  `porsi` TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `bahan` JSON NOT NULL,
  `langkah` JSON NOT NULL,
  `catatan` TEXT NULL,
  `gambar` VARCHAR(255) NULL,
  `gambar_fokus_x` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_fokus_y` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_zoom` SMALLINT UNSIGNED NOT NULL DEFAULT 100,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `recipes_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `recipes` (`slug`,`judul`,`ikon`,`kategori`,`tujuan`,`waktu_menit`,`porsi`,`bahan`,`langkah`,`catatan`,`gambar`,`gambar_fokus_x`,`gambar_fokus_y`,`gambar_zoom`,`created_at`,`updated_at`) VALUES
('bubur-ayam-jahe','Bubur Ayam Jahe untuk Pemulihan','🍚','Makan Utama','Saat tidak enak badan atau pulih dari flu',40,2,'["100 g beras, dicuci", "600 ml kaldu ayam", "100 g dada ayam, suwir", "1 ruas jahe, geprek", "1 batang daun bawang, iris", "1 sdt garam", "1/2 sdt merica bubuk", "Bawang goreng secukupnya"]','["Didihkan kaldu ayam bersama jahe yang sudah digeprek.", "Masukkan beras, aduk sesekali, lalu masak dengan api kecil sekitar 30 menit hingga lembut.", "Tambahkan suwiran ayam, garam, dan merica. Masak 5 menit lagi.", "Sajikan dengan daun bawang dan bawang goreng."]','Kaldu yang tidak terlalu asin sangat cocok untuk orang yang sedang sakit. Hindari menambahkan kecap atau sambal berlebihan.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('sup-ayam-wortel-kembang-kol','Sup Ayam Wortel dan Kembang Kol','🥣','Makan Utama','Makan bergizi seimbang dengan sayur',35,2,'["200 g dada ayam, potong dadu", "1 buah wortel, potong dadu", "100 g kembang kol, kuntum kecil", "1 siung bawang putih, cincang", "750 ml air", "1 sdt garam", "Sedikit lada putih", "Seledri secukupnya"]','["Tumis bawang putih hingga harum, lalu masukkan ayam sampai berubah warna.", "Tuang air, didihkan, lalu masukkan wortel. Masak 10 menit.", "Masukkan kembang kol, garam, dan lada. Masak 5 menit hingga sayur lunak.", "Taburi seledri dan sajikan hangat."]','Gunakan minyak sedikit saat menumis. Sup ini bisa disimpan di kulkas hingga dua hari dalam wadah tertutup.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('oatmeal-pisang-kayu-manis','Oatmeal Pisang dan Kayu Manis','🍌','Sarapan','Sarapan yang mengenyangkan dan kaya serat',10,1,'["40 g oat gulung", "200 ml susu rendah lemak atau susu nabati", "1 buah pisang matang, iris", "1/2 sdt kayu manis bubuk", "1 sdm kacang tanah cincang"]','["Panaskan susu dengan api sedang.", "Masukkan oat dan aduk selama 3 sampai 5 menit hingga mengental.", "Tuang ke mangkuk, lalu tambahkan pisang, kayu manis, dan kacang."]','Pilih oat gulung, bukan oat instan yang sudah diberi gula, agar kadar gula darah lebih stabil.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('tumis-tahu-brokoli','Tumis Tahu Brokoli','🥦','Makan Siang','Protein nabati dan sayur dalam satu piring',20,2,'["2 buah tahu putih, potong dadu", "1 buah brokoli, dipotong kuntum", "1 siung bawang putih, cincang", "1 sdm kecap asin", "1 sdt minyak wijen", "1 sdm minyak untuk menumis", "Garam dan merica secukupnya"]','["Goreng tahu sebentar hingga sedikit kecokelatan, lalu angkat.", "Tumis bawang putih, masukkan brokoli, dan tambahkan sedikit air. Tutup selama 2 menit.", "Masukkan tahu, kecap asin, garam, dan merica. Aduk rata.", "Beri minyak wijen sebelum disajikan."]','Kecap asin tinggi garam, jadi gunakan secukupnya. Brokoli dimasak singkat agar teksturnya tetap renyah.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('smoothie-bayam-pisang','Smoothie Bayam, Pisang, dan Yogurt','🥤','Camilan','Camilan cepat dengan sayur dan buah',5,1,'["1 genggam bayam segar", "1 buah pisang", "100 g yogurt tawar", "100 ml air dingin", "Es batu secukupnya"]','["Cuci bersih bayam dan pisang.", "Blender semua bahan hingga halus.", "Sajikan segera."]','Pilih yogurt tawar tanpa tambahan gula. Untuk rasa lebih manis, cukup gunakan pisang yang sangat matang.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('wedang-jahe-lemon','Wedang Jahe Lemon','🍋','Minuman','Minuman hangat untuk tenggorokan',10,2,'["1 ruas jahe, geprek", "300 ml air", "1/2 buah lemon, peras", "1 sdt madu (opsional)"]','["Rebus air bersama jahe selama 5 menit.", "Saring, lalu biarkan agak hangat.", "Tambahkan perasan lemon dan madu jika ingin."]','Madu tidak boleh diberikan kepada bayi di bawah 1 tahun. Penderita maag sebaiknya mengurangi jahe dan lemon.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00');

-- ---------------------------------------------------------------
-- Tabel: medicines
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `medicines`;
CREATE TABLE `medicines` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(255) NOT NULL,
  `nama` VARCHAR(255) NOT NULL,
  `ikon` VARCHAR(16) NOT NULL DEFAULT '💊',
  `kategori` VARCHAR(20) NOT NULL DEFAULT 'lainnya',
  `jenis` VARCHAR(255) NOT NULL,
  `untuk` TEXT NOT NULL,
  `cara_pakai` TEXT NOT NULL,
  `perhatian` JSON NOT NULL,
  `kapan_ke_dokter` TEXT NOT NULL,
  `gambar` VARCHAR(255) NULL,
  `gambar_fokus_x` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_fokus_y` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_zoom` SMALLINT UNSIGNED NOT NULL DEFAULT 100,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `medicines_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `medicines` (`slug`,`nama`,`ikon`,`kategori`,`jenis`,`untuk`,`cara_pakai`,`perhatian`,`kapan_ke_dokter`,`gambar`,`gambar_fokus_x`,`gambar_fokus_y`,`gambar_zoom`,`created_at`,`updated_at`) VALUES
('paracetamol','Paracetamol','🌡️','demam','Pereda demam dan nyeri ringan','Demam, sakit kepala, nyeri ringan seperti sakit gigi atau nyeri haid.','Ikuti aturan pakai pada kemasan atau anjuran apoteker. Jangan melebihi dosis harian yang tertera.','["Periksa kandungan parasetamol pada obat flu kombinasi agar tidak terminum dua kali.", "Hati-hati pada penderita gangguan hati atau yang rutin minum alkohol.", "Untuk anak, gunakan hanya sesuai anjuran dokter atau tenaga kesehatan."]','Demam lebih dari tiga hari, atau nyeri tidak membaik setelah beberapa hari.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('ibuprofen','Ibuprofen','💊','demam','Pereda nyeri dan peradangan','Nyeri otot, nyeri sendi ringan, nyeri haid, dan demam.','Diminum setelah makan untuk mengurangi iritasi lambung. Ikuti aturan pakai pada kemasan.','["Hindari bila memiliki riwayat maag atau tukak lambung tanpa anjuran dokter.", "Tidak dianjurkan bagi penderita gangguan ginjal, dan perlu hati-hati pada penderita tekanan darah tinggi atau gagal jantung.", "Jangan dikombinasikan dengan obat antiinflamasi lain tanpa anjuran dokter."]','Nyeri hebat yang tidak membaik, bengkak besar, atau disertai nyeri perut dan BAB berwarna hitam.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('antasida','Antasida','🫙','maag','Meredakan nyeri lambung dan perih ulu hati','Perih di ulu hati, rasa panas di dada, dan kembung ringan akibat asam lambung.','Biasanya diminum saat keluhan muncul, sesuai aturan pada kemasan. Beri jeda dengan obat lain sesuai anjuran apoteker.','["Antasida dapat mengganggu penyerapan beberapa obat, jadi beri jeda waktu bila minum obat lain.", "Jangan dipakai untuk menutupi nyeri dada yang menjalar ke lengan atau leher, karena bisa berasal dari jantung."]','Keluhan sering kambuh, muntah darah, BAB hitam, atau berat badan turun tanpa sebab.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('oralit','Oralit','💧','cairan','Pengganti cairan dan elektrolit','Diare, muntah, atau dehidrasi ringan.','Larutkan sesuai petunjuk pada kemasan dan minum sedikit demi sedikit tetapi sering. Pada anak, ikuti anjuran tenaga kesehatan.','["Gunakan air matang dan larutkan sesuai takaran, jangan terlalu pekat atau terlalu encer.", "Jika muntah terus-menerus, tetap minum perlahan dan segera periksa bila tanda dehidrasi memburuk."]','Diare lebih dari dua hari, ada darah dalam tinja, mulut kering, buang air kecil sangat sedikit, atau bayi tampak lemas.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('loratadin','Loratadin','🤧','alergi','Antihistamin untuk alergi','Bersin, hidung gatal atau berair, dan gatal akibat alergi musiman atau debu.','Ikuti aturan pakai pada kemasan. Obat ini umumnya tidak menimbulkan kantuk berat, tetapi reaksi tiap orang berbeda.','["Konsultasikan dengan apoteker bila sedang minum obat lain.", "Berhati-hatilah saat mengemudi sampai Anda tahu reaksi tubuh Anda."]','Gatal disertai bengkak di wajah atau sesak napas (segera ke fasilitas darurat), atau alergi yang tidak membaik.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('vitamin-c','Vitamin C (Suplemen)','🍊','suplemen','Suplemen pelengkap gizi','Pelengkap kebutuhan vitamin C harian, terutama bila asupan buah dan sayur kurang.','Gunakan sesuai anjuran pada kemasan. Suplemen tidak menggantikan makanan bergizi seimbang.','["Konsumsi berlebihan dapat menyebabkan gangguan pencernaan.", "Suplemen tidak secara pasti mengobati atau mencegah flu."]','Jika sering sakit, sulit makan, atau memiliki penyakit kronis, konsultasikan kebutuhan vitamin dengan tenaga kesehatan.',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00');

-- ---------------------------------------------------------------
-- Tabel: doctors
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `doctors`;
CREATE TABLE `doctors` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(255) NOT NULL,
  `spesialis` VARCHAR(255) NOT NULL,
  `ikon` VARCHAR(16) NOT NULL DEFAULT '🧑‍⚕️',
  `jadwal` VARCHAR(255) NOT NULL,
  `gambar` VARCHAR(255) NULL,
  `gambar_fokus_x` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_fokus_y` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_zoom` SMALLINT UNSIGNED NOT NULL DEFAULT 100,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `doctors` (`nama`,`spesialis`,`ikon`,`jadwal`,`gambar`,`gambar_fokus_x`,`gambar_fokus_y`,`gambar_zoom`,`created_at`,`updated_at`) VALUES
('dr. Nama Dokter, Sp.A','Spesialis Anak','stethoscope','Senin–Jumat, 09.00–12.00',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('dr. Nama Dokter, Sp.OG','Spesialis Kandungan','stethoscope','Senin, Rabu, Jumat, 13.00–16.00',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('Nama, S.Psi., M.Psi.','Psikolog','heart','Selasa dan Kamis, 10.00–15.00',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('Apt. Nama, S.Farm','Apoteker','pill','Setiap hari, 08.00–20.00',NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00');

-- ---------------------------------------------------------------
-- Tabel: settings
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kunci` VARCHAR(255) NOT NULL,
  `nilai` TEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_kunci_unique` (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`kunci`,`nilai`,`created_at`,`updated_at`) VALUES
('banner_judul','Kenali depresi setelah melahirkan sejak dini','2026-10-12 08:00:00','2026-10-12 08:00:00'),
('banner_teks','Sedih berkepanjangan, sulit tidur, atau kehilangan minat pada bayi dan diri sendiri bisa menjadi tanda depresi pascamelahirkan. Bila gejala tidak membaik atau semakin berat, konsultasikan ke dokter atau psikolog.','2026-10-12 08:00:00','2026-10-12 08:00:00'),
('banner_link','/artikel?topik=mental','2026-10-12 08:00:00','2026-10-12 08:00:00'),
('banner_link_text','Lihat panduan kesehatan mental','2026-10-12 08:00:00','2026-10-12 08:00:00'),
('hero_judul','Pahami kesehatan Anda dengan informasi yang ditinjau medis','2026-10-12 08:00:00','2026-10-12 08:00:00'),
('hero_deskripsi','Artikel, makanan sehat, dan resep obat yang jelas, serta alat cek kesehatan mandiri untuk membantu keputusan harian Anda.','2026-10-12 08:00:00','2026-10-12 08:00:00'),
('footer_deskripsi','Pusat informasi kesehatan yang ditinjau tenaga medis. Kami membantu Anda memahami kesehatan, bukan menggantikan dokter.','2026-10-12 08:00:00','2026-10-12 08:00:00');

-- ---------------------------------------------------------------
-- Tabel: kategori_obat
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `kategori_obat`;
CREATE TABLE `kategori_obat` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(40) NOT NULL,
  `nama` VARCHAR(60) NOT NULL,
  `ikon` VARCHAR(30) NOT NULL DEFAULT 'pill',
  `urutan` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `gambar` VARCHAR(255) NULL,
  `gambar_fokus_x` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_fokus_y` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `gambar_zoom` SMALLINT UNSIGNED NOT NULL DEFAULT 100,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_obat_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `kategori_obat` (`slug`,`nama`,`ikon`,`urutan`,`gambar`,`gambar_fokus_x`,`gambar_fokus_y`,`gambar_zoom`,`created_at`,`updated_at`) VALUES
('demam','Obat demam & nyeri','thermometer',1,NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('maag','Obat maag & asam lambung','flame',2,NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('alergi','Obat alergi','wind',3,NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('cairan','Diare & dehidrasi','droplet',4,NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('suplemen','Vitamin & suplemen','sun',5,NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00'),
('lainnya','Lainnya','pill',99,NULL,50,50,100,'2026-10-12 08:00:00','2026-10-12 08:00:00');

-- ---------------------------------------------------------------
-- Tabel: videos
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `videos`;
CREATE TABLE `videos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(150) NOT NULL,
  `ringkasan` TEXT NOT NULL,
  `url` VARCHAR(255) NOT NULL,
  `video_id` VARCHAR(20) NOT NULL,
  `kelompok` VARCHAR(12) NOT NULL DEFAULT 'dewasa',
  `tag` VARCHAR(60) NULL,
  `peninjau` VARCHAR(100) NOT NULL,
  `durasi_menit` SMALLINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- (Belum ada data contoh untuk video; tabel dibiarkan kosong, silakan isi lewat panel admin.)

-- ---------------------------------------------------------------
-- Tabel: riwayat_cek
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `riwayat_cek`;
CREATE TABLE `riwayat_cek` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `jenis` VARCHAR(20) NOT NULL,
  `judul` VARCHAR(120) NOT NULL,
  `ringkasan` TEXT NOT NULL,
  `data` JSON NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_cek_user_id_jenis_index` (`user_id`,`jenis`),
  CONSTRAINT `riwayat_cek_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- (Riwayat cek dibuat otomatis saat pengguna memakai fitur cek kesehatan; dibiarkan kosong.)

-- ---------------------------------------------------------------
-- Tabel: migrations (penanda agar `php artisan migrate` tidak
-- mengulang migration yang sudah tercakup dalam file ini)
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`,`batch`) VALUES
('2026_10_11_000000_create_users_table',1),
('2026_10_11_000001_create_sehatku_tables',1),
('2026_10_11_000002_create_settings_table',1),
('2026_10_11_000003_add_kelompok_to_articles',1),
('2026_10_11_000004_create_riwayat_cek_table',1),
('2026_10_11_000005_create_videos_table',1),
('2026_10_11_000006_add_kategori_to_medicines',1),
('2026_10_11_000007_update_banner_default',1),
('2026_10_11_000008_create_kategori_obat_table',1),
('2026_10_12_000001_tambah_gambar_ke_kategori_obat',1),
('2026_10_12_000002_create_article_video_table',1),
('2026_10_12_000003_hapus_article_video',1);

SET FOREIGN_KEY_CHECKS = 1;
