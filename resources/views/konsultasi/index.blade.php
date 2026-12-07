@extends('layouts.app')
@section('title', 'Konsultasi Dokter | SehatKu')
@section('content')
@php
  // Posisi pasien dalam alur: 1 jenis, 2 dokter, 3 jam.
  $posisi = $jenis ? 2 : 1;
  $langkah = [
    1 => ['Jenis dokter', $jenis ? $jenis->nama : 'Umum atau spesialis'],
    2 => ['Pilih dokter', 'Lihat profil dan jadwal'],
    3 => ['Tanggal dan jam', 'Pesan di halaman dokter'],
  ];
@endphp
<section class="fitur">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / Konsultasi dokter</div>
  <span class="eyebrow">Konsultasi dokter</span>
  <h1 class="title">Dokter mana yang Anda butuhkan?</h1>
  <p class="lead">Pilih jenis dokter sesuai keluhan, lalu pilih dokter, tanggal, dan jam praktik. Jam yang sudah dipesan pasien lain tidak dapat dipilih lagi.</p>

  <ol class="stepper" aria-label="Langkah pemesanan">
    @foreach($langkah as $no => $info)
      <li class="stepper-item {{ $no < $posisi ? 'done' : ($no === $posisi ? 'current' : '') }}" @if($no === $posisi) aria-current="step" @endif>
        <span class="stepper-no">@if($no < $posisi)@include('partials.icon', ['n' => 'check'])@else{{ $no }}@endif</span>
        <span class="stepper-teks"><strong>{{ $info[0] }}</strong><small>{{ $info[1] }}</small></span>
      </li>
    @endforeach
  </ol>

  <div class="jenis-grid">
    @forelse($jenisList as $j)
      <a class="card jenis-card {{ $kategori === $j->slug ? 'on' : '' }}" href="{{ route('konsultasi.index', ['kategori' => $j->slug]) }}#daftar-dokter" @if($kategori === $j->slug) aria-current="true" @endif>
        <span class="jenis-ikon">@include('partials.icon', ['n' => $j->ikonAman()])</span>
        <span class="tag">{{ $j->label }}</span>
        <h2>{{ $j->nama }}</h2>
        <p class="rev">{{ $j->deskripsi }}</p>
        <div class="jenis-kaki">
          <span class="{{ $j->jumlah_dokter ? '' : 'kosong' }}">{{ $j->jumlah_dokter ? $j->jumlah_dokter . ' dokter tersedia' : 'Belum ada dokter praktik' }}</span>
          <span class="panah" aria-hidden="true">@include('partials.icon', ['n' => 'arrowright'])</span>
        </div>
      </a>
    @empty
      <p class="rev">Belum ada jenis dokter yang tersedia.</p>
    @endforelse
  </div>

  @if($jenis)
    <div class="daftar-judul" id="daftar-dokter">
      <h2>Daftar {{ $jenis->nama }}</h2>
      <span>{{ $dokter->count() }} dokter tersedia</span>
    </div>

    @if($dokter->isNotEmpty())
      @php
        // Bidang yang benar-benar punya dokter, dengan jumlahnya, untuk pilihan kategori.
        $bidangPilihan = $dokter
            ->groupBy(fn ($d) => $d->bidang ?: 'umum')
            ->map(fn ($g, $slug) => ['slug' => $slug, 'nama' => $g->first()->namaBidang(), 'jumlah' => $g->count()])
            ->sortBy('nama')->values();
      @endphp
      <div class="filter-dokter" id="filterDokter">
        <div class="filter-cari">
          <label for="cariDokter">Cari dokter</label>
          <input id="cariDokter" type="search" placeholder="Ketik nama dokter atau spesialis, misalnya Anak" autocomplete="off">
        </div>

        @if($bidangPilihan->count() > 1)
          <p class="filter-judul">Pilih bidang spesialis</p>
          <div class="chips-filter" role="group" aria-label="Filter bidang spesialis">
            <button type="button" class="chip on" data-bidang="semua" aria-pressed="true">Semua <b>{{ $dokter->count() }}</b></button>
            @foreach($bidangPilihan as $b)
              <button type="button" class="chip" data-bidang="{{ $b['slug'] }}" aria-pressed="false">{{ $b['nama'] }} <b>{{ $b['jumlah'] }}</b></button>
            @endforeach
          </div>
        @endif

        <p class="filter-hasil" id="hasilFilter" aria-live="polite"></p>
      </div>
    @endif

    <div class="dokter-grid">
      @forelse($dokter as $d)
        <article class="card dokter-card" data-bidang="{{ $d->bidang ?: 'umum' }}" data-cari="{{ mb_strtolower($d->nama.' '.$d->spesialis.' '.$d->namaBidang()) }}">
          <div class="dokter-card-atas">
            @include('partials.avatar', ['m' => $d])
            <div>
              <span class="tag">{{ $d->namaBidang() }}</span>
              <h3>{{ $d->nama }}</h3>
              @if($d->spesialis && $d->spesialis !== $d->namaBidang())<p class="spesialis">{{ $d->spesialis }}</p>@endif
            </div>
          </div>
          <ul class="fakta">
            <li>@include('partials.icon', ['n' => 'calendar'])<span><b>Jadwal praktik:</b> {{ $d->ringkasanJadwal() }}</span></li>
          </ul>
          @if($d->menerima_janji === false)
            <span class="status-badge s-batal_dokter" style="align-self:flex-start">Sementara tidak menerima janji</span>
            <button class="btn btn-ghost" type="button" disabled>Jadwal belum tersedia</button>
          @else
            <a class="btn" href="{{ route('konsultasi.jadwal', $d) }}">Lihat jadwal dan pesan</a>
          @endif
        </article>
      @empty
        <div class="dokter-kosong">
          <strong>Belum ada dokter yang membuka praktik untuk pilihan ini.</strong><br>
          Coba jenis dokter lain di atas.
        </div>
      @endforelse
    </div>

    <div class="dokter-kosong" id="kosongFilter" style="display:none">
      <strong>Tidak ada dokter yang cocok.</strong><br>
      Coba kata lain, atau pilih &ldquo;Semua&rdquo; di atas.
    </div>
  @else
    <p class="petunjuk-pilih">@include('partials.icon', ['n' => 'info'])<span>Pilih salah satu jenis dokter di atas untuk melihat daftar dokter dan jadwalnya.</span></p>
  @endif

  <div class="callout danger" style="margin-top:32px">
    <span class="ci">@include('partials.icon', ['n' => 'alert'])</span>
    <div><strong>Konsultasi bukan layanan darurat.</strong>Jika kondisi mengancam nyawa atau memburuk dengan cepat, segera ke unit gawat darurat terdekat atau hubungi 112.</div>
  </div>
</section>

@push('scripts')
<script>
  // Filter daftar dokter di browser: pilihan bidang dan kolom cari bekerja bersamaan, tanpa muat ulang halaman.
  (function(){
    var kartu = document.querySelectorAll('.dokter-card[data-cari]');
    if (!kartu.length) return;
    var cari = document.getElementById('cariDokter');
    var chips = document.querySelectorAll('#filterDokter .chip');
    var hasil = document.getElementById('hasilFilter');
    var kosong = document.getElementById('kosongFilter');
    var bidang = 'semua';

    function terapkan() {
      var kata = cari ? cari.value.trim().toLowerCase() : '';
      var tampil = 0;
      kartu.forEach(function (k) {
        var ya = (bidang === 'semua' || k.dataset.bidang === bidang) && (kata === '' || k.dataset.cari.indexOf(kata) !== -1);
        k.style.display = ya ? '' : 'none';
        if (ya) tampil++;
      });
      if (hasil) hasil.textContent = tampil === kartu.length
        ? 'Menampilkan semua ' + kartu.length + ' dokter.'
        : 'Menampilkan ' + tampil + ' dari ' + kartu.length + ' dokter.';
      if (kosong) kosong.style.display = tampil === 0 ? '' : 'none';
    }

    chips.forEach(function (c) {
      c.addEventListener('click', function () {
        bidang = c.dataset.bidang;
        chips.forEach(function (x) {
          var on = x === c;
          x.classList.toggle('on', on);
          x.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        terapkan();
      });
    });
    if (cari) cari.addEventListener('input', terapkan);
    terapkan();
  })();
</script>
@endpush
@endsection
