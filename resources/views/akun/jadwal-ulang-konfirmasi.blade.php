@extends('layouts.app')
@section('title', 'Konfirmasi Jadwal Baru | SehatKu')
@section('content')
<section class="fitur">
  <div class="crumb"><a href="{{ route('akun.index') }}">Akun saya</a> / <a href="{{ route('akun.jadwal-ulang', $k) }}">Jadwal ulang</a> / Konfirmasi</div>
  <h1 class="title">Konfirmasi jadwal baru</h1>

  <article class="card" style="margin-top:14px">
    <p class="rev">Konsultasi sebelumnya</p>
    <p><strong>{{ $k->kode }}</strong> · {{ $k->doctor->nama }} · dibatalkan</p>
    <hr style="border:0;border-top:1px solid var(--line);margin:16px 0">
    <p class="rev">Jadwal baru</p>
    <h2 class="sub" style="margin-top:4px">{{ $dokter->nama }}</h2>
    <p>{{ $tanggal->translatedFormat('l, d F Y') }} · pukul {{ $jam }}–{{ $selesai }}</p>

    <form method="POST" action="{{ route('akun.jadwal-ulang.simpan', $k) }}" class="stack" style="margin-top:16px">
      @csrf
      <input type="hidden" name="doctor" value="{{ $dokter->id }}">
      <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
      <input type="hidden" name="jam" value="{{ $jam }}">
      <p class="rev">Dengan menekan tombol di bawah, Anda menyetujui jadwal baru ini. Jadwal sebelumnya akan ditandai sebagai dijadwalkan ulang.</p>
      <div class="inline-aksi">
        <button class="btn" type="submit">Konfirmasi jadwal baru</button>
        <a class="btn btn-ghost" href="{{ route('akun.jadwal-ulang', $k) }}">Pilih lagi</a>
      </div>
    </form>
  </article>
</section>
@endsection
