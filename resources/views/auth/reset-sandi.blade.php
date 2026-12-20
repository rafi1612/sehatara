@extends('layouts.auth')
@section('title', 'Atur Kata Sandi Baru')
@section('content')
<div class="auth-shell">
  <aside class="auth-aside">
    <span class="auth-tag">Pemulihan akun</span>
    <h2>Buat kata sandi baru</h2>
    <p>Gunakan kata sandi yang kuat dan tidak dipakai di layanan lain. Minimal 8 karakter.</p>
  </aside>
  <section class="auth-main">
    <form class="card auth-card" method="POST" action="{{ route('sandi.atur.post') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <span class="auth-badge">Akun pasien</span>
      <h1 class="auth-title">Kata sandi baru</h1>

      <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" inputmode="email"
          @if($errors->has('email')) class="is-invalid" aria-invalid="true" @endif>
        @error('email')<p class="field-err">{{ $message }}</p>@enderror
      </div>
      <div class="field">
        <label for="password">Kata sandi baru</label>
        <div class="pw-wrap">
          <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
            @if($errors->has('password')) class="is-invalid" aria-invalid="true" aria-describedby="password-err" @endif>
          <button type="button" class="pw-toggle" data-target="password" aria-label="Tampilkan kata sandi">Tampilkan</button>
        </div>
        @error('password')<p class="field-err" id="password-err">{{ $message }}</p>@enderror
      </div>
      <div class="field">
        <label for="password_confirmation">Ulangi kata sandi baru</label>
        <div class="pw-wrap">
          <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
          <button type="button" class="pw-toggle" data-target="password_confirmation" aria-label="Tampilkan kata sandi">Tampilkan</button>
        </div>
      </div>

      <button class="btn btn-block auth-submit" type="submit">Simpan kata sandi baru</button>
    </form>
    <p class="auth-sub" style="margin-top:14px">Tautan sudah kedaluwarsa? <a class="link" href="{{ route('sandi.lupa') }}">Minta tautan baru</a></p>
    <p class="auth-sub" style="margin-top:6px">Ingat kata sandi Anda? <a class="link" href="{{ route('masuk') }}">Kembali untuk masuk</a></p>
  </section>
</div>
@endsection
