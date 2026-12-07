@extends('layouts.admin')
@section('title', 'Dasbor Statistik')
@section('page_title', 'Dasbor Statistik')
@section('actions')
  <a class="dv-tombol" href="{{ route('admin.dashboard.laporan', ['periode' => $data['periode']]) }}" target="_blank" rel="noopener">Simpan sebagai PDF</a>
@endsection
@section('content')
@php
  $p = $data['periode'];
  $pendek = [7 => '7 hari', 30 => '30 hari', 90 => '3 bulan', 365 => '1 tahun'];
  $k = $data['kpi'];
  $h = $data['hari_ini'];
  $sebelum = $data['pembanding'];
  $tabs = ['ringkasan' => 'Ringkasan', 'grafik' => 'Grafik', 'aktivitas' => 'Riwayat perubahan'];
@endphp

<div class="dv" id="dv">

  <header class="dv-bilah">
    <div class="dv-status" id="dvStatus" role="status" aria-live="polite">
      <span class="dv-titik" id="dvTitik" aria-hidden="true"></span>
      <strong id="dvStatusTeks">Langsung</strong>
      <span class="dv-muted">diperbarui <span id="dvSejak">baru saja</span> · setiap 3 detik</span>
    </div>
    <nav class="dv-rentang" aria-label="Rentang waktu">
      @foreach($periodePilihan as $hari => $label)
        <a href="{{ route('admin.dashboard', ['periode' => $hari]) }}" class="{{ $p === $hari ? 'on' : '' }}" @if($p === $hari) aria-current="page" @endif>{{ $pendek[$hari] }}</a>
      @endforeach
    </nav>
  </header>

  <div class="dv-banner" id="dvBannerKosong" hidden>
    Belum ada kunjungan pada periode ini. Angka dan grafik akan berubah sendiri begitu ada pasien yang check-in atau konsultasinya tercatat. Halaman ini tidak perlu dimuat ulang.
  </div>

  <nav class="dv-tab" role="tablist" aria-label="Bagian dasbor">
    @foreach($tabs as $kunci => $label)
      <button type="button" role="tab" class="dv-tab-item {{ $loop->first ? 'on' : '' }}" data-tab="{{ $kunci }}"
        aria-selected="{{ $loop->first ? 'true' : 'false' }}" aria-controls="panel-{{ $kunci }}">{{ $label }}</button>
    @endforeach
  </nav>

  {{-- ===== Ringkasan ===== --}}
  <section class="dv-panel" id="panel-ringkasan" role="tabpanel">

    <div class="dv-kartu" aria-labelledby="dvJdlHari">
      <div class="dv-kepala">
        <div>
          <p class="dv-label">Hari ini · {{ now()->translatedFormat('l, d F Y') }}</p>
          <h2 id="dvJdlHari">Alur pasien hari ini</h2>
        </div>
        <p class="dv-muted"><b id="dvTotalHari">{{ $k['janji_hari_ini'] }}</b> janji dengan tanggal hari ini</p>
      </div>

      <div class="dv-tahap">
        <div class="dv-tahap-item">
          <span class="dv-tahap-label">Terjadwal</span>
          <b data-hari="terjadwal">{{ $h['terjadwal'] }}</b>
          <small>Belum datang ke klinik</small>
        </div>
        <span class="dv-panah" aria-hidden="true">→</span>
        <div class="dv-tahap-item">
          <span class="dv-tahap-label">Check-in</span>
          <b data-hari="check_in">{{ $h['check_in'] }}</b>
          <small>Sudah di loket, menunggu dokter</small>
        </div>
        <span class="dv-panah" aria-hidden="true">→</span>
        <div class="dv-tahap-item">
          <span class="dv-tahap-label">Sedang konsultasi</span>
          <b data-hari="dalam_konsultasi">{{ $h['dalam_konsultasi'] }}</b>
          <small>Sedang diperiksa dokter</small>
        </div>
        <span class="dv-panah" aria-hidden="true">→</span>
        <div class="dv-tahap-item tahap-selesai">
          <span class="dv-tahap-label">Selesai</span>
          <b data-hari="selesai">{{ $h['selesai'] }}</b>
          <small>Konsultasi tuntas</small>
        </div>
      </div>

      <p class="dv-diluar">
        Di luar alur:
        <b data-hari="batal">{{ $h['batal'] }}</b> dibatalkan ·
        <b data-hari="tidak_hadir">{{ $h['tidak_hadir'] }}</b> tidak hadir ·
        <b data-hari="dijadwal_ulang">{{ $h['dijadwal_ulang'] }}</b> dijadwal ulang
      </p>
    </div>

    <div class="dv-periode">
      <article class="dv-kartu dv-metrik">
        <span class="dv-label">Akan datang</span>
        <b class="dv-angka" id="dvAkanDatang">{{ $data['akan_datang'] }}</b>
        <span class="dv-muted">Janji terjadwal untuk 7 hari ke depan. Belum masuk statistik sebelum tanggalnya tiba.</span>
      </article>
      <article class="dv-kartu dv-metrik">
        <span class="dv-label">Pasien berobat · {{ $pendek[$p] }}</span>
        <b class="dv-angka" data-kpi="pasien_unik">{{ $k['pasien_unik'] }}</b>
        <span class="dv-delta" id="dvDeltaPasien"></span>
        <span class="dv-muted">Sudah check-in, sedang konsultasi, atau selesai</span>
      </article>
      <article class="dv-kartu dv-metrik">
        <span class="dv-label">Kunjungan dokter umum · {{ $pendek[$p] }}</span>
        <b class="dv-angka" data-kpi="kunjungan_umum">{{ $k['kunjungan_umum'] }}</b>
        <span class="dv-delta" id="dvDeltaUmum"></span>
        <span class="dv-muted">{{ $k['pasien_umum'] }} pasien berbeda</span>
      </article>
      <article class="dv-kartu dv-metrik">
        <span class="dv-label">Rata-rata per pasien</span>
        <b class="dv-angka" data-kpi="rata_rata_umum" data-desimal>{{ number_format($k['rata_rata_umum'], 1, ',', '.') }}</b>
        <span class="dv-muted">Kunjungan ke dokter umum per pasien</span>
      </article>
    </div>

    <nav class="dv-konten" aria-label="Ringkasan konten">
      <a href="{{ route('admin.articles.index') }}"><span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'book'])</span><span><b>{{ $jumlah['artikel'] }}</b><small>Artikel</small></span></a>
      <a href="{{ route('admin.recipes.index') }}"><span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'utensils'])</span><span><b>{{ $jumlah['resep'] }}</b><small>Makanan sehat</small></span></a>
      <a href="{{ route('admin.medicines.index') }}"><span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'pill'])</span><span><b>{{ $jumlah['obat'] }}</b><small>Resep obat</small></span></a>
      <a href="{{ route('admin.doctors.index') }}"><span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'stethoscope'])</span><span><b>{{ $jumlah['dokter'] }}</b><small>Tim medis</small></span></a>
      <a href="{{ route('admin.users.index') }}"><span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'users'])</span><span><b>{{ $jumlah['pengguna'] }}</b><small>Pengguna</small></span></a>
    </nav>
  </section>

  {{-- ===== Grafik ===== --}}
  <section class="dv-panel" id="panel-grafik" role="tabpanel" hidden>
    <div class="dv-grid-grafik">
      <section class="dv-kartu lebar" aria-labelledby="dvJdlHarian">
        <div class="dv-kepala">
          <div>
            <h3 id="dvJdlHarian">Kunjungan harian</h3>
            <p class="dv-muted">Pasien yang sudah berobat per hari, dokter umum dibanding dokter spesialis</p>
          </div>
          <div class="dv-legenda-kecil">
            <span><i class="dv-sw umum"></i>Dokter umum</span>
            <span><i class="dv-sw spes"></i>Dokter spesialis</span>
          </div>
        </div>
        <div class="dv-grafik">
          <canvas id="cHarian" role="img" aria-label="Grafik batang kunjungan harian"></canvas>
          <div class="dv-kosong" data-kosong="harian" hidden>
            <span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'calendar'])</span>
            <strong>Belum ada kunjungan</strong>
            <span>Grafik terisi begitu pasien check-in atau konsultasinya tercatat.</span>
          </div>
        </div>
      </section>

      <section class="dv-kartu" aria-labelledby="dvJdlStatus">
        <div class="dv-kepala">
          <div>
            <h3 id="dvJdlStatus">Status konsultasi</h3>
            <p class="dv-muted">Semua janji pada periode ini</p>
          </div>
        </div>
        <div class="dv-grafik kecil">
          <canvas id="cStatus" role="img" aria-label="Diagram status konsultasi"></canvas>
          <div class="dv-kosong" data-kosong="status" hidden>
            <span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'info'])</span>
            <strong>Belum ada janji</strong>
            <span>Status tampil setelah janji dibuat.</span>
          </div>
        </div>
        <ul class="dv-legenda-status" id="dvLegendaStatus"></ul>
      </section>

      <section class="dv-kartu" aria-labelledby="dvJdlFrekuensi">
        <div class="dv-kepala">
          <div>
            <h3 id="dvJdlFrekuensi">Berapa kali pasien berobat</h3>
            <p class="dv-muted">Ke dokter umum, dihitung per pasien</p>
          </div>
        </div>
        <div class="dv-grafik kecil">
          <canvas id="cFrekuensi" role="img" aria-label="Grafik jumlah pasien menurut frekuensi kunjungan"></canvas>
          <div class="dv-kosong" data-kosong="frekuensi" hidden>
            <span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'users'])</span>
            <strong>Belum ada kunjungan</strong>
            <span>Muncul setelah pasien berobat ke dokter umum.</span>
          </div>
        </div>
        <p class="dv-muted" id="dvInsight"></p>
      </section>

      <section class="dv-kartu" aria-labelledby="dvJdlTop">
        <div class="dv-kepala">
          <div>
            <h3 id="dvJdlTop">Pasien paling sering berobat</h3>
            <p class="dv-muted">10 teratas ke dokter umum</p>
          </div>
        </div>
        <div class="dv-wadah">
          <ol class="dv-peringkat" id="dvTop"></ol>
          <div class="dv-kosong" data-kosong="top" hidden>
            <span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'user'])</span>
            <strong>Belum ada peringkat</strong>
            <span>Daftar ini terisi dari pasien yang sering berobat.</span>
          </div>
        </div>
      </section>

      <section class="dv-kartu" aria-labelledby="dvJdlDokter">
        <div class="dv-kepala">
          <div>
            <h3 id="dvJdlDokter">Kunjungan per dokter umum</h3>
            <p class="dv-muted">Jumlah pasien yang ditangani</p>
          </div>
        </div>
        <div class="dv-grafik kecil">
          <canvas id="cDokter" role="img" aria-label="Grafik kunjungan per dokter umum"></canvas>
          <div class="dv-kosong" data-kosong="dokter" hidden>
            <span class="dv-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'stethoscope'])</span>
            <strong>Belum ada kunjungan</strong>
            <span>Muncul setelah dokter umum menangani pasien.</span>
          </div>
        </div>
      </section>
    </div>
  </section>

  {{-- ===== Riwayat perubahan ===== --}}
  <section class="dv-panel" id="panel-aktivitas" role="tabpanel" hidden>
    <section class="dv-kartu" aria-labelledby="dvJdlLog">
      <div class="dv-kepala">
        <div>
          <h3 id="dvJdlLog">Riwayat perubahan janji</h3>
          <p class="dv-muted">Setiap janji baru dan setiap perubahan statusnya tercatat otomatis, terbaru di atas. Riwayat ini tidak bisa diubah atau dihapus karena dipakai untuk statistik klinik.</p>
        </div>
        <span class="dv-chip-info" id="dvJumlahLog">0 perubahan</span>
      </div>
      <div class="dv-log" id="dvLog" tabindex="0" role="region" aria-labelledby="dvJdlLog">
        <table class="dv-tabel-log">
          <thead>
            <tr>
              <th scope="col">Waktu</th>
              <th scope="col">Kode</th>
              <th scope="col">Pasien</th>
              <th scope="col">Dokter</th>
              <th scope="col">Jadwal</th>
              <th scope="col">Perubahan</th>
            </tr>
          </thead>
          <tbody id="dvLogBody"></tbody>
        </table>
      </div>
      <p class="dv-muted" id="dvLogKosong" hidden>Belum ada perubahan. Riwayat muncul begitu ada janji dibuat atau statusnya berubah.</p>
    </section>
  </section>

</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js" crossorigin="anonymous"></script>
<script>
(function () {
  var root = document.getElementById('dv');
  if (!root) { return; }

  var D = @json($data);
  var SIG = @json($sig);
  var URL_DATA = @json(route('admin.dashboard.data'));
  var LABEL_PERIODE = @json($pendek[$p] ?? '');
  var JEDA = 3000;
  var pertama = true;
  var sedangCek = false;
  var terakhirOk = Date.now();
  var idLogSebelumnya = {};
  var grafik = {};

  var WARNA = {
    terjadwal: '#2F6FB5', check_in: '#E9AE12', dalam_konsultasi: '#7E6BD8', selesai: '#0E7A4D',
    batal_pasien: '#E0463C', batal_dokter: '#B42318', dijadwal_ulang: '#0EA5C6', tidak_hadir: '#64748B'
  };
  var CADANGAN = ['#0E7A4D', '#E9AE12', '#2F6FB5', '#8FD9B5', '#E0463C', '#7E6BD8', '#F08C3A', '#64748B'];

  function $(id) { return document.getElementById(id); }
  function qs(sel) { return root.querySelector(sel); }
  function qsa(sel) { return root.querySelectorAll(sel); }
  function angka(n) { return Number(n || 0).toLocaleString('id-ID'); }
  function jumlah(a) { return (a || []).reduce(function (x, y) { return x + Number(y || 0); }, 0); }
  function buat(tag, kelas, teks) {
    var e = document.createElement(tag);
    if (kelas) { e.className = kelas; }
    if (teks !== undefined && teks !== null) { e.textContent = String(teks); }
    return e;
  }
  function tampilKosong(id, tampil) {
    var e = qs('[data-kosong="' + id + '"]');
    if (e) { e.hidden = !tampil; }
  }
  function sorot(e) {
    if (!e) { return; }
    e.classList.remove('naik');
    void e.offsetWidth;
    e.classList.add('naik');
  }
  function warnaStatus(kunci) {
    return (kunci || []).map(function (k, i) { return WARNA[k] || CADANGAN[i % CADANGAN.length]; });
  }
  function tampilDelta(e, sekarang, sebelumnya) {
    if (!e) { return; }
    e.className = 'dv-delta';
    if (sekarang === 0 && sebelumnya === 0) { e.textContent = 'Periode sebelumnya belum punya data'; return; }
    if (sebelumnya === 0) { e.classList.add('naik'); e.textContent = '▲ Data pertama, belum ada pembanding'; return; }
    var selisih = Math.round((sekarang - sebelumnya) / sebelumnya * 100);
    if (selisih > 0) { e.classList.add('naik'); e.textContent = '▲ ' + selisih + '% dibanding ' + LABEL_PERIODE + ' sebelumnya'; }
    else if (selisih < 0) { e.classList.add('turun'); e.textContent = '▼ ' + Math.abs(selisih) + '% dibanding ' + LABEL_PERIODE + ' sebelumnya'; }
    else { e.textContent = '● Sama dengan ' + LABEL_PERIODE + ' sebelumnya'; }
  }

  // Tab: berpindah bagian tanpa memuat ulang halaman, sehingga tidak ada kedipan.
  function tampilkanTab(nama) {
    qsa('.dv-tab-item').forEach(function (b) {
      var aktif = b.getAttribute('data-tab') === nama;
      b.classList.toggle('on', aktif);
      b.setAttribute('aria-selected', aktif ? 'true' : 'false');
    });
    qsa('.dv-panel').forEach(function (p) {
      p.hidden = p.id !== 'panel-' + nama;
    });
    // Grafik yang tadinya tersembunyi diukur ulang setelah tampil.
    Object.keys(grafik).forEach(function (k) { if (grafik[k]) { grafik[k].resize(); } });
  }
  qsa('.dv-tab-item').forEach(function (b) {
    b.addEventListener('click', function () { tampilkanTab(b.getAttribute('data-tab')); });
  });

  var cs = getComputedStyle(document.documentElement);
  var MUTED = (cs.getPropertyValue('--muted') || '').trim() || '#5E7A6B';
  var LINE = (cs.getPropertyValue('--line') || '').trim() || '#DDE8E1';
  if (typeof Chart !== 'undefined') {
    Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
    Chart.defaults.color = MUTED;
    Chart.defaults.borderColor = LINE;
  }
  var OPSI = { responsive: true, maintainAspectRatio: false, animation: { duration: 350 } };

  function buatGrafik(id, cfg) {
    var c = $(id);
    if (!c) { return null; }
    if (typeof Chart === 'undefined') {
      c.style.display = 'none';
      c.parentNode.appendChild(buat('p', 'dv-gagal', 'Grafik belum bisa dimuat. Periksa koneksi internet, lalu muat ulang halaman.'));
      return null;
    }
    return new Chart(c, cfg);
  }

  grafik.harian = buatGrafik('cHarian', {
    type: 'bar',
    data: { labels: D.harian.label, datasets: [
      { label: 'Dokter umum', data: D.harian.umum, backgroundColor: '#0E7A4D', borderRadius: 6, maxBarThickness: 26 },
      { label: 'Dokter spesialis', data: D.harian.spesialis, backgroundColor: '#E9AE12', borderRadius: 6, maxBarThickness: 26 }
    ] },
    options: Object.assign({}, OPSI, {
      interaction: { mode: 'index', intersect: false },
      plugins: { legend: { display: false } },
      scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } }
    })
  });
  grafik.status = buatGrafik('cStatus', {
    type: 'doughnut',
    data: { labels: D.status.label, datasets: [{ data: D.status.jumlah, backgroundColor: warnaStatus(D.status.kunci), borderWidth: 0, hoverOffset: 6 }] },
    options: Object.assign({}, OPSI, { cutout: '68%', plugins: { legend: { display: false } } })
  });
  grafik.frekuensi = buatGrafik('cFrekuensi', {
    type: 'bar',
    data: { labels: D.frekuensi.label, datasets: [{ label: 'Pasien', data: D.frekuensi.jumlah, backgroundColor: '#0E7A4D', borderRadius: 8, maxBarThickness: 48 }] },
    options: Object.assign({}, OPSI, {
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
    })
  });
  grafik.dokter = buatGrafik('cDokter', {
    type: 'bar',
    data: { labels: D.dokter.label, datasets: [{ label: 'Pasien', data: D.dokter.jumlah, backgroundColor: '#2F6FB5', borderRadius: 6 }] },
    options: Object.assign({}, OPSI, {
      indexAxis: 'y',
      plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } }
    })
  });

  function isiGrafik(g, labels, sets, warna) {
    if (!g) { return; }
    g.data.labels = labels;
    sets.forEach(function (nilai, i) { g.data.datasets[i].data = nilai; });
    if (warna) { g.data.datasets[0].backgroundColor = warna; }
    g.update();
  }

  function isiLegendaStatus(d) {
    var ul = $('dvLegendaStatus');
    if (!ul) { return; }
    ul.textContent = '';
    var total = jumlah(d.status.jumlah);
    var warna = warnaStatus(d.status.kunci);
    d.status.label.forEach(function (lbl, i) {
      var nilai = Number(d.status.jumlah[i] || 0);
      var li = buat('li');
      var sw = buat('i');
      sw.style.background = warna[i];
      li.appendChild(sw);
      li.appendChild(buat('span', 'dv-lg-teks', lbl));
      li.appendChild(buat('b', null, angka(nilai)));
      li.appendChild(buat('span', 'dv-lg-persen', (total ? Math.round(nilai / total * 100) : 0) + '%'));
      ul.appendChild(li);
    });
  }

  function isiTop(d) {
    var ol = $('dvTop');
    if (!ol) { return; }
    ol.textContent = '';
    var maks = Math.max.apply(null, [1].concat(d.top.jumlah.map(Number)));
    d.top.label.forEach(function (nama, i) {
      var n = Number(d.top.jumlah[i] || 0);
      var li = buat('li');
      li.appendChild(buat('span', 'dv-rank', String(i + 1)));
      li.appendChild(buat('span', 'dv-nama', nama));
      li.appendChild(buat('b', null, n + 'x'));
      var batang = buat('div', 'dv-batang');
      var isi = buat('i');
      isi.style.width = Math.round(n / maks * 100) + '%';
      batang.appendChild(isi);
      li.appendChild(batang);
      ol.appendChild(li);
    });
  }

  function chip(kunci, teks) {
    var s = buat('span', 'dv-chip-st', teks);
    s.setAttribute('data-st', kunci);
    return s;
  }

  // Riwayat perubahan: hanya menambah baris. Baris baru menyala sebentar.
  function isiLog(baris) {
    var tb = $('dvLogBody');
    var kosong = $('dvLogKosong');
    var info = $('dvJumlahLog');
    if (!tb) { return; }
    tb.textContent = '';
    if (info) { info.textContent = angka(baris.length) + ' perubahan terakhir'; }
    if (!baris.length) {
      if (kosong) { kosong.hidden = false; }
      idLogSebelumnya = {};
      return;
    }
    if (kosong) { kosong.hidden = true; }
    var sekarang = {};
    baris.forEach(function (r) {
      sekarang[r.id] = true;
      var tr = buat('tr');
      if (!pertama && !idLogSebelumnya[r.id]) { tr.className = 'baru'; }
      var kolom = [
        ['Waktu', buat('span', 'dv-muted', r.waktu)],
        ['Kode', buat('code', null, r.kode)],
        ['Pasien', buat('span', null, r.pasien)],
        ['Dokter', buat('span', null, r.dokter)],
        ['Jadwal', buat('span', null, r.jadwal)],
        ['Perubahan', (function () {
          var w = buat('span', 'dv-ubah');
          w.appendChild(chip(r.dari_kunci, r.dari));
          w.appendChild(buat('span', 'dv-panah-kecil', '→'));
          w.appendChild(chip(r.ke_kunci, r.ke));
          return w;
        })()]
      ];
      kolom.forEach(function (c) {
        var td = buat('td');
        td.setAttribute('data-label', c[0]);
        td.appendChild(c[1]);
        tr.appendChild(td);
      });
      tb.appendChild(tr);
    });
    idLogSebelumnya = sekarang;
  }

  function perbarui(d) {
    qsa('[data-kpi]').forEach(function (e) {
      var v = d.kpi[e.getAttribute('data-kpi')];
      if (v === undefined) { return; }
      var teks = e.hasAttribute('data-desimal')
        ? Number(v).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 })
        : angka(v);
      var b = e.tagName === 'B' ? e : e.querySelector('b');
      if (b && b.textContent !== teks) {
        b.textContent = teks;
        if (!pertama) { sorot(e); }
      }
    });
    qsa('[data-hari]').forEach(function (e) {
      var v = d.hari_ini[e.getAttribute('data-hari')];
      if (v === undefined) { return; }
      if (e.textContent !== angka(v)) {
        e.textContent = angka(v);
        if (!pertama) { sorot(e); }
      }
    });

    var akan = $('dvAkanDatang');
    if (akan && akan.textContent !== angka(d.akan_datang)) {
      akan.textContent = angka(d.akan_datang);
      if (!pertama) { sorot(akan); }
    }
    var totalHari = $('dvTotalHari');
    if (totalHari) { totalHari.textContent = angka(d.kpi.janji_hari_ini); }

    tampilDelta($('dvDeltaPasien'), d.kpi.pasien_unik, d.pembanding.pasien_unik);
    tampilDelta($('dvDeltaUmum'), d.kpi.kunjungan_umum, d.pembanding.kunjungan_umum);

    var umumTot = jumlah(d.harian.umum);
    var spesTot = jumlah(d.harian.spesialis);
    isiGrafik(grafik.harian, d.harian.label, [d.harian.umum, d.harian.spesialis]);
    tampilKosong('harian', umumTot + spesTot === 0);

    isiGrafik(grafik.status, d.status.label, [d.status.jumlah], warnaStatus(d.status.kunci));
    isiLegendaStatus(d);
    tampilKosong('status', jumlah(d.status.jumlah) === 0);

    isiGrafik(grafik.frekuensi, d.frekuensi.label, [d.frekuensi.jumlah]);
    tampilKosong('frekuensi', jumlah(d.frekuensi.jumlah) === 0);
    var insight = $('dvInsight');
    if (insight) {
      var total = jumlah(d.frekuensi.jumlah);
      var lebih = total - Number(d.frekuensi.jumlah[0] || 0);
      insight.textContent = total === 0 ? '' : lebih + ' dari ' + total + ' pasien pernah berobat lebih dari sekali.';
    }

    isiTop(d);
    tampilKosong('top', d.top.label.length === 0);

    isiGrafik(grafik.dokter, d.dokter.label, [d.dokter.jumlah]);
    tampilKosong('dokter', d.dokter.label.length === 0);

    isiLog(d.terbaru);

    var adaData = d.kpi.pasien_unik > 0 || d.kpi.janji_hari_ini > 0 || jumlah(d.status.jumlah) > 0 || d.akan_datang > 0;
    var banner = $('dvBannerKosong');
    if (banner) { banner.hidden = adaData; }
  }

  function setStatus(ok) {
    var titik = $('dvTitik');
    var teks = $('dvStatusTeks');
    if (titik) { titik.classList.toggle('putus', !ok); }
    if (teks) { teks.textContent = ok ? 'Langsung' : 'Koneksi terputus, mencoba lagi'; }
  }

  // Setiap 3 detik: ambil data terbaru. Angka dan tabel hanya diperbarui jika datanya benar-benar berubah.
  function cek() {
    if (document.hidden || sedangCek) { return; }
    sedangCek = true;
    fetch(URL_DATA + '?periode=' + D.periode, {
      headers: { 'Accept': 'application/json' },
      credentials: 'same-origin',
      cache: 'no-store'
    })
      .then(function (r) { if (!r.ok) { throw new Error('HTTP ' + r.status); } return r.json(); })
      .then(function (j) {
        setStatus(true);
        terakhirOk = Date.now();
        if (j.sig && j.sig !== SIG) {
          SIG = j.sig;
          D = j;
          perbarui(j);
        }
      })
      .catch(function () { setStatus(false); })
      .then(function () { sedangCek = false; });
  }

  var sejak = $('dvSejak');
  setInterval(function () {
    if (!sejak) { return; }
    var detik = Math.round((Date.now() - terakhirOk) / 1000);
    sejak.textContent = detik < 5 ? 'baru saja' : detik + ' detik lalu';
  }, 1000);

  perbarui(D);
  pertama = false;
  setInterval(cek, JEDA);
  document.addEventListener('visibilitychange', function () { if (!document.hidden) { cek(); } });
})();
</script>
@endpush
