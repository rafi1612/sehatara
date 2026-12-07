<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        foreach ($this->artikel() as $row) {
            Article::updateOrCreate(['slug' => $row['slug']], $row);
        }
        foreach ($this->resep() as $row) {
            Recipe::updateOrCreate(['slug' => $row['slug']], $row);
        }
        foreach ($this->obat() as $row) {
            Medicine::updateOrCreate(['slug' => $row['slug']], $row);
        }

        // Katalog obat lengkap (lebih dari seratus entri tanpa gambar). Tidak menimpa obat yang sudah ada.
        $this->call(ObatSeeder::class);

        // Artikel (menu Kategori) dan makanan sehat tambahan, tanpa gambar. Tidak menimpa data yang sudah ada.
        $this->call(ArtikelBaruSeeder::class);
        $this->call(MakananSehatSeeder::class);
        foreach ($this->dokter() as $row) {
            Doctor::updateOrCreate(['nama' => $row['nama']], $row);
        }

        // Dokter umum dan spesialis contoh beserta akun login dan jadwal praktiknya.
        $this->call(DokterSeeder::class);

    }

    private function artikel(): array
    {
        return [
            [
                'slug' => 'demam-pada-anak', 'kelompok' => 'anak', 'ikon' => '🌡️', 'tag' => 'Penyakit pada Anak',
                'judul' => 'Demam pada Anak: Kapan Cukup Dirawat di Rumah dan Kapan ke Dokter',
                'ringkasan' => 'Demam sering membuat orang tua panik. Pahami tanda yang bisa dirawat di rumah dan tanda bahaya yang perlu segera diperiksa.',
                'isi' => "Demam adalah cara tubuh melawan infeksi, bukan penyakit itu sendiri. Pada sebagian besar kasus, demam ringan pada anak akan membaik dalam beberapa hari dengan istirahat yang cukup, minum yang memadai, dan pakaian yang tidak terlalu tebal.\n\nPerawatan di rumah yang umum: memberikan cairan lebih sering, mengompres dengan air hangat (bukan air dingin atau alkohol), dan memberi obat penurun demam sesuai aturan pada label atau anjuran tenaga kesehatan. Hindari memberi aspirin pada anak.\n\nSegera bawa anak ke fasilitas kesehatan jika ada kejang, sesak napas, bibir atau kulit membiru, tidak mau minum atau muntah terus-menerus, tampak sangat lemas, ruam yang tidak hilang saat ditekan, atau demam yang bertahan lebih dari tiga hari. Bayi di bawah tiga bulan dengan demam perlu diperiksa dokter meski tampak baik-baik saja.",
                'peninjau' => 'dr. Nama Dokter, Sp.A',
            ],
            [
                'slug' => 'flu-dan-pilek', 'kelompok' => 'dewasa', 'ikon' => '🤧', 'tag' => 'Flu',
                'judul' => 'Flu dan Pilek: Bedanya Apa dan Cara Menanganinya',
                'ringkasan' => 'Keduanya sama-sama disebabkan virus, tetapi gejalanya berbeda. Kenali bedanya agar penanganannya tepat.',
                'isi' => "Pilek dan flu sama-sama disebabkan virus dan sering tertukar. Pilek biasanya datang perlahan dengan hidung tersumbat, bersin, dan tenggorokan gatal, sementara gejala flu lebih mendadak, disertai demam tinggi, nyeri otot, dan badan terasa sangat lemas.\n\nKarena disebabkan virus, antibiotik tidak membantu. Perawatan berfokus pada meredakan gejala: istirahat, cairan yang cukup, larutan garam untuk hidung, dan obat pereda gejala sesuai kemasan. Berhati-hatilah memilih obat kombinasi karena bisa mengandung bahan yang sama dengan obat lain.\n\nSegera periksakan diri jika sesak napas, nyeri dada, demam lebih dari tiga hari, atau gejala membaik lalu memburuk lagi. Lansia, ibu hamil, dan penderita penyakit kronis termasuk kelompok yang perlu lebih waspada.",
                'peninjau' => 'dr. Nama Dokter',
            ],
            [
                'slug' => 'vaksin-influenza', 'kelompok' => 'anak', 'ikon' => '💉', 'tag' => 'Imunisasi',
                'judul' => 'Mengenal Vaksin Influenza: Manfaat dan Efek Samping yang Umum',
                'ringkasan' => 'Vaksin influenza membantu mengurangi risiko sakit berat, terutama bagi kelompok rentan. Berikut penjelasan singkatnya.',
                'isi' => "Vaksin influenza diperbarui setiap tahun karena virus flu terus berubah. Tujuannya bukan selalu mencegah sakit sama sekali, tetapi mengurangi risiko sakit berat, rawat inap, dan komplikasi, terutama pada anak kecil, lansia, ibu hamil, dan penderita penyakit kronis.\n\nEfek samping yang umum biasanya ringan dan singkat: nyeri atau kemerahan di lokasi suntikan, demam ringan, atau pegal selama satu sampai dua hari. Reaksi berat sangat jarang, tetapi tetap perlu diwaspadai.\n\nTanyakan kepada dokter atau tenaga kesehatan sebelum vaksinasi jika Anda memiliki alergi berat terhadap bahan vaksin, sedang demam tinggi, atau pernah mengalami reaksi berat setelah vaksin sebelumnya.",
                'peninjau' => 'dr. Nama Dokter, Sp.A',
            ],
            [
                'slug' => 'badan-pegal-setelah-olahraga', 'kelompok' => 'dewasa', 'ikon' => '💪', 'tag' => 'Kebugaran',
                'judul' => 'Badan Pegal Setelah Olahraga: Penyebab dan Cara Mengatasinya',
                'ringkasan' => 'Nyeri otot yang muncul sehari setelah berolahraga umumnya normal. Ketahui cara meredakannya dan kapan harus waspada.',
                'isi' => "Nyeri otot yang muncul 24 hingga 72 jam setelah olahraga disebut DOMS (delayed onset muscle soreness). Kondisi ini normal, terutama saat memulai latihan baru atau menambah intensitas secara mendadak.\n\nUntuk meredakannya: lakukan pemanasan dan pendinginan, tetap bergerak ringan, istirahat yang cukup, minum air, dan konsumsi protein serta karbohidrat dari makanan sehari-hari. Peregangan ringan dan kompres hangat sering membantu rasa tidak nyaman.\n\nSegera periksa bila nyeri sangat hebat, otot terasa bengkak atau keras, urine berwarna gelap seperti teh atau cola, atau disertai lemas berat. Kondisi ini bisa menjadi tanda kerusakan otot yang perlu penanganan medis.",
                'peninjau' => 'dr. Nama Dokter',
            ],
            [
                'slug' => 'gula-darah-tanpa-gejala', 'kelompok' => 'dewasa', 'ikon' => '🩸', 'tag' => 'Gaya Hidup',
                'judul' => 'Gula Darah Tinggi Tanpa Gejala: Kenali Faktor Risikonya',
                'ringkasan' => 'Banyak orang tidak merasakan apa-apa saat gula darahnya mulai naik. Ketahui faktor risiko dan kapan sebaiknya diperiksa.',
                'isi' => "Prediabetes dan diabetes tipe 2 sering berkembang tanpa gejala yang jelas. Karena itu, pemeriksaan gula darah penting, terutama bagi orang dengan riwayat keluarga diabetes, berat badan berlebih, kurang aktivitas fisik, atau tekanan darah tinggi.\n\nPerubahan gaya hidup yang terbukti membantu: mengurangi minuman manis, memilih karbohidrat utuh seperti nasi merah atau oat, rutin bergerak minimal 30 menit hampir setiap hari, dan menjaga berat badan yang sehat.\n\nJika Anda sering haus, sering buang air kecil, mudah lelah, atau luka yang lama sembuh, konsultasikan ke dokter untuk pemeriksaan lebih lanjut.",
                'peninjau' => 'dr. Nama Dokter',
            ],
            [
                'slug' => 'stres-kerja-berkepanjangan', 'kelompok' => 'dewasa', 'ikon' => '😟', 'tag' => 'Mental',
                'judul' => 'Stres Kerja yang Tak Kunjung Reda: Tanda yang Perlu Diperhatikan',
                'ringkasan' => 'Stres sesekali itu wajar. Tetapi jika berlangsung lama dan mengganggu tidur, makan, dan fungsi harian, sudah saatnya mencari bantuan.',
                'isi' => "Stres adalah respons alami tubuh terhadap tekanan. Masalahnya muncul ketika tekanan terus berlangsung tanpa jeda, sehingga memengaruhi tidur, nafsu makan, konsentrasi, dan hubungan dengan orang lain.\n\nBeberapa langkah yang bisa dicoba: membuat batas jam kerja, istirahat singkat setiap beberapa jam, berbicara dengan orang yang dipercaya, dan melakukan aktivitas yang menenangkan seperti jalan kaki atau latihan napas dalam.\n\nCari bantuan profesional jika rasa cemas atau sedih berlangsung lebih dari dua minggu, muncul pikiran menyakiti diri sendiri, atau aktivitas harian terganggu. Psikolog dan psikiater dapat membantu. Dalam kondisi darurat, segera hubungi layanan darurat atau orang terdekat.",
                'peninjau' => 'Nama, S.Psi., M.Psi.',
            ],
            [
                'slug' => 'diare-pada-anak', 'kelompok' => 'anak', 'ikon' => '📄', 'tag' => 'Penyakit pada Anak',
                'judul' => 'Diare pada Anak: Cegah Dehidrasi Sejak Awal',
                'ringkasan' => 'Diare pada anak sering sembuh sendiri, tetapi dehidrasi bisa berbahaya. Kenali tanda dehidrasi dan kapan harus ke fasilitas kesehatan.',
                'isi' => "Diare adalah buang air besar cair lebih sering dari biasanya. Pada anak, bahaya utamanya bukan diarenya, melainkan kehilangan cairan atau dehidrasi.\n\nBerikan cairan lebih sering dari biasanya, terutama oralit. ASI tetap diberikan, dan anak yang sudah makan dapat melanjutkan makanannya sesuai kemampuan. Hindari minuman manis berlebihan karena dapat memperburuk diare.\n\nTanda dehidrasi yang perlu diwaspadai: mulut dan bibir kering, air mata berkurang, jarang buang air kecil, mengantuk atau rewel berlebihan, dan ubun-ubun cekung pada bayi.\n\nSegera periksakan anak jika ada darah dalam tinja, muntah terus-menerus, tidak mau minum, demam tinggi, atau diare yang tidak membaik dalam beberapa hari.",
                'peninjau' => 'dr. Nama Dokter, Sp.A',
            ],
            [
                'slug' => 'batuk-pada-balita', 'kelompok' => 'anak', 'ikon' => '📄', 'tag' => 'Penyakit pada Anak',
                'judul' => 'Batuk pada Balita: Kapan Cukup Dirawat di Rumah',
                'ringkasan' => 'Batuk sering muncul bersama pilek. Pahami cara merawatnya di rumah dan tanda yang berarti anak perlu segera diperiksa.',
                'isi' => "Batuk adalah cara tubuh membersihkan saluran napas. Pada balita, batuk ringan bersama pilek umumnya membaik dalam 1 hingga 2 minggu.\n\nDi rumah, pastikan anak cukup minum dan istirahat. Membersihkan hidung dengan larutan garam dapat membantu. Jangan memberikan obat batuk tanpa petunjuk dokter atau apoteker, dan selalu ikuti aturan pada label kemasan.\n\nPeriksakan anak jika napasnya cepat atau tampak berat, ada tarikan dinding dada saat bernapas, bibir atau kuku tampak kebiruan, demam tinggi yang tidak turun, atau batuk yang makin parah.\n\nJika ragu, lebih baik periksakan lebih cepat daripada menunggu.",
                'peninjau' => 'dr. Nama Dokter, Sp.A',
            ],
            [
                'slug' => 'tekanan-darah-tinggi', 'kelompok' => 'dewasa', 'ikon' => '📄', 'tag' => 'Gaya Hidup',
                'judul' => 'Tekanan Darah Tinggi: Sering Tanpa Gejala, Tetap Perlu Diwaspadai',
                'ringkasan' => 'Hipertensi sering tidak menimbulkan keluhan, tetapi bisa merusak jantung dan ginjal secara diam-diam. Cek rutin adalah kuncinya.',
                'isi' => "Hipertensi adalah kondisi ketika tekanan darah terus berada di atas normal. Banyak orang tidak merasakan gejala, sehingga kondisi ini sering disebut pembunuh senyap.\n\nSatu-satunya cara memastikannya adalah mengukur tekanan darah. Lakukan pengukuran berkala, terutama jika Anda berusia di atas 30 tahun, memiliki keluarga dengan hipertensi, atau kelebihan berat badan.\n\nUpaya yang dapat membantu: kurangi garam dan makanan olahan, perbanyak sayur dan buah, aktif bergerak, cukup tidur, dan tidak merokok. Menurunkan sedikit berat badan pun dapat membantu menurunkan tekanan darah.\n\nJika tekanan darah sering tinggi, jangan menghentikan atau mengubah obat sendiri. Konsultasikan dengan dokter untuk rencana pengobatan yang sesuai.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD',
            ],
            [
                'slug' => 'maag-dan-asam-lambung', 'kelompok' => 'dewasa', 'ikon' => '📄', 'tag' => 'Gaya Hidup',
                'judul' => 'Maag dan Asam Lambung: Pemicu yang Sering Diabaikan',
                'ringkasan' => 'Perih di ulu hati atau rasa panas di dada sering dikaitkan dengan asam lambung. Kenali pemicunya dan kebiasaan yang bisa membantu.',
                'isi' => "Asam lambung yang naik ke kerongkongan (GERD) dapat menimbulkan rasa terbakar di dada, perih di ulu hati, atau rasa asam di mulut. Keluhan ini sering memburuk setelah makan berporsi besar atau berbaring tidak lama setelah makan.\n\nBeberapa pemicu yang umum: makanan berlemak dan pedas, kopi, minuman bersoda, cokelat, dan alkohol. Setiap orang bereaksi berbeda, jadi catat makanan yang memperburuk keluhan Anda.\n\nKebiasaan yang membantu: makan dengan porsi lebih kecil tetapi lebih sering, tidak langsung berbaring sebelum 2 hingga 3 jam setelah makan, dan menaikkan sedikit kepala tempat tidur. Menurunkan berat badan juga dapat meredakan keluhan.\n\nSegera ke dokter jika nyeri dada menjalar ke lengan, rahang, atau punggung, disertai sesak napas atau keringat dingin. Gejala seperti itu tidak boleh dianggap sekadar maag.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD',
            ],
            [
                'slug' => 'mencegah-jatuh-pada-lansia', 'kelompok' => 'lansia', 'ikon' => '📄', 'tag' => 'Gaya Hidup',
                'judul' => 'Mencegah Jatuh pada Lansia di Rumah',
                'ringkasan' => 'Jatuh adalah penyebab cedera serius pada lansia. Sebagian besar bisa dicegah dengan penataan rumah dan latihan keseimbangan.',
                'isi' => "Jatuh pada lansia dapat menyebabkan patah tulang dan membuat seseorang takut bergerak, yang justru memperlemah otot. Karena itu pencegahan penting dilakukan sejak dini.\n\nMulai dari rumah: pastikan lantai tidak licin, tidak ada kabel atau karpet yang mudah tersandung, pasang pegangan di kamar mandi, dan gunakan lampu malam di jalur ke kamar mandi.\n\nLatihan keseimbangan dan kekuatan kaki, misalnya berdiri sambil berpegangan atau berjalan pelan di tempat yang aman, dapat membantu. Lakukan dengan pendampingan jika diperlukan.\n\nPeriksakan diri jika pernah jatuh, sering pusing saat berdiri, atau penglihatan menurun. Tinjau juga obat yang diminum bersama dokter atau apoteker, karena beberapa obat dapat menyebabkan pusing.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD-KGer',
            ],
            [
                'slug' => 'diabetes-pada-lansia', 'kelompok' => 'lansia', 'ikon' => '📄', 'tag' => 'Gaya Hidup',
                'judul' => 'Diabetes pada Lansia: Pantau Gula Darah dan Pola Makan',
                'ringkasan' => 'Pada lansia, gula darah perlu dipantau dengan lebih hati-hati. Kenali tanda gula darah tinggi dan risiko gula darah turun terlalu rendah.',
                'isi' => "Diabetes sering terjadi pada lansia dan kadang tidak disadari. Tanda yang perlu diwaspadai antara lain sering haus, sering buang air kecil, lemas, atau luka yang lama sembuh.\n\nTarget gula darah pada lansia bisa berbeda dari orang dewasa muda, sehingga pengobatannya sebaiknya disesuaikan oleh dokter. Gula darah yang terlalu rendah juga berbahaya, terutama bagi lansia yang tinggal sendiri.\n\nPola makan yang membantu: pilih karbohidrat kompleks, perbanyak sayur, batasi minuman manis, dan jaga porsi. Aktivitas fisik ringan yang rutin, seperti jalan kaki, juga bermanfaat sesuai kemampuan.\n\nJangan mengubah atau menghentikan obat diabetes tanpa petunjuk dokter. Bawa catatan gejala dan hasil pemeriksaan saat kontrol.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD-KGer',
            ],
        ];
    }

    private function resep(): array
    {
        return [
            [
                'slug' => 'bubur-ayam-jahe', 'ikon' => '🍚', 'judul' => 'Bubur Ayam Jahe untuk Pemulihan',
                'kategori' => 'Makan Utama', 'tujuan' => 'Saat tidak enak badan atau pulih dari flu',
                'waktu_menit' => 40, 'porsi' => 2,
                'bahan' => ['100 g beras, dicuci', '600 ml kaldu ayam', '100 g dada ayam, suwir', '1 ruas jahe, geprek', '1 batang daun bawang, iris', '1 sdt garam', '1/2 sdt merica bubuk', 'Bawang goreng secukupnya'],
                'langkah' => ['Didihkan kaldu ayam bersama jahe yang sudah digeprek.', 'Masukkan beras, aduk sesekali, lalu masak dengan api kecil sekitar 30 menit hingga lembut.', 'Tambahkan suwiran ayam, garam, dan merica. Masak 5 menit lagi.', 'Sajikan dengan daun bawang dan bawang goreng.'],
                'catatan' => 'Kaldu yang tidak terlalu asin sangat cocok untuk orang yang sedang sakit. Hindari menambahkan kecap atau sambal berlebihan.',
            ],
            [
                'slug' => 'sup-ayam-wortel-kembang-kol', 'ikon' => '🥣', 'judul' => 'Sup Ayam Wortel dan Kembang Kol',
                'kategori' => 'Makan Utama', 'tujuan' => 'Makan bergizi seimbang dengan sayur',
                'waktu_menit' => 35, 'porsi' => 2,
                'bahan' => ['200 g dada ayam, potong dadu', '1 buah wortel, potong dadu', '100 g kembang kol, kuntum kecil', '1 siung bawang putih, cincang', '750 ml air', '1 sdt garam', 'Sedikit lada putih', 'Seledri secukupnya'],
                'langkah' => ['Tumis bawang putih hingga harum, lalu masukkan ayam sampai berubah warna.', 'Tuang air, didihkan, lalu masukkan wortel. Masak 10 menit.', 'Masukkan kembang kol, garam, dan lada. Masak 5 menit hingga sayur lunak.', 'Taburi seledri dan sajikan hangat.'],
                'catatan' => 'Gunakan minyak sedikit saat menumis. Sup ini bisa disimpan di kulkas hingga dua hari dalam wadah tertutup.',
            ],
            [
                'slug' => 'oatmeal-pisang-kayu-manis', 'ikon' => '🍌', 'judul' => 'Oatmeal Pisang dan Kayu Manis',
                'kategori' => 'Sarapan', 'tujuan' => 'Sarapan yang mengenyangkan dan kaya serat',
                'waktu_menit' => 10, 'porsi' => 1,
                'bahan' => ['40 g oat gulung', '200 ml susu rendah lemak atau susu nabati', '1 buah pisang matang, iris', '1/2 sdt kayu manis bubuk', '1 sdm kacang tanah cincang'],
                'langkah' => ['Panaskan susu dengan api sedang.', 'Masukkan oat dan aduk selama 3 sampai 5 menit hingga mengental.', 'Tuang ke mangkuk, lalu tambahkan pisang, kayu manis, dan kacang.'],
                'catatan' => 'Pilih oat gulung, bukan oat instan yang sudah diberi gula, agar kadar gula darah lebih stabil.',
            ],
            [
                'slug' => 'tumis-tahu-brokoli', 'ikon' => '🥦', 'judul' => 'Tumis Tahu Brokoli',
                'kategori' => 'Makan Siang', 'tujuan' => 'Protein nabati dan sayur dalam satu piring',
                'waktu_menit' => 20, 'porsi' => 2,
                'bahan' => ['2 buah tahu putih, potong dadu', '1 buah brokoli, dipotong kuntum', '1 siung bawang putih, cincang', '1 sdm kecap asin', '1 sdt minyak wijen', '1 sdm minyak untuk menumis', 'Garam dan merica secukupnya'],
                'langkah' => ['Goreng tahu sebentar hingga sedikit kecokelatan, lalu angkat.', 'Tumis bawang putih, masukkan brokoli, dan tambahkan sedikit air. Tutup selama 2 menit.', 'Masukkan tahu, kecap asin, garam, dan merica. Aduk rata.', 'Beri minyak wijen sebelum disajikan.'],
                'catatan' => 'Kecap asin tinggi garam, jadi gunakan secukupnya. Brokoli dimasak singkat agar teksturnya tetap renyah.',
            ],
            [
                'slug' => 'smoothie-bayam-pisang', 'ikon' => '🥤', 'judul' => 'Smoothie Bayam, Pisang, dan Yogurt',
                'kategori' => 'Camilan', 'tujuan' => 'Camilan cepat dengan sayur dan buah',
                'waktu_menit' => 5, 'porsi' => 1,
                'bahan' => ['1 genggam bayam segar', '1 buah pisang', '100 g yogurt tawar', '100 ml air dingin', 'Es batu secukupnya'],
                'langkah' => ['Cuci bersih bayam dan pisang.', 'Blender semua bahan hingga halus.', 'Sajikan segera.'],
                'catatan' => 'Pilih yogurt tawar tanpa tambahan gula. Untuk rasa lebih manis, cukup gunakan pisang yang sangat matang.',
            ],
            [
                'slug' => 'wedang-jahe-lemon', 'ikon' => '🍋', 'judul' => 'Wedang Jahe Lemon',
                'kategori' => 'Minuman', 'tujuan' => 'Minuman hangat untuk tenggorokan',
                'waktu_menit' => 10, 'porsi' => 2,
                'bahan' => ['1 ruas jahe, geprek', '300 ml air', '1/2 buah lemon, peras', '1 sdt madu (opsional)'],
                'langkah' => ['Rebus air bersama jahe selama 5 menit.', 'Saring, lalu biarkan agak hangat.', 'Tambahkan perasan lemon dan madu jika ingin.'],
                'catatan' => 'Madu tidak boleh diberikan kepada bayi di bawah 1 tahun. Penderita maag sebaiknya mengurangi jahe dan lemon.',
            ],
        ];
    }

    private function obat(): array
    {
        return [
            [
                'slug' => 'paracetamol', 'kategori' => 'demam', 'ikon' => '🌡️', 'nama' => 'Paracetamol', 'jenis' => 'Pereda demam dan nyeri ringan',
                'untuk' => 'Demam, sakit kepala, nyeri ringan seperti sakit gigi atau nyeri haid.',
                'cara_pakai' => 'Ikuti aturan pakai pada kemasan atau anjuran apoteker. Jangan melebihi dosis harian yang tertera.',
                'perhatian' => ['Periksa kandungan parasetamol pada obat flu kombinasi agar tidak terminum dua kali.', 'Hati-hati pada penderita gangguan hati atau yang rutin minum alkohol.', 'Untuk anak, gunakan hanya sesuai anjuran dokter atau tenaga kesehatan.'],
                'kapan_ke_dokter' => 'Demam lebih dari tiga hari, atau nyeri tidak membaik setelah beberapa hari.',
            ],
            [
                'slug' => 'ibuprofen', 'kategori' => 'demam', 'ikon' => '💊', 'nama' => 'Ibuprofen', 'jenis' => 'Pereda nyeri dan peradangan',
                'untuk' => 'Nyeri otot, nyeri sendi ringan, nyeri haid, dan demam.',
                'cara_pakai' => 'Diminum setelah makan untuk mengurangi iritasi lambung. Ikuti aturan pakai pada kemasan.',
                'perhatian' => ['Hindari bila memiliki riwayat maag atau tukak lambung tanpa anjuran dokter.', 'Tidak dianjurkan bagi penderita gangguan ginjal, dan perlu hati-hati pada penderita tekanan darah tinggi atau gagal jantung.', 'Jangan dikombinasikan dengan obat antiinflamasi lain tanpa anjuran dokter.'],
                'kapan_ke_dokter' => 'Nyeri hebat yang tidak membaik, bengkak besar, atau disertai nyeri perut dan BAB berwarna hitam.',
            ],
            [
                'slug' => 'antasida', 'kategori' => 'maag', 'ikon' => '🫙', 'nama' => 'Antasida', 'jenis' => 'Meredakan nyeri lambung dan perih ulu hati',
                'untuk' => 'Perih di ulu hati, rasa panas di dada, dan kembung ringan akibat asam lambung.',
                'cara_pakai' => 'Biasanya diminum saat keluhan muncul, sesuai aturan pada kemasan. Beri jeda dengan obat lain sesuai anjuran apoteker.',
                'perhatian' => ['Antasida dapat mengganggu penyerapan beberapa obat, jadi beri jeda waktu bila minum obat lain.', 'Jangan dipakai untuk menutupi nyeri dada yang menjalar ke lengan atau leher, karena bisa berasal dari jantung.'],
                'kapan_ke_dokter' => 'Keluhan sering kambuh, muntah darah, BAB hitam, atau berat badan turun tanpa sebab.',
            ],
            [
                'slug' => 'oralit', 'kategori' => 'cairan', 'ikon' => '💧', 'nama' => 'Oralit', 'jenis' => 'Pengganti cairan dan elektrolit',
                'untuk' => 'Diare, muntah, atau dehidrasi ringan.',
                'cara_pakai' => 'Larutkan sesuai petunjuk pada kemasan dan minum sedikit demi sedikit tetapi sering. Pada anak, ikuti anjuran tenaga kesehatan.',
                'perhatian' => ['Gunakan air matang dan larutkan sesuai takaran, jangan terlalu pekat atau terlalu encer.', 'Jika muntah terus-menerus, tetap minum perlahan dan segera periksa bila tanda dehidrasi memburuk.'],
                'kapan_ke_dokter' => 'Diare lebih dari dua hari, ada darah dalam tinja, mulut kering, buang air kecil sangat sedikit, atau bayi tampak lemas.',
            ],
            [
                'slug' => 'loratadin', 'kategori' => 'alergi', 'ikon' => '🤧', 'nama' => 'Loratadin', 'jenis' => 'Antihistamin untuk alergi',
                'untuk' => 'Bersin, hidung gatal atau berair, dan gatal akibat alergi musiman atau debu.',
                'cara_pakai' => 'Ikuti aturan pakai pada kemasan. Obat ini umumnya tidak menimbulkan kantuk berat, tetapi reaksi tiap orang berbeda.',
                'perhatian' => ['Konsultasikan dengan apoteker bila sedang minum obat lain.', 'Berhati-hatilah saat mengemudi sampai Anda tahu reaksi tubuh Anda.'],
                'kapan_ke_dokter' => 'Gatal disertai bengkak di wajah atau sesak napas (segera ke fasilitas darurat), atau alergi yang tidak membaik.',
            ],
            [
                'slug' => 'vitamin-c', 'kategori' => 'suplemen', 'ikon' => '🍊', 'nama' => 'Vitamin C (Suplemen)', 'jenis' => 'Suplemen pelengkap gizi',
                'untuk' => 'Pelengkap kebutuhan vitamin C harian, terutama bila asupan buah dan sayur kurang.',
                'cara_pakai' => 'Gunakan sesuai anjuran pada kemasan. Suplemen tidak menggantikan makanan bergizi seimbang.',
                'perhatian' => ['Konsumsi berlebihan dapat menyebabkan gangguan pencernaan.', 'Suplemen tidak secara pasti mengobati atau mencegah flu.'],
                'kapan_ke_dokter' => 'Jika sering sakit, sulit makan, atau memiliki penyakit kronis, konsultasikan kebutuhan vitamin dengan tenaga kesehatan.',
            ],
        ];
    }

    private function dokter(): array
    {
        return [
            ['nama' => 'Apt. Nama, S.Farm', 'spesialis' => 'Apoteker', 'ikon' => 'pill', 'jadwal' => 'Setiap hari, 08.00–20.00'],
        ];
    }
}
