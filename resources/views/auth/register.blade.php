@extends('layouts.auth')
@section('title', 'Daftar | SehatKu')
@section('content')
@php
  $errNama = $errors->first('name');
  $errEmail = $errors->first('email');
  $errSandi = $errors->first('password');
@endphp
<div class="auth-shell">
  <aside class="auth-aside">
    <span class="auth-tag">Daftar gratis</span>
    <h2>Buat akun dalam satu menit</h2>
    <p>Cukup nama, email, dan kata sandi. Setelah itu Anda langsung masuk ke dasbor pribadi.</p>
    <ul class="auth-benefits">
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'home'])</span><span>Dasbor pribadi dengan ringkasan akun dan pintasan fitur</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'user'])</span><span>Profil dengan nama, email, dan foto yang bisa Anda ubah</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'shieldcheck'])</span><span>Kata sandi disimpan terenkripsi, bukan dalam teks biasa</span></li>
    </ul>
    <p class="auth-aside-foot">Tanpa akun pun Anda tetap bisa membaca semua artikel, resep, dan panduan obat.</p>
  </aside>

  <section class="auth-main">
    <form class="card auth-card" method="POST" action="{{ route('register.post') }}" id="formDaftar">
      @csrf
      <span class="auth-badge">Pengguna baru</span>
      <h1 class="auth-title">Buat akun SehatKu</h1>
      <p class="auth-sub">Sudah punya akun? <a class="link" href="{{ route('masuk') }}">Masuk</a></p>

      <div class="field">
        <label for="name">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" autofocus
          @if($errNama) class="is-invalid" aria-invalid="true" aria-describedby="name-err" @endif>
        @if($errNama)<p class="field-err" id="name-err">{{ $errNama }}</p>@endif
      </div>

      <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email" inputmode="email"
          @if($errEmail) class="is-invalid" aria-invalid="true" aria-describedby="email-err" @endif>
        @if($errEmail)<p class="field-err" id="email-err">{{ $errEmail }}</p>@endif
      </div>

      <div class="field">
        <label for="password">Kata sandi</label>
        <div class="pw-wrap">
          <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
            @if($errSandi) class="is-invalid" aria-invalid="true" aria-describedby="password-err" @endif>
          <button type="button" class="pw-toggle" data-target="password" aria-label="Tampilkan kata sandi">Tampilkan</button>
        </div>
        @if($errSandi)<p class="field-err" id="password-err">{{ $errSandi }}</p>@endif
        <ul class="pw-cek" aria-live="polite">
          <li data-cek="panjang">Minimal 8 karakter</li>
          <li data-cek="cocok">Konfirmasi kata sandi sama</li>
        </ul>
      </div>

      <div class="field">
        <label for="password_confirmation">Ulangi kata sandi</label>
        <div class="pw-wrap">
          <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
          <button type="button" class="pw-toggle" data-target="password_confirmation" aria-label="Tampilkan kata sandi">Tampilkan</button>
        </div>
      </div>

      <button class="btn btn-block auth-submit" type="submit">Daftar sekarang</button>
      <p class="auth-note">Dengan mendaftar, data Anda hanya dipakai untuk login dan pengelolaan profil.</p>
    </form>
  </section>
</div>
@endsection

@push('scripts')
<script>
(function(){
  var pw=document.getElementById('password'), ulang=document.getElementById('password_confirmation');
  var panjang=document.querySelector('[data-cek="panjang"]'), cocok=document.querySelector('[data-cek="cocok"]');
  function cek(){
    panjang.classList.toggle('ok', pw.value.length>=8);
    cocok.classList.toggle('ok', ulang.value.length>0 && ulang.value===pw.value);
  }
  pw.addEventListener('input',cek); ulang.addEventListener('input',cek);
})();
</script>
@endpush
