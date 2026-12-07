@extends('layouts.app')
@section('title', ($kategori ? $semuaKategori[$kategori]->nama : 'Resep Obat').' | SehatKu')
@section('content')
<section class="jelajah">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / Resep Obat{{ $kategori ? ' · '.$semuaKategori[$kategori]->nama : '' }}</div>

  @include('partials.jelajah-cari', [
    'kicker' => 'Informasi obat umum',
    'judul' => 'Resep Obat',
    'deskripsi' => 'Kenali obat yang umum dipakai untuk keluhan ringan, beserta hal yang perlu diperhatikan. Ini bukan pengganti anjuran dokter atau apoteker.',
    'aksi' => route('obat.index'),
    'placeholder' => 'Cari nama obat atau keluhan, misalnya demam, maag, atau alergi',
    'q' => $q,
    'kategori' => $kategori,
  ])

  <div class="jelajah-chips" role="list" aria-label="Kategori obat">
    <a class="chip {{ $kategori ? '' : 'on' }}" href="{{ route('obat.index', array_filter(['q' => $q])) }}">Semua <span class="n">{{ $total }}</span></a>
    @foreach($semuaKategori as $k => $kat)
      <a class="chip {{ $kategori === $k ? 'on' : '' }}" href="{{ route('obat.index', array_filter(['q' => $q, 'kategori' => $k])) }}">@if($kat->gambar)<span class="chip-foto"><img src="{{ url('media/'.$kat->gambar) }}" alt="" loading="lazy" style="object-position:{{ $kat->gambar_fokus_x }}% {{ $kat->gambar_fokus_y }}%;transform:scale({{ $kat->gambar_zoom / 100 }})"></span>@else @include('partials.icon', ['n' => $kat->ikonNama()]) @endif {{ $kat->nama }} <span class="n">{{ $kat->obat_count }}</span></a>
    @endforeach
  </div>

  <div class="warn" style="margin-bottom:18px">Halaman ini berisi informasi umum, bukan resep atau anjuran pengobatan pribadi. Dosis dan aturan pakai mengikuti kemasan atau anjuran dokter/apoteker.</div>

  <div class="jelajah-meta">
    <span>{{ $obat->count() }} obat{{ $q !== '' ? ' untuk "'.$q.'"' : '' }}</span>
    @if($q !== '' || $kategori)<a href="{{ route('obat.index') }}">Hapus filter</a>@endif
  </div>

  @if($obat->isEmpty())
    <div class="card jelajah-kosong">
      <span class="jelajah-kosong-ico">@include('partials.icon', ['n' => 'search'])</span>
      <h3>Belum ada obat yang cocok</h3>
      <p>Coba nama keluhan lain, misalnya "demam" atau "perih ulu hati". Anda juga bisa menghapus filter kategori.</p>
      <a class="btn btn-ghost btn-sm" href="{{ route('obat.index') }}">Lihat semua obat</a>
    </div>
  @else
  <div class="grid art">
    @foreach($obat as $o)
    <a class="card jelajah-kartu" href="{{ route('obat.show', $o) }}">
      @include('partials.thumb-obat', ['m' => $o])
      <div class="b">
        <span class="tag">{{ $o->namaKategori() }}</span>
        <h3>{{ $o->nama }}</h3>
        <div class="rev meta-line">{{ $o->jenis }}</div>
        <div class="rev line-clamp" style="margin-top:6px">{{ $o->untuk }}</div>
      </div>
    </a>
    @endforeach
  </div>
  @endif
</section>
@endsection
