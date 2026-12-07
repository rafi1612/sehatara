@extends('layouts.auth')
@section('title', 'Masuk Pasien')
@section('content')
@php
  $errEmail = $errors->first('email');
  $errGoogle = $errors->first('google');
@endphp
<div class="auth-shell">
  <aside class="auth-aside">
    <span class="auth-tag">Khusus pasien</span>
    <h2>Masuk untuk konsultasi dan antrean</h2>
    <p>Pesan jadwal dokter, pantau nomor antrean, dan lihat resep Anda di satu tempat.</p>
    <ul class="auth-benefits">
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'stethoscope'])</span><span>Pesan jadwal konsultasi dengan dokter</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'clock'])</span><span>Check-in dengan QR dan pantau nomor antrean</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'pill'])</span><span>Bayar tagihan obat dan lihat resep Anda</span></li>
    </ul>
  </aside>
  <section class="auth-main">
    <form class="card auth-card" method="POST" action="{{ route('masuk.post') }}">
      @csrf
      <span class="auth-badge">Akun pasien</span>
      <h1 class="auth-title">Masuk sebagai pasien</h1>
      <p class="auth-sub">Belum punya akun? <a class="link" href="{{ route('daftar') }}">Daftar sekarang</a></p>

      @if($errGoogle)
        <div class="alert-box auth-alert" role="alert">{{ $errGoogle }}</div>
      @endif

      <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" inputmode="email"
          @if($errEmail) class="is-invalid" aria-invalid="true" aria-describedby="email-err" @endif>
        @if($errEmail)<p class="field-err" id="email-err">{{ $errEmail }}</p>@endif
      </div>
      <div class="field">
        <label for="password">Kata sandi</label>
        <div class="pw-wrap">
          <input id="password" type="password" name="password" required autocomplete="current-password">
          <button type="button" class="pw-toggle" data-target="password" aria-label="Tampilkan kata sandi">Tampilkan</button>
        </div>
      </div>

      <div class="auth-baris">
        <label class="check"><input type="checkbox" name="ingat" value="1" @checked(old('ingat'))> Ingat saya di perangkat ini</label>
        <a class="link auth-lupa" href="{{ route('sandi.lupa') }}">Lupa kata sandi?</a>
      </div>

      <button class="btn btn-block auth-submit" type="submit">Masuk sebagai pasien</button>

      <div class="auth-sep" role="separator"><span>atau</span></div>
      <a class="btn-google" href="{{ route('masuk.google') }}">
        <svg viewBox="0 0 48 48" aria-hidden="true" focusable="false" width="20" height="20">
          <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9 3.5l6.7-6.7C35.6 2.4 30.2 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.8 6.1C12.3 13.5 17.7 9.5 24 9.5z"/>
          <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.5 5.8c4.4-4 7-10 7-17.5z"/>
          <path fill="#FBBC05" d="M10.4 28.7c-.5-1.4-.8-2.9-.8-4.7s.3-3.3.8-4.7l-7.8-6.1C.9 16.5 0 20.1 0 24s.9 7.5 2.6 10.8l7.8-6.1z"/>
          <path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.5-5.8c-2.1 1.4-4.8 2.3-8.4 2.3-6.3 0-11.7-4.2-13.6-9.9l-7.8 6.1C6.5 42.6 14.6 48 24 48z"/>
        </svg>
        <span>Masuk dengan Google</span>
      </a>
    </form>
  </section>
</div>
@endsection
