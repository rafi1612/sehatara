-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: sehatku
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `antrean`
--

DROP TABLE IF EXISTS `antrean`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `antrean` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `loket` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor` smallint unsigned NOT NULL,
  `label` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `konsultasi_id` bigint unsigned DEFAULT NULL,
  `resep_id` bigint unsigned DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `antrean_tanggal_loket_nomor_unique` (`tanggal`,`loket`,`nomor`),
  KEY `antrean_konsultasi_id_foreign` (`konsultasi_id`),
  KEY `antrean_resep_id_foreign` (`resep_id`),
  CONSTRAINT `antrean_konsultasi_id_foreign` FOREIGN KEY (`konsultasi_id`) REFERENCES `konsultasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `antrean_resep_id_foreign` FOREIGN KEY (`resep_id`) REFERENCES `resep` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `antrean`
--

LOCK TABLES `antrean` WRITE;
/*!40000 ALTER TABLE `antrean` DISABLE KEYS */;
/*!40000 ALTER TABLE `antrean` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelompok` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dewasa',
  `ikon` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 0xF09F9384,
  `ringkasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `peninjau` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar_fokus_x` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_fokus_y` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_zoom` smallint unsigned NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,'demam-pada-anak','Demam pada Anak: Kapan Cukup Dirawat di Rumah dan Kapan ke Dokter','Penyakit pada Anak','anak','🌡️','Demam sering membuat orang tua panik. Pahami tanda yang bisa dirawat di rumah dan tanda bahaya yang perlu segera diperiksa.','Demam adalah cara tubuh melawan infeksi, bukan penyakit itu sendiri. Pada sebagian besar kasus, demam ringan pada anak akan membaik dalam beberapa hari dengan istirahat yang cukup, minum yang memadai, dan pakaian yang tidak terlalu tebal.\n\nPerawatan di rumah yang umum: memberikan cairan lebih sering, mengompres dengan air hangat (bukan air dingin atau alkohol), dan memberi obat penurun demam sesuai aturan pada label atau anjuran tenaga kesehatan. Hindari memberi aspirin pada anak.\n\nSegera bawa anak ke fasilitas kesehatan jika ada kejang, sesak napas, bibir atau kulit membiru, tidak mau minum atau muntah terus-menerus, tampak sangat lemas, ruam yang tidak hilang saat ditekan, atau demam yang bertahan lebih dari tiga hari. Bayi di bawah tiga bulan dengan demam perlu diperiksa dokter meski tampak baik-baik saja.','dr. Nama Dokter, Sp.A',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(2,'flu-dan-pilek','Flu dan Pilek: Bedanya Apa dan Cara Menanganinya','Flu','dewasa','🤧','Keduanya sama-sama disebabkan virus, tetapi gejalanya berbeda. Kenali bedanya agar penanganannya tepat.','Pilek dan flu sama-sama disebabkan virus dan sering tertukar. Pilek biasanya datang perlahan dengan hidung tersumbat, bersin, dan tenggorokan gatal, sementara gejala flu lebih mendadak, disertai demam tinggi, nyeri otot, dan badan terasa sangat lemas.\n\nKarena disebabkan virus, antibiotik tidak membantu. Perawatan berfokus pada meredakan gejala: istirahat, cairan yang cukup, larutan garam untuk hidung, dan obat pereda gejala sesuai kemasan. Berhati-hatilah memilih obat kombinasi karena bisa mengandung bahan yang sama dengan obat lain.\n\nSegera periksakan diri jika sesak napas, nyeri dada, demam lebih dari tiga hari, atau gejala membaik lalu memburuk lagi. Lansia, ibu hamil, dan penderita penyakit kronis termasuk kelompok yang perlu lebih waspada.','dr. Nama Dokter',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(3,'vaksin-influenza','Mengenal Vaksin Influenza: Manfaat dan Efek Samping yang Umum','Imunisasi','anak','💉','Vaksin influenza membantu mengurangi risiko sakit berat, terutama bagi kelompok rentan. Berikut penjelasan singkatnya.','Vaksin influenza diperbarui setiap tahun karena virus flu terus berubah. Tujuannya bukan selalu mencegah sakit sama sekali, tetapi mengurangi risiko sakit berat, rawat inap, dan komplikasi, terutama pada anak kecil, lansia, ibu hamil, dan penderita penyakit kronis.\n\nEfek samping yang umum biasanya ringan dan singkat: nyeri atau kemerahan di lokasi suntikan, demam ringan, atau pegal selama satu sampai dua hari. Reaksi berat sangat jarang, tetapi tetap perlu diwaspadai.\n\nTanyakan kepada dokter atau tenaga kesehatan sebelum vaksinasi jika Anda memiliki alergi berat terhadap bahan vaksin, sedang demam tinggi, atau pernah mengalami reaksi berat setelah vaksin sebelumnya.','dr. Nama Dokter, Sp.A',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(4,'badan-pegal-setelah-olahraga','Badan Pegal Setelah Olahraga: Penyebab dan Cara Mengatasinya','Kebugaran','dewasa','💪','Nyeri otot yang muncul sehari setelah berolahraga umumnya normal. Ketahui cara meredakannya dan kapan harus waspada.','Nyeri otot yang muncul 24 hingga 72 jam setelah olahraga disebut DOMS (delayed onset muscle soreness). Kondisi ini normal, terutama saat memulai latihan baru atau menambah intensitas secara mendadak.\n\nUntuk meredakannya: lakukan pemanasan dan pendinginan, tetap bergerak ringan, istirahat yang cukup, minum air, dan konsumsi protein serta karbohidrat dari makanan sehari-hari. Peregangan ringan dan kompres hangat sering membantu rasa tidak nyaman.\n\nSegera periksa bila nyeri sangat hebat, otot terasa bengkak atau keras, urine berwarna gelap seperti teh atau cola, atau disertai lemas berat. Kondisi ini bisa menjadi tanda kerusakan otot yang perlu penanganan medis.','dr. Nama Dokter',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(5,'gula-darah-tanpa-gejala','Gula Darah Tinggi Tanpa Gejala: Kenali Faktor Risikonya','Gaya Hidup','dewasa','🩸','Banyak orang tidak merasakan apa-apa saat gula darahnya mulai naik. Ketahui faktor risiko dan kapan sebaiknya diperiksa.','Prediabetes dan diabetes tipe 2 sering berkembang tanpa gejala yang jelas. Karena itu, pemeriksaan gula darah penting, terutama bagi orang dengan riwayat keluarga diabetes, berat badan berlebih, kurang aktivitas fisik, atau tekanan darah tinggi.\n\nPerubahan gaya hidup yang terbukti membantu: mengurangi minuman manis, memilih karbohidrat utuh seperti nasi merah atau oat, rutin bergerak minimal 30 menit hampir setiap hari, dan menjaga berat badan yang sehat.\n\nJika Anda sering haus, sering buang air kecil, mudah lelah, atau luka yang lama sembuh, konsultasikan ke dokter untuk pemeriksaan lebih lanjut.','dr. Nama Dokter',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(6,'stres-kerja-berkepanjangan','Stres Kerja yang Tak Kunjung Reda: Tanda yang Perlu Diperhatikan','Mental','dewasa','😟','Stres sesekali itu wajar. Tetapi jika berlangsung lama dan mengganggu tidur, makan, dan fungsi harian, sudah saatnya mencari bantuan.','Stres adalah respons alami tubuh terhadap tekanan. Masalahnya muncul ketika tekanan terus berlangsung tanpa jeda, sehingga memengaruhi tidur, nafsu makan, konsentrasi, dan hubungan dengan orang lain.\n\nBeberapa langkah yang bisa dicoba: membuat batas jam kerja, istirahat singkat setiap beberapa jam, berbicara dengan orang yang dipercaya, dan melakukan aktivitas yang menenangkan seperti jalan kaki atau latihan napas dalam.\n\nCari bantuan profesional jika rasa cemas atau sedih berlangsung lebih dari dua minggu, muncul pikiran menyakiti diri sendiri, atau aktivitas harian terganggu. Psikolog dan psikiater dapat membantu. Dalam kondisi darurat, segera hubungi layanan darurat atau orang terdekat.','Nama, S.Psi., M.Psi.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(7,'diare-pada-anak','Diare pada Anak: Cegah Dehidrasi Sejak Awal','Penyakit pada Anak','anak','📄','Diare pada anak sering sembuh sendiri, tetapi dehidrasi bisa berbahaya. Kenali tanda dehidrasi dan kapan harus ke fasilitas kesehatan.','Diare adalah buang air besar cair lebih sering dari biasanya. Pada anak, bahaya utamanya bukan diarenya, melainkan kehilangan cairan atau dehidrasi.\n\nBerikan cairan lebih sering dari biasanya, terutama oralit. ASI tetap diberikan, dan anak yang sudah makan dapat melanjutkan makanannya sesuai kemampuan. Hindari minuman manis berlebihan karena dapat memperburuk diare.\n\nTanda dehidrasi yang perlu diwaspadai: mulut dan bibir kering, air mata berkurang, jarang buang air kecil, mengantuk atau rewel berlebihan, dan ubun-ubun cekung pada bayi.\n\nSegera periksakan anak jika ada darah dalam tinja, muntah terus-menerus, tidak mau minum, demam tinggi, atau diare yang tidak membaik dalam beberapa hari.','dr. Nama Dokter, Sp.A',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(8,'batuk-pada-balita','Batuk pada Balita: Kapan Cukup Dirawat di Rumah','Penyakit pada Anak','anak','📄','Batuk sering muncul bersama pilek. Pahami cara merawatnya di rumah dan tanda yang berarti anak perlu segera diperiksa.','Batuk adalah cara tubuh membersihkan saluran napas. Pada balita, batuk ringan bersama pilek umumnya membaik dalam 1 hingga 2 minggu.\n\nDi rumah, pastikan anak cukup minum dan istirahat. Membersihkan hidung dengan larutan garam dapat membantu. Jangan memberikan obat batuk tanpa petunjuk dokter atau apoteker, dan selalu ikuti aturan pada label kemasan.\n\nPeriksakan anak jika napasnya cepat atau tampak berat, ada tarikan dinding dada saat bernapas, bibir atau kuku tampak kebiruan, demam tinggi yang tidak turun, atau batuk yang makin parah.\n\nJika ragu, lebih baik periksakan lebih cepat daripada menunggu.','dr. Nama Dokter, Sp.A',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(9,'tekanan-darah-tinggi','Tekanan Darah Tinggi: Sering Tanpa Gejala, Tetap Perlu Diwaspadai','Gaya Hidup','dewasa','📄','Hipertensi sering tidak menimbulkan keluhan, tetapi bisa merusak jantung dan ginjal secara diam-diam. Cek rutin adalah kuncinya.','Hipertensi adalah kondisi ketika tekanan darah terus berada di atas normal. Banyak orang tidak merasakan gejala, sehingga kondisi ini sering disebut pembunuh senyap.\n\nSatu-satunya cara memastikannya adalah mengukur tekanan darah. Lakukan pengukuran berkala, terutama jika Anda berusia di atas 30 tahun, memiliki keluarga dengan hipertensi, atau kelebihan berat badan.\n\nUpaya yang dapat membantu: kurangi garam dan makanan olahan, perbanyak sayur dan buah, aktif bergerak, cukup tidur, dan tidak merokok. Menurunkan sedikit berat badan pun dapat membantu menurunkan tekanan darah.\n\nJika tekanan darah sering tinggi, jangan menghentikan atau mengubah obat sendiri. Konsultasikan dengan dokter untuk rencana pengobatan yang sesuai.','dr. Nama Dokter, Sp.PD',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(10,'maag-dan-asam-lambung','Maag dan Asam Lambung: Pemicu yang Sering Diabaikan','Gaya Hidup','dewasa','📄','Perih di ulu hati atau rasa panas di dada sering dikaitkan dengan asam lambung. Kenali pemicunya dan kebiasaan yang bisa membantu.','Asam lambung yang naik ke kerongkongan (GERD) dapat menimbulkan rasa terbakar di dada, perih di ulu hati, atau rasa asam di mulut. Keluhan ini sering memburuk setelah makan berporsi besar atau berbaring tidak lama setelah makan.\n\nBeberapa pemicu yang umum: makanan berlemak dan pedas, kopi, minuman bersoda, cokelat, dan alkohol. Setiap orang bereaksi berbeda, jadi catat makanan yang memperburuk keluhan Anda.\n\nKebiasaan yang membantu: makan dengan porsi lebih kecil tetapi lebih sering, tidak langsung berbaring sebelum 2 hingga 3 jam setelah makan, dan menaikkan sedikit kepala tempat tidur. Menurunkan berat badan juga dapat meredakan keluhan.\n\nSegera ke dokter jika nyeri dada menjalar ke lengan, rahang, atau punggung, disertai sesak napas atau keringat dingin. Gejala seperti itu tidak boleh dianggap sekadar maag.','dr. Nama Dokter, Sp.PD',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(11,'mencegah-jatuh-pada-lansia','Mencegah Jatuh pada Lansia di Rumah','Gaya Hidup','lansia','📄','Jatuh adalah penyebab cedera serius pada lansia. Sebagian besar bisa dicegah dengan penataan rumah dan latihan keseimbangan.','Jatuh pada lansia dapat menyebabkan patah tulang dan membuat seseorang takut bergerak, yang justru memperlemah otot. Karena itu pencegahan penting dilakukan sejak dini.\n\nMulai dari rumah: pastikan lantai tidak licin, tidak ada kabel atau karpet yang mudah tersandung, pasang pegangan di kamar mandi, dan gunakan lampu malam di jalur ke kamar mandi.\n\nLatihan keseimbangan dan kekuatan kaki, misalnya berdiri sambil berpegangan atau berjalan pelan di tempat yang aman, dapat membantu. Lakukan dengan pendampingan jika diperlukan.\n\nPeriksakan diri jika pernah jatuh, sering pusing saat berdiri, atau penglihatan menurun. Tinjau juga obat yang diminum bersama dokter atau apoteker, karena beberapa obat dapat menyebabkan pusing.','dr. Nama Dokter, Sp.PD-KGer',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(12,'diabetes-pada-lansia','Diabetes pada Lansia: Pantau Gula Darah dan Pola Makan','Gaya Hidup','lansia','📄','Pada lansia, gula darah perlu dipantau dengan lebih hati-hati. Kenali tanda gula darah tinggi dan risiko gula darah turun terlalu rendah.','Diabetes sering terjadi pada lansia dan kadang tidak disadari. Tanda yang perlu diwaspadai antara lain sering haus, sering buang air kecil, lemas, atau luka yang lama sembuh.\n\nTarget gula darah pada lansia bisa berbeda dari orang dewasa muda, sehingga pengobatannya sebaiknya disesuaikan oleh dokter. Gula darah yang terlalu rendah juga berbahaya, terutama bagi lansia yang tinggal sendiri.\n\nPola makan yang membantu: pilih karbohidrat kompleks, perbanyak sayur, batasi minuman manis, dan jaga porsi. Aktivitas fisik ringan yang rutin, seperti jalan kaki, juga bermanfaat sesuai kemampuan.\n\nJangan mengubah atau menghentikan obat diabetes tanpa petunjuk dokter. Bawa catatan gejala dan hasil pemeriksaan saat kontrol.','dr. Nama Dokter, Sp.PD-KGer',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bidang_dokter`
--

DROP TABLE IF EXISTS `bidang_dokter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bidang_dokter` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jenis_dokter_id` bigint unsigned NOT NULL,
  `slug` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contoh` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` smallint unsigned NOT NULL DEFAULT '0',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bidang_dokter_slug_unique` (`slug`),
  KEY `bidang_dokter_jenis_dokter_id_foreign` (`jenis_dokter_id`),
  CONSTRAINT `bidang_dokter_jenis_dokter_id_foreign` FOREIGN KEY (`jenis_dokter_id`) REFERENCES `jenis_dokter` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bidang_dokter`
--

LOCK TABLES `bidang_dokter` WRITE;
/*!40000 ALTER TABLE `bidang_dokter` DISABLE KEYS */;
INSERT INTO `bidang_dokter` VALUES (1,1,'umum','Dokter Umum','Demam, flu, batuk, diare, nyeri ringan',1,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(2,2,'onkologi','Kanker (Onkologi)','Benjolan mencurigakan, kanker, kemoterapi',2,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(3,2,'kardiologi','Jantung (Kardiologi)','Nyeri dada, jantung berdebar, tekanan darah tinggi',3,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(4,2,'saraf','Saraf & Otak (Neurologi)','Stroke, kejang, kesemutan, sakit kepala berat',4,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(5,2,'paru','Paru & Pernapasan (Pulmonologi)','Asma, TBC, sesak napas berkepanjangan',5,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(6,2,'penyakit-dalam','Penyakit Dalam (Internis)','Diabetes, ginjal, liver, maag kronis',6,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(7,2,'anak','Anak (Spesialis Anak)','Tumbuh kembang, imunisasi, penyakit pada anak',7,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(8,2,'kandungan','Kandungan (Obgyn)','Kehamilan, kesehatan ibu, gangguan haid',8,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(9,2,'kulit','Kulit & Kelamin (Dermatologi)','Jerawat, ruam, gatal, penyakit kulit',9,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(10,2,'mata','Mata (Oftalmologi)','Mata merah, penglihatan kabur',10,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(11,2,'tulang','Tulang & Sendi (Ortopedi)','Patah tulang, nyeri sendi, cedera olahraga',11,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(12,2,'gigi','Gigi & Mulut','Sakit gigi, gusi berdarah',12,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(13,2,'jiwa','Kesehatan Jiwa (Psikiatri)','Cemas, depresi, gangguan tidur, stres',13,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(14,2,'neonatologi','Bayi Baru Lahir (Neonatologi)','Bayi prematur, bayi kuning, sulit menyusu, napas bayi cepat',14,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(15,2,'tumbuh-kembang-anak','Tumbuh Kembang Anak','Terlambat bicara, terlambat berjalan, berat badan anak sulit naik',15,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(16,2,'psikiatri-anak','Psikiatri Anak & Remaja','Anak sulit fokus, cemas, mudah marah, sulit bergaul, masalah perilaku',16,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(17,2,'fertilitas','Program Hamil (Fertilitas)','Sulit hamil, haid tidak teratur, persiapan kehamilan, bayi tabung',17,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(18,2,'onkologi-ginekologi','Kanker Kandungan (Onkologi Ginekologi)','Kanker serviks, kanker ovarium, kista, hasil pap smear tidak normal',18,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(19,2,'fetomaternal','Kehamilan Risiko Tinggi (Fetomaternal)','Hamil dengan hipertensi atau diabetes, gangguan pertumbuhan janin, kehamilan kembar',19,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(20,2,'uroginekologi','Uroginekologi (Kandung Kemih Wanita)','Mengompol, turun peranakan, nyeri panggul, infeksi kandung kemih berulang',20,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(21,2,'mata-retina','Mata Retina (Vitreoretina)','Komplikasi diabetes pada mata, bintik melayang, retina lepas',21,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(22,2,'mata-glaukoma','Mata Glaukoma','Tekanan bola mata tinggi, glaukoma, lapang pandang menyempit',22,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(23,2,'tulang-belakang','Tulang Belakang (Ortopedi Spine)','Saraf kejepit, nyeri pinggang menjalar, skoliosis, bantalan tulang belakang',23,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(24,2,'sendi-lutut-pinggul','Sendi Lutut & Pinggul (Ortopedi)','Radang sendi lutut, nyeri pinggul, penggantian sendi, cedera ligamen lutut',24,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(25,2,'jantung-aritmia','Irama Jantung (Aritmia)','Jantung berdebar, denyut tidak teratur, pingsan mendadak, alat pacu jantung',25,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(26,2,'psikosomatik','Psikosomatik','Keluhan fisik berulang akibat stres, lambung perih dan jantung berdebar karena cemas',26,1,'2026-11-21 06:53:16','2026-11-21 06:53:16'),(27,2,'bedah-onkologi','Bedah Kanker (Bedah Onkologi)','Benjolan payudara, tumor, pengangkatan kanker, tindak lanjut hasil biopsi',27,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(28,2,'bedah-digestif','Bedah Pencernaan (Bedah Digestif)','Batu empedu, wasir, kelainan usus besar, tumor saluran cerna',28,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(29,2,'mikrobiologi-klinik','Mikrobiologi Klinik (Infeksi Kuman)','Hasil kultur kuman, resistensi antibiotik, infeksi yang tidak kunjung sembuh',29,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(30,2,'parasitologi-klinik','Parasitologi Klinik (Cacing & Parasit)','Cacingan, malaria, infeksi parasit, hasil pemeriksaan tinja',30,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(31,2,'farmakologi-klinik','Farmakologi Klinik (Penggunaan Obat)','Interaksi obat, efek samping obat, pemilihan obat yang aman',31,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(32,2,'kedokteran-penerbangan','Kedokteran Penerbangan','Kebugaran terbang, kesehatan awak pesawat, bepergian dengan pesawat saat sakit',32,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(33,2,'kedokteran-kelautan','Kedokteran Kelautan & Hiperbarik','Kebugaran menyelam, penyakit dekompresi, terapi oksigen hiperbarik',33,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(34,2,'perawatan-intensif','Perawatan Intensif (ICU)','Pemulihan setelah perawatan ICU, pendampingan keluarga pasien kritis',34,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(35,2,'kedokteran-keluarga','Kedokteran Keluarga','Kesehatan seluruh anggota keluarga, penyakit kronis, pencegahan dan rujukan',35,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(36,2,'kedokteran-forensik','Kedokteran Forensik & Medikolegal','Visum, pertanyaan hukum kesehatan, kekerasan dan cedera',36,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(37,2,'konservasi-gigi','Tambal & Saluran Akar (Konservasi Gigi)','Gigi berlubang, perawatan saluran akar, tambalan estetik, gigi sensitif',37,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(38,2,'periodonsia','Gusi & Penyangga Gigi (Periodonsia)','Gusi berdarah, karang gigi, gigi goyang, radang gusi',38,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(39,2,'prostodonsia','Gigi Tiruan (Prostodonsia)','Gigi palsu, mahkota dan jembatan gigi, implan gigi, gigi hilang',39,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(40,2,'gigi-anak','Gigi Anak (Kedokteran Gigi Anak)','Gigi susu berlubang, pertumbuhan gigi anak, anak takut ke dokter gigi',40,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(41,2,'penyakit-mulut','Penyakit Mulut','Sariawan berulang, bercak putih di mulut, lidah nyeri, mulut kering',41,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(42,2,'radiologi-gigi','Radiologi Kedokteran Gigi (Rontgen Gigi)','Rontgen panoramik, gigi bungsu, pemeriksaan rahang',42,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(43,2,'tht','Telinga, Hidung & Tenggorok (THT)','Telinga berdenging, sinusitis, amandel, suara serak, hidung tersumbat',43,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(44,2,'bedah-umum','Bedah Umum','Benjolan, hernia, usus buntu, luka yang perlu tindakan',44,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(45,2,'urologi','Saluran Kemih & Prostat (Urologi)','Batu ginjal, sulit buang air kecil, gangguan prostat',45,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(46,2,'radiologi','Radiologi (Rontgen, USG & CT Scan)','Penjelasan hasil rontgen, USG, CT scan, dan MRI',46,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(47,2,'anestesiologi','Anestesi & Nyeri (Anestesiologi)','Persiapan bius sebelum operasi, nyeri kronis',47,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(48,2,'gizi-klinik','Gizi Klinik','Diet untuk penyakit tertentu, berat badan, gizi anak dan ibu hamil',48,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(49,2,'rehabilitasi-medik','Rehabilitasi Medik (Fisioterapi)','Pemulihan pascastroke, nyeri punggung, cedera, terapi gerak',49,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(50,2,'bedah-saraf','Bedah Saraf','Tumor otak, cedera kepala, saraf terjepit, hidrosefalus',50,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(51,2,'bedah-plastik','Bedah Plastik & Estetik','Bekas luka, luka bakar, bedah rekonstruksi, operasi estetik',51,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(52,2,'bedah-anak','Bedah Anak','Hernia pada anak, kelainan bawaan, usus buntu pada anak',52,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(53,2,'bedah-toraks-vaskular','Bedah Toraks, Jantung & Vaskular','Bedah jantung, varises, penyempitan pembuluh darah',53,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(54,2,'kedokteran-olahraga','Kedokteran Olahraga','Cedera olahraga, kebugaran, program latihan yang aman',54,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(55,2,'kedokteran-okupasi','Kedokteran Okupasi (Kesehatan Kerja)','Penyakit akibat kerja, pemeriksaan kesehatan karyawan',55,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(56,2,'patologi-klinik','Patologi Klinik (Laboratorium)','Penjelasan hasil tes darah dan pemeriksaan laboratorium',56,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(57,2,'patologi-anatomi','Patologi Anatomi (Hasil Biopsi)','Hasil biopsi, pemeriksaan jaringan, pap smear',57,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(58,2,'radiasi-onkologi','Radioterapi (Radiasi Onkologi)','Terapi radiasi untuk kanker, konsultasi sebelum radioterapi',58,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(59,2,'endokrin','Hormon & Diabetes (Endokrinologi)','Diabetes, gangguan tiroid, kelainan hormon, obesitas',59,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(60,2,'gastroenterohepatologi','Pencernaan & Hati (Gastroenterohepatologi)','Nyeri lambung kronis, hepatitis, penyakit liver, gangguan usus',60,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(61,2,'nefrologi','Ginjal & Hipertensi (Nefrologi)','Gagal ginjal, cuci darah, tekanan darah sulit terkontrol',61,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(62,2,'reumatologi','Sendi & Autoimun (Reumatologi)','Nyeri sendi, asam urat, lupus, radang sendi',62,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(63,2,'geriatri','Kesehatan Lansia (Geriatri)','Penyakit pada lansia, pikun, mudah jatuh, banyak obat',63,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(64,2,'penyakit-tropik-infeksi','Penyakit Tropik & Infeksi','DBD, tifus, malaria, HIV, infeksi berulang',64,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(65,2,'alergi-imunologi','Alergi & Imunologi','Alergi makanan, biduran, asma alergi, daya tahan tubuh',65,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(66,2,'hematologi-onkologi','Darah & Kanker Darah (Hematologi-Onkologi)','Anemia, kelainan darah, leukemia, limfoma',66,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(67,2,'andrologi','Kesehatan Pria (Andrologi)','Gangguan kesuburan pria, disfungsi ereksi, kesehatan reproduksi pria',67,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(68,2,'gawat-darurat','Kegawatdaruratan (Emergensi)','Penanganan awal cedera, keracunan, konsultasi setelah dari IGD',68,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(69,2,'akupunktur-medik','Akupunktur Medik','Nyeri kronis, migrain, gangguan otot dan saraf',69,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(70,2,'ortodonti','Kawat Gigi (Ortodonti)','Gigi berantakan, gigi tonggos, perawatan kawat gigi',70,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(71,2,'bedah-mulut','Bedah Mulut & Rahang','Cabut gigi bungsu, kista rahang, cedera rahang',71,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(72,2,'kedokteran-nuklir','Kedokteran Nuklir','Sidik tulang, tiroid, dan jantung; terapi yodium radioaktif',72,1,'2026-11-21 06:57:40','2026-11-21 06:57:40');
/*!40000 ALTER TABLE `bidang_dokter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctors`
--

DROP TABLE IF EXISTS `doctors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `spesialis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bidang` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'umum',
  `ikon` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 0xF09FA791E2808DE29A95EFB88F,
  `jadwal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `durasi_menit` smallint unsigned NOT NULL DEFAULT '30',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar_fokus_x` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_fokus_y` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_zoom` smallint unsigned NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctors`
--

LOCK TABLES `doctors` WRITE;
/*!40000 ALTER TABLE `doctors` DISABLE KEYS */;
INSERT INTO `doctors` VALUES (1,'dr. Nama Dokter, Sp.A','Spesialis Anak','anak','stethoscope','Senin–Jumat, 09.00–12.00',30,1,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(2,'dr. Nama Dokter, Sp.OG','Spesialis Kandungan','kandungan','stethoscope','Senin, Rabu, Jumat, 13.00–16.00',30,1,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(3,'Nama, S.Psi., M.Psi.','Psikolog','jiwa','heart','Selasa dan Kamis, 10.00–15.00',30,1,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(4,'Apt. Nama, S.Farm','Apoteker','umum','pill','Setiap hari, 08.00–20.00',30,1,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00');
/*!40000 ALTER TABLE `doctors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jadwal_dokter`
--

DROP TABLE IF EXISTS `jadwal_dokter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal_dokter` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint unsigned NOT NULL,
  `hari` tinyint unsigned NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `durasi_menit` smallint unsigned NOT NULL DEFAULT '30',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_dokter_doctor_id_hari_index` (`doctor_id`,`hari`),
  CONSTRAINT `jadwal_dokter_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=166 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal_dokter`
--

LOCK TABLES `jadwal_dokter` WRITE;
/*!40000 ALTER TABLE `jadwal_dokter` DISABLE KEYS */;
INSERT INTO `jadwal_dokter` VALUES (1,2,1,'08:00:00','12:00:00',20,1,'2026-11-21 06:49:41','2026-11-21 06:49:41'),(2,2,2,'08:00:00','12:00:00',20,1,'2026-11-21 06:49:41','2026-11-21 06:49:41'),(3,2,3,'08:00:00','12:00:00',20,1,'2026-11-21 06:49:41','2026-11-21 06:49:41'),(4,2,4,'08:00:00','12:00:00',20,1,'2026-11-21 06:49:41','2026-11-21 06:49:41'),(5,2,5,'08:00:00','12:00:00',20,1,'2026-11-21 06:49:41','2026-11-21 06:49:41'),(6,3,1,'13:00:00','17:00:00',20,1,'2026-11-21 06:49:42','2026-11-21 06:49:42'),(7,3,2,'13:00:00','17:00:00',20,1,'2026-11-21 06:49:42','2026-11-21 06:49:42'),(8,3,3,'13:00:00','17:00:00',20,1,'2026-11-21 06:49:42','2026-11-21 06:49:42'),(9,3,4,'13:00:00','17:00:00',20,1,'2026-11-21 06:49:42','2026-11-21 06:49:42'),(10,3,5,'13:00:00','17:00:00',20,1,'2026-11-21 06:49:42','2026-11-21 06:49:42'),(11,4,1,'09:00:00','13:00:00',20,1,'2026-11-21 06:49:43','2026-11-21 06:49:43'),(12,4,3,'09:00:00','13:00:00',20,1,'2026-11-21 06:49:43','2026-11-21 06:49:43'),(13,4,5,'09:00:00','13:00:00',20,1,'2026-11-21 06:49:43','2026-11-21 06:49:43'),(14,4,6,'09:00:00','13:00:00',20,1,'2026-11-21 06:49:43','2026-11-21 06:49:43'),(15,5,1,'09:00:00','12:00:00',30,1,'2026-11-21 06:49:43','2026-11-21 06:49:43'),(16,5,2,'09:00:00','12:00:00',30,1,'2026-11-21 06:49:43','2026-11-21 06:49:43'),(17,5,3,'09:00:00','12:00:00',30,1,'2026-11-21 06:49:43','2026-11-21 06:49:43'),(18,5,4,'09:00:00','12:00:00',30,1,'2026-11-21 06:49:43','2026-11-21 06:49:43'),(19,5,5,'09:00:00','12:00:00',30,1,'2026-11-21 06:49:43','2026-11-21 06:49:43'),(20,6,1,'13:00:00','16:00:00',30,1,'2026-11-21 06:49:44','2026-11-21 06:49:44'),(21,6,3,'13:00:00','16:00:00',30,1,'2026-11-21 06:49:44','2026-11-21 06:49:44'),(22,6,5,'13:00:00','16:00:00',30,1,'2026-11-21 06:49:44','2026-11-21 06:49:44'),(23,7,2,'09:00:00','13:00:00',30,1,'2026-11-21 06:49:45','2026-11-21 06:49:45'),(24,7,4,'09:00:00','13:00:00',30,1,'2026-11-21 06:49:45','2026-11-21 06:49:45'),(25,8,1,'10:00:00','14:00:00',30,1,'2026-11-21 06:49:45','2026-11-21 06:49:45'),(26,8,2,'10:00:00','14:00:00',30,1,'2026-11-21 06:49:45','2026-11-21 06:49:45'),(27,8,3,'10:00:00','14:00:00',30,1,'2026-11-21 06:49:45','2026-11-21 06:49:45'),(28,8,4,'10:00:00','14:00:00',30,1,'2026-11-21 06:49:45','2026-11-21 06:49:45'),(29,8,5,'10:00:00','14:00:00',30,1,'2026-11-21 06:49:45','2026-11-21 06:49:45'),(30,9,2,'09:00:00','12:00:00',30,1,'2026-11-21 06:49:46','2026-11-21 06:49:46'),(31,9,4,'09:00:00','12:00:00',30,1,'2026-11-21 06:49:46','2026-11-21 06:49:46'),(32,9,6,'09:00:00','12:00:00',30,1,'2026-11-21 06:49:46','2026-11-21 06:49:46'),(33,10,1,'14:00:00','17:00:00',30,1,'2026-11-21 06:49:47','2026-11-21 06:49:47'),(34,10,3,'14:00:00','17:00:00',30,1,'2026-11-21 06:49:47','2026-11-21 06:49:47'),(35,10,5,'14:00:00','17:00:00',30,1,'2026-11-21 06:49:47','2026-11-21 06:49:47'),(36,11,2,'10:00:00','15:00:00',45,1,'2026-11-21 06:49:47','2026-11-21 06:49:47'),(37,11,4,'10:00:00','15:00:00',45,1,'2026-11-21 06:49:47','2026-11-21 06:49:47'),(38,12,1,'09:00:00','12:00:00',30,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(39,12,3,'09:00:00','12:00:00',30,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(40,13,2,'13:00:00','16:00:00',45,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(41,13,4,'13:00:00','16:00:00',45,1,'2026-11-21 06:53:17','2026-11-21 06:53:17'),(42,14,1,'14:00:00','17:00:00',45,1,'2026-11-21 06:53:18','2026-11-21 06:53:18'),(43,14,5,'14:00:00','17:00:00',45,1,'2026-11-21 06:53:18','2026-11-21 06:53:18'),(44,15,2,'10:00:00','13:00:00',30,1,'2026-11-21 06:53:19','2026-11-21 06:53:19'),(45,15,4,'10:00:00','13:00:00',30,1,'2026-11-21 06:53:19','2026-11-21 06:53:19'),(46,16,3,'13:00:00','17:00:00',30,1,'2026-11-21 06:53:19','2026-11-21 06:53:19'),(47,17,1,'08:00:00','11:00:00',30,1,'2026-11-21 06:53:20','2026-11-21 06:53:20'),(48,17,4,'08:00:00','11:00:00',30,1,'2026-11-21 06:53:20','2026-11-21 06:53:20'),(49,18,5,'09:00:00','13:00:00',30,1,'2026-11-21 06:53:21','2026-11-21 06:53:21'),(50,19,2,'14:00:00','17:00:00',20,1,'2026-11-21 06:53:21','2026-11-21 06:53:21'),(51,19,5,'14:00:00','17:00:00',20,1,'2026-11-21 06:53:21','2026-11-21 06:53:21'),(52,20,1,'10:00:00','13:00:00',20,1,'2026-11-21 06:53:22','2026-11-21 06:53:22'),(53,20,3,'10:00:00','13:00:00',20,1,'2026-11-21 06:53:22','2026-11-21 06:53:22'),(54,21,4,'14:00:00','18:00:00',30,1,'2026-11-21 06:53:23','2026-11-21 06:53:23'),(55,22,2,'15:00:00','18:00:00',30,1,'2026-11-21 06:53:23','2026-11-21 06:53:23'),(56,22,6,'09:00:00','12:00:00',30,1,'2026-11-21 06:53:23','2026-11-21 06:53:23'),(57,23,3,'08:00:00','11:00:00',30,1,'2026-11-21 06:53:24','2026-11-21 06:53:24'),(58,23,5,'08:00:00','11:00:00',30,1,'2026-11-21 06:53:24','2026-11-21 06:53:24'),(59,24,1,'10:00:00','13:00:00',45,1,'2026-11-21 06:53:25','2026-11-21 06:53:25'),(60,24,4,'10:00:00','13:00:00',45,1,'2026-11-21 06:53:25','2026-11-21 06:53:25'),(61,25,2,'13:00:00','16:00:00',30,1,'2026-11-21 06:53:25','2026-11-21 06:53:25'),(62,26,4,'13:00:00','16:00:00',30,1,'2026-11-21 06:53:26','2026-11-21 06:53:26'),(63,26,5,'13:00:00','16:00:00',30,1,'2026-11-21 06:53:26','2026-11-21 06:53:26'),(64,27,3,'09:00:00','11:00:00',20,1,'2026-11-21 06:53:27','2026-11-21 06:53:27'),(65,28,5,'09:00:00','11:00:00',20,1,'2026-11-21 06:53:27','2026-11-21 06:53:27'),(66,29,2,'14:00:00','16:00:00',20,1,'2026-11-21 06:53:28','2026-11-21 06:53:28'),(67,29,4,'14:00:00','16:00:00',20,1,'2026-11-21 06:53:28','2026-11-21 06:53:28'),(68,30,6,'09:00:00','12:00:00',30,1,'2026-11-21 06:53:29','2026-11-21 06:53:29'),(69,31,6,'13:00:00','16:00:00',30,1,'2026-11-21 06:53:29','2026-11-21 06:53:29'),(70,32,1,'19:00:00','21:00:00',20,1,'2026-11-21 06:53:30','2026-11-21 06:53:30'),(71,32,2,'19:00:00','21:00:00',20,1,'2026-11-21 06:53:30','2026-11-21 06:53:30'),(72,32,3,'19:00:00','21:00:00',20,1,'2026-11-21 06:53:30','2026-11-21 06:53:30'),(73,32,4,'19:00:00','21:00:00',20,1,'2026-11-21 06:53:30','2026-11-21 06:53:30'),(74,32,5,'19:00:00','21:00:00',20,1,'2026-11-21 06:53:30','2026-11-21 06:53:30'),(75,33,1,'08:00:00','12:00:00',30,1,'2026-11-21 06:53:31','2026-11-21 06:53:31'),(76,33,2,'08:00:00','12:00:00',30,1,'2026-11-21 06:53:31','2026-11-21 06:53:31'),(77,33,3,'08:00:00','12:00:00',30,1,'2026-11-21 06:53:31','2026-11-21 06:53:31'),(78,33,4,'08:00:00','12:00:00',30,1,'2026-11-21 06:53:31','2026-11-21 06:53:31'),(79,33,5,'08:00:00','12:00:00',30,1,'2026-11-21 06:53:31','2026-11-21 06:53:31'),(80,34,4,'10:00:00','12:00:00',30,1,'2026-11-21 06:53:31','2026-11-21 06:53:31'),(81,35,1,'09:00:00','12:00:00',30,1,'2026-11-21 06:53:32','2026-11-21 06:53:32'),(82,35,3,'09:00:00','12:00:00',30,1,'2026-11-21 06:53:32','2026-11-21 06:53:32'),(83,35,5,'09:00:00','12:00:00',30,1,'2026-11-21 06:53:32','2026-11-21 06:53:32'),(84,36,2,'13:00:00','16:00:00',30,1,'2026-11-21 06:53:32','2026-11-21 06:53:32'),(85,36,4,'13:00:00','16:00:00',30,1,'2026-11-21 06:53:32','2026-11-21 06:53:32'),(86,37,1,'14:00:00','17:00:00',30,1,'2026-11-21 06:53:33','2026-11-21 06:53:33'),(87,37,4,'14:00:00','17:00:00',30,1,'2026-11-21 06:53:33','2026-11-21 06:53:33'),(88,38,3,'09:00:00','12:00:00',30,1,'2026-11-21 06:53:34','2026-11-21 06:53:34'),(89,38,6,'09:00:00','12:00:00',30,1,'2026-11-21 06:53:34','2026-11-21 06:53:34'),(90,39,5,'13:00:00','16:00:00',20,1,'2026-11-21 06:53:34','2026-11-21 06:53:34'),(91,40,2,'10:00:00','13:00:00',20,1,'2026-11-21 06:53:35','2026-11-21 06:53:35'),(92,40,6,'10:00:00','13:00:00',20,1,'2026-11-21 06:53:35','2026-11-21 06:53:35'),(93,41,1,'09:00:00','12:00:00',20,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(94,41,3,'09:00:00','12:00:00',20,1,'2026-11-21 06:57:40','2026-11-21 06:57:40'),(95,42,2,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:41','2026-11-21 06:57:41'),(96,42,4,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:41','2026-11-21 06:57:41'),(97,43,1,'14:00:00','17:00:00',30,1,'2026-11-21 06:57:41','2026-11-21 06:57:41'),(98,43,3,'14:00:00','17:00:00',30,1,'2026-11-21 06:57:41','2026-11-21 06:57:41'),(99,43,5,'14:00:00','17:00:00',30,1,'2026-11-21 06:57:41','2026-11-21 06:57:41'),(100,44,1,'08:00:00','11:00:00',20,1,'2026-11-21 06:57:42','2026-11-21 06:57:42'),(101,44,2,'08:00:00','11:00:00',20,1,'2026-11-21 06:57:42','2026-11-21 06:57:42'),(102,44,3,'08:00:00','11:00:00',20,1,'2026-11-21 06:57:42','2026-11-21 06:57:42'),(103,44,4,'08:00:00','11:00:00',20,1,'2026-11-21 06:57:42','2026-11-21 06:57:42'),(104,44,5,'08:00:00','11:00:00',20,1,'2026-11-21 06:57:42','2026-11-21 06:57:42'),(105,45,3,'10:00:00','13:00:00',20,1,'2026-11-21 06:57:43','2026-11-21 06:57:43'),(106,45,6,'09:00:00','12:00:00',20,1,'2026-11-21 06:57:43','2026-11-21 06:57:43'),(107,46,2,'09:00:00','12:00:00',45,1,'2026-11-21 06:57:44','2026-11-21 06:57:44'),(108,46,4,'09:00:00','12:00:00',45,1,'2026-11-21 06:57:44','2026-11-21 06:57:44'),(109,47,1,'09:00:00','12:00:00',45,1,'2026-11-21 06:57:44','2026-11-21 06:57:44'),(110,47,3,'09:00:00','12:00:00',45,1,'2026-11-21 06:57:44','2026-11-21 06:57:44'),(111,47,5,'09:00:00','12:00:00',45,1,'2026-11-21 06:57:44','2026-11-21 06:57:44'),(112,48,4,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:45','2026-11-21 06:57:45'),(113,49,2,'15:00:00','18:00:00',30,1,'2026-11-21 06:57:46','2026-11-21 06:57:46'),(114,49,5,'15:00:00','18:00:00',30,1,'2026-11-21 06:57:46','2026-11-21 06:57:46'),(115,50,1,'10:00:00','13:00:00',30,1,'2026-11-21 06:57:46','2026-11-21 06:57:46'),(116,50,4,'10:00:00','13:00:00',30,1,'2026-11-21 06:57:46','2026-11-21 06:57:46'),(117,51,3,'13:00:00','17:00:00',30,1,'2026-11-21 06:57:47','2026-11-21 06:57:47'),(118,52,2,'16:00:00','19:00:00',30,1,'2026-11-21 06:57:48','2026-11-21 06:57:48'),(119,52,4,'16:00:00','19:00:00',30,1,'2026-11-21 06:57:48','2026-11-21 06:57:48'),(120,52,6,'09:00:00','12:00:00',30,1,'2026-11-21 06:57:48','2026-11-21 06:57:48'),(121,53,1,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:48','2026-11-21 06:57:48'),(122,53,2,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:48','2026-11-21 06:57:48'),(123,53,3,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:48','2026-11-21 06:57:48'),(124,53,4,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:48','2026-11-21 06:57:48'),(125,53,5,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:48','2026-11-21 06:57:48'),(126,54,1,'08:00:00','10:00:00',20,1,'2026-11-21 06:57:49','2026-11-21 06:57:49'),(127,54,3,'08:00:00','10:00:00',20,1,'2026-11-21 06:57:49','2026-11-21 06:57:49'),(128,54,5,'08:00:00','10:00:00',20,1,'2026-11-21 06:57:49','2026-11-21 06:57:49'),(129,55,2,'10:00:00','12:00:00',20,1,'2026-11-21 06:57:49','2026-11-21 06:57:49'),(130,55,4,'10:00:00','12:00:00',20,1,'2026-11-21 06:57:50','2026-11-21 06:57:50'),(131,56,1,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:50','2026-11-21 06:57:50'),(132,56,4,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:50','2026-11-21 06:57:50'),(133,57,2,'09:00:00','12:00:00',30,1,'2026-11-21 06:57:51','2026-11-21 06:57:51'),(134,57,5,'09:00:00','12:00:00',30,1,'2026-11-21 06:57:51','2026-11-21 06:57:51'),(135,58,1,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:51','2026-11-21 06:57:51'),(136,58,3,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:51','2026-11-21 06:57:51'),(137,59,2,'14:00:00','17:00:00',30,1,'2026-11-21 06:57:52','2026-11-21 06:57:52'),(138,59,4,'14:00:00','17:00:00',30,1,'2026-11-21 06:57:52','2026-11-21 06:57:52'),(139,60,3,'10:00:00','13:00:00',30,1,'2026-11-21 06:57:53','2026-11-21 06:57:53'),(140,60,5,'10:00:00','13:00:00',30,1,'2026-11-21 06:57:53','2026-11-21 06:57:53'),(141,61,1,'08:00:00','11:00:00',45,1,'2026-11-21 06:57:53','2026-11-21 06:57:53'),(142,61,4,'08:00:00','11:00:00',45,1,'2026-11-21 06:57:53','2026-11-21 06:57:53'),(143,62,2,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:54','2026-11-21 06:57:54'),(144,62,5,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:54','2026-11-21 06:57:54'),(145,63,1,'15:00:00','18:00:00',30,1,'2026-11-21 06:57:55','2026-11-21 06:57:55'),(146,63,3,'15:00:00','18:00:00',30,1,'2026-11-21 06:57:55','2026-11-21 06:57:55'),(147,63,5,'15:00:00','18:00:00',30,1,'2026-11-21 06:57:55','2026-11-21 06:57:55'),(148,64,4,'09:00:00','13:00:00',30,1,'2026-11-21 06:57:55','2026-11-21 06:57:55'),(149,65,2,'16:00:00','19:00:00',30,1,'2026-11-21 06:57:56','2026-11-21 06:57:56'),(150,65,6,'10:00:00','13:00:00',30,1,'2026-11-21 06:57:56','2026-11-21 06:57:56'),(151,66,1,'18:00:00','21:00:00',20,1,'2026-11-21 06:57:57','2026-11-21 06:57:57'),(152,66,2,'18:00:00','21:00:00',20,1,'2026-11-21 06:57:57','2026-11-21 06:57:57'),(153,66,3,'18:00:00','21:00:00',20,1,'2026-11-21 06:57:57','2026-11-21 06:57:57'),(154,66,4,'18:00:00','21:00:00',20,1,'2026-11-21 06:57:57','2026-11-21 06:57:57'),(155,66,5,'18:00:00','21:00:00',20,1,'2026-11-21 06:57:57','2026-11-21 06:57:57'),(156,67,2,'09:00:00','12:00:00',45,1,'2026-11-21 06:57:57','2026-11-21 06:57:57'),(157,67,4,'09:00:00','12:00:00',45,1,'2026-11-21 06:57:57','2026-11-21 06:57:57'),(158,67,6,'09:00:00','12:00:00',45,1,'2026-11-21 06:57:57','2026-11-21 06:57:57'),(159,68,1,'14:00:00','17:00:00',30,1,'2026-11-21 06:57:58','2026-11-21 06:57:58'),(160,68,3,'14:00:00','17:00:00',30,1,'2026-11-21 06:57:58','2026-11-21 06:57:58'),(161,68,6,'14:00:00','17:00:00',30,1,'2026-11-21 06:57:58','2026-11-21 06:57:58'),(162,69,2,'09:00:00','12:00:00',30,1,'2026-11-21 06:57:59','2026-11-21 06:57:59'),(163,69,5,'09:00:00','12:00:00',30,1,'2026-11-21 06:57:59','2026-11-21 06:57:59'),(164,70,3,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:59','2026-11-21 06:57:59'),(165,70,5,'13:00:00','16:00:00',30,1,'2026-11-21 06:57:59','2026-11-21 06:57:59');
/*!40000 ALTER TABLE `jadwal_dokter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jadwal_khusus`
--

DROP TABLE IF EXISTS `jadwal_khusus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal_khusus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `durasi_menit` smallint unsigned NOT NULL DEFAULT '30',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_khusus_doctor_id_tanggal_index` (`doctor_id`,`tanggal`),
  CONSTRAINT `jadwal_khusus_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal_khusus`
--

LOCK TABLES `jadwal_khusus` WRITE;
/*!40000 ALTER TABLE `jadwal_khusus` DISABLE KEYS */;
/*!40000 ALTER TABLE `jadwal_khusus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jadwal_libur`
--

DROP TABLE IF EXISTS `jadwal_libur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal_libur` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `alasan` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_libur_doctor_id_tanggal_index` (`doctor_id`,`tanggal`),
  CONSTRAINT `jadwal_libur_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal_libur`
--

LOCK TABLES `jadwal_libur` WRITE;
/*!40000 ALTER TABLE `jadwal_libur` DISABLE KEYS */;
/*!40000 ALTER TABLE `jadwal_libur` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jenis_dokter`
--

DROP TABLE IF EXISTS `jenis_dokter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_dokter` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dokter',
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ikon` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'stethoscope',
  `urutan` smallint unsigned NOT NULL DEFAULT '0',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jenis_dokter_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jenis_dokter`
--

LOCK TABLES `jenis_dokter` WRITE;
/*!40000 ALTER TABLE `jenis_dokter` DISABLE KEYS */;
INSERT INTO `jenis_dokter` VALUES (1,'umum','Dokter Umum','Penyakit biasa','Untuk keluhan umum dan penyakit biasa, seperti demam, flu, batuk, diare, sakit kepala, nyeri ringan, dan konsultasi kesehatan rutin.','user',1,1,'2026-11-21 06:49:39','2026-11-21 06:49:39'),(2,'spesialis','Dokter Spesialis','Penyakit khusus','Untuk penyakit yang membutuhkan keahlian khusus, seperti kanker, penyakit jantung, stroke, paru, kehamilan, dan lainnya. Pilih bidang sesuai keluhan Anda.','stethoscope',2,1,'2026-11-21 06:49:39','2026-11-21 06:49:39');
/*!40000 ALTER TABLE `jenis_dokter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_obat`
--

DROP TABLE IF EXISTS `kategori_obat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori_obat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ikon` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pill',
  `urutan` smallint unsigned NOT NULL DEFAULT '0',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar_fokus_x` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_fokus_y` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_zoom` smallint unsigned NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_obat_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_obat`
--

LOCK TABLES `kategori_obat` WRITE;
/*!40000 ALTER TABLE `kategori_obat` DISABLE KEYS */;
INSERT INTO `kategori_obat` VALUES (1,'demam','Obat demam & nyeri','thermometer',1,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(2,'maag','Obat maag & asam lambung','flame',2,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(3,'alergi','Obat alergi','wind',3,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(4,'cairan','Diare & dehidrasi','droplet',4,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(5,'suplemen','Vitamin & suplemen','sun',5,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(6,'lainnya','Lainnya','pill',99,NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00');
/*!40000 ALTER TABLE `kategori_obat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `konsultasi`
--

DROP TABLE IF EXISTS `konsultasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `konsultasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `doctor_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terjadwal',
  `slot_kunci` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keluhan` text COLLATE utf8mb4_unicode_ci,
  `catatan_dokter` text COLLATE utf8mb4_unicode_ci,
  `alasan_batal` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alasan_kode` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doctor_rekomendasi_id` bigint unsigned DEFAULT NULL,
  `dibatalkan_oleh` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jadwal_ulang_dari_id` bigint unsigned DEFAULT NULL,
  `check_in_at` timestamp NULL DEFAULT NULL,
  `selesai_at` timestamp NULL DEFAULT NULL,
  `pengingat_at` timestamp NULL DEFAULT NULL,
  `tidak_hadir_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `konsultasi_kode_unique` (`kode`),
  UNIQUE KEY `konsultasi_qr_token_unique` (`qr_token`),
  UNIQUE KEY `konsultasi_slot_kunci_unique` (`slot_kunci`),
  KEY `konsultasi_jadwal_ulang_dari_id_foreign` (`jadwal_ulang_dari_id`),
  KEY `konsultasi_user_id_status_index` (`user_id`,`status`),
  KEY `konsultasi_doctor_id_tanggal_status_index` (`doctor_id`,`tanggal`,`status`),
  KEY `konsultasi_doctor_rekomendasi_id_index` (`doctor_rekomendasi_id`),
  CONSTRAINT `konsultasi_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `konsultasi_jadwal_ulang_dari_id_foreign` FOREIGN KEY (`jadwal_ulang_dari_id`) REFERENCES `konsultasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `konsultasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `konsultasi`
--

LOCK TABLES `konsultasi` WRITE;
/*!40000 ALTER TABLE `konsultasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `konsultasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `medicines`
--

DROP TABLE IF EXISTS `medicines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `medicines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ikon` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 0xF09F928A,
  `kategori` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `untuk` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `cara_pakai` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `perhatian` json NOT NULL,
  `kapan_ke_dokter` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar_fokus_x` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_fokus_y` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_zoom` smallint unsigned NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `medicines_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `medicines`
--

LOCK TABLES `medicines` WRITE;
/*!40000 ALTER TABLE `medicines` DISABLE KEYS */;
INSERT INTO `medicines` VALUES (1,'paracetamol','Paracetamol','🌡️','demam','Pereda demam dan nyeri ringan','Demam, sakit kepala, nyeri ringan seperti sakit gigi atau nyeri haid.','Ikuti aturan pakai pada kemasan atau anjuran apoteker. Jangan melebihi dosis harian yang tertera.','[\"Periksa kandungan parasetamol pada obat flu kombinasi agar tidak terminum dua kali.\", \"Hati-hati pada penderita gangguan hati atau yang rutin minum alkohol.\", \"Untuk anak, gunakan hanya sesuai anjuran dokter atau tenaga kesehatan.\"]','Demam lebih dari tiga hari, atau nyeri tidak membaik setelah beberapa hari.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(2,'ibuprofen','Ibuprofen','💊','demam','Pereda nyeri dan peradangan','Nyeri otot, nyeri sendi ringan, nyeri haid, dan demam.','Diminum setelah makan untuk mengurangi iritasi lambung. Ikuti aturan pakai pada kemasan.','[\"Hindari bila memiliki riwayat maag atau tukak lambung tanpa anjuran dokter.\", \"Tidak dianjurkan bagi penderita gangguan ginjal, dan perlu hati-hati pada penderita tekanan darah tinggi atau gagal jantung.\", \"Jangan dikombinasikan dengan obat antiinflamasi lain tanpa anjuran dokter.\"]','Nyeri hebat yang tidak membaik, bengkak besar, atau disertai nyeri perut dan BAB berwarna hitam.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(3,'antasida','Antasida','🫙','maag','Meredakan nyeri lambung dan perih ulu hati','Perih di ulu hati, rasa panas di dada, dan kembung ringan akibat asam lambung.','Biasanya diminum saat keluhan muncul, sesuai aturan pada kemasan. Beri jeda dengan obat lain sesuai anjuran apoteker.','[\"Antasida dapat mengganggu penyerapan beberapa obat, jadi beri jeda waktu bila minum obat lain.\", \"Jangan dipakai untuk menutupi nyeri dada yang menjalar ke lengan atau leher, karena bisa berasal dari jantung.\"]','Keluhan sering kambuh, muntah darah, BAB hitam, atau berat badan turun tanpa sebab.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(4,'oralit','Oralit','💧','cairan','Pengganti cairan dan elektrolit','Diare, muntah, atau dehidrasi ringan.','Larutkan sesuai petunjuk pada kemasan dan minum sedikit demi sedikit tetapi sering. Pada anak, ikuti anjuran tenaga kesehatan.','[\"Gunakan air matang dan larutkan sesuai takaran, jangan terlalu pekat atau terlalu encer.\", \"Jika muntah terus-menerus, tetap minum perlahan dan segera periksa bila tanda dehidrasi memburuk.\"]','Diare lebih dari dua hari, ada darah dalam tinja, mulut kering, buang air kecil sangat sedikit, atau bayi tampak lemas.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(5,'loratadin','Loratadin','🤧','alergi','Antihistamin untuk alergi','Bersin, hidung gatal atau berair, dan gatal akibat alergi musiman atau debu.','Ikuti aturan pakai pada kemasan. Obat ini umumnya tidak menimbulkan kantuk berat, tetapi reaksi tiap orang berbeda.','[\"Konsultasikan dengan apoteker bila sedang minum obat lain.\", \"Berhati-hatilah saat mengemudi sampai Anda tahu reaksi tubuh Anda.\"]','Gatal disertai bengkak di wajah atau sesak napas (segera ke fasilitas darurat), atau alergi yang tidak membaik.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(6,'vitamin-c','Vitamin C (Suplemen)','🍊','suplemen','Suplemen pelengkap gizi','Pelengkap kebutuhan vitamin C harian, terutama bila asupan buah dan sayur kurang.','Gunakan sesuai anjuran pada kemasan. Suplemen tidak menggantikan makanan bergizi seimbang.','[\"Konsumsi berlebihan dapat menyebabkan gangguan pencernaan.\", \"Suplemen tidak secara pasti mengobati atau mencegah flu.\"]','Jika sering sakit, sulit makan, atau memiliki penyakit kronis, konsultasikan kebutuhan vitamin dengan tenaga kesehatan.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00');
/*!40000 ALTER TABLE `medicines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026_10_11_000000_create_users_table',1),(2,'2026_10_11_000001_create_sehatku_tables',1),(3,'2026_10_11_000002_create_settings_table',1),(4,'2026_10_11_000003_add_kelompok_to_articles',1),(5,'2026_10_11_000004_create_riwayat_cek_table',1),(6,'2026_10_11_000005_create_videos_table',1),(7,'2026_10_11_000006_add_kategori_to_medicines',1),(8,'2026_10_11_000007_update_banner_default',1),(9,'2026_10_11_000008_create_kategori_obat_table',1),(10,'2026_10_12_000001_tambah_gambar_ke_kategori_obat',1),(11,'2026_10_12_000002_create_article_video_table',1),(12,'2026_10_12_000003_hapus_article_video',1),(13,'2026_11_01_000001_tambah_peran_dan_profil_dokter',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recipes`
--

DROP TABLE IF EXISTS `recipes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recipes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ikon` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 0xF09F8DBDEFB88F,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tujuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu_menit` smallint unsigned NOT NULL,
  `porsi` tinyint unsigned NOT NULL DEFAULT '2',
  `bahan` json NOT NULL,
  `langkah` json NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar_fokus_x` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_fokus_y` tinyint unsigned NOT NULL DEFAULT '50',
  `gambar_zoom` smallint unsigned NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `recipes_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recipes`
--

LOCK TABLES `recipes` WRITE;
/*!40000 ALTER TABLE `recipes` DISABLE KEYS */;
INSERT INTO `recipes` VALUES (1,'bubur-ayam-jahe','Bubur Ayam Jahe untuk Pemulihan','🍚','Makan Utama','Saat tidak enak badan atau pulih dari flu',40,2,'[\"100 g beras, dicuci\", \"600 ml kaldu ayam\", \"100 g dada ayam, suwir\", \"1 ruas jahe, geprek\", \"1 batang daun bawang, iris\", \"1 sdt garam\", \"1/2 sdt merica bubuk\", \"Bawang goreng secukupnya\"]','[\"Didihkan kaldu ayam bersama jahe yang sudah digeprek.\", \"Masukkan beras, aduk sesekali, lalu masak dengan api kecil sekitar 30 menit hingga lembut.\", \"Tambahkan suwiran ayam, garam, dan merica. Masak 5 menit lagi.\", \"Sajikan dengan daun bawang dan bawang goreng.\"]','Kaldu yang tidak terlalu asin sangat cocok untuk orang yang sedang sakit. Hindari menambahkan kecap atau sambal berlebihan.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(2,'sup-ayam-wortel-kembang-kol','Sup Ayam Wortel dan Kembang Kol','🥣','Makan Utama','Makan bergizi seimbang dengan sayur',35,2,'[\"200 g dada ayam, potong dadu\", \"1 buah wortel, potong dadu\", \"100 g kembang kol, kuntum kecil\", \"1 siung bawang putih, cincang\", \"750 ml air\", \"1 sdt garam\", \"Sedikit lada putih\", \"Seledri secukupnya\"]','[\"Tumis bawang putih hingga harum, lalu masukkan ayam sampai berubah warna.\", \"Tuang air, didihkan, lalu masukkan wortel. Masak 10 menit.\", \"Masukkan kembang kol, garam, dan lada. Masak 5 menit hingga sayur lunak.\", \"Taburi seledri dan sajikan hangat.\"]','Gunakan minyak sedikit saat menumis. Sup ini bisa disimpan di kulkas hingga dua hari dalam wadah tertutup.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(3,'oatmeal-pisang-kayu-manis','Oatmeal Pisang dan Kayu Manis','🍌','Sarapan','Sarapan yang mengenyangkan dan kaya serat',10,1,'[\"40 g oat gulung\", \"200 ml susu rendah lemak atau susu nabati\", \"1 buah pisang matang, iris\", \"1/2 sdt kayu manis bubuk\", \"1 sdm kacang tanah cincang\"]','[\"Panaskan susu dengan api sedang.\", \"Masukkan oat dan aduk selama 3 sampai 5 menit hingga mengental.\", \"Tuang ke mangkuk, lalu tambahkan pisang, kayu manis, dan kacang.\"]','Pilih oat gulung, bukan oat instan yang sudah diberi gula, agar kadar gula darah lebih stabil.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(4,'tumis-tahu-brokoli','Tumis Tahu Brokoli','🥦','Makan Siang','Protein nabati dan sayur dalam satu piring',20,2,'[\"2 buah tahu putih, potong dadu\", \"1 buah brokoli, dipotong kuntum\", \"1 siung bawang putih, cincang\", \"1 sdm kecap asin\", \"1 sdt minyak wijen\", \"1 sdm minyak untuk menumis\", \"Garam dan merica secukupnya\"]','[\"Goreng tahu sebentar hingga sedikit kecokelatan, lalu angkat.\", \"Tumis bawang putih, masukkan brokoli, dan tambahkan sedikit air. Tutup selama 2 menit.\", \"Masukkan tahu, kecap asin, garam, dan merica. Aduk rata.\", \"Beri minyak wijen sebelum disajikan.\"]','Kecap asin tinggi garam, jadi gunakan secukupnya. Brokoli dimasak singkat agar teksturnya tetap renyah.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(5,'smoothie-bayam-pisang','Smoothie Bayam, Pisang, dan Yogurt','🥤','Camilan','Camilan cepat dengan sayur dan buah',5,1,'[\"1 genggam bayam segar\", \"1 buah pisang\", \"100 g yogurt tawar\", \"100 ml air dingin\", \"Es batu secukupnya\"]','[\"Cuci bersih bayam dan pisang.\", \"Blender semua bahan hingga halus.\", \"Sajikan segera.\"]','Pilih yogurt tawar tanpa tambahan gula. Untuk rasa lebih manis, cukup gunakan pisang yang sangat matang.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00'),(6,'wedang-jahe-lemon','Wedang Jahe Lemon','🍋','Minuman','Minuman hangat untuk tenggorokan',10,2,'[\"1 ruas jahe, geprek\", \"300 ml air\", \"1/2 buah lemon, peras\", \"1 sdt madu (opsional)\"]','[\"Rebus air bersama jahe selama 5 menit.\", \"Saring, lalu biarkan agak hangat.\", \"Tambahkan perasan lemon dan madu jika ingin.\"]','Madu tidak boleh diberikan kepada bayi di bawah 1 tahun. Penderita maag sebaiknya mengurangi jahe dan lemon.',NULL,50,50,100,'2026-10-12 01:00:00','2026-10-12 01:00:00');
/*!40000 ALTER TABLE `recipes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resep`
--

DROP TABLE IF EXISTS `resep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resep` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `konsultasi_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `doctor_id` bigint unsigned NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diterbitkan',
  `diteruskan_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `resep_kode_unique` (`kode`),
  UNIQUE KEY `resep_konsultasi_id_unique` (`konsultasi_id`),
  KEY `resep_user_id_foreign` (`user_id`),
  KEY `resep_doctor_id_foreign` (`doctor_id`),
  CONSTRAINT `resep_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `resep_konsultasi_id_foreign` FOREIGN KEY (`konsultasi_id`) REFERENCES `konsultasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `resep_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resep`
--

LOCK TABLES `resep` WRITE;
/*!40000 ALTER TABLE `resep` DISABLE KEYS */;
/*!40000 ALTER TABLE `resep` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resep_obat`
--

DROP TABLE IF EXISTS `resep_obat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resep_obat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `resep_id` bigint unsigned NOT NULL,
  `medicine_id` bigint unsigned DEFAULT NULL,
  `nama_obat` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosis` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aturan_pakai` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` smallint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resep_obat_resep_id_foreign` (`resep_id`),
  KEY `resep_obat_medicine_id_foreign` (`medicine_id`),
  CONSTRAINT `resep_obat_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE SET NULL,
  CONSTRAINT `resep_obat_resep_id_foreign` FOREIGN KEY (`resep_id`) REFERENCES `resep` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resep_obat`
--

LOCK TABLES `resep_obat` WRITE;
/*!40000 ALTER TABLE `resep_obat` DISABLE KEYS */;
/*!40000 ALTER TABLE `resep_obat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_cek`
--

DROP TABLE IF EXISTS `riwayat_cek`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_cek` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `jenis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_cek_user_id_jenis_index` (`user_id`,`jenis`),
  CONSTRAINT `riwayat_cek_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_cek`
--

LOCK TABLES `riwayat_cek` WRITE;
/*!40000 ALTER TABLE `riwayat_cek` DISABLE KEYS */;
/*!40000 ALTER TABLE `riwayat_cek` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kunci` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_kunci_unique` (`kunci`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'banner_judul','Kenali depresi setelah melahirkan sejak dini','2026-10-12 01:00:00','2026-10-12 01:00:00'),(2,'banner_teks','Sedih berkepanjangan, sulit tidur, atau kehilangan minat pada bayi dan diri sendiri bisa menjadi tanda depresi pascamelahirkan. Bila gejala tidak membaik atau semakin berat, konsultasikan ke dokter atau psikolog.','2026-10-12 01:00:00','2026-10-12 01:00:00'),(3,'banner_link','/artikel?topik=mental','2026-10-12 01:00:00','2026-10-12 01:00:00'),(4,'banner_link_text','Lihat panduan kesehatan mental','2026-10-12 01:00:00','2026-10-12 01:00:00'),(5,'hero_judul','Pahami kesehatan Anda dengan informasi yang ditinjau medis','2026-10-12 01:00:00','2026-10-12 01:00:00'),(6,'hero_deskripsi','Artikel, makanan sehat, dan resep obat yang jelas, serta alat cek kesehatan mandiri untuk membantu keputusan harian Anda.','2026-10-12 01:00:00','2026-10-12 01:00:00'),(7,'footer_deskripsi','Pusat informasi kesehatan yang ditinjau tenaga medis. Kami membantu Anda memahami kesehatan, bukan menggantikan dokter.','2026-10-12 01:00:00','2026-10-12 01:00:00');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `doctor_id` bigint unsigned DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_doctor_id_foreign` (`doctor_id`),
  CONSTRAINT `users_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@sehatku.test',NULL,'$2b$10$34dh4XW2b9wc/39CzJs.HO.nEGUuGkhOJTkVDkBcAthUFjZkUUqbK','admin',NULL,NULL,NULL,'2026-10-12 01:00:00','2026-10-12 01:00:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `videos`
--

DROP TABLE IF EXISTS `videos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `videos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelompok` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dewasa',
  `tag` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peninjau` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `durasi_menit` smallint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `videos`
--

LOCK TABLES `videos` WRITE;
/*!40000 ALTER TABLE `videos` DISABLE KEYS */;
/*!40000 ALTER TABLE `videos` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-21 15:12:50
