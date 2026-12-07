@extends('layouts.app')
@section('title', 'Video Edukasi | SehatKu')
@section('content')
<section class="wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <span>Video edukasi</span></div>
  <div class="sh"><h2>Video edukasi</h2></div>
  <p class="rev" style="margin:-6px 0 16px">Penjelasan singkat dalam bentuk video, dikelompokkan berdasarkan usia. Cocok untuk Anda yang lebih mudah belajar dengan menonton.</p>

  <div class="filter-row age-row" aria-label="Kelompok usia">
    <a class="chip {{ $kelompok ? '' : 'on' }}" href="{{ route('video.index') }}">Semua usia</a>
    @foreach($semuaKelompok as $k => $label)
      <a class="chip {{ $kelompok === $k ? 'on' : '' }}" href="{{ route('video.index', ['kelompok' => $k]) }}">{{ $label }}</a>
    @endforeach
  </div>

  @if($video->isEmpty())
    <div class="card empty" style="margin-top:18px">
      Belum ada video{{ $kelompok ? ' untuk kelompok '.$semuaKelompok[$kelompok] : '' }}. Admin dapat menambahkan video edukasi dari Panel Admin, menu Video Edukasi.
    </div>
  @else
    <div class="grid art" style="margin-top:18px">
      @foreach($video as $v)
        <a class="card" href="{{ route('video.show', $v) }}">
          <div class="video-thumb">
            <img src="{{ $v->thumbnail() }}" alt="" loading="lazy" onerror="this.remove()">
            <span class="play-badge">@include('partials.icon', ['n' => 'play'])</span>
          </div>
          <div class="b">
            <span class="tag">{{ $v->namaKelompok() }}{{ $v->tag ? ' · '.$v->tag : '' }}</span>
            <h3>{{ $v->judul }}</h3>
            <div class="rev meta-line">@if($v->durasi_menit){{ $v->durasi_menit }} menit · @endif Ditinjau oleh <b>{{ $v->peninjau }}</b></div>
          </div>
        </a>
      @endforeach
    </div>
  @endif
</section>
@endsection
