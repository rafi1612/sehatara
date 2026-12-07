@extends('layouts.app')
@section('title', 'Check-in | SehatKu')
@section('content')
<section class="fitur">
  <div class="crumb"><a href="{{ route('akun.index') }}">Akun saya</a> / Check-in</div>
  <h1 class="title">Check-in konsultasi</h1>
  <p class="lead">Kami memerlukan lokasi Anda untuk memastikan Anda berada di klinik. Izinkan akses lokasi pada browser.</p>

  <form method="POST" action="{{ route('checkin.mandiri.simpan', $token) }}" class="card" style="margin-top:14px" data-geo>
    @csrf
    <input type="hidden" name="konsultasi" value="{{ $k->id }}">
    <input type="hidden" name="lat" value="">
    <input type="hidden" name="lng" value="">
    <p><strong>{{ $k->doctor->nama }}</strong> · {{ $k->doctor->namaBidang() }}</p>
    <p class="rev">Jadwal pukul {{ $k->jamMulai() }}–{{ $k->jamSelesai() }}</p>
    <div style="margin-top:14px">
      <button class="btn" type="submit">Check-in sekarang</button>
    </div>
  </form>
</section>
@include('checkin._geo')
<script>
  // Lokasi diambil otomatis. Bila pasien menolak izin, formulir tetap dikirim dan pesan galat ditampilkan.
  document.querySelector('form[data-geo]').requestSubmit();
</script>
@endsection
