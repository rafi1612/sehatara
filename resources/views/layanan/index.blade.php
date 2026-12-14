@extends('layouts.app')
@section('title', 'Layanan Utama | Sehatara')
@section('content')
<nav class="ly-crumb" aria-label="Lokasi halaman">
  <a href="{{ route('home') }}">Beranda</a> <span aria-hidden="true">›</span> <span aria-current="page">Layanan</span>
</nav>

<header class="ly-hero">
  <p class="ly-kicker">Layanan Utama</p>
  <h1>Pilih layanan sesuai kebutuhan Anda</h1>
  <p class="ly-lead">Ada 12 layanan, dikelompokkan menurut tujuannya. Setiap layanan punya halaman sendiri yang menjelaskan siapa yang cocok, apa yang perlu disiapkan, dan langkah-langkahnya.</p>
</header>

@foreach($kelompok as $nama => $grup)
  <section class="ly-bagian" aria-labelledby="kel-{{ \Illuminate\Support\Str::slug($nama) }}">
    <div class="ly-bagian-kepala">
      <h2 id="kel-{{ \Illuminate\Support\Str::slug($nama) }}">{{ $nama }}</h2>
      <p>{{ $grup['deskripsi'] }}</p>
    </div>
    <div class="ly-kisi">
      @foreach($grup['layanan'] as $l)
        <a class="ly-kartu" href="{{ route('layanan.show', $l['slug']) }}" style="--c: {{ $l['warna'] }}">
          <span class="ly-ikon" aria-hidden="true">@include('partials.ikon-kartu', ['ikon' => $l['ikon'], 'gambar' => $l['ikon_gambar_url'] ?? null])</span>
          <span class="ly-kartu-teks"><b>{{ $l['nama'] }}</b><small>{{ $l['sub'] }}</small></span>
          <span class="ly-panah" aria-hidden="true">→</span>
        </a>
      @endforeach
    </div>
  </section>
@endforeach
@endsection
