{{-- Layar antrean publik untuk TV ruang tunggu. Hanya nomor antrean dan nama dokter; tanpa data pribadi. --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Antrean | SehatKu</title>
<style>
  * { box-sizing: border-box; }
  html, body { height: 100%; margin: 0; }
  body { background: #0f172a; color: #f8fafc; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; display: flex; flex-direction: column; }
  header { display: flex; justify-content: space-between; align-items: center; padding: 22px 36px; border-bottom: 1px solid #1e293b; }
  header h1 { margin: 0; font-size: 34px; letter-spacing: .5px; }
  header small { font-size: 18px; color: #94a3b8; }
  main { flex: 1; display: grid; grid-template-columns: 2fr 1fr; gap: 24px; padding: 24px 36px; }
  section h2 { font-size: 18px; text-transform: uppercase; letter-spacing: 1.5px; color: #94a3b8; margin: 0 0 14px; }
  .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
  .kartu { background: #1e293b; border-radius: 18px; padding: 20px 22px; border: 1px solid #334155; }
  .kartu .nama { font-size: 22px; font-weight: 700; line-height: 1.25; }
  .kartu .bidang { font-size: 15px; color: #94a3b8; margin-top: 4px; }
  .kartu .nomor { margin-top: 16px; font-size: 56px; font-weight: 800; color: #facc15; font-variant-numeric: tabular-nums; }
  .kartu .nomor.kosong { color: #475569; font-size: 30px; }
  .kartu .label { font-size: 13px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
  .apotek .kartu { background: #05172E; border-color: #11345E; }
  .apotek .kartu .nomor { color: #5E9DEA; }
  footer { padding: 12px 36px; font-size: 14px; color: #64748b; border-top: 1px solid #1e293b; display: flex; justify-content: space-between; }
  .galat { color: #fca5a5; }
</style>
@include('partials.favicon')
</head>
<body>
<header>
  <h1>Nomor Antrean</h1>
  <small>Diperbarui <span id="waktu">{{ $awal['diperbarui'] }}</span></small>
</header>

<main>
  <section>
    <h2>Dokter</h2>
    <div class="grid" id="dokter"></div>
  </section>

  <section class="apotek">
    <h2>Apotek</h2>
    <div class="grid" id="apotek"></div>
  </section>
</main>

<footer>
  <span>Silakan menunggu nomor Anda dipanggil.</span>
  <span id="status">Memuat data…</span>
</footer>

<script>
(function () {
  var DATA_URL = @json(route('antrean.layar.data'));
  var data = @json($awal);

  function elemen(tag, kelas, teks) {
    var e = document.createElement(tag);
    if (kelas) e.className = kelas;
    if (teks !== undefined && teks !== null) e.textContent = teks;
    return e;
  }

  function kartu(judul, sub, nomor, label) {
    var k = elemen('div', 'kartu');
    k.appendChild(elemen('div', 'label', label));
    k.appendChild(elemen('div', 'nama', judul));
    if (sub) k.appendChild(elemen('div', 'bidang', sub));
    k.appendChild(elemen('div', 'nomor' + (nomor ? '' : ' kosong'), nomor || '—'));
    return k;
  }

  function gambar(d) {
    var dokter = document.getElementById('dokter');
    dokter.textContent = '';
    if (!d.dokter.length) {
      dokter.appendChild(elemen('p', 'bidang', 'Belum ada dokter yang bertugas.'));
    }
    d.dokter.forEach(function (x) {
      dokter.appendChild(kartu(x.nama, x.bidang, x.antrean, 'Sedang dipanggil'));
    });

    var apotek = document.getElementById('apotek');
    apotek.textContent = '';
    apotek.appendChild(kartu('Loket apotek', null, d.apotek.antrean, 'Sedang dipanggil'));

    document.getElementById('waktu').textContent = d.diperbarui;
  }

  function muat() {
    fetch(DATA_URL, { headers: { 'Accept': 'application/json' }, cache: 'no-store' })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(function (d) {
        data = d;
        gambar(d);
        document.getElementById('status').textContent = 'Diperbarui otomatis tiap 5 detik';
        document.getElementById('status').className = '';
      })
      .catch(function () {
        document.getElementById('status').textContent = 'Koneksi terputus, mencoba lagi…';
        document.getElementById('status').className = 'galat';
      });
  }

  gambar(data);
  document.getElementById('status').textContent = 'Diperbarui otomatis tiap 5 detik';
  setInterval(muat, 5000);
})();
</script>
</body>
</html>
