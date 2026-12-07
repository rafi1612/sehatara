@extends('layouts.staf')
@section('title', 'Antrean Pasien')
@section('page_title', 'Antrean pasien')
@section('content')
@php
  $label = $hariIniSaja ? 'hari ini' : ($hari->isTomorrow() ? 'besok' : ($hari->isPast() ? 'tanggal yang sudah lewat' : 'tanggal mendatang'));
@endphp
<p class="rev">Halo, {{ $dokter->nama }}. Menampilkan antrean <strong>{{ $label }}</strong>, {{ $hari->translatedFormat('l, d F Y') }}.</p>

@unless($dokter->menerima_janji)
  <div class="callout warn">
    <span class="ci">@include('partials.icon', ['n' => 'alert'])</span>
    <div><strong>Pemesanan baru sedang dijeda.</strong>Pasien tidak melihat jam kosong Anda. <a href="{{ route('dokter.jadwal') }}">Buka kembali di Jadwal praktik</a>.</div>
  </div>
@endunless

<div class="card" style="margin-top:14px">
  <h3 class="sub" style="margin-top:0">Pilih tanggal</h3>
  <p class="rev" style="margin:4px 0 12px">Janji yang dipesan untuk hari lain tampil di tanggalnya. Angka pada kotak adalah jumlah janji aktif di tanggal itu.</p>
  <div class="hari-strip">
    @foreach($pekan as $h)
      <a class="hari-chip {{ $hari->isSameDay($h['tanggal']) ? 'aktif' : '' }} {{ $h['jumlah'] ? 'ada' : '' }}" href="{{ route('dokter.index', $h['tanggal']->isToday() ? [] : ['tanggal' => $h['tanggal']->format('Y-m-d')]) }}">
        <small>{{ $h['tanggal']->isToday() ? 'Hari ini' : ($h['tanggal']->isTomorrow() ? 'Besok' : $h['tanggal']->translatedFormat('D')) }}</small>
        <strong>{{ $h['tanggal']->translatedFormat('d M') }}</strong>
        <span class="hari-jml">{{ $h['jumlah'] }} janji</span>
      </a>
    @endforeach
  </div>
  <form method="GET" action="{{ route('dokter.index') }}" class="hari-cari">
    <label for="tanggal" class="rev">Atau pilih tanggal lain</label>
    <input id="tanggal" type="date" name="tanggal" value="{{ $hari->format('Y-m-d') }}" required>
    <button class="btn btn-ghost btn-sm" type="submit">Tampilkan</button>
    @unless($hariIniSaja)<a class="link" href="{{ route('dokter.index') }}">Kembali ke hari ini</a>@endunless
  </form>
</div>

<div class="card" style="margin-top:14px">
  <h3 class="sub" style="margin-top:0">Alur pelayanan pasien</h3>
  <p class="rev" style="margin:4px 0 14px">Angka di setiap langkah adalah jumlah pasien pada {{ $hari->translatedFormat('d M Y') }} yang berada di langkah itu.</p>
  @include('partials.alur-konsultasi', ['jumlah' => $ringkasan])
</div>

<div class="card" style="margin-top:14px">
  <h3 class="sub" style="margin-top:0">Daftar pasien, {{ $hari->translatedFormat('l, d F Y') }}</h3>
  @if($hariIniSaja)
    <p class="rev" style="margin:4px 0 12px">
      Klik tombol status pada kolom <strong>Status</strong> untuk memajukan pasien satu langkah:
      <strong>Terjadwal</strong> → <strong>Sudah check-in</strong> → <strong>Sedang konsultasi</strong> → <strong>Selesai</strong>.
      Hanya satu pasien yang bisa berstatus <em>Sedang konsultasi</em> pada satu waktu.
    </p>
  @else
    <div class="callout tip" style="margin:8px 0 12px">
      <span class="ci">@include('partials.icon', ['n' => 'alert'])</span>
      <div><strong>Hanya dilihat, belum bisa diproses.</strong>Status pasien baru bisa diubah pada hari konsultasinya. Buka tanggal ini lagi saat harinya tiba.</div>
    </div>
  @endif
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Jam</th><th>Pasien</th><th>Antrean</th><th>Status</th><th>Detail</th></tr></thead>
      <tbody>
        @forelse($hariIni as $k)
          @php
            $aksi = [
              'terjadwal' => ['Check-in pasien', 'Pasien sudah tiba di klinik'],
              'check_in' => ['Mulai konsultasi', 'Pasien masuk ke ruang periksa'],
              'dalam_konsultasi' => ['Selesaikan konsultasi', 'Pemeriksaan sudah selesai'],
            ][$k->status] ?? null;
          @endphp
          <tr class="baris-{{ $k->status }}">
            <td><strong>{{ $k->jamMulai() }}</strong><br><small class="rev">s.d. {{ $k->jamSelesai() }}</small></td>
            <td>{{ $k->user?->name ?? 'Akun dihapus' }}<br><small class="rev">{{ $k->kode }}</small>@if($k->keluhan)<br><small class="rev">Keluhan: {{ \Illuminate\Support\Str::limit($k->keluhan, 60) }}</small>@endif</td>
            <td>
              @if($k->antrean)
                <span class="badge badge-admin">{{ $k->antrean->label }}</span>
              @elseif($k->status === 'terjadwal')
                <small class="rev">Belum check-in</small>
              @else
                <small class="rev">—</small>
              @endif
            </td>
            <td>
              @if($aksi && $hariIniSaja)
                <form method="POST" action="{{ route('dokter.majukan', $k) }}"
                      onsubmit="return confirm('Ubah status {{ e($k->user?->name) }} dari {{ $k->statusLabel() }} menjadi berikutnya ({{ $aksi[0] }})?')">
                  @csrf
                  <button type="submit" class="status-badge status-btn s-{{ $k->status }}">{{ $k->statusLabel() }} &rsaquo;</button>
                </form>
                <small class="rev status-hint">Klik untuk: {{ $aksi[0] }}</small>
              @else
                <span class="status-badge s-{{ $k->status }}">{{ $k->statusLabel() }}</span>
                <small class="rev status-hint">
                  @if($k->status === 'selesai') Sudah selesai
                  @elseif($k->status === 'tidak_hadir') Tidak hadir, tidak bisa diubah
                  @else Bisa diproses pada hari konsultasi
                  @endif
                </small>
              @endif
            </td>
            <td><a class="link" href="{{ route('dokter.konsultasi', $k) }}">Buka detail</a></td>
          </tr>
        @empty
          <tr><td colspan="5">Tidak ada konsultasi pada {{ $hari->translatedFormat('d F Y') }}. Pilih tanggal lain di atas.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
