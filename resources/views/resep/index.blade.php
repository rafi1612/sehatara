@extends('layouts.app')
@section('title', 'Makanan Sehat | SehatKu')
@section('content')
<section class="jelajah">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / Makanan Sehat{{ $kategori ? ' · '.$kategori : '' }}</div>

  @include('partials.jelajah-cari', [
    'kicker' => 'Pola makan sehari-hari',
    'judul' => 'Makanan Sehat',
    'deskripsi' => 'Resep sederhana dengan bahan yang mudah dicari. Setiap resep menjelaskan tujuannya, jadi Anda bisa memilih yang sesuai kebutuhan.',
    'aksi' => route('resep.index'),
    'placeholder' => 'Cari resep, bahan, atau tujuan, misalnya telur, sayur, atau sarapan',
    'q' => $q,
    'kategori' => $kategori,
  ])

  <div class="jelajah-chips" role="list" aria-label="Kategori resep">
    <a class="chip {{ $kategori ? '' : 'on' }}" href="{{ route('resep.index', array_filter(['q' => $q])) }}">Semua <span class="n">{{ $total }}</span></a>
    @foreach($semuaKategori as $nama => $jumlah)
      <a class="chip {{ $kategori === $nama ? 'on' : '' }}" href="{{ route('resep.index', array_filter(['q' => $q, 'kategori' => $nama])) }}">@include('partials.icon', ['n' => \App\Models\Recipe::ikonUntuk($nama)]) {{ $nama }} <span class="n">{{ $jumlah }}</span></a>
    @endforeach
  </div>

  <div class="jelajah-meta">
    <span>{{ $resep->count() }} resep{{ $q !== '' ? ' untuk "'.$q.'"' : '' }}</span>
    @if($q !== '' || $kategori)<a href="{{ route('resep.index') }}">Hapus filter</a>@endif
  </div>

  @if($resep->isEmpty())
    <div class="card jelajah-kosong">
      <span class="jelajah-kosong-ico">@include('partials.icon', ['n' => 'search'])</span>
      <h3>Belum ada resep yang cocok</h3>
      <p>Coba kata kunci lain, misalnya "ayam", "sayur", atau "sarapan". Anda juga bisa menghapus filter kategori.</p>
      <a class="btn btn-ghost btn-sm" href="{{ route('resep.index') }}">Lihat semua resep</a>
    </div>
  @else
  <div class="grid art">
    @foreach($resep as $r)
    <a class="card jelajah-kartu" href="{{ route('resep.show', $r) }}">
      @include('partials.thumb-resep', ['m' => $r])
      <div class="b">
        <span class="tag">{{ $r->kategori }}</span>
        <h3>{{ $r->judul }}</h3>
        <div class="rev line-clamp">{{ $r->tujuan }}</div>
        <div class="card-meta">
          <span>@include('partials.icon', ['n' => 'clock']) {{ $r->waktu_menit }} menit</span>
          <span>@include('partials.icon', ['n' => 'utensils']) {{ $r->porsi }} porsi</span>
        </div>
      </div>
    </a>
    @endforeach
  </div>
  @endif
</section>
@endsection
