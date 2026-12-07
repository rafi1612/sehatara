@extends('layouts.app')
@section('title', 'Jadwal Ulang | SehatKu')
@section('content')
<section class="fitur">
  <div class="crumb"><a href="{{ route('akun.index') }}">Akun saya</a> / <a href="{{ route('akun.konsultasi', $k) }}">{{ $k->kode }}</a> / Jadwal ulang</div>
  <h1 class="title">Pilih jadwal ulang</h1>
  <p class="lead">
    Konsultasi {{ $k->kode }} dengan {{ $k->doctor->nama }} dibatalkan{{ $k->alasan_batal ? ': '.$k->alasan_batal : '' }}.
    Pilih jadwal baru atau dokter lain. Jadwal baru belum ditetapkan sebelum Anda mengonfirmasinya.
  </p>

  @if($pilihan['rekomendasi'])
    @include('akun._jadwal-kartu', ['item' => $pilihan['rekomendasi'], 'k' => $k, 'label' => 'Disarankan dokter'])
  @endif

  @if($pilihan['sama'])
    <h2 class="sub" style="margin-top:22px">Dokter yang sama, tanggal lain</h2>
    @include('akun._jadwal-kartu', ['item' => $pilihan['sama'], 'k' => $k, 'label' => 'Dokter awal'])
  @endif

  @if($pilihan['sebidang']->isNotEmpty())
    <h2 class="sub" style="margin-top:22px">Dokter lain di bidang yang sama</h2>
    @foreach($pilihan['sebidang'] as $item)
      @include('akun._jadwal-kartu', ['item' => $item, 'k' => $k, 'label' => null])
    @endforeach
  @endif

  @if($pilihan['tampil_lain'])
    <h2 class="sub" style="margin-top:22px">Bidang lain</h2>
    @forelse($pilihan['lain'] as $item)
      @include('akun._jadwal-kartu', ['item' => $item, 'k' => $k, 'label' => null])
    @empty
      <p class="rev" style="margin-top:10px">Belum ada dokter di bidang lain dengan jadwal kosong dalam 14 hari ke depan.</p>
    @endforelse
  @endif

  @if(! $pilihan['rekomendasi'] && ! $pilihan['sama'] && $pilihan['sebidang']->isEmpty() && ! $pilihan['tampil_lain'])
    <div class="card" style="margin-top:14px">
      <p class="rev">Belum ada jadwal kosong dalam 14 hari ke depan untuk dokter di bidang ini. Coba lagi nanti.</p>
    </div>
  @endif
</section>
@endsection
