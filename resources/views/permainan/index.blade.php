@extends('layouts.app')
@section('title', 'Games Kesehatan | SehatKu')
@section('content')
<section class="jelajah">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / Games Kesehatan</div>

  <div class="jelajah-hero">
    <div class="jelajah-hero-teks">
      <span class="jelajah-kicker">Belajar sambil bermain</span>
      <h2>Games Kesehatan</h2>
      <p>Uji pengetahuan kesehatan Anda lewat permainan singkat. Setiap jawaban disertai penjelasan, jadi Anda ikut belajar dari yang benar.</p>
    </div>
  </div>

  <div class="game-hub">
    <a class="card game-kartu" href="{{ route('permainan.kuis') }}">
      <span class="game-ico" style="--c:#0C8A7C">@include('partials.icon', ['n' => 'shieldcheck'])</span>
      <span class="game-tipe">Kuis pilihan ganda</span>
      <h3>Kuis Kesehatan</h3>
      <p>Pilih satu jawaban dari empat pilihan. Ada penjelasan singkat setelah setiap soal.</p>
      <span class="game-meta">{{ $jumlahKuis }} soal</span>
      <span class="game-mulai">Mulai bermain @include('partials.icon', ['n' => 'play'])</span>
    </a>

    <a class="card game-kartu" href="{{ route('permainan.tts') }}">
      <span class="game-ico" style="--c:#7B61FF">@include('partials.icon', ['n' => 'grid'])</span>
      <span class="game-tipe">Teka-teki silang</span>
      <h3>Teka-Teki Silang</h3>
      <p>Isi kotak sesuai petunjuk. Huruf yang berpotongan harus sama untuk kata mendatar dan menurun.</p>
      <span class="game-meta">{{ $jumlahTts }} petunjuk</span>
      <span class="game-mulai">Mulai bermain @include('partials.icon', ['n' => 'play'])</span>
    </a>

    <a class="card game-kartu" href="{{ route('permainan.cocokkan') }}">
      <span class="game-ico" style="--c:#E5548C">@include('partials.icon', ['n' => 'heart'])</span>
      <span class="game-tipe">Matching cards</span>
      <h3>Cocokkan Kartu</h3>
      <p>Buka dua kartu dan cari pasangan istilah dengan artinya. Latih ingatan sambil mengenal istilah kesehatan.</p>
      <span class="game-meta">{{ $jumlahPasangan }} pasangan</span>
      <span class="game-mulai">Mulai bermain @include('partials.icon', ['n' => 'play'])</span>
    </a>
  </div>

  <p class="rev game-catatan">Permainan ini untuk belajar. Hasilnya bukan diagnosis dan tidak menggantikan pemeriksaan tenaga medis.</p>
</section>
@endsection
