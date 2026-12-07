@extends('layouts.app')
@section('title', $recipe->judul.' | SehatKu')
@section('content')
<section>
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('resep.index') }}">Makanan Sehat</a> / {{ $recipe->judul }}</div>
  <div class="two">
    <div class="card article">
      @if($recipe->gambar)<img class="hero-img" src="{{ url('media/'.$recipe->gambar) }}" alt="" style="object-position:{{ $recipe->gambar_fokus_x }}% {{ $recipe->gambar_fokus_y }}%;transform:scale({{ $recipe->gambar_zoom / 100 }})">@endif
      <span class="tag">{{ $recipe->kategori }}</span>
      <h1 class="title">{{ $recipe->judul }}</h1>
      <p class="lead">{{ $recipe->tujuan }}</p>
      <div class="meta-row"><span>@include('partials.icon', ['n' => 'clock']) {{ $recipe->waktu_menit }} menit</span><span>@include('partials.icon', ['n' => 'utensils']) {{ $recipe->porsi }} porsi</span></div>

      <h3 class="sub">Bahan-bahan</h3>
      <ul class="ing">@foreach($recipe->bahan as $b)<li>{{ $b }}</li>@endforeach</ul>

      <h3 class="sub">Cara membuat</h3>
      <ol class="steps">@foreach($recipe->langkah as $l)<li>{{ $l }}</li>@endforeach</ol>

      @if($recipe->catatan)
        <div class="ok-box"><strong>Catatan:</strong> {{ $recipe->catatan }}</div>
      @endif
    </div>

    <aside class="card">
      <h3 class="sub" style="margin-top:0">Tips</h3>
      <p class="prose-sm">Resep ini bersifat pelengkap pola makan sehat, bukan pengganti terapi medis. Jika Anda memiliki alergi, penyakit kronis, atau sedang menjalani diet khusus, konsultasikan dulu dengan dokter atau ahli gizi.</p>
      <div class="hero-actions" style="flex-direction:column">
        <a class="btn btn-block" href="{{ route('artikel.index', ['topik' => 'kebugaran']) }}">Artikel gizi & kebugaran</a>
        <a class="btn btn-ghost btn-block" href="{{ route('resep.index') }}">Resep lainnya</a>
      </div>
    </aside>
  </div>
</section>
@endsection
