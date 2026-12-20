@extends('layouts.admin')
@section('title', 'Pengunjung aktif')
@section('page_title', 'Pengunjung aktif')
@section('content')
<div class="card" style="margin-bottom:16px">
  <p class="rev">Pengunjung yang membuka halaman dalam 5 menit terakhir. Data diperbarui otomatis setiap 5 detik. Alamat IP adalah data pribadi, jadi halaman ini hanya untuk admin dan jangan dibagikan.</p>
  <p style="margin-top:10px"><b id="jumlahAktif">0</b> pengunjung aktif · <span class="rev" id="waktuServer">memuat...</span> <span class="rev" id="statusKoneksi"></span></p>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Terakhir</th><th>Alamat IP</th><th>Pengguna</th><th>Halaman</th><th>Perangkat</th></tr></thead>
      <tbody id="isiTabel"><tr><td colspan="5">Memuat...</td></tr></tbody>
    </table>
  </div>
</div>

<script>
(function () {
  const URL_DATA = @json($dataUrl);
  const tbody = document.getElementById('isiTabel');
  const jumlah = document.getElementById('jumlahAktif');
  const waktu = document.getElementById('waktuServer');
  const status = document.getElementById('statusKoneksi');

  function sel(tag, teks, kelas) {
    const el = document.createElement(tag);
    if (kelas) el.className = kelas;
    el.textContent = (teks === null || teks === undefined || teks === '') ? '-' : teks;
    return el;
  }

  function baris(p) {
    const tr = document.createElement('tr');
    tr.appendChild(sel('td', p.terakhir));
    tr.appendChild(sel('td', p.ip));

    const tdUser = document.createElement('td');
    tdUser.appendChild(sel('b', p.nama));
    if (p.email) tdUser.appendChild(sel('div', p.email, 'rev'));
    tdUser.appendChild(sel('div', p.peran, 'rev'));
    tr.appendChild(tdUser);

    const tdHalaman = document.createElement('td');
    tdHalaman.appendChild(sel('code', p.halaman));
    if (p.rute) tdHalaman.appendChild(sel('div', p.rute, 'rev'));
    tr.appendChild(tdHalaman);

    tr.appendChild(sel('td', p.perangkat, 'rev'));
    return tr;
  }

  function tampil(data) {
    tbody.replaceChildren();
    if (!data.data.length) {
      const tr = document.createElement('tr');
      const td = sel('td', 'Belum ada pengunjung dalam 5 menit terakhir.');
      td.colSpan = 5;
      tr.appendChild(td);
      tbody.appendChild(tr);
      return;
    }
    data.data.forEach(function (p) { tbody.appendChild(baris(p)); });
  }

  async function muat() {
    try {
      const res = await fetch(URL_DATA, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin', cache: 'no-store' });
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();
      jumlah.textContent = data.jumlah;
      waktu.textContent = 'Server ' + data.waktu_server;
      status.textContent = '';
      tampil(data);
    } catch (e) {
      status.textContent = '· koneksi terputus, mencoba lagi';
    }
  }

  muat();
  setInterval(muat, 5000);
})();
</script>
@endsection
