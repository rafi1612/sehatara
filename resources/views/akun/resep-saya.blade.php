@extends('layouts.akun')
@section('title', 'Resep Saya | SehatKu')
@section('panel')
@php
  $lihatTersembunyi = request('lihat') === 'tersembunyi';
  $jumlahTersembunyi = \App\Services\RiwayatTersembunyi::resep(auth()->id());
@endphp

<header class="ry-head">
  <h1 class="halaman-judul">Resep Saya</h1>
  <p class="halaman-sub">{{ $lihatTersembunyi ? 'Resep yang Anda sembunyikan dari daftar utama. Anda bisa menampilkannya kembali kapan saja.' : 'Resep dari dokter dan status pengambilannya di apotek.' }}</p>
</header>

<nav class="ry-mode" aria-label="Pilih tampilan daftar">
  <a href="{{ route('akun.resep-saya') }}" class="ry-mode-item {{ $lihatTersembunyi ? '' : 'on' }}" @if(! $lihatTersembunyi) aria-current="page" @endif>Daftar saya</a>
  <a href="{{ route('akun.resep-saya', ['lihat' => 'tersembunyi']) }}" class="ry-mode-item {{ $lihatTersembunyi ? 'on' : '' }}" @if($lihatTersembunyi) aria-current="page" @endif>
    Disembunyikan <span class="ry-jumlah">{{ $jumlahTersembunyi }}</span>
  </a>
</nav>

<form method="POST" action="{{ $lihatTersembunyi ? route('akun.resep-saya.tampilkan') : route('akun.resep-saya.sembunyikan') }}" id="formResep" class="ry-form">
  @csrf

  <div class="ry-info">
    @if($lihatTersembunyi)
      <strong>Resep yang disembunyikan</strong>
      <p>Resep di sini tidak tampil di daftar utama, tetapi tetap tersimpan. Pilih resep, lalu klik <b>Tampilkan kembali</b> untuk mengembalikannya ke daftar utama.</p>
    @else
      <strong>Cara menyembunyikan resep</strong>
      <p>Hanya resep yang sudah <b>diambil</b> dari apotek yang bisa disembunyikan. Resep yang belum diambil tetap tampil di daftar utama. Resep yang disembunyikan tetap ada di tab <b>Disembunyikan</b>.</p>
    @endif
  </div>

  <div class="ry-bar">
    <label class="ry-pilih-semua"><input type="checkbox" id="pilihSemuaResep"> Pilih semua yang bisa dipilih</label>
    <span class="ry-terpilih" id="ryTerpilihResep" aria-live="polite">Belum ada yang dipilih</span>
    <button class="btn btn-ghost btn-sm" type="submit" id="tombolAksiResep" disabled
      data-kosong="{{ $lihatTersembunyi ? 'Pilih resep yang ingin ditampilkan' : 'Pilih resep yang ingin disembunyikan' }}"
      data-isi="{{ $lihatTersembunyi ? 'Tampilkan kembali {n} resep' : 'Sembunyikan {n} resep dari daftar' }}"
      data-tanya="{{ $lihatTersembunyi ? 'Tampilkan kembali resep yang dipilih ke daftar utama?' : 'Sembunyikan resep yang dipilih dari daftar Anda? Datanya tetap tersimpan dan bisa ditampilkan lagi.' }}">
      {{ $lihatTersembunyi ? 'Tampilkan kembali' : 'Sembunyikan dari daftar' }}
    </button>
  </div>

  @forelse($resep as $r)
    @php $bisa = $lihatTersembunyi || $r->status === 'diambil'; @endphp
    <article class="ry-item">
      <label class="ry-cek" @unless($bisa) title="Hanya resep yang sudah diambil yang bisa disembunyikan" @endunless>
        <input type="checkbox" name="ids[]" value="{{ $r->id }}" data-pilih @disabled(! $bisa) aria-label="Pilih resep {{ $r->kode }}">
      </label>
      <a class="ry-isi" href="{{ route('akun.resep', $r) }}">
        <div class="ry-tgl" aria-hidden="true">
          <span>{{ $r->created_at->translatedFormat('M') }}</span>
          <b>{{ $r->created_at->format('d') }}</b>
          <span>{{ $r->created_at->format('Y') }}</span>
        </div>
        <div class="ry-badan">
          <div class="ry-baris">
            <span class="status-badge s-{{ $r->status }}">{{ $r->statusLabel() }}</span>
            <code>{{ $r->kode }}</code>
            @if($lihatTersembunyi)<span class="ry-badge-sembunyi">Disembunyikan</span>@endif
          </div>
          <strong>Dari {{ $r->doctor->nama }}</strong>
          <div class="ry-meta">
            <span>{{ $r->items_count }} jenis obat</span>
          </div>
        </div>
      </a>
    </article>
  @empty
    <div class="card ry-kosong">
      @if($lihatTersembunyi)
        <strong>Belum ada resep yang disembunyikan</strong>
        <p>Resep yang sudah diambil bisa disembunyikan dari tab <b>Daftar saya</b>.</p>
        <a class="btn btn-ghost" href="{{ route('akun.resep-saya') }}">Kembali ke Daftar saya</a>
      @else
        <strong>Belum ada resep resmi</strong>
        <p>Resep akan muncul di sini setelah dokter menerbitkannya.</p>
      @endif
    </div>
  @endforelse
</form>

<script>
(function () {
  var form = document.getElementById('formResep');
  if (!form) { return; }
  var pilihSemua = document.getElementById('pilihSemuaResep');
  var teks = document.getElementById('ryTerpilihResep');
  var tombol = document.getElementById('tombolAksiResep');

  function bisaDipilih() { return form.querySelectorAll('input[name="ids[]"]:not(:disabled)'); }

  function perbarui() {
    var n = form.querySelectorAll('input[name="ids[]"]:checked').length;
    tombol.disabled = n === 0;
    tombol.textContent = n === 0 ? tombol.dataset.kosong : tombol.dataset.isi.replace('{n}', n);
    teks.textContent = n === 0 ? 'Belum ada yang dipilih' : n + ' resep dipilih';
    var semua = bisaDipilih();
    pilihSemua.checked = semua.length > 0 && Array.prototype.every.call(semua, function (c) { return c.checked; });
  }

  pilihSemua.addEventListener('change', function () {
    bisaDipilih().forEach(function (c) { c.checked = pilihSemua.checked; });
    perbarui();
  });
  form.addEventListener('change', function (e) {
    if (e.target && e.target.name === 'ids[]') { perbarui(); }
  });
  form.addEventListener('submit', function (e) {
    if (!window.confirm(tombol.dataset.tanya)) { e.preventDefault(); }
  });
  perbarui();
})();
</script>
@endsection
