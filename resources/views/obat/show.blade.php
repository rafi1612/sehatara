@extends('layouts.app')
@section('title', $medicine->nama.' | SehatKu')
@section('content')
<section>
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('obat.index') }}">Resep Obat</a> / {{ $medicine->nama }}</div>
  <article class="card article">
    @if($medicine->gambar)<img class="hero-img" src="{{ url('media/'.$medicine->gambar) }}" alt="" style="object-position:{{ $medicine->gambar_fokus_x }}% {{ $medicine->gambar_fokus_y }}%;transform:scale({{ $medicine->gambar_zoom / 100 }})">@endif

    <div class="label-umum-row">
      <span class="tag">{{ $medicine->namaKategori() }}</span>
      <span class="label-umum">Informasi Umum · Penanganan Awal</span>
    </div>
    <h1 class="title" style="margin-top:10px">{{ $medicine->nama }}</h1>
    <p class="rev" style="margin:-6px 0 14px">{{ $medicine->jenis }}</p>

    <div class="callout danger">
      <span class="ci">@include('partials.icon', ['n' => 'info'])</span>
      <div>
        <strong>Ini bukan resep medis resmi.</strong>
        Informasi ini hanya untuk penanganan awal dan tidak menggantikan konsultasi dengan dokter. Resep resmi hanya diterbitkan dokter setelah konsultasi dan pemeriksaan selesai.
      </div>
    </div>

    <h3 class="sub">Untuk apa</h3>
    <p class="prose-sm">{{ $medicine->untuk }}</p>

    <h3 class="sub">Cara pakai umum</h3>
    <p class="prose-sm">{{ $medicine->cara_pakai }}</p>

    <h3 class="sub">Hal yang perlu diperhatikan</h3>
    <ul class="ing">@foreach($medicine->perhatian as $p)<li>{{ $p }}</li>@endforeach</ul>

    <div class="warn"><strong>Kapan harus ke dokter:</strong> {{ $medicine->kapan_ke_dokter }}</div>
    <div class="ok-box" style="margin-top:14px">Sebelum minum obat, baca label kemasan dan tanyakan kepada apoteker atau dokter jika Anda sedang hamil, menyusui, memiliki penyakit kronis, atau minum obat lain.</div>

    <div class="hero-actions">
      <a class="btn" href="{{ route('konsultasi.index') }}">Konsultasi dengan dokter</a>
      <a class="btn btn-ghost" href="{{ route('obat.index') }}">Resep obat lainnya</a>
    </div>
  </article>
</section>
@endsection
