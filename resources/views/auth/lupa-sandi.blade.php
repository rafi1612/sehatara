@extends('layouts.auth')
@section('title', 'Lupa Kata Sandi')
@section('content')
<div class="auth-shell">
  <aside class="auth-aside">
    <span class="auth-tag">Pemulihan akun</span>
    <h2>Lupa kata sandi?</h2>
    <p>Masukkan email akun pasien Anda. Kami akan mengirim tautan untuk membuat kata sandi baru. Tautan berlaku 60 menit.</p>
    <ul class="auth-benefits">
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'lock'])</span><span>Tautan hanya dikirim ke email yang terdaftar</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'shieldcheck'])</span><span>Sesi di perangkat lain keluar setelah kata sandi diganti</span></li>
    </ul>
  </aside>
  <section class="auth-main">
    <form class="card auth-card" method="POST" action="{{ route('sandi.lupa.post') }}">
      @csrf
      <span class="auth-badge">Akun pasien</span>
      <h1 class="auth-title">Atur ulang kata sandi</h1>
      <p class="auth-sub">Ingat kata sandi Anda? <a class="link" href="{{ route('masuk') }}">Kembali untuk masuk</a></p>

      <div class="field">
        <label for="email">Email akun</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" inputmode="email"
          @if($errors->has('email')) class="is-invalid" aria-invalid="true" aria-describedby="email-err" @endif>
        @error('email')<p class="field-err" id="email-err">{{ $message }}</p>@enderror
      </div>

      <button class="btn btn-block auth-submit" type="submit">Kirim tautan atur ulang</button>
    </form>
    @if(session('tautan_lokal'))
      <div class="card auth-card" style="margin-top:16px">
        <p class="auth-sub"><b>Mode pengembangan lokal:</b> email tidak dikirim dari komputer ini, jadi tautannya ditampilkan langsung di sini.</p>
        <a class="btn btn-block auth-submit" href="{{ session('tautan_lokal') }}">Atur kata sandi baru sekarang</a>
      </div>
    @endif
    <p class="auth-sub" style="margin-top:14px">Belum menerima email? Periksa folder spam. Sudah ingat kata sandi? <a class="link" href="{{ route('masuk') }}">Masuk sekarang</a></p>
  </section>
</div>
@endsection
