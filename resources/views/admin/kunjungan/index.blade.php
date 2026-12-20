@extends('layouts.admin')
@section('title', 'Kunjungan situs')
@section('page_title', 'Kunjungan situs')
@section('content')
@php
  $labelPeran = fn (string $p) => $p === 'tamu' ? 'Tamu' : (\App\Models\User::PERAN[$p] ?? $p);
@endphp

<div class="card" style="margin-bottom:16px">
  <p class="rev">Setiap halaman yang dibuka di situs dicatat: pengguna atau tamu, alamat IP, halaman, dan waktu. Jika pengguna menghapus akunnya, catatan kunjungannya tetap ada dan kolom pengguna menjadi kosong.</p>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-top:12px">
    <div><b>{{ number_format($ringkas['hari_ini']) }}</b><br><small class="rev">Kunjungan hari ini</small></div>
    <div><b>{{ number_format($ringkas['ip_hari_ini']) }}</b><br><small class="rev">IP unik hari ini</small></div>
    <div><b>{{ number_format($ringkas['pengguna_hari_ini']) }}</b><br><small class="rev">Pengguna masuk hari ini</small></div>
  </div>
</div>

<div class="card" style="margin-bottom:16px">
  <form method="GET" action="{{ route('admin.kunjungan.index') }}" class="stack">
    <div class="field" style="margin:0"><label for="f_ip">Alamat IP</label><input id="f_ip" name="ip" value="{{ $filter['ip'] ?? '' }}" maxlength="45" placeholder="contoh: 114.122.1"></div>
    <div class="field" style="margin:0"><label for="f_pengguna">Nama atau email pengguna</label><input id="f_pengguna" name="pengguna" value="{{ $filter['pengguna'] ?? '' }}" maxlength="120"></div>
    <div class="field" style="margin:0"><label for="f_tanggal">Tanggal</label><input id="f_tanggal" type="date" name="tanggal" value="{{ $filter['tanggal'] ?? '' }}"></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap"><button class="btn" type="submit">Terapkan filter</button><a class="btn btn-ghost" href="{{ route('admin.kunjungan.index') }}">Reset</a></div>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Waktu</th><th>Alamat IP</th><th>Pengguna</th><th>Halaman</th><th>Metode</th><th>Perangkat</th></tr></thead>
      <tbody>
        @forelse($kunjungan as $k)
          <tr>
            <td style="white-space:nowrap">{{ $k->dikunjungi_at->translatedFormat('d M Y, H:i:s') }}</td>
            <td><a class="link" href="{{ route('admin.kunjungan.index', ['ip' => $k->ip_address]) }}">{{ $k->ip_address }}</a></td>
            <td>
              @if($k->user)
                <a class="link" href="{{ route('admin.kunjungan.index', ['pengguna' => $k->user->email]) }}">{{ $k->user->name }}</a><br><small class="rev">{{ $k->user->email }} · {{ $labelPeran($k->peran) }}</small>
              @elseif($k->peran === 'tamu')
                <span class="badge">Tamu</span>
              @else
                <span class="badge">Akun sudah dihapus</span><br><small class="rev">Peran asal: {{ $labelPeran($k->peran) }}</small>
              @endif
            </td>
            <td><code>{{ $k->path }}</code>@if($k->nama_rute)<br><small class="rev">{{ $k->nama_rute }}</small>@endif</td>
            <td>{{ $k->metode }}</td>
            <td><small class="rev">{{ \Illuminate\Support\Str::limit($k->user_agent ?? '-', 60) }}</small></td>
          </tr>
        @empty
          <tr><td colspan="6">Belum ada kunjungan yang cocok dengan filter.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @include('partials.paginasi', ['paginator' => $kunjungan])
</div>
@endsection
