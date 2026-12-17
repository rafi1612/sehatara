{{-- Laporan dasbor untuk disimpan sebagai PDF (Cetak > Simpan sebagai PDF). Tanpa layout admin, siap cetak A4. --}}
@php
  $k = $data['kpi'];
  $totalHarian = [array_sum($data['harian']['umum']), array_sum($data['harian']['spesialis'])];
  $totalStatus = array_sum($data['status']['jumlah']);
  $totalFrekuensi = array_sum($data['frekuensi']['jumlah']);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan kunjungan {{ $data['periode_label'] }} | SehatKu</title>
<style>
  * { box-sizing: border-box; }
  body { margin: 0; background: #eef3f1; color: #0F1C2B; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; font-size: 13px; line-height: 1.5; }
  .aksi { max-width: 900px; margin: 16px auto 0; padding: 0 16px; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; }
  .aksi nav, .aksi .kanan-aksi { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
  .aksi a, .aksi button { font: inherit; font-size: 13px; padding: 8px 14px; border-radius: 999px; border: 1px solid #CFDCD8; background: #fff; color: #0F1C2B; text-decoration: none; cursor: pointer; }
  .aksi a.on { background: #0E3F7A; border-color: #0E3F7A; color: #fff; }
  .aksi button.utama { background: #0E3F7A; border-color: #0E3F7A; color: #fff; font-weight: 700; }
  .aksi .petunjuk { width: 100%; margin: 0; color: #5B6F70; font-size: 12px; }
  .kertas { max-width: 900px; margin: 14px auto 32px; background: #fff; padding: 34px 40px; border-radius: 16px; box-shadow: 0 10px 30px -18px rgba(15, 28, 43,.35); }
  .kepala { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding-bottom: 14px; border-bottom: 2px solid #0F1C2B; }
  h1 { font-size: 22px; margin: 0 0 4px; letter-spacing: -.01em; }
  h2 { font-size: 15px; margin: 0 0 4px; }
  .kecil { color: #5B6F70; font-size: 12px; }
  .kanan { text-align: right; }
  .ringkas { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin: 16px 0 4px; }
  .ringkas div { border: 1px solid #D9E3E0; border-radius: 12px; padding: 10px 12px; }
  .ringkas b { display: block; font-size: 20px; font-variant-numeric: tabular-nums; }
  .ringkas small { color: #5B6F70; }
  .bagian { margin-top: 22px; break-inside: avoid; page-break-inside: avoid; }
  .dua { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; align-items: start; }
  .grafik { position: relative; height: 230px; margin: 8px 0 10px; }
  .grafik.tinggi { height: 300px; }
  table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 8px; }
  th, td { border-bottom: 1px solid #D9E3E0; padding: 6px 8px; text-align: left; }
  th { color: #5B6F70; font-weight: 600; font-size: 11.5px; }
  td.angka, th.angka { text-align: right; font-variant-numeric: tabular-nums; }
  tfoot td { font-weight: 700; border-top: 2px solid #0F1C2B; border-bottom: 0; }
  .kosong { color: #5B6F70; font-style: italic; padding: 10px 0; margin: 0; }
  .kaki { margin-top: 26px; border-top: 1px solid #D9E3E0; padding-top: 10px; font-size: 11.5px; color: #5B6F70; }
  @media print {
    body { background: #fff; }
    .aksi { display: none; }
    .kertas { max-width: none; margin: 0; padding: 0; box-shadow: none; border-radius: 0; }
    .dua { grid-template-columns: 1fr 1fr; }
    @page { size: A4; margin: 14mm; }
  }
  @media (max-width: 700px) {
    .kertas { padding: 22px 18px; }
    .ringkas { grid-template-columns: repeat(2, 1fr); }
    .dua { grid-template-columns: 1fr; }
    .kepala { flex-direction: column; }
    .kanan { text-align: left; }
  }
</style>
</head>
<body>
<div class="aksi">
  <nav aria-label="Pilih rentang waktu">
    @foreach($periodePilihan as $hari => $label)
      <a href="{{ route('admin.dashboard.laporan', ['periode' => $hari]) }}" class="{{ $data['periode'] === $hari ? 'on' : '' }}">{{ $label }}</a>
    @endforeach
  </nav>
  <div class="kanan-aksi">
    <a href="{{ route('admin.dashboard', ['periode' => $data['periode']]) }}">← Kembali ke dasbor</a>
    <a href="{{ route('admin.dashboard.laporan', ['periode' => $data['periode']]) }}">Perbarui data</a>
    <button type="button" class="utama" onclick="window.print()">Simpan sebagai PDF</button>
  </div>
  <p class="petunjuk">Di dialog cetak, pilih <b>Simpan sebagai PDF</b> sebagai tujuan. Grafik dan tabel ikut tersimpan.</p>
</div>

<main class="kertas">
  <header class="kepala">
    <div>
      <h1>Laporan kunjungan klinik</h1>
      <div class="kecil">SehatKu · {{ $data['periode_label'] }}</div>
    </div>
    <div class="kanan">
      <div class="kecil">Dibuat {{ $dibuat }}</div>
      <div class="kecil">Berobat = sudah check-in, sedang konsultasi, atau selesai</div>
    </div>
  </header>

  <section class="bagian" aria-labelledby="jdlRingkas">
    <h2 id="jdlRingkas">Ringkasan</h2>
    <div class="ringkas">
      <div><b>{{ $k['janji_hari_ini'] }}</b><small>Janji hari ini</small></div>
      <div><b>{{ $k['selesai_hari_ini'] }}</b><small>Selesai hari ini</small></div>
      <div><b>{{ $k['pasien_unik'] }}</b><small>Pasien berobat ({{ $data['periode_label'] }})</small></div>
      <div><b>{{ $k['kunjungan_umum'] }}</b><small>Kunjungan ke dokter umum</small></div>
      <div><b>{{ number_format($k['rata_rata_umum'], 1, ',', '.') }}</b><small>Rata-rata kunjungan per pasien umum</small></div>
      <div><b>{{ $k['pasien_umum'] }}</b><small>Pasien dokter umum</small></div>
    </div>
  </section>

  <section class="bagian" aria-labelledby="jdlHarianR">
    <h2 id="jdlHarianR">Kunjungan harian</h2>
    <p class="kecil">Pasien yang sudah berobat per hari. Periode di atas 31 hari dikelompokkan per minggu.</p>
    @if(array_sum($totalHarian) > 0)
      <div class="grafik tinggi"><canvas id="cHarian" role="img" aria-label="Grafik kunjungan harian"></canvas></div>
      <table>
        <thead><tr><th>Tanggal</th><th class="angka">Dokter umum</th><th class="angka">Dokter spesialis</th><th class="angka">Total</th></tr></thead>
        <tbody>
          @foreach($data['harian']['label'] as $i => $lbl)
            <tr>
              <td>{{ $lbl }}</td>
              <td class="angka">{{ $data['harian']['umum'][$i] }}</td>
              <td class="angka">{{ $data['harian']['spesialis'][$i] }}</td>
              <td class="angka">{{ $data['harian']['umum'][$i] + $data['harian']['spesialis'][$i] }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr><td>Jumlah</td><td class="angka">{{ $totalHarian[0] }}</td><td class="angka">{{ $totalHarian[1] }}</td><td class="angka">{{ $totalHarian[0] + $totalHarian[1] }}</td></tr>
        </tfoot>
      </table>
    @else
      <p class="kosong">Belum ada kunjungan pada periode ini.</p>
    @endif
  </section>

  <section class="bagian" aria-labelledby="jdlStatusR">
    <h2 id="jdlStatusR">Status konsultasi</h2>
    <p class="kecil">Sebaran status semua janji pada periode ini.</p>
    @if($totalStatus > 0)
      <div class="dua">
        <div class="grafik"><canvas id="cStatus" role="img" aria-label="Diagram status konsultasi"></canvas></div>
        <table>
          <thead><tr><th>Status</th><th class="angka">Jumlah</th><th class="angka">Persen</th></tr></thead>
          <tbody>
            @foreach($data['status']['label'] as $i => $lbl)
              <tr>
                <td>{{ $lbl }}</td>
                <td class="angka">{{ $data['status']['jumlah'][$i] }}</td>
                <td class="angka">{{ round($data['status']['jumlah'][$i] / $totalStatus * 100) }}%</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot><tr><td>Total</td><td class="angka">{{ $totalStatus }}</td><td class="angka">100%</td></tr></tfoot>
        </table>
      </div>
    @else
      <p class="kosong">Belum ada janji pada periode ini.</p>
    @endif
  </section>

  <section class="bagian" aria-labelledby="jdlFrekR">
    <h2 id="jdlFrekR">Berapa kali pasien berobat ke dokter umum</h2>
    <p class="kecil">Jumlah pasien menurut berapa kali mereka datang ke dokter umum.</p>
    @if($totalFrekuensi > 0)
      <div class="dua">
        <div class="grafik"><canvas id="cFrekuensi" role="img" aria-label="Grafik frekuensi kunjungan pasien"></canvas></div>
        <table>
          <thead><tr><th>Jumlah kunjungan</th><th class="angka">Pasien</th><th class="angka">Persen</th></tr></thead>
          <tbody>
            @foreach($data['frekuensi']['label'] as $i => $lbl)
              <tr>
                <td>{{ $lbl }}</td>
                <td class="angka">{{ $data['frekuensi']['jumlah'][$i] }}</td>
                <td class="angka">{{ round($data['frekuensi']['jumlah'][$i] / $totalFrekuensi * 100) }}%</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot><tr><td>Total pasien</td><td class="angka">{{ $totalFrekuensi }}</td><td class="angka">100%</td></tr></tfoot>
        </table>
      </div>
    @else
      <p class="kosong">Belum ada kunjungan ke dokter umum pada periode ini.</p>
    @endif
  </section>

  <section class="bagian" aria-labelledby="jdlTopR">
    <h2 id="jdlTopR">Pasien paling sering berobat</h2>
    <p class="kecil">10 pasien teratas yang paling sering ke dokter umum.</p>
    @if(count($data['top']['label']) > 0)
      <div class="grafik"><canvas id="cTop" role="img" aria-label="Grafik pasien paling sering berobat"></canvas></div>
      <table>
        <thead><tr><th>No</th><th>Nama pasien</th><th class="angka">Kali berobat</th></tr></thead>
        <tbody>
          @foreach($data['top']['label'] as $i => $lbl)
            <tr><td>{{ $i + 1 }}</td><td>{{ $lbl }}</td><td class="angka">{{ $data['top']['jumlah'][$i] }}</td></tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p class="kosong">Belum ada pasien yang berobat ke dokter umum pada periode ini.</p>
    @endif
  </section>

  <section class="bagian" aria-labelledby="jdlDokterR">
    <h2 id="jdlDokterR">Kunjungan per dokter umum</h2>
    <p class="kecil">Jumlah pasien yang ditangani setiap dokter umum.</p>
    @if(count($data['dokter']['label']) > 0)
      <div class="grafik"><canvas id="cDokter" role="img" aria-label="Grafik kunjungan per dokter umum"></canvas></div>
      <table>
        <thead><tr><th>Dokter</th><th class="angka">Pasien</th></tr></thead>
        <tbody>
          @foreach($data['dokter']['label'] as $i => $lbl)
            <tr><td>{{ $lbl }}</td><td class="angka">{{ $data['dokter']['jumlah'][$i] }}</td></tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p class="kosong">Belum ada kunjungan ke dokter umum pada periode ini.</p>
    @endif
  </section>

  <footer class="kaki">
    Laporan ini dibuat otomatis dari data janji konsultasi di SehatKu. Nama pasien pada tabel tidak menyertakan data pribadi lain.
    Angka dapat berubah setelah laporan dibuat. Buat ulang laporan untuk melihat data terbaru.
  </footer>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js" crossorigin="anonymous"></script>
<script>
(function () {
  var D = @json($data);
  if (typeof Chart === 'undefined') {
    document.querySelectorAll('.grafik').forEach(function (el) {
      el.innerHTML = '<p class="kosong">Grafik belum bisa dimuat. Periksa koneksi internet, lalu muat ulang halaman.</p>';
    });
    return;
  }

  Chart.defaults.font.family = "system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif";
  Chart.defaults.color = '#5B6F70';
  var HIJAU = '#0E3F7A', EMAS = '#E9AE12', BIRU = '#2F6FB5';
  var PALET = ['#0E3F7A', '#E9AE12', '#2F6FB5', '#8FB0D9', '#E0463C', '#7E6BD8', '#F08C3A', '#64748B', '#0EA5C6', '#B45309'];
  var dasar = { responsive: true, maintainAspectRatio: false, animation: false };

  function buat(id, cfg) {
    var el = document.getElementById(id);
    if (el) { new Chart(el, cfg); }
  }

  buat('cHarian', {
    type: 'bar',
    data: { labels: D.harian.label, datasets: [
      { label: 'Dokter umum', data: D.harian.umum, backgroundColor: HIJAU, borderRadius: 4 },
      { label: 'Dokter spesialis', data: D.harian.spesialis, backgroundColor: EMAS, borderRadius: 4 }
    ] },
    options: Object.assign({}, dasar, {
      plugins: { legend: { position: 'bottom' } },
      scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } }
    })
  });

  buat('cStatus', {
    type: 'doughnut',
    data: { labels: D.status.label, datasets: [{ data: D.status.jumlah, backgroundColor: PALET, borderWidth: 0 }] },
    options: Object.assign({}, dasar, { cutout: '60%', plugins: { legend: { position: 'right' } } })
  });

  buat('cFrekuensi', {
    type: 'bar',
    data: { labels: D.frekuensi.label, datasets: [{ label: 'Jumlah pasien', data: D.frekuensi.jumlah,
      backgroundColor: ['#8FB0D9', '#4A8DDE', '#0E3F7A', '#0A2F5C', '#E9AE12'], borderRadius: 6 }] },
    options: Object.assign({}, dasar, {
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
    })
  });

  buat('cTop', {
    type: 'bar',
    data: { labels: D.top.label, datasets: [{ label: 'Kali berobat', data: D.top.jumlah, backgroundColor: HIJAU, borderRadius: 4 }] },
    options: Object.assign({}, dasar, {
      indexAxis: 'y', plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } }
    })
  });

  buat('cDokter', {
    type: 'bar',
    data: { labels: D.dokter.label, datasets: [{ label: 'Pasien', data: D.dokter.jumlah, backgroundColor: BIRU, borderRadius: 4 }] },
    options: Object.assign({}, dasar, {
      indexAxis: 'y', plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } }
    })
  });

  // Saat dialog cetak dibuka, grafik digambar ulang pada lebar kertas.
  window.addEventListener('beforeprint', function () {
    Object.keys(Chart.instances).forEach(function (k) { Chart.instances[k].resize(); });
  });
})();
</script>
</body>
</html>
