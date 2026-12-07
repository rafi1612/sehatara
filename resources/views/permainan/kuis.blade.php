@extends('layouts.app')
@section('title', 'Kuis Kesehatan | SehatKu')
@section('content')
<section class="jelajah game-halaman">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('permainan.index') }}">Games Kesehatan</a> / Kuis</div>

  <div class="jelajah-hero">
    <div class="jelajah-hero-teks">
      <span class="jelajah-kicker">Kuis pilihan ganda</span>
      <h2>Kuis Kesehatan</h2>
      <p>Pilih satu jawaban untuk tiap soal. Penjelasan muncul setelah Anda menjawab.</p>
    </div>
  </div>

  <div class="card kuis" id="kuisKotak">
    <div class="kuis-top">
      <span id="kuisNo" class="kuis-no"></span>
      <span id="kuisSkor" class="kuis-skor"></span>
    </div>
    <div class="kuis-progres" aria-hidden="true"><span id="kuisBar"></span></div>
    <h3 id="kuisTanya" class="kuis-tanya"></h3>
    <div id="kuisPilihan" class="kuis-pilihan" role="group" aria-label="Pilihan jawaban"></div>
    <div id="kuisUlasan" class="kuis-ulasan" role="status" aria-live="polite" hidden></div>
    <div class="kuis-aksi">
      <button id="kuisLanjut" class="btn" type="button" hidden>Soal berikutnya</button>
    </div>
  </div>

  <div class="card kuis kuis-hasil" id="kuisHasil" hidden>
    <span class="kuis-hasil-ico">@include('partials.icon', ['n' => 'shieldcheck'])</span>
    <h3 id="hasilJudul"></h3>
    <p id="hasilSkor" class="kuis-hasil-skor"></p>
    <p id="hasilPesan" class="rev"></p>
    <div class="kuis-aksi">
      <button id="kuisUlang" class="btn" type="button">Main lagi</button>
      <a class="btn btn-ghost" href="{{ route('permainan.index') }}">Pilih permainan lain</a>
    </div>
  </div>
</section>
<script>
(function(){
  var soal = @json($soal);
  var i = 0, skor = 0;
  var $ = function(id){ return document.getElementById(id); };

  function tampil(){
    var s = soal[i];
    $('kuisNo').textContent = 'Soal ' + (i + 1) + ' dari ' + soal.length;
    $('kuisSkor').textContent = 'Skor ' + skor;
    $('kuisBar').style.width = (i / soal.length * 100) + '%';
    $('kuisTanya').textContent = s.tanya;

    var wadah = $('kuisPilihan');
    wadah.textContent = '';
    s.pilihan.forEach(function(teks, n){
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'kuis-opsi';
      var huruf = document.createElement('span');
      huruf.className = 'kuis-huruf';
      huruf.textContent = String.fromCharCode(65 + n);
      var isi = document.createElement('span');
      isi.textContent = teks;
      b.append(huruf, isi);
      b.addEventListener('click', function(){ jawab(n); });
      wadah.appendChild(b);
    });

    $('kuisUlasan').hidden = true;
    $('kuisLanjut').hidden = true;
    $('kuisLanjut').textContent = i === soal.length - 1 ? 'Lihat hasil' : 'Soal berikutnya';
  }

  function jawab(n){
    var s = soal[i];
    var tombol = $('kuisPilihan').querySelectorAll('button');
    if (tombol[0].disabled) return;
    tombol.forEach(function(b){ b.disabled = true; });

    var benar = n === s.jawaban;
    if (benar) skor++;
    tombol[n].classList.add(benar ? 'benar' : 'salah');
    if (!benar) tombol[s.jawaban].classList.add('benar');

    var u = $('kuisUlasan');
    u.className = 'kuis-ulasan ' + (benar ? 'ok' : 'no');
    u.textContent = '';
    var judul = document.createElement('strong');
    judul.textContent = benar ? 'Jawaban tepat.' : 'Belum tepat, jawaban yang benar sudah ditandai.';
    var penjelasan = document.createElement('p');
    penjelasan.textContent = s.penjelasan;
    u.append(judul, penjelasan);
    u.hidden = false;

    $('kuisSkor').textContent = 'Skor ' + skor;
    $('kuisLanjut').hidden = false;
  }

  function selesai(){
    $('kuisKotak').hidden = true;
    var h = $('kuisHasil');
    var persen = Math.round(skor / soal.length * 100);
    $('hasilJudul').textContent = persen >= 80 ? 'Hebat, pengetahuan Anda sudah baik' : (persen >= 50 ? 'Bagus, ada yang bisa dipelajari lagi' : 'Tetap semangat, mari belajar lagi');
    $('hasilSkor').textContent = 'Skor Anda ' + skor + ' dari ' + soal.length;
    $('hasilPesan').textContent = 'Baca lagi penjelasan di setiap soal untuk memperkuat pemahaman. Jika ada keluhan kesehatan, konsultasikan ke tenaga kesehatan.';
    h.hidden = false;
    h.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  $('kuisLanjut').addEventListener('click', function(){
    i++;
    if (i < soal.length) { tampil(); } else { selesai(); }
  });

  $('kuisUlang').addEventListener('click', function(){
    i = 0; skor = 0;
    $('kuisHasil').hidden = true;
    $('kuisKotak').hidden = false;
    tampil();
  });

  tampil();
})();
</script>
@endsection
