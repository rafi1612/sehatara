@extends('layouts.app')
@section('title', 'Cocokkan Kartu Kesehatan | SehatKu')
@section('content')
<section class="jelajah game-halaman">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('permainan.index') }}">Games Kesehatan</a> / Cocokkan Kartu</div>

  <div class="jelajah-hero">
    <div class="jelajah-hero-teks">
      <span class="jelajah-kicker">Matching cards</span>
      <h2>Cocokkan Kartu</h2>
      <p>Buka dua kartu. Jika istilah dan artinya cocok, kartu tetap terbuka. Temukan semua pasangannya.</p>
    </div>
  </div>

  <div class="cocok-bar card">
    <span><strong id="cocokPasangan">0</strong> dari {{ count($pasangan) }} pasangan</span>
    <span>Langkah <strong id="cocokLangkah">0</strong></span>
    <span>Waktu <strong id="cocokWaktu">00:00</strong></span>
    <button id="cocokUlang" class="btn btn-ghost btn-sm" type="button">Acak ulang</button>
  </div>

  <div id="cocokPapan" class="cocok-papan" role="grid" aria-label="Papan kartu"></div>

  <div id="cocokSelesai" class="card kuis kuis-hasil" hidden>
    <span class="kuis-hasil-ico">@include('partials.icon', ['n' => 'heart'])</span>
    <h3>Semua pasangan ditemukan</h3>
    <p id="cocokRingkas" class="kuis-hasil-skor"></p>
    <div class="kuis-aksi">
      <button id="cocokMainLagi" class="btn" type="button">Main lagi</button>
      <a class="btn btn-ghost" href="{{ route('permainan.index') }}">Pilih permainan lain</a>
    </div>
  </div>

  <template id="cocokTpl">
    <button type="button" class="cocok-kartu" aria-label="Kartu tertutup">
      <span class="cocok-inner">
        <span class="cocok-depan">@include('partials.icon', ['n' => 'heart'])</span>
        <span class="cocok-belakang"><span class="cocok-teks"></span></span>
      </span>
    </button>
  </template>

  <p class="rev game-catatan">Permainan ini untuk belajar. Istilah dan artinya disederhanakan untuk pemahaman umum.</p>
</section>
<script>
(function(){
  var pasangan = @json($pasangan);
  var papan = document.getElementById('cocokPapan');
  var tpl = document.getElementById('cocokTpl');
  var kunci = null, terkunci = false, cocok = 0, langkah = 0, mulai = 0, timer = null;

  function kocok(a){
    for (var i = a.length - 1; i > 0; i--) {
      var j = Math.floor(Math.random() * (i + 1));
      var t = a[i]; a[i] = a[j]; a[j] = t;
    }
    return a;
  }

  function format(detik){
    var m = Math.floor(detik / 60), s = detik % 60;
    return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
  }

  function perbarui(){
    document.getElementById('cocokPasangan').textContent = cocok;
    document.getElementById('cocokLangkah').textContent = langkah;
  }

  function jalankanWaktu(){
    if (timer) return;
    mulai = Date.now();
    timer = setInterval(function(){
      document.getElementById('cocokWaktu').textContent = format(Math.floor((Date.now() - mulai) / 1000));
    }, 500);
  }

  function hentikanWaktu(){
    clearInterval(timer);
    timer = null;
    return Math.floor((Date.now() - mulai) / 1000);
  }

  function buat(){
    papan.textContent = '';
    cocok = 0; langkah = 0; kunci = null; terkunci = false;
    clearInterval(timer); timer = null;
    document.getElementById('cocokWaktu').textContent = '00:00';
    document.getElementById('cocokSelesai').hidden = true;
    perbarui();

    var kartu = [];
    pasangan.forEach(function(p, n){
      kartu.push({ id: n, teks: p.kartu });
      kartu.push({ id: n, teks: p.arti });
    });
    kocok(kartu).forEach(function(k){
      var el = tpl.content.firstElementChild.cloneNode(true);
      el.dataset.id = k.id;
      el.querySelector('.cocok-teks').textContent = k.teks;
      el.addEventListener('click', function(){ buka(el); });
      papan.appendChild(el);
    });
  }

  function buka(el){
    if (terkunci || el.classList.contains('terbuka') || el.classList.contains('cocok')) return;
    jalankanWaktu();
    el.classList.add('terbuka');
    el.setAttribute('aria-label', 'Kartu terbuka');

    if (!kunci) { kunci = el; return; }

    langkah++;
    perbarui();
    var pertama = kunci;
    kunci = null;

    if (pertama.dataset.id === el.dataset.id) {
      pertama.classList.add('cocok');
      el.classList.add('cocok');
      cocok++;
      perbarui();
      if (cocok === pasangan.length) { selesai(); }
      return;
    }

    terkunci = true;
    setTimeout(function(){
      pertama.classList.remove('terbuka');
      el.classList.remove('terbuka');
      pertama.setAttribute('aria-label', 'Kartu tertutup');
      el.setAttribute('aria-label', 'Kartu tertutup');
      terkunci = false;
    }, 900);
  }

  function selesai(){
    var detik = hentikanWaktu();
    document.getElementById('cocokRingkas').textContent = 'Selesai dalam ' + format(detik) + ' dengan ' + langkah + ' langkah.';
    var s = document.getElementById('cocokSelesai');
    s.hidden = false;
    s.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  document.getElementById('cocokUlang').addEventListener('click', buat);
  document.getElementById('cocokMainLagi').addEventListener('click', buat);
  buat();
})();
</script>
@endsection
