@extends('layouts.app')
@section('title', $video->judul.' | SehatKu')
@section('content')
<section>
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('video.index') }}">Video edukasi</a> / <span>{{ Str::limit($video->judul, 40) }}</span></div>
  <article class="card article">
    <span class="tag">{{ $video->namaKelompok() }}{{ $video->tag ? ' · '.$video->tag : '' }}</span>
    <h1 class="title">{{ $video->judul }}</h1>
    <div class="article-meta">
      <span class="verified-pill">✔ Ditinjau oleh {{ $video->peninjau }}</span>
      @if($video->durasi_menit)<span>@include('partials.icon', ['n' => 'clock']) {{ $video->durasi_menit }} menit</span>@endif
    </div>

    <div class="video-embed">
      <iframe src="{{ $video->embed() }}" title="{{ $video->judul }}" loading="lazy"
        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>

    <p class="lead">{{ $video->ringkasan }}</p>

    <div class="callout danger">
      <span class="ci">@include('partials.icon', ['n' => 'stethoscope'])</span>
      <div><strong>Video ini untuk edukasi</strong>Tonton untuk memahami kondisi, tetapi tidak menggantikan pemeriksaan. Jika gejala berat atau memburuk, segera periksakan diri.</div>
    </div>

    <div class="hero-actions">
      <a class="btn btn-ghost" href="{{ $video->tautanAsli() }}" target="_blank" rel="noopener">Buka di YouTube</a>
      <a class="btn btn-ghost" href="{{ route('video.index') }}">Semua video</a>
    </div>
  </article>

  @if($terkait->isNotEmpty())
    <div class="sh" style="margin-top:30px"><h2>Video lainnya</h2></div>
    <div class="grid art">
      @foreach($terkait as $v)
        <a class="card" href="{{ route('video.show', $v) }}">
          <div class="video-thumb"><img src="{{ $v->thumbnail() }}" alt="" loading="lazy" onerror="this.remove()"><span class="play-badge">@include('partials.icon', ['n' => 'play'])</span></div>
          <div class="b"><span class="tag">{{ $v->namaKelompok() }}</span><h3>{{ $v->judul }}</h3></div>
        </a>
      @endforeach
    </div>
  @endif
</section>
@endsection
