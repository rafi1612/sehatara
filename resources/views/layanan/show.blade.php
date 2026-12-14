@extends('layouts.app')
@section('title', $l['nama'].' | Sehatara')
@section('content')
@php
  $tautanUtama = \App\Http\Controllers\LayananController::url($l['tautan']);
@endphp

<nav class="ly-crumb" aria-label="Lokasi halaman">
  <a href="{{ route('home') }}">Beranda</a> <span aria-hidden="true">›</span>
  <a href="{{ route('layanan.index') }}">Layanan</a> <span aria-hidden="true">›</span>
  <span aria-current="page">{{ $l['nama'] }}</span>
</nav>

<header class="ly-hero">
  <p class="ly-kicker">{{ $l['kelompok'] }}</p>
  <h1>{{ $l['nama'] }}</h1>
  <p class="ly-lead">{{ $l['ringkas'] }}</p>
  <div class="ly-aksi">
    <a class="btn" href="{{ $tautanUtama }}">{{ $l['tautan']['label'] }}</a>
    @if(!empty($l['tautan_kedua']))
      <a class="btn btn-ghost" href="{{ \App\Http\Controllers\LayananController::url($l['tautan_kedua']) }}">{{ $l['tautan_kedua']['label'] }}</a>
    @endif
  </div>
</header>

<div class="ly-dua">
  <section class="ly-kartu-besar" aria-labelledby="lyUntuk">
    <h2 id="lyUntuk">Untuk siapa</h2>
    <p>{{ $l['untuk'] }}</p>
    @if(!empty($l['siapkan'] ?? []))
      <h3>Yang perlu disiapkan</h3>
      <ul class="ly-daftar">
        @foreach($l['siapkan'] as $s)<li>{{ $s }}</li>@endforeach
      </ul>
    @endif
  </section>

  <section class="ly-kartu-besar" aria-labelledby="lyLangkah">
    <h2 id="lyLangkah">Langkah-langkahnya</h2>
    <ol class="ly-langkah">
      @foreach($l['langkah'] as $langkah)<li>{{ $langkah }}</li>@endforeach
    </ol>
  </section>
</div>

@if(!empty($l['catatan'] ?? null))
  <aside class="ly-catatan" role="note"><b>Penting:</b> {{ $l['catatan'] }}</aside>
@endif

@if(!empty($l['pilihan'] ?? []))
  <section class="ly-bagian" aria-labelledby="lyPilihan">
    <h2 id="lyPilihan">Pilih halaman</h2>
    <div class="ly-kisi">
      @foreach($l['pilihan'] as [$label, $rute])
        <a class="ly-kartu" href="{{ route($rute) }}">
          <span class="ly-kartu-teks"><b>{{ $label }}</b></span>
          <span class="ly-panah" aria-hidden="true">→</span>
        </a>
      @endforeach
    </div>
  </section>
@endif

<section class="ly-bagian" aria-labelledby="lyTerkait">
  <h2 id="lyTerkait">Layanan terkait</h2>
  <div class="ly-kisi">
    @foreach($terkait as $t)
      <a class="ly-kartu" href="{{ route('layanan.show', $t['slug']) }}" style="--c: {{ $t['warna'] }}">
        <span class="ly-ikon" aria-hidden="true">@include('partials.ikon-kartu', ['ikon' => $t['ikon'], 'gambar' => $t['ikon_gambar_url'] ?? null])</span>
        <span class="ly-kartu-teks"><b>{{ $t['nama'] }}</b><small>{{ $t['sub'] }}</small></span>
        <span class="ly-panah" aria-hidden="true">→</span>
      </a>
    @endforeach
  </div>
  <p><a class="link" href="{{ route('layanan.index') }}">Lihat semua layanan →</a></p>
</section>
@endsection
