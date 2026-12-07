@extends('layouts.app')
@section('title', 'Pilih jadwal check-in | SehatKu')
@section('content')
<section class="fitur">
  <div class="crumb"><a href="{{ route('akun.index') }}">Akun saya</a> / Check-in</div>
  <h1 class="title">Pilih jadwal check-in</h1>
  <p class="lead">Anda memiliki lebih dari satu janji hari ini. Pilih jadwal yang ingin di-check-in.</p>

  @foreach($janji as $k)
    <article class="card" style="margin-top:14px">
      <div class="konsul-head">
        <strong>{{ $k->doctor->nama }}</strong>
        <code>{{ $k->kode }}</code>
      </div>
      <p class="rev">{{ $k->doctor->namaBidang() }} · {{ $k->jamMulai() }}–{{ $k->jamSelesai() }}</p>
      <form method="POST" action="{{ route('checkin.mandiri.simpan', $token) }}" style="margin-top:10px" @if($geofence) data-geo @endif>
        @csrf
        <input type="hidden" name="konsultasi" value="{{ $k->id }}">
        <input type="hidden" name="lat" value="">
        <input type="hidden" name="lng" value="">
        <button class="btn btn-sm" type="submit">Check-in jadwal ini</button>
      </form>
    </article>
  @endforeach
</section>
@include('checkin._geo')
@endsection
