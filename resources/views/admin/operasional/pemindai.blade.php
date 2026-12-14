<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Layar Pemindai Check-in | SehatKu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>(function(){try{var t=localStorage.getItem('sehatku-tema');if(t){document.documentElement.setAttribute('data-theme',t);}}catch(e){}})();
function gantiTema(){var h=document.documentElement;var now=h.getAttribute('data-theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');var baru=now==='dark'?'light':'dark';h.setAttribute('data-theme',baru);try{localStorage.setItem('sehatku-tema',baru);}catch(e){}}</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('css/fitur.css') }}?v={{ filemtime(public_path('css/fitur.css')) }}">
<link rel="stylesheet" href="{{ asset('css/elegan.css') }}?v={{ filemtime(public_path('css/elegan.css')) }}">
@include('partials.favicon')
</head>
<body class="scan-body">
<header class="scan-top">
  @include('partials.logo', ['tujuan' => $urlKembali ?? route('admin.operasional.index')])
  <div class="scan-top-r">
    <span class="scan-pill" id="kameraStatus"><i></i><span>Kamera mati</span></span>
    <button type="button" class="theme-btn" onclick="gantiTema()" aria-label="Ganti mode gelap/terang" title="Ganti mode gelap/terang">@include('partials.icon', ['n' => 'moon'])</button>
    <a class="btn btn-ghost btn-sm" href="{{ $urlKembali ?? route('admin.operasional.index') }}">Kembali ke panel</a>
  </div>
</header>

<main class="scan-main">
  <section class="scan-panggung" id="panggung" aria-label="Pemindai QR">
    <div class="scan-viewport">
      <div id="pemindai" class="scan-kamera"></div>
      <div class="scan-kosong" id="kosong">
        <span class="scan-kosong-ico">@include('partials.icon', ['n' => 'lock'])</span>
        <strong>Kamera mati</strong>
        <p>Tekan <b>Nyalakan kamera</b>, lalu arahkan QR pasien ke kamera.</p>
      </div>
      <div class="scan-bingkai" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
    </div>

    <div class="scan-kontrol">
      <button type="button" class="btn btn-lg" id="btnKamera" aria-pressed="false">Nyalakan kamera</button>
      <select id="pilihKamera" aria-label="Pilih kamera" hidden></select>
      <button type="button" class="btn btn-ghost" id="btnLayar" title="Layar penuh">Layar penuh</button>
    </div>
    <p class="hint scan-hint">Kamera hanya menyala saat dinyalakan. Setelah satu pasien selesai, kamera tetap siap untuk pasien berikutnya.</p>
  </section>

  <aside class="scan-samping">
    <div class="card scan-hasil" id="hasil" data-state="siap" aria-live="polite">
      <span class="scan-hasil-ico" id="hasilIco">@include('partials.icon', ['n' => 'search'])</span>
      <div>
        <strong id="hasilJudul">Siap memindai</strong>
        <p id="hasilIsi">Hasil check-in akan tampil di sini.</p>
      </div>
    </div>

    <form class="card" id="formManual" autocomplete="off">
      <h2 class="sub" style="margin-top:0">Ketik kode manual</h2>
      <div class="field" style="margin-bottom:12px">
        <label for="kode">Kode konsultasi</label>
        <input id="kode" name="qr" required maxlength="120" placeholder="Contoh: KNS-AB12CD">
      </div>
      <button class="btn btn-block" type="submit">Check-in</button>
    </form>

    <div class="card">
      <h2 class="sub" style="margin-top:0">Check-in terbaru</h2>
      <ul class="scan-riwayat" id="riwayat"><li class="rev" id="riwayatKosong">Belum ada check-in pada sesi ini.</li></ul>
    </div>
  </aside>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
(function () {
  var URL_CHECKIN = @json($urlCheckin ?? route('admin.operasional.checkin'));
  var CSRF = document.querySelector('meta[name="csrf-token"]').content;
  var el = function (id) { return document.getElementById(id); };
  var btn = el('btnKamera'), pilih = el('pilihKamera'), kosong = el('kosong'), panggung = el('panggung');
  var status = el('kameraStatus'), hasil = el('hasil');
  var pemindai = null, aktif = false, sibuk = false, kodeTerakhir = '', waktuTerakhir = 0, timerHasil = null;

  function tampilStatus(on) {
    aktif = on;
    status.className = 'scan-pill' + (on ? ' on' : '');
    status.querySelector('span').textContent = on ? 'Kamera menyala' : 'Kamera mati';
    btn.textContent = on ? 'Matikan kamera' : 'Nyalakan kamera';
    btn.setAttribute('aria-pressed', on ? 'true' : 'false');
    btn.classList.toggle('btn-ghost', on);
    panggung.classList.toggle('menyala', on);
    kosong.hidden = on;
  }

  function nyalakan() {
    if (typeof Html5Qrcode === 'undefined') {
      umumkan('gagal', 'Pemindai tidak tersedia', 'Pustaka kamera tidak dapat dimuat. Periksa koneksi internet atau ketik kode manual.');
      return;
    }
    pemindai = new Html5Qrcode('pemindai');
    var sumber = pilih.value ? { deviceId: { exact: pilih.value } } : { facingMode: 'environment' };
    pemindai.start(sumber, { fps: 10, qrbox: function (w, h) { var s = Math.floor(Math.min(w, h) * 0.7); return { width: s, height: s }; } }, saatTerbaca)
      .then(function () { tampilStatus(true); isiDaftarKamera(); umumkan('siap', 'Siap memindai', 'Arahkan QR pasien ke kamera.'); })
      .catch(function () {
        pemindai = null; tampilStatus(false);
        umumkan('gagal', 'Kamera tidak dapat diakses', 'Izinkan akses kamera di browser, atau ketik kode secara manual.');
      });
  }

  function matikan() {
    if (!pemindai) { tampilStatus(false); return Promise.resolve(); }
    var p = pemindai; pemindai = null;
    return p.stop().catch(function () {}).then(function () { try { p.clear(); } catch (e) {} tampilStatus(false); umumkan('siap', 'Kamera dimatikan', 'Tekan Nyalakan kamera untuk memindai lagi.'); });
  }

  function isiDaftarKamera() {
    if (pilih.options.length || typeof Html5Qrcode === 'undefined') return;
    Html5Qrcode.getCameras().then(function (daftar) {
      if (!daftar || daftar.length < 2) return;
      daftar.forEach(function (c, i) { var o = document.createElement('option'); o.value = c.id; o.textContent = c.label || ('Kamera ' + (i + 1)); pilih.appendChild(o); });
      pilih.hidden = false;
    }).catch(function () {});
  }

  function umumkan(state, judul, isi) {
    hasil.dataset.state = state;
    el('hasilJudul').textContent = judul;
    el('hasilIsi').textContent = isi;
    clearTimeout(timerHasil);
    if (state === 'ok' || state === 'gagal') {
      timerHasil = setTimeout(function () { if (hasil.dataset.state !== 'siap') umumkan('siap', aktif ? 'Siap memindai' : 'Kamera mati', aktif ? 'Arahkan QR pasien ke kamera.' : 'Tekan Nyalakan kamera untuk mulai.'); }, 6000);
    }
  }

  function catat(d) {
    var ul = el('riwayat'), k = el('riwayatKosong'); if (k) k.remove();
    var li = document.createElement('li');
    var jam = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    li.innerHTML = '<b></b><span></span><em></em>';
    li.children[0].textContent = d.nomor; li.children[1].textContent = d.pasien + ' · ' + d.dokter; li.children[2].textContent = jam;
    ul.insertBefore(li, ul.firstChild);
    while (ul.children.length > 8) ul.removeChild(ul.lastChild);
  }

  function kirim(teks) {
    if (sibuk) return;
    sibuk = true;
    umumkan('proses', 'Memproses…', 'Memeriksa kode konsultasi.');
    var data = new FormData(); data.append('qr', teks); data.append('_token', CSRF);
    fetch(URL_CHECKIN, { method: 'POST', body: data, headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
      .then(function (x) {
        if (x.ok && x.j.ok) {
          umumkan('ok', 'Check-in berhasil · ' + x.j.nomor, x.j.pasien + ' dengan ' + x.j.dokter + ' (pukul ' + x.j.jam + ').');
          catat(x.j); el('kode').value = '';
        } else {
          var pesan = (x.j.errors && x.j.errors.qr && x.j.errors.qr[0]) || x.j.pesan || x.j.message || 'Check-in gagal.';
          umumkan('gagal', 'Check-in gagal', pesan);
        }
      })
      .catch(function () { umumkan('gagal', 'Tidak terhubung', 'Periksa koneksi lalu coba lagi.'); })
      .then(function () { sibuk = false; });
  }

  // Kode yang sama dalam 5 detik diabaikan agar satu QR tidak diproses berulang.
  function saatTerbaca(teks) {
    var sekarang = Date.now();
    if (teks === kodeTerakhir && sekarang - waktuTerakhir < 5000) return;
    kodeTerakhir = teks; waktuTerakhir = sekarang;
    kirim(teks);
  }

  btn.addEventListener('click', function () { aktif ? matikan() : nyalakan(); });
  pilih.addEventListener('change', function () { if (aktif) { matikan().then(nyalakan); } });
  el('formManual').addEventListener('submit', function (e) { e.preventDefault(); var v = el('kode').value.trim(); if (v) kirim(v); });
  el('btnLayar').addEventListener('click', function () {
    if (document.fullscreenElement) { document.exitFullscreen(); } else if (document.documentElement.requestFullscreen) { document.documentElement.requestFullscreen(); }
  });
  // Kamera dimatikan saat halaman ditutup.
  window.addEventListener('pagehide', function () { if (pemindai) pemindai.stop().catch(function () {}); });
  tampilStatus(false);
})();
</script>
</body>
</html>
