@extends('layouts.app')
@section('title', 'Cek Gejala | SehatKu')
@section('content')
<section class="wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('cek.index') }}">Cek Kesehatan</a> / <span>Cek Gejala</span></div>
  <div class="sh"><h2>Cek Gejala</h2></div>
  <p class="rev" style="margin:-6px 0 16px">Pilih kelompok usia dan gejala yang Anda rasakan. Alat ini menampilkan kondisi yang <b>mungkin</b> berkaitan, untuk membantu Anda memahami keluhan. Ini <b>bukan diagnosis</b>.</p>

  <div class="callout danger">
    <span class="ci">@include('partials.icon', ['n' => 'alert'])</span>
    <div><strong>Ini bukan pengganti dokter</strong>Hanya tenaga medis yang dapat memastikan penyebab keluhan. Jika gejala berat atau memburuk, segera periksakan diri.</div>
  </div>

  @if($bahaya)
    <div class="emergency" role="alert" style="margin:18px 0">
      <div><strong>@include('partials.icon', ['n' => 'alert']) Ada tanda bahaya</strong><p>Segera hubungi <b>112</b> atau datang ke IGD terdekat. Jangan menunggu.</p></div>
    </div>
  @endif

  <form method="GET" action="{{ route('gejala.index') }}" class="card" style="margin-top:14px">
    <fieldset class="opsi-grup">
      <legend>1. Kelompok usia</legend>
      <div class="filter-row">
        @foreach($usiaList as $k => $label)
          <label class="chip-radio"><input type="radio" name="usia" value="{{ $k }}" @checked($usia === $k)><span>{{ $label }}</span></label>
        @endforeach
      </div>
    </fieldset>

    <fieldset class="opsi-grup">
      <legend>2. Gejala yang Anda rasakan</legend>
      <div class="check-grid">
        @foreach($gejalaList as $k => $g)
          <label class="check-item {{ $g['bahaya'] ? 'is-bahaya' : '' }}">
            <input type="checkbox" name="gejala[]" value="{{ $k }}" @checked(in_array($k, $pilih, true))>
            <span>{{ $g['label'] }}{{ $g['bahaya'] ? ' (tanda bahaya)' : '' }}</span>
          </label>
        @endforeach
      </div>
    </fieldset>

    <div class="form-actions">
      <button class="btn" type="submit">Lihat kemungkinannya</button>
      <a class="btn btn-ghost" href="{{ route('gejala.index') }}">Atur ulang</a>
    </div>
  </form>

  <div class="sh" style="margin-top:28px"><h2>Hasil</h2></div>
  @if(! $pilih)
    <div class="card empty">Pilih minimal satu gejala di atas untuk melihat hasil.</div>
  @elseif(! $hasil)
    <div class="card empty">Tidak ada kondisi yang cocok dengan kombinasi gejala ini untuk kelompok usia {{ $usiaList[$usia] }}. Tetap periksakan diri jika keluhan mengganggu atau tidak membaik.</div>
  @else
    <div class="hasil-list">
      @foreach($hasil as $h)
        @php
          $labelUrgensi = ['biasa' => 'Umum', 'segera' => 'Perlu diperiksa segera', 'darurat' => 'Darurat'][$h['urgensi']];
          $namaGejala = array_map(fn ($g) => mb_strtolower($gejalaList[$g]['label']), $h['cocok']);
        @endphp
        <article class="card hasil-item urg-{{ $h['urgensi'] }}">
          <div class="hasil-head">
            <h3>{{ $h['nama'] }}</h3>
            <span class="badge-urg">{{ $labelUrgensi }}</span>
          </div>
          <p class="rev">Cocok dengan {{ count($h['cocok']) }} dari {{ count($h['gejala']) }} gejala yang umum terkait: {{ implode(', ', $namaGejala) }}.</p>
          <p>{{ $h['saran'] }}</p>
          <a class="btn btn-ghost btn-sm" href="{{ route('cari', ['q' => $h['nama']]) }}">Cari artikel terkait</a>
        </article>
      @endforeach
    </div>

    @php
      $namaKemungkinan = array_map(fn ($h) => $h['nama'], $hasil);
      $labelGejala = array_map(fn ($g) => $gejalaList[$g]['label'], $pilih);
      $hasilSimpan = [
        'judul' => 'Cek gejala, kelompok '.$usiaList[$usia],
        'ringkasan' => \Illuminate\Support\Str::limit('Kemungkinan yang perlu dipahami: '.implode(', ', $namaKemungkinan).'. Ini bukan diagnosis.', 900),
        'data' => ['usia' => $usiaList[$usia], 'gejala' => \Illuminate\Support\Str::limit(implode(', ', $labelGejala), 190)],
      ];
    @endphp
    <div class="simpan-bar">
      <button type="button" class="btn btn-ghost btn-sm simpan-btn" data-jenis="gejala" data-hasil="{{ json_encode($hasilSimpan, JSON_UNESCAPED_UNICODE) }}" onclick="simpanDariTombol(this)">Simpan ke riwayat</button>
    </div>
  @endif

  @include('partials.riwayat-panel')
</section>
@include('partials.riwayat-script')
@endsection
