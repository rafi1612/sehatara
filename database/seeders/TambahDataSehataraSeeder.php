<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\BidangDokter;
use App\Models\Doctor;
use App\Models\JenisDokter;
use App\Models\Konsultasi;
use App\Models\Medicine;
use App\Models\Recipe;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Menambahkan data untuk panel admin Sehatara:
 *  - 20 artikel (7 anak, 7 dewasa, 6 lansia)
 *  - 15 makanan sehat
 *  - 30 resep obat (katalog)
 *  - 36 dokter spesialis dengan gelar sesuai bidang (foto ditambahkan manual)
 *  - 67 kunjungan berstatus "selesai" hari ini (Alur pasien: Selesai = 67)
 *  - pengguna dibuat sampai total 95 akun
 *
 * Aman dijalankan berulang: data dicek per slug/nama/email/kode, jadi tidak ada duplikat
 * dan data yang sudah ada tidak ditimpa.
 *
 *   php artisan db:seed --class=TambahDataSehataraSeeder
 *
 * JANGAN dijalankan di production tanpa backup. Nama dokter adalah nama contoh; ganti di panel.
 */
class TambahDataSehataraSeeder extends Seeder
{
    public function run(): void
    {
        $this->artikel();
        $this->makananSehat();
        $this->obat();
        $this->dokterSpesialis();
        $this->pengguna();
        $this->kunjunganSelesaiHariIni();

        $this->command?->info('Selesai: artikel '.Article::count().', makanan sehat '.Recipe::count().
            ', obat '.Medicine::count().', dokter '.Doctor::count().', pengguna '.User::count().'.');
    }

    // ---------------------------------------------------------------- ARTIKEL

    private function artikel(): void
    {
        foreach ($this->dataArtikel() as $row) {
            Article::firstOrCreate(['slug' => $row['slug']], $row + ['gambar' => null]);
        }
    }

    private function dataArtikel(): array
    {
        return [
            // ANAK
            ['slug' => 'batuk-pilek-pada-balita', 'kelompok' => 'anak', 'ikon' => '🤧', 'tag' => 'Penyakit pada Anak',
                'judul' => 'Batuk dan Pilek pada Balita: Perawatan di Rumah dan Tanda Bahaya',
                'ringkasan' => 'Balita bisa batuk pilek beberapa kali dalam setahun. Pelajari cara merawatnya dan kapan harus dibawa ke dokter.',
                'isi' => "Batuk dan pilek pada balita umumnya disebabkan virus dan sembuh sendiri dalam sekitar satu hingga dua minggu. Selama sakit, pastikan anak cukup minum, istirahat, dan mendapat makanan yang mudah ditelan. Hidung yang tersumbat bisa dibersihkan dengan tetes atau semprot larutan garam fisiologis, lalu dihisap perlahan.\n\nHindari memberikan obat batuk pada anak di bawah usia yang dianjurkan label, dan jangan memberi madu pada bayi di bawah satu tahun. Tanyakan ke apoteker atau dokter sebelum memberi obat apa pun.\n\nBawa anak ke fasilitas kesehatan bila napasnya cepat atau tampak berat, menarik dada ke dalam saat bernapas, bibir membiru, tidak mau minum, atau demam yang tidak turun.",
                'peninjau' => 'dr. Nama Dokter, Sp.A'],
            ['slug' => 'diare-pada-anak-cegah-dehidrasi', 'kelompok' => 'anak', 'ikon' => '💧', 'tag' => 'Penyakit pada Anak',
                'judul' => 'Diare pada Anak: Cegah Dehidrasi Sejak Awal',
                'ringkasan' => 'Dehidrasi adalah risiko utama diare pada anak. Kenali tandanya dan cara memberi cairan di rumah.',
                'isi' => "Diare pada anak sering sembuh dalam beberapa hari, tetapi bahaya utamanya adalah dehidrasi karena cairan tubuh ikut terbuang. Berikan cairan sedikit demi sedikit tetapi sering, termasuk oralit, air matang, dan ASI bagi bayi. Teruskan pemberian makan sesuai usia, karena makanan tidak perlu dihentikan.\n\nTanda dehidrasi yang perlu diwaspadai antara lain mulut dan bibir kering, mata cekung, jarang buang air kecil, rewel atau justru sangat lemas. Pada bayi, ubun-ubun yang cekung juga menjadi tanda penting.\n\nSegera ke fasilitas kesehatan bila diare disertai darah, muntah terus-menerus, demam tinggi, atau tanda dehidrasi sudah terlihat.",
                'peninjau' => 'dr. Nama Dokter, Sp.A'],
            ['slug' => 'imunisasi-dasar-lengkap', 'kelompok' => 'anak', 'ikon' => '💉', 'tag' => 'Imunisasi',
                'judul' => 'Imunisasi Dasar Lengkap: Mengapa Penting dan Jadwalnya',
                'ringkasan' => 'Imunisasi melindungi anak dari penyakit berbahaya. Ketahui mengapa jadwal perlu dijaga dan apa yang dilakukan jika terlewat.',
                'isi' => "Imunisasi dasar membantu tubuh anak mengenali kuman tertentu sebelum benar-benar terinfeksi. Dengan imunisasi, risiko penyakit berat seperti campak, polio, dan hepatitis B dapat ditekan secara signifikan. Jadwal imunisasi disusun berdasarkan usia agar perlindungannya optimal.\n\nJika jadwal terlewat, jangan menunda lebih lama. Sebagian besar imunisasi tetap bisa dilanjutkan dari titik yang tertinggal, dan petugas kesehatan akan menyesuaikan jadwal berikutnya. Simpan buku KIA atau kartu imunisasi dengan baik.\n\nSetelah imunisasi, demam ringan, rewel, atau bekas suntikan yang kemerahan adalah reaksi yang umum dan biasanya membaik sendiri.",
                'peninjau' => 'dr. Nama Dokter, Sp.A'],
            ['slug' => 'tumbuh-kembang-balita-tanda-normal', 'kelompok' => 'anak', 'ikon' => '📏', 'tag' => 'Tumbuh Kembang',
                'judul' => 'Tumbuh Kembang Balita: Tanda yang Normal dan yang Perlu Dicek',
                'ringkasan' => 'Setiap anak tumbuh dengan kecepatan berbeda. Pahami tonggak perkembangan umum dan kapan perlu memeriksakan diri.',
                'isi' => "Tumbuh kembang mencakup pertumbuhan fisik dan kemampuan anak, seperti motorik kasar, motorik halus, bahasa, dan interaksi sosial. Setiap anak punya ritme masing-masing, jadi perbandingan dengan anak lain tidak selalu tepat. Yang lebih penting adalah ada kemajuan yang konsisten dari waktu ke waktu.\n\nPantau tumbuh kembang melalui pemeriksaan rutin di posyandu atau puskesmas. Bicarakan dengan dokter bila anak belum bisa duduk, berjalan, atau mengucapkan kata sederhana sesuai usianya, atau bila anak kehilangan kemampuan yang sudah dimiliki.\n\nStimulasi sederhana seperti membacakan buku, bernyanyi, bermain bersama, dan memberi kesempatan bergerak bebas sangat membantu perkembangan anak.",
                'peninjau' => 'dr. Nama Dokter, Sp.A'],
            ['slug' => 'cacingan-pada-anak', 'kelompok' => 'anak', 'ikon' => '🪱', 'tag' => 'Penyakit pada Anak',
                'judul' => 'Cacingan pada Anak: Penyebab, Gejala, dan Pencegahan',
                'ringkasan' => 'Cacingan sering tidak disadari orang tua. Kebiasaan kebersihan sederhana adalah kunci pencegahannya.',
                'isi' => "Cacingan terjadi ketika telur atau larva cacing masuk ke tubuh, biasanya melalui tangan yang kotor, makanan yang tidak matang, atau kebiasaan memasukkan benda ke mulut. Anak usia sekolah dan balita paling sering terkena. Gejalanya bisa berupa perut kembung, nafsu makan menurun, gatal di sekitar anus terutama malam hari, dan berat badan sulit naik.\n\nPencegahan terbaik adalah membiasakan cuci tangan dengan sabun sebelum makan dan setelah dari toilet, memotong kuku, memakai alas kaki, serta mengolah makanan dengan matang.\n\nPemberian obat cacing sebaiknya atas anjuran dokter atau petugas kesehatan, mengikuti dosis dan jadwal yang dianjurkan.",
                'peninjau' => 'dr. Nama Dokter, Sp.A'],
            ['slug' => 'cuci-tangan-yang-benar-untuk-anak', 'kelompok' => 'anak', 'ikon' => '🧼', 'tag' => 'Kebersihan',
                'judul' => 'Cara Mencuci Tangan yang Benar untuk Anak',
                'ringkasan' => 'Cuci tangan adalah cara sederhana mencegah banyak penyakit. Ajarkan anak langkah yang benar sejak dini.',
                'isi' => "Mencuci tangan dengan sabun dan air mengalir dapat mencegah penyebaran diare, flu, dan infeksi lain. Ajarkan anak mencuci tangan sebelum makan, setelah dari toilet, setelah bermain di luar, dan setelah memegang hewan peliharaan.\n\nLangkahnya cukup sederhana: basahi tangan, gosok dengan sabun sambil menyanyikan lagu pendek sekitar dua puluh detik, bersihkan sela jari dan kuku, lalu bilas dan keringkan dengan handuk bersih. Anak yang masih kecil biasanya perlu dibimbing.\n\nBuat kebiasaan ini menyenangkan, misalnya dengan sabun bergambar atau bagan langkah yang ditempel di dekat wastafel.",
                'peninjau' => 'dr. Nama Dokter, Sp.A'],
            ['slug' => 'sariawan-pada-anak', 'kelompok' => 'anak', 'ikon' => '👄', 'tag' => 'Penyakit pada Anak',
                'judul' => 'Sariawan pada Anak: Penyebab dan Cara Meredakannya',
                'ringkasan' => 'Sariawan biasanya sembuh sendiri dalam seminggu. Ketahui cara meredakan nyeri dan kapan perlu diperiksa.',
                'isi' => "Sariawan adalah luka kecil di dalam mulut yang sering muncul ketika anak lelah, stres, cedera kecil di mulut akibat gigitan, atau kekurangan vitamin tertentu. Kebanyakan sariawan sembuh sendiri dalam sekitar satu minggu.\n\nUntuk meredakan nyeri, berikan makanan yang lembut dan tidak terlalu asam atau pedas, perbanyak minum air putih, dan jaga kebersihan mulut dengan menyikat gigi lembut. Berkumur dengan air garam hangat yang lemah dapat membantu bila anak sudah bisa melakukannya dengan aman.\n\nPeriksakan ke dokter bila sariawan tidak sembuh lebih dari dua minggu, sering kambuh, disertai demam tinggi, atau anak sulit makan dan minum.",
                'peninjau' => 'drg. Nama Dokter, Sp.KG'],

            // DEWASA
            ['slug' => 'tekanan-darah-cek-rutin', 'kelompok' => 'dewasa', 'ikon' => '🩺', 'tag' => 'Penyakit Tidak Menular',
                'judul' => 'Tekanan Darah: Mengapa Perlu Dicek Rutin Meski Merasa Sehat',
                'ringkasan' => 'Tekanan darah tinggi sering tidak bergejala. Cek rutin adalah cara termudah mengetahui kondisi tubuh.',
                'isi' => "Tekanan darah tinggi sering disebut silent killer karena jarang menimbulkan gejala jelas hingga muncul komplikasi pada jantung, otak, atau ginjal. Karena itu, pemeriksaan tekanan darah sebaiknya dilakukan rutin, terutama bagi orang dewasa di atas usia tiga puluh tahun atau yang memiliki riwayat keluarga.\n\nCara menjaga tekanan darah antara lain membatasi garam, memperbanyak sayur dan buah, rutin bergerak, menjaga berat badan ideal, tidak merokok, dan membatasi alkohol. Tidur yang cukup dan kelola stres juga berperan.\n\nJika hasil pemeriksaan tinggi, jangan langsung mengubah atau menghentikan obat yang sudah diresepkan. Konsultasikan dengan dokter untuk rencana yang tepat.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD'],
            ['slug' => 'nyeri-punggung-bawah', 'kelompok' => 'dewasa', 'ikon' => '🧍', 'tag' => 'Nyeri dan Otot',
                'judul' => 'Nyeri Punggung Bawah: Penyebab Umum dan Cara Mengatasinya',
                'ringkasan' => 'Banyak nyeri punggung berasal dari posisi duduk dan kebiasaan bergerak. Perbaiki kebiasaan kecil untuk meringankannya.',
                'isi' => "Nyeri punggung bawah sangat umum, terutama pada orang yang banyak duduk di depan layar. Penyebabnya sering berupa otot yang tegang, posisi duduk yang membungkuk, atau mengangkat beban dengan cara yang salah. Sebagian besar kasus membaik dalam beberapa minggu.\n\nUntuk meredakannya, tetap aktif bergerak, atur tinggi kursi dan layar agar punggung tersandar, dan ubah posisi setiap tiga puluh hingga empat puluh lima menit. Kompres hangat dan peregangan ringan juga dapat membantu.\n\nSegera periksakan diri bila nyeri disertai kesemutan atau kelemahan pada kaki, gangguan buang air kecil atau besar, atau nyeri yang sangat hebat setelah trauma.",
                'peninjau' => 'dr. Nama Dokter, Sp.OT'],
            ['slug' => 'kurang-tidur-dan-kesehatan', 'kelompok' => 'dewasa', 'ikon' => '😴', 'tag' => 'Gaya Hidup',
                'judul' => 'Kurang Tidur dan Dampaknya bagi Tubuh',
                'ringkasan' => 'Tidur bukan waktu istirahat yang terbuang. Kenali dampak kurang tidur dan kebiasaan yang membantu tidur lebih baik.',
                'isi' => "Kurang tidur dalam jangka panjang dapat memengaruhi daya tahan tubuh, konsentrasi, suasana hati, serta meningkatkan risiko tekanan darah tinggi dan gangguan metabolisme. Kebutuhan tidur orang dewasa umumnya sekitar tujuh hingga sembilan jam setiap malam.\n\nKebiasaan yang membantu tidur antara lain jadwal tidur dan bangun yang relatif tetap, mengurangi layar gawai satu jam sebelum tidur, menghindari kafein di sore hari, dan menjaga kamar tetap gelap dan tenang.\n\nJika kesulitan tidur berlangsung lebih dari beberapa minggu atau mengganggu aktivitas harian, konsultasikan dengan dokter.",
                'peninjau' => 'dr. Nama Dokter, Sp.KJ'],
            ['slug' => 'gula-darah-dan-pola-makan', 'kelompok' => 'dewasa', 'ikon' => '🍚', 'tag' => 'Penyakit Tidak Menular',
                'judul' => 'Gula Darah dan Pola Makan Sehari-hari',
                'ringkasan' => 'Pilihan makan harian berpengaruh besar pada kadar gula darah. Mulai dari perubahan kecil yang mudah dijalankan.',
                'isi' => "Kadar gula darah dipengaruhi jumlah dan jenis karbohidrat yang dimakan, porsi, serta seberapa sering tubuh bergerak. Karbohidrat olahan seperti roti putih dan minuman manis dicerna lebih cepat sehingga gula darah naik lebih tajam dibanding karbohidrat utuh.\n\nBeberapa langkah sederhana: pilih nasi merah, sereal utuh, atau umbi; isi setengah piring dengan sayur; sertakan protein tanpa lemak; dan kurangi minuman manis. Makan dalam porsi yang cukup dan tidak terlalu larut juga membantu.\n\nBagi yang berisiko diabetes, pemeriksaan gula darah secara berkala sangat dianjurkan.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD-KEMD'],
            ['slug' => 'sakit-kepala-tegang', 'kelompok' => 'dewasa', 'ikon' => '🤕', 'tag' => 'Nyeri dan Otot',
                'judul' => 'Sakit Kepala Tegang: Pemicu dan Cara Meredakan',
                'ringkasan' => 'Sakit kepala tegang adalah jenis yang paling sering dialami. Kenali pemicunya agar bisa dicegah.',
                'isi' => "Sakit kepala tegang biasanya terasa seperti ikatan ketat di sekitar kepala, dengan nyeri yang tidak berdenyut. Pemicunya beragam, seperti stres, kurang tidur, terlalu lama menatap layar, rahang yang sering tegang, atau dehidrasi.\n\nUntuk meredakannya, cobalah istirahat di ruang yang tenang, kompres dingin atau hangat di area leher dan dahi, peregangan bahu dan leher, serta minum air yang cukup. Pereda nyeri yang dijual bebas dapat dipakai sesuai aturan pada kemasan.\n\nSegera periksakan diri bila sakit kepala datang sangat mendadak dan berat, disertai demam, leher kaku, kelemahan, gangguan penglihatan, atau bicara tidak jelas.",
                'peninjau' => 'dr. Nama Dokter, Sp.S'],
            ['slug' => 'asam-urat-kenali-gejalanya', 'kelompok' => 'dewasa', 'ikon' => '🦶', 'tag' => 'Penyakit Tidak Menular',
                'judul' => 'Asam Urat: Kenali Gejala dan Pantangan Makanan',
                'ringkasan' => 'Nyeri sendi jempol kaki yang tiba-tiba bisa jadi tanda asam urat. Ketahui apa yang perlu dilakukan.',
                'isi' => "Asam urat terjadi ketika kadar asam urat dalam darah terlalu tinggi sehingga membentuk kristal di sendi. Gejalanya berupa nyeri hebat, bengkak, dan kemerahan, paling sering di pangkal ibu jari kaki, dan bisa datang mendadak.\n\nBeberapa kebiasaan membantu: membatasi makanan tinggi purin seperti jeroan dan seafood tertentu, mengurangi minuman beralkohol dan minuman manis, cukup minum air putih, dan menjaga berat badan. Tidak semua makanan berpurin perlu dihindari sepenuhnya; konsultasikan porsi yang sesuai.\n\nJangan mengonsumsi obat asam urat tanpa pemeriksaan dokter, karena pengobatannya bergantung pada hasil laboratorium dan kondisi tiap orang.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD-KR'],
            ['slug' => 'olahraga-ringan-untuk-pemula', 'kelompok' => 'dewasa', 'ikon' => '🚶', 'tag' => 'Gaya Hidup',
                'judul' => 'Olahraga Ringan untuk Pemula yang Mulai dari Nol',
                'ringkasan' => 'Tidak perlu langsung berlari jauh. Mulai dari jalan kaki dan latihan ringan yang bisa diteruskan setiap hari.',
                'isi' => "Bagi yang jarang bergerak, memulai olahraga sering terasa berat. Kuncinya adalah mulai kecil dan konsisten. Jalan kaki sekitar dua puluh hingga tiga puluh menit beberapa kali seminggu sudah memberi manfaat bagi jantung, otot, dan suasana hati.\n\nSetelah terbiasa, tambahkan latihan kekuatan ringan seperti squat dengan kursi, naik turun tangga, atau push-up di dinding. Latihan keseimbangan dan peregangan juga membantu mencegah cedera.\n\nBila memiliki penyakit kronis, nyeri dada, atau sesak saat beraktivitas, konsultasikan dulu dengan dokter sebelum memulai program olahraga baru.",
                'peninjau' => 'dr. Nama Dokter, Sp.KO'],

            // LANSIA
            ['slug' => 'nutrisi-lansia-protein-cukup', 'kelompok' => 'lansia', 'ikon' => '🥚', 'tag' => 'Gizi Lansia',
                'judul' => 'Nutrisi Lansia: Mengapa Protein Tetap Penting',
                'ringkasan' => 'Dengan bertambah usia, massa otot mudah berkurang. Protein yang cukup membantu menjaga kekuatan dan kemandirian.',
                'isi' => "Seiring bertambahnya usia, tubuh cenderung kehilangan massa otot. Kondisi ini membuat lansia lebih mudah lemah, jatuh, dan sulit beraktivitas. Asupan protein yang cukup dari telur, ikan, tahu, tempe, susu, atau daging tanpa lemak membantu mempertahankan otot.\n\nBeberapa lansia mengalami penurunan nafsu makan atau kesulitan mengunyah. Makanan dapat dibuat lebih lunak dan dibagi menjadi porsi kecil yang sering, misalnya tiga kali makan utama dengan dua sampai tiga camilan sehat.\n\nJika berat badan turun tanpa sebab atau nafsu makan terus berkurang, periksakan ke dokter.",
                'peninjau' => 'dr. Nama Dokter, Sp.GK'],
            ['slug' => 'osteoporosis-pada-lansia', 'kelompok' => 'lansia', 'ikon' => '🦴', 'tag' => 'Tulang dan Sendi',
                'judul' => 'Osteoporosis: Tulang Rapuh yang Sering Tidak Terasa',
                'ringkasan' => 'Tulang bisa melemah tanpa gejala. Ketahui cara menjaganya sejak sebelum usia lanjut.',
                'isi' => "Osteoporosis membuat tulang menjadi rapuh dan mudah patah, sering kali tanpa gejala sampai terjadi patah tulang akibat jatuh ringan. Risikonya meningkat pada perempuan setelah menopause dan pada lansia secara umum.\n\nUntuk menjaga kekuatan tulang, cukupi kalsium dari susu, ikan dengan tulang lunak, atau sayuran hijau, dan dapatkan paparan sinar matahari pagi secara wajar. Latihan beban ringan dan keseimbangan juga penting.\n\nTanyakan kepada dokter mengenai pemeriksaan kepadatan tulang, terutama bila ada riwayat patah tulang atau faktor risiko lain.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD'],
            ['slug' => 'vaksin-yang-dianjurkan-untuk-lansia', 'kelompok' => 'lansia', 'ikon' => '💉', 'tag' => 'Imunisasi',
                'judul' => 'Vaksin yang Dianjurkan untuk Lansia',
                'ringkasan' => 'Daya tahan tubuh menurun seiring usia. Vaksin tertentu dapat membantu melindungi lansia dari penyakit berat.',
                'isi' => "Lansia lebih berisiko mengalami komplikasi akibat infeksi seperti influenza dan pneumonia. Vaksinasi membantu menurunkan risiko tersebut. Jenis vaksin yang dianjurkan dapat berbeda tergantung kondisi kesehatan, riwayat vaksinasi, dan ketersediaan di daerah.\n\nSebelum vaksinasi, sebaiknya konsultasikan dengan dokter, terutama bila memiliki penyakit kronis, alergi, atau sedang mengonsumsi obat tertentu.\n\nCatat jadwal vaksinasi dan simpan kartunya, agar tidak terlewat dan mudah dibawa saat berobat.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD'],
            ['slug' => 'pikun-atau-demensia-kenali-bedanya', 'kelompok' => 'lansia', 'ikon' => '🧠', 'tag' => 'Kesehatan Otak',
                'judul' => 'Pikun Biasa atau Demensia: Kenali Bedanya',
                'ringkasan' => 'Lupa sesekali itu wajar, tetapi gangguan memori yang mengganggu aktivitas perlu diperiksa.',
                'isi' => "Lupa nama atau lupa menaruh barang kadang terjadi pada siapa saja. Pada pikun biasa, lansia masih ingat kejadian penting dan mampu mengatur kehidupannya. Demensia berbeda: gangguan ingatan semakin sering, memengaruhi pekerjaan dan kegiatan harian, serta disertai kebingungan waktu atau tempat.\n\nKabar baiknya, sebagian faktor risiko dapat dikelola, seperti tekanan darah, gula darah, kolesterol, dan kebiasaan merokok. Aktivitas fisik, interaksi sosial, dan kegiatan yang merangsang otak juga bermanfaat.\n\nPeriksakan ke dokter bila keluarga melihat perubahan yang terus memburuk dalam beberapa bulan.",
                'peninjau' => 'dr. Nama Dokter, Sp.S'],
            ['slug' => 'sembelit-pada-lansia', 'kelompok' => 'lansia', 'ikon' => '🥬', 'tag' => 'Pencernaan',
                'judul' => 'Sembelit pada Lansia: Cara Mencegah Tanpa Bergantung Obat',
                'ringkasan' => 'Sembelit sering terjadi pada lansia. Serat, cairan, dan gerak tubuh adalah langkah pertama yang paling aman.',
                'isi' => "Sembelit pada lansia dipengaruhi oleh berkurangnya aktivitas, kurangnya minum, konsumsi serat yang rendah, dan beberapa obat. Akibatnya buang air besar menjadi jarang atau keras dan menimbulkan tidak nyaman.\n\nCara mencegahnya antara lain memperbanyak sayur, buah utuh, dan biji-bijian, minum air sepanjang hari sesuai kebutuhan, serta berjalan kaki setiap hari. Kebiasaan buang air besar yang teratur juga membantu.\n\nHindari penggunaan pencahar terus-menerus tanpa anjuran dokter. Bila sembelit disertai darah, nyeri hebat, atau berat badan turun, periksakan segera.",
                'peninjau' => 'dr. Nama Dokter, Sp.PD-KGEH'],
            ['slug' => 'katarak-pada-lansia', 'kelompok' => 'lansia', 'ikon' => '👁️', 'tag' => 'Kesehatan Mata',
                'judul' => 'Katarak pada Lansia: Gejala dan Pilihan Penanganan',
                'ringkasan' => 'Penglihatan yang makin kabur dan berawan bisa menjadi tanda katarak. Kenali gejalanya sejak dini.',
                'isi' => "Katarak adalah kekeruhan pada lensa mata yang membuat penglihatan semakin kabur, silau saat terkena cahaya, dan warna terlihat pudar. Kondisi ini umum terjadi seiring bertambahnya usia dan dapat berkembang perlahan.\n\nUntuk menjaga kesehatan mata, gunakan kacamata pelindung saat terkena sinar matahari terik, kontrol gula darah dan tekanan darah, serta konsumsi makanan kaya sayuran hijau dan buah. Periksa mata secara berkala.\n\nPenanganan katarak bergantung pada tingkat keparahan. Pada tahap lanjut, operasi katarak adalah tindakan yang aman dan umum dilakukan. Keputusan terbaik diambil bersama dokter mata.",
                'peninjau' => 'dr. Nama Dokter, Sp.M'],
        ];
    }

    // ---------------------------------------------------------- MAKANAN SEHAT

    private function makananSehat(): void
    {
        foreach ($this->dataResep() as $row) {
            Recipe::firstOrCreate(['slug' => $row['slug']], $row + ['gambar' => null]);
        }
    }

    private function dataResep(): array
    {
        return [
            ['slug' => 'telur-orak-arik-sayur', 'judul' => 'Telur Orak-Arik Sayur', 'ikon' => '🍳', 'kategori' => 'Sarapan',
                'tujuan' => 'Sarapan tinggi protein dengan sayur yang cukup.', 'waktu_menit' => 15, 'porsi' => 2,
                'bahan' => ['2 butir telur', '1/2 wortel, parut', '1 genggam bayam', '2 siung bawang putih, cincang', '1 sdt minyak zaitun', 'Garam dan merica secukupnya'],
                'langkah' => ['Tumis bawang putih dengan sedikit minyak hingga harum.', 'Masukkan wortel dan tumis sebentar hingga sedikit layu.', 'Kocok telur, lalu tuang ke wajan dan aduk perlahan.', 'Masukkan bayam, aduk sampai telur matang, lalu sajikan.'],
                'catatan' => 'Gunakan sedikit garam agar sesuai dengan anjuran harian.'],
            ['slug' => 'roti-gandum-alpukat-telur', 'judul' => 'Roti Gandum Alpukat dan Telur', 'ikon' => '🥑', 'kategori' => 'Sarapan',
                'tujuan' => 'Sarapan berserat yang membuat kenyang lebih lama.', 'waktu_menit' => 10, 'porsi' => 1,
                'bahan' => ['2 lembar roti gandum utuh', '1/2 buah alpukat', '1 butir telur rebus', 'Perasan jeruk nipis', 'Lada hitam secukupnya'],
                'langkah' => ['Panggang roti gandum hingga sedikit renyah.', 'Lumatkan alpukat dengan perasan jeruk nipis dan lada.', 'Oleskan di atas roti, lalu beri irisan telur rebus.'],
                'catatan' => null],
            ['slug' => 'bubur-kacang-hijau', 'judul' => 'Bubur Kacang Hijau Tanpa Gula Tambahan', 'ikon' => '🫘', 'kategori' => 'Sarapan',
                'tujuan' => 'Sumber serat dan protein nabati untuk sarapan yang mengenyangkan.', 'waktu_menit' => 40, 'porsi' => 3,
                'bahan' => ['100 g kacang hijau, rendam semalam', '1 liter air', '1 batang serai, memarkan', '1 lembar daun pandan', 'Sedikit garam'],
                'langkah' => ['Rebus kacang hijau bersama serai dan daun pandan hingga empuk.', 'Angkat serai dan pandan, lalu sajikan hangat.', 'Tambahkan sedikit garam; manisnya bisa diambil dari buah segar.'],
                'catatan' => 'Gula dapat diganti buah pisang matang atau dikurangi sesuai selera.'],
            ['slug' => 'pancake-pisang-tanpa-gula', 'judul' => 'Pancake Pisang Tanpa Gula', 'ikon' => '🥞', 'kategori' => 'Sarapan',
                'tujuan' => 'Camilan atau sarapan manis alami dari pisang.', 'waktu_menit' => 20, 'porsi' => 2,
                'bahan' => ['1 buah pisang matang', '1 butir telur', '4 sdm tepung gandum utuh', '1/2 sdt kayu manis bubuk', '1 sdt minyak untuk wajan'],
                'langkah' => ['Lumatkan pisang dan telur hingga halus.', 'Campurkan tepung dan kayu manis, aduk rata.', 'Tuang adonan kecil-kecil ke wajan anti lengket dan masak dua sisi.'],
                'catatan' => null],
            ['slug' => 'ikan-kukus-tomat-bawang', 'judul' => 'Ikan Kukus Tomat dan Bawang', 'ikon' => '🐟', 'kategori' => 'Makan Utama',
                'tujuan' => 'Protein dari ikan yang dimasak tanpa minyak banyak.', 'waktu_menit' => 25, 'porsi' => 2,
                'bahan' => ['2 potong ikan kembung atau nila', '1 buah tomat, iris', '3 siung bawang merah, iris', '2 siung bawang putih, cincang', '1 sdm air jeruk nipis', 'Daun salam dan sereh'],
                'langkah' => ['Lumuri ikan dengan jeruk nipis dan sedikit garam, diamkan sebentar.', 'Susun ikan di atas daun pisang atau piring tahan panas, beri bawang dan tomat.', 'Kukus selama sekitar 15 menit hingga ikan matang.'],
                'catatan' => null],
            ['slug' => 'nasi-merah-ayam-panggang', 'judul' => 'Nasi Merah dengan Ayam Panggang Bumbu Kuning', 'ikon' => '🍗', 'kategori' => 'Makan Utama',
                'tujuan' => 'Makanan lengkap dengan karbohidrat utuh dan protein tanpa gorengan.', 'waktu_menit' => 60, 'porsi' => 3,
                'bahan' => ['1 cangkir nasi merah', '300 g dada ayam tanpa kulit', '2 siung bawang putih', '1 sdt kunyit bubuk', '1 sdt ketumbar bubuk', 'Sayur sup sebagai pelengkap'],
                'langkah' => ['Haluskan bawang putih, kunyit, dan ketumbar, lalu lumuri ke ayam.', 'Diamkan minimal 20 menit agar bumbu meresap.', 'Panggang atau panggang dengan oven hingga matang, lalu sajikan dengan nasi merah.'],
                'catatan' => null],
            ['slug' => 'tempe-bumbu-kunyit', 'judul' => 'Tempe Bumbu Kunyit Panggang', 'ikon' => '🟫', 'kategori' => 'Makan Utama',
                'tujuan' => 'Sumber protein nabati yang murah dan mudah dimasak.', 'waktu_menit' => 30, 'porsi' => 3,
                'bahan' => ['200 g tempe, iris tipis', '2 siung bawang putih', '1 sdt kunyit bubuk', '1 sdm kecap manis rendah gula', '1 sdt minyak zaitun'],
                'langkah' => ['Haluskan bawang putih dan kunyit, campur dengan kecap.', 'Olesi tempe dengan bumbu lalu diamkan sebentar.', 'Panggang di wajan anti lengket hingga kecokelatan di kedua sisi.'],
                'catatan' => null],
            ['slug' => 'pepes-tahu-jamur', 'judul' => 'Pepes Tahu Jamur', 'ikon' => '🍄', 'kategori' => 'Makan Utama',
                'tujuan' => 'Lauk berserat dan rendah lemak dengan rasa khas rempah.', 'waktu_menit' => 35, 'porsi' => 4,
                'bahan' => ['4 potong tahu, hancurkan', '100 g jamur tiram, iris', '3 siung bawang merah', '2 siung bawang putih', '1 batang serai, iris tipis', 'Daun salam dan daun pisang untuk membungkus'],
                'langkah' => ['Haluskan bumbu merah dan campurkan dengan tahu dan jamur.', 'Bungkus adonan dengan daun pisang, lalu tusuk dengan lidi.', 'Panggang atau kukus hingga matang dan harum.'],
                'catatan' => null],
            ['slug' => 'salad-tuna-lemon', 'judul' => 'Salad Tuna dan Perasan Lemon', 'ikon' => '🥗', 'kategori' => 'Makan Siang',
                'tujuan' => 'Makan siang ringan yang kaya protein dan sayuran.', 'waktu_menit' => 10, 'porsi' => 1,
                'bahan' => ['1 kaleng tuna dalam air, tiriskan', '1 buah tomat, potong dadu', '1/2 timun, iris', 'Selada secukupnya', 'Perasan 1/2 lemon', 'Lada hitam secukupnya'],
                'langkah' => ['Campur tuna dengan tomat dan timun.', 'Beri perasan lemon dan lada, aduk rata.', 'Sajikan di atas selada.'],
                'catatan' => 'Pilih tuna dalam air agar lebih rendah lemak.'],
            ['slug' => 'gado-gado-ringan', 'judul' => 'Gado-Gado Ringan dengan Bumbu Kacang Sedikit Gula', 'ikon' => '🥙', 'kategori' => 'Makan Siang',
                'tujuan' => 'Makan siang lengkap dengan banyak sayuran dan protein nabati.', 'waktu_menit' => 25, 'porsi' => 2,
                'bahan' => ['100 g tauge', '100 g kangkung rebus', '1 butir telur rebus', '1 potong tahu goreng', '2 sdm kacang tanah sangrai, haluskan', '1 sdm kecap manis', 'Air asam jawa secukupnya'],
                'langkah' => ['Buat bumbu dari kacang, kecap, air asam jawa, dan sedikit air hangat.', 'Susun sayuran, tahu, dan telur di piring.', 'Siram dengan bumbu dan sajikan.'],
                'catatan' => null],
            ['slug' => 'capcay-kuah-tanpa-minyak', 'judul' => 'Capcay Kuah Sayuran Tanpa Minyak Banyak', 'ikon' => '🥦', 'kategori' => 'Makan Siang',
                'tujuan' => 'Sayuran beragam dalam kuah ringan.', 'waktu_menit' => 20, 'porsi' => 3,
                'bahan' => ['1 buah wortel, iris', '50 g kembang kol', '50 g brokoli', '50 g jamur kancing', '2 siung bawang putih', '500 ml kaldu ayam atau sayur'],
                'langkah' => ['Tumis sedikit bawang putih hingga harum.', 'Masukkan kaldu, lalu sayuran yang keras seperti wortel.', 'Tambahkan sayuran lunak, masak sebentar, dan sajikan.'],
                'catatan' => null],
            ['slug' => 'kacang-panggang-tanpa-garam', 'judul' => 'Kacang Panggang Tanpa Garam Berlebih', 'ikon' => '🥜', 'kategori' => 'Camilan',
                'tujuan' => 'Camilan protein yang mudah dibawa.', 'waktu_menit' => 20, 'porsi' => 4,
                'bahan' => ['150 g kacang tanah tanpa kulit', '1 sdt minyak zaitun', 'Bubuk paprika atau kayu manis secukupnya'],
                'langkah' => ['Panggang kacang di oven dengan suhu sedang sekitar 15 menit, sering diaduk.', 'Beri sedikit minyak zaitun dan bumbu, aduk rata.', 'Dinginkan sebelum disimpan dalam wadah tertutup.'],
                'catatan' => 'Kacang tetap berkalori tinggi; sebaiknya dimakan dalam porsi kecil.'],
            ['slug' => 'yogurt-buah-granola', 'judul' => 'Yogurt Buah dengan Granola', 'ikon' => '🍓', 'kategori' => 'Camilan',
                'tujuan' => 'Camilan kaya kalsium dan serat dari buah.', 'waktu_menit' => 5, 'porsi' => 1,
                'bahan' => ['150 g yogurt tawar', '1/2 cangkir stroberi atau pisang, potong', '2 sdm granola tanpa gula tambahan'],
                'langkah' => ['Tuang yogurt ke dalam mangkuk.', 'Tambahkan potongan buah di atasnya.', 'Taburi granola sebelum dimakan.'],
                'catatan' => null],
            ['slug' => 'air-infus-timun-mint', 'judul' => 'Air Infus Timun dan Mint', 'ikon' => '🥒', 'kategori' => 'Minuman',
                'tujuan' => 'Minuman segar tanpa gula untuk membantu cukup minum.', 'waktu_menit' => 5, 'porsi' => 2,
                'bahan' => ['1 liter air matang dingin', '1/2 timun, iris tipis', '4 lembar daun mint', 'Irisan lemon secukupnya'],
                'langkah' => ['Masukkan semua bahan ke dalam wadah berisi air.', 'Diamkan di kulkas minimal 30 menit.', 'Minum sepanjang hari.'],
                'catatan' => null],
            ['slug' => 'susu-kedelai-tanpa-gula', 'judul' => 'Susu Kedelai Rumahan Tanpa Gula', 'ikon' => '🥛', 'kategori' => 'Minuman',
                'tujuan' => 'Alternatif susu nabati tinggi protein.', 'waktu_menit' => 30, 'porsi' => 3,
                'bahan' => ['100 g kedelai, rendam semalam', '1 liter air', 'Sedikit vanila (opsional)'],
                'langkah' => ['Tiriskan kedelai, lalu blender dengan air hingga halus.', 'Saring dengan kain bersih.', 'Rebus sebentar sambil diaduk, lalu dinginkan dan simpan di kulkas.'],
                'catatan' => 'Tidak perlu menambahkan gula; rasa manis alami dari kedelai sudah cukup bagi banyak orang.'],
        ];
    }

    // ------------------------------------------------------------------ OBAT

    private function obat(): void
    {
        foreach ($this->dataObat() as $row) {
            Medicine::firstOrCreate(['slug' => $row['slug']], $row + ['gambar' => null]);
        }
    }

    private function dataObat(): array
    {
        // Informasi umum saja, tanpa angka dosis. Dosis mengikuti label kemasan atau anjuran tenaga kesehatan.
        $o = fn (string $slug, string $nama, string $ikon, string $jenis, string $untuk, string $cara, array $perhatian, string $dokter) => [
            'slug' => $slug, 'nama' => $nama, 'ikon' => $ikon, 'kategori' => 'lainnya', 'jenis' => $jenis,
            'untuk' => $untuk, 'cara_pakai' => $cara, 'perhatian' => $perhatian, 'kapan_ke_dokter' => $dokter,
        ];

        return [
            $o('amoksisilin', 'Amoksisilin', '💊', 'Antibiotik (resep dokter)', 'Infeksi bakteri tertentu, misalnya infeksi saluran napas atau telinga.',
                'Hanya digunakan sesuai resep dokter. Habiskan obat sesuai jadwal meski gejala sudah membaik. Ikuti aturan pada label.',
                ['Jangan dipakai untuk flu atau pilek karena penyebabnya virus.', 'Beri tahu dokter bila pernah alergi penisilin.', 'Hentikan dan segera periksa bila muncul ruam atau sesak napas.'],
                'Bila gejala tidak membaik setelah beberapa hari atau muncul reaksi alergi.'),
            $o('cetirizin', 'Cetirizin', '🤧', 'Antihistamin', 'Meredakan bersin, hidung gatal, dan alergi ringan.',
                'Diminum sesuai label kemasan. Dapat diminum bersama atau tanpa makanan.',
                ['Bisa menimbulkan kantuk pada sebagian orang.', 'Hindari mengemudi bila terasa mengantuk.', 'Tanyakan ke apoteker bila sedang minum obat lain.'],
                'Bila alergi mengganggu aktivitas harian atau tidak membaik.'),
            $o('omeprazol', 'Omeprazol', '🫃', 'Penghambat asam lambung', 'Nyeri ulu hati dan gejala asam lambung.',
                'Diminum sebelum makan sesuai anjuran label atau dokter.',
                ['Jangan digunakan jangka panjang tanpa pengawasan dokter.', 'Beri tahu dokter bila sedang minum obat pengencer darah.'],
                'Bila nyeri ulu hati disertai muntah darah, feses hitam, atau berat badan turun.'),
            $o('simetikon', 'Simetikon', '🫧', 'Antikembung', 'Perut kembung dan rasa penuh akibat gas.',
                'Dikunyah atau ditelan sesuai label kemasan, dapat dipakai saat kembung.',
                ['Umumnya aman untuk dipakai sesekali.', 'Jika kembung berlanjut, periksakan diri.'],
                'Bila perut kembung disertai nyeri hebat atau tidak buang angin.'),
            $o('loperamid', 'Loperamid', '🚽', 'Antidiare', 'Membantu meredakan diare ringan pada orang dewasa.',
                'Ikuti aturan pada label kemasan. Pastikan cairan tubuh tetap tercukupi.',
                ['Tidak dianjurkan untuk anak tanpa anjuran dokter.', 'Jangan dipakai bila diare disertai darah atau demam tinggi.'],
                'Bila diare lebih dari dua hari atau disertai tanda dehidrasi.'),
            $o('seng-zinc', 'Zinc (Seng)', '⚪', 'Suplemen mineral', 'Mendukung daya tahan tubuh dan membantu pemulihan diare tertentu.',
                'Ikuti anjuran label atau dokter. Untuk anak, gunakan sediaan yang sesuai usia.',
                ['Jangan melebihi dosis yang dianjurkan.', 'Dapat mengganggu penyerapan obat lain; beri jarak waktu minum.'],
                'Bila digunakan untuk pengobatan anak, konsultasikan dulu dengan dokter.'),
            $o('dekstrometorfan', 'Dekstrometorfan', '😷', 'Obat batuk', 'Meredakan batuk kering.',
                'Ikuti aturan pada label. Tidak untuk batuk berdahak.',
                ['Hindari mengonsumsi bersamaan dengan obat dari golongan serupa.', 'Tidak boleh untuk anak kecil tanpa anjuran dokter.'],
                'Bila batuk lebih dari satu minggu atau disertai sesak.'),
            $o('guaifenesin', 'Guaifenesin', '💨', 'Obat batuk berdahak', 'Membantu mengencerkan dahak agar mudah dikeluarkan.',
                'Minum sesuai label dengan air yang cukup.',
                ['Minum air putih yang cukup untuk membantu efeknya.', 'Hentikan bila muncul keluhan lambung yang berat.'],
                'Bila dahak berwarna kehijauan disertai demam atau sesak.'),
            $o('ambroksol', 'Ambroksol', '🫁', 'Mukolitik (pengencer dahak)', 'Membantu mengeluarkan dahak kental.',
                'Ikuti aturan pada label atau anjuran dokter.',
                ['Umumnya ditoleransi baik.', 'Pantau bila muncul ruam atau sesak.'],
                'Bila batuk berdahak tidak membaik dalam beberapa hari.'),
            $o('salbutamol', 'Salbutamol', '🌬️', 'Bronkodilator (inhaler)', 'Meredakan sesak napas akibat penyempitan saluran napas, seperti asma.',
                'Digunakan dengan inhaler sesuai anjuran dokter. Ikuti teknik pemakaian yang diajarkan.',
                ['Jangan menggunakan lebih sering dari yang dianjurkan.', 'Bawa obat selalu bila memiliki riwayat asma.'],
                'Bila sesak tidak membaik atau makin sering dibutuhkan, segera ke dokter.'),
            $o('ketotifen', 'Ketotifen', '👃', 'Antialergi', 'Mencegah dan meredakan gejala alergi, seperti mata gatal dan bersin.',
                'Ikuti aturan pada label kemasan.',
                ['Bisa menyebabkan kantuk.', 'Hindari mengendarai kendaraan bila mengantuk.'],
                'Bila gejala alergi tidak membaik atau mengganggu tidur.'),
            $o('mupirocin', 'Mupirocin Salep', '🩹', 'Antibiotik topikal (resep dokter)', 'Infeksi kulit ringan seperti luka yang terinfeksi bakteri.',
                'Oleskan tipis pada area yang sakit sesuai anjuran dokter.',
                ['Jangan dipakai di area mata.', 'Hentikan bila muncul iritasi berat.'],
                'Bila luka tidak membaik atau tampak nanah, kemerahan meluas, atau demam.'),
            $o('hidrokortison-krim', 'Hidrokortison Krim', '🧴', 'Kortikosteroid topikal ringan', 'Meredakan gatal dan ruam kulit ringan.',
                'Oleskan tipis pada kulit yang gatal sesuai label.',
                ['Jangan dipakai di wajah atau lipatan kulit tanpa anjuran dokter.', 'Tidak untuk jangka panjang tanpa pengawasan.'],
                'Bila ruam menyebar atau tidak membaik dalam beberapa hari.'),
            $o('mikonazol', 'Mikonazol Krim', '🍄', 'Antijamur topikal', 'Infeksi jamur kulit, misalnya kurap atau kutu air.',
                'Oleskan tipis dua kali sehari pada area yang terinfeksi sesuai label, dan lanjutkan beberapa hari setelah tampak sembuh.',
                ['Jaga area tetap kering.', 'Tidak untuk infeksi jamur di mata.'],
                'Bila infeksi tidak membaik dalam dua minggu.'),
            $o('ketokonazol', 'Ketokonazol', '🧫', 'Antijamur (resep dokter)', 'Infeksi jamur kulit atau ketombe yang membandel.',
                'Digunakan sesuai resep atau anjuran dokter.',
                ['Dapat berinteraksi dengan beberapa obat lain.', 'Ikuti jadwal pemakaian hingga selesai.'],
                'Bila infeksi jamur kambuh atau tidak membaik.'),
            $o('povidone-iodine', 'Povidone Iodine', '🟤', 'Antiseptik', 'Membersihkan luka ringan dari kuman.',
                'Bersihkan area luka dengan larutan sesuai label. Jangan dipakai untuk luka besar tanpa pemeriksaan.',
                ['Hindari penggunaan jangka panjang pada luka yang lebar.', 'Hati-hati pada orang yang alergi yodium.'],
                'Bila luka tampak dalam, kotor, atau tidak kunjung sembuh.'),
            $o('chlorhexidine', 'Chlorhexidine Gargle', '🦷', 'Obat kumur antiseptik', 'Membantu menjaga kebersihan mulut dan gusi.',
                'Berkumur sesuai label. Jangan ditelan.',
                ['Dapat menyebabkan noda gigi bila dipakai lama.', 'Tidak untuk anak tanpa pengawasan.'],
                'Bila gusi berdarah atau sakit gigi tidak membaik.'),
            $o('kalamin-lotion', 'Kalamin Lotion', '🌸', 'Pereda gatal topikal', 'Meredakan gatal akibat gigitan serangga dan ruam ringan.',
                'Oleskan tipis pada kulit yang gatal dan biarkan kering.',
                ['Hindari area luka terbuka.', 'Bersihkan bila terjadi iritasi.'],
                'Bila gatal disertai bengkak atau demam.'),
            $o('vitamin-b-kompleks', 'Vitamin B Kompleks', '🟡', 'Suplemen vitamin', 'Mendukung metabolisme energi dan kesehatan saraf.',
                'Minum sesuai label kemasan, sebaiknya setelah makan.',
                ['Dapat mengubah warna urine menjadi kuning, dan itu normal.', 'Tidak menggantikan makanan bergizi.'],
                'Bila kelelahan terus berlanjut meski sudah minum vitamin.'),
            $o('vitamin-d3', 'Vitamin D3', '☀️', 'Suplemen vitamin', 'Membantu penyerapan kalsium dan kesehatan tulang.',
                'Ikuti anjuran label atau dokter.',
                ['Hindari konsumsi berlebihan karena dapat menumpuk di tubuh.', 'Perhatikan bila sedang minum obat lain.'],
                'Bila sudah rutin minum dan ingin mengetahui kebutuhan tubuh, tanyakan dokter.'),
            $o('kalsium-karbonat', 'Kalsium Karbonat', '🦴', 'Suplemen mineral', 'Membantu memenuhi kebutuhan kalsium harian.',
                'Diminum sesuai label, sebaiknya terpisah beberapa jam dari obat lain.',
                ['Dapat menyebabkan sembelit pada sebagian orang.', 'Hati-hati pada penderita batu ginjal.'],
                'Bila sembelit berat atau nyeri perut terjadi setelah minum.'),
            $o('zat-besi', 'Zat Besi (Ferrous)', '🩸', 'Suplemen mineral', 'Membantu mencegah dan mengatasi kekurangan zat besi.',
                'Diminum sesuai anjuran dokter atau label, sebaiknya tidak bersamaan dengan teh atau kopi.',
                ['Dapat membuat feses berwarna gelap, itu wajar.', 'Simpan jauh dari jangkauan anak.'],
                'Bila lemas berkepanjangan atau ada tanda perdarahan.'),
            $o('asam-folat', 'Asam Folat', '🌿', 'Suplemen vitamin', 'Dianjurkan untuk ibu hamil dan calon ibu hamil.',
                'Ikuti anjuran dokter atau bidan.',
                ['Konsultasikan sebelum digunakan bila memiliki kondisi tertentu.', 'Simpan di tempat kering dan sejuk.'],
                'Dianjurkan selalu berkonsultasi dengan dokter kandungan atau bidan.'),
            $o('metformin', 'Metformin', '🩺', 'Antidiabetes oral (resep dokter)', 'Membantu mengontrol kadar gula darah pada diabetes tipe 2.',
                'Hanya digunakan sesuai resep dokter, biasanya dengan makan.',
                ['Jangan dihentikan sendiri tanpa konsultasi.', 'Dapat menimbulkan mual di awal pengobatan.'],
                'Bila muncul nyeri perut hebat, sulit bernapas, atau gula darah sering sangat tinggi.'),
            $o('amlodipin', 'Amlodipin', '❤️', 'Antihipertensi (resep dokter)', 'Membantu menurunkan tekanan darah tinggi.',
                'Hanya digunakan sesuai resep dokter, biasanya sekali sehari.',
                ['Dapat menyebabkan pergelangan kaki bengkak ringan.', 'Jangan berhenti sendiri tanpa konsultasi.'],
                'Bila pusing berat, pingsan, atau nyeri dada muncul.'),
            $o('glimepirid', 'Glimepirid', '🍬', 'Antidiabetes oral (resep dokter)', 'Merangsang pelepasan insulin untuk mengontrol gula darah.',
                'Hanya digunakan sesuai resep dokter, dan jangan dilewatkan waktu makan.',
                ['Dapat menyebabkan gula darah turun terlalu rendah.', 'Bawa gula atau permen saat bepergian bila berisiko.'],
                'Bila sering gemetar, berkeringat dingin, atau pingsan.'),
        ];
    }

    // ------------------------------------------------------- DOKTER SPESIALIS

    private function dokterSpesialis(): void
    {
        $jenis = JenisDokter::where('slug', 'spesialis')->first()
            ?? JenisDokter::where('slug', '!=', 'umum')->orderBy('urutan')->first();

        if (! $jenis) {
            $this->command?->error('Jenis "Dokter Spesialis" tidak ditemukan. Jalankan migrate terlebih dahulu.');

            return;
        }

        $hari = ['Senin dan Rabu, 09.00–12.00', 'Selasa dan Kamis, 13.00–16.00', 'Senin, Rabu, dan Jumat, 16.00–19.00',
            'Rabu dan Sabtu, 08.00–11.00', 'Selasa dan Jumat, 09.00–12.00', 'Kamis dan Sabtu, 14.00–17.00'];

        foreach ($this->dataDokter() as $i => [$nama, $bidangSlug, $bidangNama, $label, $contoh]) {
            $bidang = BidangDokter::firstOrCreate(
                ['slug' => $bidangSlug],
                [
                    'jenis_dokter_id' => $jenis->id,
                    'nama' => $bidangNama,
                    'contoh' => $contoh,
                    'urutan' => (int) BidangDokter::where('jenis_dokter_id', $jenis->id)->max('urutan') + 1,
                    'aktif' => true,
                ]
            );

            Doctor::firstOrCreate(
                ['nama' => $nama],
                [
                    'spesialis' => $label,
                    'bidang' => $bidang->slug,
                    'jadwal' => $hari[$i % count($hari)],
                    'durasi_menit' => 30,
                    'biaya' => 150000, // contoh tarif; ubah di panel admin
                    'aktif' => true,
                    'menerima_janji' => true,
                    'gambar' => null, // foto ditambahkan manual di panel
                ]
            );
        }
    }

    /**
     * [nama lengkap dan gelar, slug bidang, nama bidang, keterangan spesialis, contoh keluhan]
     * Nama adalah nama contoh. Ganti dengan nama dokter sebenarnya di panel.
     */
    private function dataDokter(): array
    {
        return [
            ['dr. Rani Setiawati, Sp.A', 'anak', 'Anak (Spesialis Anak)', 'Spesialis Anak', 'Tumbuh kembang, imunisasi, penyakit pada anak'],
            ['dr. Bagas Wicaksono, Sp.JP', 'jantung', 'Jantung & Pembuluh Darah (Kardiologi)', 'Spesialis Jantung', 'Nyeri dada, jantung berdebar, tekanan darah tinggi'],
            ['dr. Dewi Anggraini, Sp.S', 'saraf', 'Saraf (Neurologi)', 'Spesialis Saraf', 'Sakit kepala berulang, kesemutan, kejang'],
            ['dr. Yoga Prasetyo, Sp.PD', 'penyakit-dalam', 'Penyakit Dalam (Internis)', 'Spesialis Penyakit Dalam', 'Diabetes, ginjal, liver, maag kronis'],
            ['dr. Nadia Permata, Sp.OG', 'kandungan', 'Kandungan (Obgyn)', 'Spesialis Kandungan', 'Kehamilan, kesehatan ibu, gangguan haid'],
            ['dr. Fajar Hidayat, Sp.KK', 'kulit', 'Kulit & Kelamin (Dermatologi)', 'Spesialis Kulit & Kelamin', 'Jerawat, ruam, gatal, penyakit kulit'],
            ['dr. Sinta Maharani, Sp.M', 'mata', 'Mata (Oftalmologi)', 'Spesialis Mata', 'Mata merah, penglihatan kabur'],
            ['dr. Teguh Santoso, Sp.OT', 'tulang', 'Tulang & Sendi (Ortopedi)', 'Spesialis Ortopedi', 'Patah tulang, nyeri sendi, cedera olahraga'],
            ['drg. Mira Lestari, Sp.KG', 'gigi', 'Gigi & Mulut', 'Spesialis Gigi & Mulut', 'Sakit gigi, gusi berdarah'],
            ['dr. Arif Nugroho, Sp.KJ', 'jiwa', 'Kesehatan Jiwa (Psikiatri)', 'Spesialis Kesehatan Jiwa', 'Cemas, depresi, gangguan tidur, stres'],
            ['dr. Putri Ayu, Sp.THT-KL', 'tht', 'Telinga, Hidung & Tenggorok (THT)', 'Spesialis THT', 'Telinga berdenging, sinusitis, amandel, suara serak'],
            ['dr. Hendra Kusuma, Sp.B', 'bedah-umum', 'Bedah Umum', 'Spesialis Bedah Umum', 'Benjolan, hernia, usus buntu'],
            ['dr. Lina Marlina, Sp.U', 'urologi', 'Saluran Kemih & Prostat (Urologi)', 'Spesialis Urologi', 'Batu ginjal, sulit buang air kecil, gangguan prostat'],
            ['dr. Ridwan Hakim, Sp.P', 'paru', 'Paru & Pernapasan (Pulmonologi)', 'Spesialis Paru', 'Asma, TBC, sesak napas berkepanjangan'],
            ['dr. Ayu Kartika, Sp.Rad', 'radiologi', 'Radiologi (Rontgen, USG & CT Scan)', 'Spesialis Radiologi', 'Penjelasan hasil rontgen, USG, CT scan, dan MRI'],
            ['dr. Dimas Saputra, Sp.An', 'anestesiologi', 'Anestesi & Nyeri (Anestesiologi)', 'Spesialis Anestesi', 'Persiapan bius sebelum operasi, nyeri kronis'],
            ['dr. Citra Dewi, Sp.GK', 'gizi-klinik', 'Gizi Klinik', 'Spesialis Gizi Klinik', 'Diet untuk penyakit tertentu, gizi anak dan lansia'],
            ['dr. Eko Purnomo, Sp.PD-KGH', 'ginjal', 'Ginjal & Hipertensi (Nefrologi)', 'Spesialis Ginjal & Hipertensi', 'Gagal ginjal, protein di urine, tekanan darah sulit turun'],
            ['dr. Tia Rahmawati, Sp.PD-KEMD', 'endokrin', 'Endokrin (Diabetes & Hormon)', 'Spesialis Endokrin', 'Diabetes, tiroid, gangguan hormon'],
            ['dr. Agus Triyono, Sp.PD-KGEH', 'gastro', 'Pencernaan (Gastroenterologi)', 'Spesialis Gastroenterologi', 'Maag kronis, sembelit berkepanjangan, gangguan hati'],
            ['dr. Melati Puspita, Sp.PD-KR', 'reumatologi', 'Reumatologi (Nyeri Sendi & Autoimun)', 'Spesialis Reumatologi', 'Asam urat, nyeri sendi berulang, lupus'],
            ['dr. Rizky Ramadhan, Sp.KFR', 'rehabilitasi', 'Rehabilitasi Medik', 'Spesialis Rehabilitasi Medik', 'Pemulihan setelah stroke, nyeri otot, terapi fisik'],
            ['dr. Kartika Sari, Sp.Onk', 'onkologi', 'Onkologi (Kanker)', 'Spesialis Onkologi', 'Penjelasan diagnosis kanker dan pilihan pengobatan'],
            ['dr. Yudi Firmansyah, Sp.BS', 'bedah-saraf', 'Bedah Saraf', 'Spesialis Bedah Saraf', 'Benjolan di kepala, cedera kepala, tumor otak'],
            ['dr. Anisa Fitri, Sp.BP-RE', 'bedah-plastik', 'Bedah Plastik & Rekonstruksi', 'Spesialis Bedah Plastik', 'Luka bakar, bekas luka, rekonstruksi'],
            ['dr. Bambang Suryo, Sp.PD-KHOM', 'hematologi', 'Hematologi (Darah & Kanker Darah)', 'Spesialis Hematologi', 'Anemia, kelainan darah, pembekuan darah'],
            ['dr. Wulan Sari, Sp.PA', 'patologi-anatomi', 'Patologi Anatomi', 'Spesialis Patologi Anatomi', 'Penjelasan hasil biopsi dan pemeriksaan jaringan'],
            ['dr. Galih Pratama, Sp.PK', 'patologi-klinik', 'Patologi Klinik (Laboratorium)', 'Spesialis Patologi Klinik', 'Penjelasan hasil laboratorium darah dan urine'],
            ['dr. Hesti Wulandari, Sp.KO', 'kedokteran-olahraga', 'Kedokteran Olahraga', 'Spesialis Kedokteran Olahraga', 'Cedera olahraga, program latihan aman, pemeriksaan kebugaran'],
            ['dr. Ilham Maulana, Sp.And', 'andrologi', 'Andrologi & Kesehatan Reproduksi Pria', 'Spesialis Andrologi', 'Kesuburan pria, gangguan seksual, gangguan prostat'],
            ['dr. Sari Oktaviani, Sp.OK', 'okupasi', 'Kedokteran Okupasi (Kesehatan Kerja)', 'Spesialis Kedokteran Okupasi', 'Penyakit akibat kerja, pemeriksaan kesehatan karyawan'],
            ['dr. Wahyu Hidayat, Sp.PD-KPTI', 'infeksi-tropis', 'Penyakit Infeksi & Tropis', 'Spesialis Penyakit Infeksi', 'Demam berkepanjangan, infeksi tropis, TBC'],
            ['dr. Nurul Hikmah, Sp.OG-KFM', 'fertilitas', 'Fertilitas & Kesuburan', 'Spesialis Fertilitas', 'Program hamil, gangguan kesuburan wanita'],
            ['dr. Oki Setiadi, Sp.B-KBD', 'bedah-digestif', 'Bedah Digestif', 'Spesialis Bedah Digestif', 'Gangguan lambung, usus, dan hati yang perlu tindakan bedah'],
            ['dr. Laras Pramesti, Sp.M(K)', 'retina', 'Retina (Mata Bagian Belakang)', 'Spesialis Retina', 'Penglihatan kabur mendadak, kencing manis dan mata'],
            ['dr. Aldo Ramli, Sp.PD-KAI', 'alergi-imunologi', 'Alergi & Imunologi', 'Spesialis Alergi & Imunologi', 'Alergi makanan, asma alergi, bengkak berulang'],
        ];
    }

    // ------------------------------------------------ KUNJUNGAN SELESAI HARI INI

    /**
     * Membuat 67 kunjungan berstatus "selesai" untuk hari ini, sehingga kartu Alur pasien: Selesai = 67.
     * Setiap kunjungan memakai pasien tambahan yang dibuat di bawah dan dokter aktif yang ada.
     */
    private function kunjunganSelesaiHariIni(): void
    {
        $dokter = Doctor::where('aktif', true)->where('menerima_janji', true)->orderBy('nama')->get();
        if ($dokter->isEmpty()) {
            $this->command?->error('Belum ada dokter aktif, kunjungan dilewati.');

            return;
        }

        $pasien = User::where('email', 'like', '%@contoh-sehatara.test')->orderBy('email')->get();
        $hariIni = Carbon::today();
        $waktu = Carbon::now();

        for ($i = 1; $i <= 67; $i++) {
            $p = $pasien[($i - 1) % $pasien->count()] ?? null;
            if (! $p) {
                break;
            }
            $d = $dokter[($i - 1) % $dokter->count()];
            $mulai = Carbon::createFromTime(8, 0)->addMinutes(30 * (($i - 1) % 16));

            $k = Konsultasi::firstOrNew(['kode' => sprintf('KNS-TMB-%03d', $i)]);
            if (! $k->exists) {
                $k->forceFill([
                    'user_id' => $p->id,
                    'doctor_id' => $d->id,
                    'tanggal' => $hariIni->toDateString(),
                    'jam_mulai' => $mulai->format('H:i:s'),
                    'jam_selesai' => $mulai->copy()->addMinutes(30)->format('H:i:s'),
                    'status' => 'selesai',
                    'qr_token' => Str::random(64),
                    'check_in_at' => $mulai->copy(),
                    'selesai_at' => $mulai->copy()->addMinutes(30),
                ])->save();
            }
        }
    }

    // ------------------------------------------------------------- PENGGUNA

    /**
     * Menambah pasien contoh sampai total pengguna 95 (User::count()).
     * Pengguna yang sudah ada tidak diubah.
     */
    private function pengguna(): void
    {
        $target = 95;
        $sudah = User::count();
        $kurang = max(0, $target - $sudah);

        for ($n = 1; $n <= $kurang; $n++) {
            User::firstOrCreate(
                ['email' => sprintf('pasien-tambahan-%02d@contoh-sehatara.test', $n)],
                [
                    'name' => 'Pasien Tambahan '.$n,
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'user',
                ]
            );
        }
    }
}
