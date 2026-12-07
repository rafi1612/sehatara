@extends('layouts.app')
@section('title', 'Tentang Sehatara | SehatKu')
@section('content')
<section class="tn-hero">
  <p class="tn-kicker">Tentang Sehatara</p>
  <h1>Pahami kesehatan Anda dengan informasi yang ditinjau medis</h1>
  <p class="tn-lead">Sehatara menghubungkan Anda dengan dokter, apotek, dan informasi kesehatan yang jelas. Dari janji konsultasi sampai resep obat, semuanya ada dalam satu tempat.</p>
  <div class="tn-aksi">
    <a class="btn" href="{{ route('konsultasi.index') }}">Cari dokter</a>
    <a class="btn btn-ghost" href="{{ route('masuk') }}">Masuk</a>
  </div>
</section>

<section class="tn-bagian" aria-labelledby="tnLayanan">
  <h2 id="tnLayanan">Yang bisa Anda lakukan</h2>
  <div class="tn-kisi">
    <article class="tn-kartu"><h3>Konsultasi dokter</h3><p>Pilih dokter, tanggal, dan jam. Pemesanan hanya butuh beberapa menit.</p></article>
    <article class="tn-kartu"><h3>Check-in dan antrean</h3><p>Tunjukkan QR di loket, lalu pantau nomor antrean Anda.</p></article>
    <article class="tn-kartu"><h3>Resep dan apotek</h3><p>Resep resmi dari dokter, harga obat yang jelas, dan pengambilan di apotek.</p></article>
    <article class="tn-kartu"><h3>Pembayaran</h3><p>Bayar online atau di loket. Setiap pembayaran tercatat dan bisa dilihat ulang.</p></article>
    <article class="tn-kartu"><h3>Artikel dan makanan sehat</h3><p>Bacaan kesehatan dan resep makanan sehat yang ditinjau tim medis.</p></article>
    <article class="tn-kartu"><h3>Cek kesehatan mandiri</h3><p>Alat sederhana untuk membantu keputusan harian. Bukan pengganti pemeriksaan dokter.</p></article>
  </div>
</section>

<section class="tn-bagian" aria-labelledby="tnCara">
  <h2 id="tnCara">Cara kerjanya</h2>
  <ol class="tn-langkah">
    <li><b>Buat janji.</b> Pilih dokter dan jadwal yang sesuai keluhan Anda.</li>
    <li><b>Check-in.</b> Tunjukkan QR atau kode janji di loket pada hari kedatangan.</li>
    <li><b>Konsultasi.</b> Dokter memeriksa Anda dan menerbitkan resep bila diperlukan.</li>
    <li><b>Ambil obat.</b> Lunasi tagihan obat, lalu ambil obat di apotek dengan nomor antrean.</li>
  </ol>
</section>

<section class="tn-bagian" aria-labelledby="tnKemitraan">
  <h2 id="tnKemitraan">Kemitraan</h2>
  <p class="tn-teks">Sehatara dikembangkan bersama Fakultas Kedokteran Universitas Indonesia (FKUI) untuk inovasi, edukasi, dan pelayanan kesehatan. Konten edukasi ditinjau oleh tenaga medis.</p>
</section>

<section class="tn-bagian" aria-labelledby="tnTanya">
  <h2 id="tnTanya">Pertanyaan umum</h2>
  <div class="tn-tanya">
    <details>
      <summary>Apakah Sehatara menggantikan dokter?</summary>
      <p>Tidak. Sehatara membantu Anda mengatur konsultasi dan menyimpan informasi kesehatan. Diagnosis dan pengobatan tetap ditentukan dokter.</p>
    </details>
    <details>
      <summary>Di mana saya melihat janji dan resep saya?</summary>
      <p>Di menu Janji Saya dan Resep Saya. Janji atau resep yang sudah selesai bisa Anda sembunyikan dari daftar. Datanya tetap tersimpan untuk keperluan layanan dan statistik klinik.</p>
    </details>
    <details>
      <summary>Bagaimana cara membayar?</summary>
      <p>Bayar secara online, atau pilih tunai di loket. Untuk transfer, pilih rekening atau dompet yang tersedia di kartu tagihan.</p>
    </details>
  </div>
</section>
@endsection
