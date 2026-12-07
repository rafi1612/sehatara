@extends('layouts.app')
@section('title', 'Semua jadwal '.$dokter->nama.' | SehatKu')
@section('content')
<section class="fitur">
  <div class="crumb"><a href="{{ route('akun.index') }}">Akun saya</a> / <a href="{{ route('akun.jadwal-ulang', $k) }}">Jadwal ulang</a> / {{ $dokter->nama }}</div>
  <h1 class="title">Semua jadwal {{ $dokter->nama }}</h1>
  <p class="lead">{{ $dokter->namaBidang() }} · pilih tanggal, lalu pilih jam kosong. Anda akan melihat ringkasan sebelum jadwal disimpan.</p>

  <div class="tgl-strip">
    @foreach($hari as $h)
      <a href="{{ route('akun.jadwal-ulang.dokter', ['konsultasi' => $k, 'doctor' => $dokter->id, 'tanggal' => $h['tanggal']->format('Y-m-d')]) }}"
         class="tgl {{ $h['tanggal']->isSameDay($tanggal) ? 'on' : '' }} {{ $h['kosong'] ? '' : 'habis' }}">
        <span class="hr">{{ $h['tanggal']->translatedFormat('D') }}</span>
        <b>{{ $h['tanggal']->format('d') }}</b>
        <span class="bln">{{ $h['tanggal']->translatedFormat('M') }}</span>
        <em>{{ $h['kosong'] ? $h['kosong'].' slot' : 'Penuh' }}</em>
      </a>
    @endforeach
  </div>

  <h2 class="sub">Jam kosong pada {{ $tanggal->translatedFormat('l, d F Y') }}</h2>
  <div class="card">
    @if(empty($slot))
      <p class="rev">Tidak ada jam kosong pada tanggal ini. Pilih tanggal lain.</p>
    @else
      <div class="slot-grid">
        @foreach($slot as $s)
          <a class="slot-opsi"
             href="{{ route('akun.jadwal-ulang.konfirmasi', ['konsultasi' => $k, 'doctor' => $dokter->id, 'tanggal' => $tanggal->format('Y-m-d'), 'jam' => $s['jam']]) }}">
            <span>{{ $s['jam'] }}</span>
            <small>s.d. {{ $s['selesai'] }}</small>
          </a>
        @endforeach
      </div>
    @endif
  </div>

  <p style="margin-top:14px"><a class="link" href="{{ route('akun.jadwal-ulang', $k) }}">← Kembali ke pilihan dokter</a></p>
</section>
@endsection
