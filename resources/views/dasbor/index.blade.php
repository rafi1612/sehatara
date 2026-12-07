@extends('layouts.app')
@section('title', 'Dasbor saya | SehatKu')
@section('content')
<section class="wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <span>Dasbor saya</span></div>
  <div class="sh"><h2>Halo, {{ $user->name }}</h2></div>
  <p class="rev" style="margin:-6px 0 18px">Ini ruang pribadi Anda di SehatKu. Kelola akun dan lanjutkan membaca dari sini.</p>

  <div class="dash-grid">
    <a class="card dash-card" href="{{ route('profil') }}">
      <b>Profil saya</b>
      <span class="rev">Ubah nama, email, foto, dan kata sandi.</span>
    </a>
    <a class="card dash-card" href="{{ route('gejala.index') }}">
      <b>Cek gejala</b>
      <span class="rev">Lihat kemungkinan kondisi yang berkaitan dengan keluhan Anda.</span>
    </a>
    <a class="card dash-card" href="{{ route('riwayat.index') }}">
      <b>Riwayat cek kesehatan</b>
      <span class="rev">Lihat hasil yang sudah Anda simpan dan unduh sebagai PDF.</span>
    </a>
    <a class="card dash-card" href="{{ route('video.index') }}">
      <b>Video edukasi</b>
      <span class="rev">Tonton penjelasan singkat tentang kesehatan sesuai usia.</span>
    </a>
    <a class="card dash-card" href="{{ route('artikel.index') }}">
      <b>Baca artikel</b>
      <span class="rev">Panduan kesehatan untuk anak, dewasa, dan lansia.</span>
    </a>
    <a class="card dash-card" href="{{ route('saran.index') }}">
      <b>Saran olahraga & obat</b>
      <span class="rev">Saran umum yang bisa Anda sesuaikan.</span>
    </a>
    @if($user->isAdmin())
      <a class="card dash-card dash-admin" href="{{ route('admin.dashboard') }}">
        <b>Panel admin</b>
        <span class="rev">Kelola artikel, makanan sehat, resep obat, tim medis, dan pengguna.</span>
      </a>
    @endif
  </div>

  <div class="card" style="margin-top:18px">
    <div class="dash-info">
      <div><span class="rev">Email</span><b>{{ $user->email }}</b></div>
      <div><span class="rev">Peran</span><b>{{ $user->isAdmin() ? 'Administrator' : 'Pengguna' }}</b></div>
      <div><span class="rev">Bergabung</span><b>{{ $user->created_at->translatedFormat('d F Y') }}</b></div>
    </div>
  </div>
</section>
@endsection
