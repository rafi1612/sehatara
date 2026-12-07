<?php

// Permainan edukasi kesehatan. Isi kuis dan pasangan kartu hanya untuk belajar, bukan diagnosis atau pengganti dokter.
return [
    'kuis' => [
        [
            'tanya' => 'Cara paling efektif mencegah penyebaran kuman sehari-hari adalah...',
            'pilihan' => ['Mencuci tangan dengan sabun dan air mengalir', 'Menggunakan parfum setelah beraktivitas', 'Menghindari air sepenuhnya', 'Menggosok tangan dengan tisu kering'],
            'jawaban' => 0,
            'penjelasan' => 'Sabun dan air mengangkat kuman dari kulit. Kebiasaan ini paling sederhana untuk mencegah flu dan diare.',
        ],
        [
            'tanya' => 'Manakah tanda yang memerlukan pertolongan darurat segera?',
            'pilihan' => ['Batuk ringan selama beberapa hari', 'Pilek dengan hidung tersumbat', 'Nyeri dada menjalar ke lengan disertai sesak napas', 'Sakit kepala ringan setelah begadang'],
            'jawaban' => 2,
            'penjelasan' => 'Nyeri dada dengan sesak napas bisa menjadi tanda serangan jantung. Segera hubungi 112 atau fasilitas kesehatan terdekat.',
        ],
        [
            'tanya' => 'Jenis makanan yang membantu pencernaan lancar dan membuat kenyang lebih lama adalah...',
            'pilihan' => ['Makanan olahan tinggi gula', 'Gorengan yang sering diulang minyaknya', 'Sayur, buah, dan biji-bijian utuh yang kaya serat', 'Minuman bersoda setiap hari'],
            'jawaban' => 2,
            'penjelasan' => 'Serat dari sayur, buah, dan biji-bijian utuh membantu pencernaan dan membuat rasa kenyang bertahan lebih lama.',
        ],
        [
            'tanya' => 'Saat menggunakan obat resep, sikap yang tepat adalah...',
            'pilihan' => ['Menghentikannya sendiri begitu merasa sembuh', 'Membagikannya ke orang lain yang sakit serupa', 'Mengikuti anjuran dokter atau apoteker, dan menanyakan hal yang belum jelas', 'Meminumnya bersama alkohol agar lebih cepat bereaksi'],
            'jawaban' => 2,
            'penjelasan' => 'Obat resep sebaiknya digunakan sesuai anjuran tenaga kesehatan. Menghentikan atau berbagi obat bisa berisiko.',
        ],
        [
            'tanya' => 'Ciri umum tubuh kekurangan cairan (dehidrasi) adalah...',
            'pilihan' => ['Sering buang air kecil dengan urine yang sangat bening', 'Urine kuning pekat, mulut kering, dan pusing', 'Berkeringat sedikit saat beraktivitas', 'Mudah tidur nyenyak setiap malam'],
            'jawaban' => 1,
            'penjelasan' => 'Urine yang pekat, mulut kering, dan pusing menandakan tubuh perlu lebih banyak cairan.',
        ],
        [
            'tanya' => 'Tekanan darah tinggi (hipertensi) umumnya dapat dikendalikan dengan...',
            'pilihan' => ['Menambah makanan asin setiap hari', 'Merokok untuk menenangkan diri', 'Mengurangi garam dan menjaga berat badan ideal', 'Tidur kurang dari dua jam setiap malam'],
            'jawaban' => 2,
            'penjelasan' => 'Mengurangi garam dan menjaga berat badan ideal membantu menjaga tekanan darah. Pemeriksaan rutin tetap penting.',
        ],
        [
            'tanya' => 'Aktivitas fisik yang dianjurkan untuk menjaga kesehatan jantung adalah...',
            'pilihan' => ['Duduk sepanjang hari tanpa bergerak', 'Begadang lalu tidur di siang hari', 'Jalan kaki atau bersepeda secara rutin', 'Menahan napas saat berolahraga'],
            'jawaban' => 2,
            'penjelasan' => 'Aktivitas sedang yang rutin, seperti jalan kaki atau bersepeda, baik untuk jantung dan pembuluh darah.',
        ],
        [
            'tanya' => 'Bayi yang demam tinggi sebaiknya...',
            'pilihan' => ['Cukup diberi bedak agar tubuhnya dingin', 'Dibiarkan tanpa pengawasan sampai pagi', 'Diberi minuman manis supaya tenaganya pulih', 'Segera diperiksakan ke tenaga kesehatan, terutama jika disertai kejang atau lemas'],
            'jawaban' => 3,
            'penjelasan' => 'Demam tinggi pada bayi perlu dinilai tenaga kesehatan, terutama jika disertai kejang, lemas, atau sulit minum.',
        ],
    ],

    'cocokkan' => [
        ['kartu' => 'Hipertensi', 'arti' => 'Tekanan darah di atas normal'],
        ['kartu' => 'Diabetes', 'arti' => 'Gula darah tinggi yang menetap'],
        ['kartu' => 'Dehidrasi', 'arti' => 'Tubuh kekurangan cairan'],
        ['kartu' => 'Serat', 'arti' => 'Membantu pencernaan lancar'],
        ['kartu' => 'Protein', 'arti' => 'Bahan dasar pembangun otot'],
        ['kartu' => 'Anemia', 'arti' => 'Kekurangan sel darah merah sehat'],
        ['kartu' => 'Vitamin C', 'arti' => 'Membantu daya tahan tubuh'],
        ['kartu' => 'Gizi seimbang', 'arti' => 'Porsi makanan yang lengkap dan cukup'],
    ],
];
