@extends('layouts.akun')
@section('title', 'Janji Saya | SehatKu')
@section('panel')
@php
  $lihatTersembunyi = request('lihat') === 'tersembunyi';
  $jumlahTersembunyi = \App\Services\RiwayatTersembunyi::janji(auth()->id());
  $statusAktif = ['terjadwal', 'check_in', 'dalam_konsultasi'];
@endphp

<header class="ry-head">
  <h1 class="halaman-judul">Janji Saya</h1>
  <p class="halaman-sub">{{ $lihatTersembunyi ? 'Janji yang Anda sembunyikan dari daftar utama. Anda bisa menampilkannya kembali kapan saja.' : 'Jadwal konsultasi Anda: yang masih aktif, sudah selesai, dan dibatalkan.' }}</p>
</header>

<nav class="ry-mode" aria-label="Pilih tampilan daftar">
  <a href="{{ route('akun.janji') }}" class="ry-mode-item {{ $lihatTersembunyi ? '' : 'on' }}" @if(! $lihatTersembunyi) aria-current="page" @endif>Daftar saya</a>
  <a href="{{ route('akun.janji', ['lihat' => 'tersembunyi']) }}" class="ry-mode-item {{ $lihatTersembunyi ? 'on' : '' }}" @if($lihatTersembunyi) aria-current="page" @endif>
    Disembunyikan <span class="ry-jumlah">{{ $jumlahTersembunyi }}</span>
  </a>
</nav>

@unless($lihatTersembunyi)
  <div class="tab-janji" role="tablist" aria-label="Filter status janji">
    @foreach(['semua' => 'Semua', 'aktif' => 'Aktif', 'selesai' => 'Selesai', 'batal' => 'Batal'] as $kunci => $label)
      <a href="{{ route('akun.janji', ['status' => $kunci]) }}" class="tab-item {{ $tab === $kunci ? 'on' : '' }}" @if($tab === $kunci) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
  </div>
@endunless

<form method="POST" action="{{ $lihatTersembunyi ? route('akun.janji.tampilkan') : route('akun.janji.sembunyikan') }}" id="formJanji" class="ry-form">
  @csrf

  <div class="ry-info">
    @if($lihatTersembunyi)
      <strong>Janji yang disembunyikan</strong>
      <p>Janji di sini tidak tampil di daftar utama, tetapi tetap tersimpan dan tetap dicatat oleh klinik. Pilih janji, lalu klik <b>Tampilkan kembali</b> untuk mengembalikannya ke daftar utama.</p>
    @else
      <strong>Cara menyembunyikan janji</strong>
      <p>Pilih janji yang sudah <b>selesai</b> atau <b>dibatalkan</b>, lalu klik <b>Sembunyikan dari daftar</b>. Janji yang masih aktif tidak bisa dipilih. Janji yang disembunyikan tetap ada di tab <b>Disembunyikan</b> dan bisa ditampilkan lagi kapan saja.</p>
    @endif
  </div>

  <div class="ry-bar">
    <label class="ry-pilih-semua"><input type="checkbox" id="pilihSemua"> Pilih semua yang bisa dipilih</label>
    <span class="ry-terpilih" id="ryTerpilih" aria-live="polite">Belum ada yang dipilih</span>
    <button class="btn btn-ghost btn-sm" type="submit" id="tombolAksi" disabled
      data-kosong="{{ $lihatTersembunyi ? 'Pilih janji yang ingin ditampilkan' : 'Pilih janji yang ingin disembunyikan' }}"
      data-isi="{{ $lihatTersembunyi ? 'Tampilkan kembali {n} janji' : 'Sembunyikan {n} janji dari daftar' }}"
      data-tanya="{{ $lihatTersembunyi ? 'Tampilkan kembali janji yang dipilih ke daftar utama?' : 'Sembunyikan janji yang dipilih dari daftar Anda? Datanya tetap tersimpan dan bisa ditampilkan lagi.' }}">
      {{ $lihatTersembunyi ? 'Tampilkan kembali' : 'Sembunyikan dari daftar' }}
    </button>
  </div>

  @forelse($janji as $k)
    @php $bisa = $lihatTersembunyi || ! in_array($k->status, $statusAktif, true); @endphp
    <article class="ry-item">
      <label class="ry-cek" @unless($bisa) title="Janji yang masih aktif tidak bisa disembunyikan" @endunless>
        <input type="checkbox" name="ids[]" value="{{ $k->id }}" data-pilih @disabled(! $bisa) aria-label="Pilih janji {{ $k->kode }}">
      </label>
      <a class="ry-isi" href="{{ route('akun.konsultasi', $k) }}">
        <div class="ry-tgl" aria-hidden="true">
          <span>{{ $k->tanggal->translatedFormat('M') }}</span>
          <b>{{ $k->tanggal->format('d') }}</b>
          <span>{{ $k->tanggal->translatedFormat('D') }}</span>
        </div>
        <div class="ry-badan">
          <div class="ry-baris">
            <span class="status-badge s-{{ $k->status }}">{{ $k->statusLabel() }}</span>
            <code>{{ $k->kode }}</code>
            @if($lihatTersembunyi)<span class="ry-badge-sembunyi">Disembunyikan</span>@endif
          </div>
          <strong>{{ $k->doctor->nama }}</strong>
          <div class="ry-meta">
            <span>{{ $k->tanggal->translatedFormat('l, d F Y') }}</span>
            <span>{{ $k->jamMulai() }}–{{ $k->jamSelesai() }}</span>
            <span>{{ $k->doctor->namaBidang() }}</span>
          </div>
        </div>
      </a>
      @if($k->status === 'batal_dokter' && ! $k->ulang && ! $lihatTersembunyi)
        <div class="janji-perlu" style="grid-column:1/-1">
          <span>Jadwal ini dibatalkan dokter. Pilih jadwal pengganti atau dokter lain.</span>
          <a class="btn btn-sm" href="{{ route('akun.jadwal-ulang', $k) }}">Pilih jadwal ulang</a>
        </div>
      @endif
    </article>
  @empty
    <div class="card ry-kosong">
      @if($lihatTersembunyi)
        <strong>Belum ada janji yang disembunyikan</strong>
        <p>Janji yang sudah selesai atau dibatalkan bisa disembunyikan dari tab <b>Daftar saya</b>.</p>
        <a class="btn btn-ghost" href="{{ route('akun.janji') }}">Kembali ke Daftar saya</a>
      @elseif($tab === 'semua')
        <strong>Belum ada janji konsultasi</strong>
        <p>Pilih dokter, tanggal, dan jam yang sesuai. Pemesanan hanya butuh beberapa menit.</p>
        <a class="btn" href="{{ route('konsultasi.index') }}">Cari dokter</a>
      @else
        <strong>Tidak ada janji pada status ini</strong>
        <p>Coba tab lain, atau lihat semua janji.</p>
        <a class="btn btn-ghost" href="{{ route('akun.janji', ['status' => 'semua']) }}">Lihat semua</a>
      @endif
    </div>
  @endforelse
</form>

{{ $janji->links('partials.paginasi') }}

<script>
(function () {
  var form = document.getElementById('formJanji');
  if (!form) { return; }
  var pilihSemua = document.getElementById('pilihSemua');
  var teks = document.getElementById('ryTerpilih');
  var tombol = document.getElementById('tombolAksi');

  function bisaDipilih() { return form.querySelectorAll('input[name="ids[]"]:not(:disabled)'); }

  function perbarui() {
    var n = form.querySelectorAll('input[name="ids[]"]:checked').length;
    tombol.disabled = n === 0;
    tombol.textContent = n === 0 ? tombol.dataset.kosong : tombol.dataset.isi.replace('{n}', n);
    teks.textContent = n === 0 ? 'Belum ada yang dipilih' : n + ' janji dipilih';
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
