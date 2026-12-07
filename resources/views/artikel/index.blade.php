@extends('layouts.app')
@section('title', ($topik ? $topik['nama'] : 'Kategori').' | SehatKu')
@section('content')
<section class="wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <span>Kategori{{ $topik ? ' · '.$topik['nama'] : '' }}</span></div>
  <div class="sh"><h2>{{ $kelompok ? 'Penyakit & panduan: '.\App\Models\Article::KELOMPOK[$kelompok] : ($topik ? $topik['nama'] : 'Semua kategori') }}</h2></div>
  <p class="rev" style="margin:-6px 0 14px">Pilih kelompok usia untuk melihat panduan yang sesuai.</p>
  <div class="filter-row age-row" aria-label="Kelompok usia">
    <a class="chip {{ $kelompok ? '' : 'on' }}" href="{{ route('artikel.index', $topik ? ['topik' => $topik['slug']] : []) }}">Semua usia</a>
    @foreach($semuaKelompok as $k => $label)
      <a class="chip {{ $kelompok === $k ? 'on' : '' }}" href="{{ route('artikel.index', array_filter(['kelompok' => $k, 'topik' => $topik['slug'] ?? null])) }}">{{ $label }}</a>
    @endforeach
  </div>
  <div class="filter-row">
    <a class="chip {{ $topik ? '' : 'on' }}" href="{{ route('artikel.index', array_filter(['kelompok' => $kelompok])) }}">Semua</a>
    @foreach($semuaTopik as $t)
      <a class="chip {{ $topik && $topik['slug'] === $t['slug'] ? 'on' : '' }}" href="{{ route('artikel.index', array_filter(['topik' => $t['slug'], 'kelompok' => $kelompok])) }}">@include('partials.icon', ['n' => $t['ikon']]) {{ $t['nama'] }}</a>
    @endforeach
  </div>
  @if($artikel->isEmpty())
    <div class="card empty">Belum ada artikel di topik ini.</div>
  @endif
  <div class="grid art">
    @foreach($artikel as $a)
    <a class="card" href="{{ route('artikel.show', $a) }}">@include('partials.thumb', ['m' => $a])<div class="b"><span class="tag">{{ $a->namaKelompok() }} · {{ $a->tag }}</span><h3>{{ $a->judul }}</h3><div class="rev">{{ $a->ringkasan }}</div><div class="rev meta-line">⏱ {{ $a->waktuBaca() }} menit baca · diperbarui {{ $a->updated_at->translatedFormat('d M Y') }}</div><div class="rev" style="margin-top:8px"><span class="verified">✔</span> Ditinjau oleh <b>{{ $a->peninjau }}</b></div></div></a>
    @endforeach
  </div>
</section>
@endsection
