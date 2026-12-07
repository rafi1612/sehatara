@extends('layouts.auth')
@section('title', 'Portal Staf')
@section('content')
@php $errEmail = $errors->first('email'); @endphp
<div class="auth-shell is-admin">
  <aside class="auth-aside">
    <span class="auth-tag">Portal Staf</span>
    <h2>Untuk dokter dan apoteker</h2>
    <p>Kelola jadwal praktik, antrean konsultasi, resep, dan pelayanan apotek.</p>
    <ul class="auth-benefits">
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'clock'])</span><span>Dokter: atur jadwal praktik dan proses antrean pasien</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'pill'])</span><span>Apoteker: siapkan dan serahkan resep obat</span></li>
    </ul>
  </aside>
  <section class="auth-main">
    <form class="card auth-card" method="POST" action="{{ route('staf.masuk.post') }}">
      @csrf
      <span class="auth-badge is-admin">Dokter & Apoteker</span>
      <h1 class="auth-title">Masuk Portal Staf</h1>
      <p class="auth-sub">Akun dokter dan apoteker dibuat oleh admin. Hubungi admin bila belum memiliki akun atau lupa kata sandi.</p>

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
      <label class="check"><input type="checkbox" name="ingat" value="1" @checked(old('ingat'))> Ingat saya di perangkat ini</label>
      <button class="btn btn-block auth-submit" type="submit">Masuk ke Portal Staf</button>
    </form>
  </section>
</div>
@endsection
