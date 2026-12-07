@extends('layouts.auth')
@section('title', 'Daftar Pasien')
@section('content')
@php
  $err = fn (string $k) => $errors->first($k);
  $kelas = fn (string $k) => $errors->has($k) ? ' class="is-invalid" aria-invalid="true"' : '';
@endphp
<div class="auth-shell">
  <aside class="auth-aside">
    <span class="auth-tag">Akun pasien baru</span>
    <h2>Daftar gratis</h2>
    <p>Lengkapi data diri sekali saja. Data ini mempercepat pemesanan konsultasi dan check-in di klinik.</p>
    <ul class="auth-benefits">
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'stethoscope'])</span><span>Pesan jadwal dokter tanpa menunggu konfirmasi manual</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'clock'])</span><span>Check-in dengan QR Code dan pantau nomor antrean</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'file'])</span><span>Simpan resep resmi dan kirim ke apotek</span></li>
    </ul>
  </aside>
  <section class="auth-main">
    <form class="card auth-card" style="max-width:560px" method="POST" action="{{ route('daftar.post') }}">
      @csrf
      <span class="auth-badge">Akun pasien</span>
      <h1 class="auth-title">Buat akun pasien</h1>
      <p class="auth-sub">Sudah punya akun? <a class="link" href="{{ route('masuk') }}">Masuk sebagai pasien</a></p>

      <div class="field">
        <label for="name">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name"{!! $kelas('name') !!}>
        @if($err('name'))<p class="field-err">{{ $err('name') }}</p>@endif
      </div>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150" inputmode="email" autocomplete="email"{!! $kelas('email') !!}>
        @if($err('email'))<p class="field-err">{{ $err('email') }}</p>@endif
      </div>

      <div class="form-grid">
        <div class="field">
          <label for="tanggal_lahir">Tanggal lahir</label>
          <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required max="{{ today()->subDay()->format('Y-m-d') }}" min="1900-01-02" autocomplete="bday"{!! $kelas('tanggal_lahir') !!}>
          @if($err('tanggal_lahir'))<p class="field-err">{{ $err('tanggal_lahir') }}</p>@endif
        </div>
        <div class="field">
          <label for="jenis_kelamin">Jenis kelamin</label>
          <select id="jenis_kelamin" name="jenis_kelamin" required{!! $kelas('jenis_kelamin') !!}>
            <option value="" disabled @selected(! old('jenis_kelamin'))>Pilih</option>
            @foreach(\App\Models\User::JENIS_KELAMIN as $kode => $nama)
              <option value="{{ $kode }}" @selected(old('jenis_kelamin') === $kode)>{{ $nama }}</option>
            @endforeach
          </select>
          @if($err('jenis_kelamin'))<p class="field-err">{{ $err('jenis_kelamin') }}</p>@endif
        </div>
      </div>

      <div class="form-grid">
        <div class="field">
          <label for="telepon">Nomor HP (opsional)</label>
          <input id="telepon" name="telepon" value="{{ old('telepon') }}" maxlength="20" inputmode="tel" autocomplete="tel" placeholder="081234567890"{!! $kelas('telepon') !!}>
          @if($err('telepon'))<p class="field-err">{{ $err('telepon') }}</p>@endif
        </div>
        <div class="field">
          <label for="kota">Kota (opsional)</label>
          <input id="kota" name="kota" value="{{ old('kota') }}" maxlength="100" autocomplete="address-level2"{!! $kelas('kota') !!}>
          @if($err('kota'))<p class="field-err">{{ $err('kota') }}</p>@endif
        </div>
      </div>

      <div class="form-grid">
        <div class="field">
          <label for="password">Kata sandi</label>
          <input id="password" type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" autocomplete="new-password"{!! $kelas('password') !!}>
          @if($err('password'))<p class="field-err">{{ $err('password') }}</p>@endif
        </div>
        <div class="field">
          <label for="password_confirmation">Ulangi kata sandi</label>
          <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ketik ulang kata sandi" autocomplete="new-password">
        </div>
      </div>

      <label class="check"><input type="checkbox" name="setuju" value="1" required @checked(old('setuju'))> Saya menyetujui data saya dipakai untuk layanan konsultasi, antrean, dan resep di SehatKu.</label>
      @if($err('setuju'))<p class="field-err" style="margin-top:0">{{ $err('setuju') }}</p>@endif

      <button class="btn btn-block auth-submit" type="submit">Daftar sebagai pasien</button>
        <div class="auth-sep" role="separator"><span>atau</span></div>
        <a class="btn-google" href="{{ route('masuk.google') }}">
          <svg viewBox="0 0 48 48" aria-hidden="true" focusable="false" width="20" height="20">
            <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9 3.5l6.7-6.7C35.6 2.4 30.2 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.8 6.1C12.3 13.5 17.7 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.5 5.8c4.4-4 7-10 7-17.5z"/>
            <path fill="#FBBC05" d="M10.4 28.7c-.5-1.4-.8-2.9-.8-4.7s.3-3.3.8-4.7l-7.8-6.1C.9 16.5 0 20.1 0 24s.9 7.5 2.6 10.8l7.8-6.1z"/>
            <path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.5-5.8c-2.1 1.4-4.8 2.3-8.4 2.3-6.3 0-11.7-4.2-13.6-9.9l-7.8 6.1C6.5 42.6 14.6 48 24 48z"/>
          </svg>
          <span>Daftar dengan Google</span>
        </a>
        <p class="rev auth-catatan-google">Akun langsung dibuat. Data diri bisa dilengkapi kapan saja di Profil Saya.</p>
    </form>
  </section>
</div>
@endsection
