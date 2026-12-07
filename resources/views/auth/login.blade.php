@extends('layouts.auth')
@section('title', 'Masuk Panel Admin')
@section('content')
@php $errEmail = $errors->first('email'); @endphp
@if(session('error'))
  <div class="flash flash-error auth-flash"><strong>!</strong><span>{{ session('error') }}</span></div>
@endif
<div class="auth-shell is-admin">
  <aside class="auth-aside">
    <span class="auth-tag">Area khusus pengelola</span>
    <h2>Kelola isi SehatKu</h2>
    <p>Panel ini hanya untuk admin. Pengunjung cukup membaca situs tanpa perlu akun.</p>
    <ul class="auth-benefits">
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'book'])</span><span>Tambah dan ubah artikel, makanan sehat, dan resep obat</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'home'])</span><span>Atur menu, kategori, dan badge di beranda</span></li>
      <li><span class="ab-ico">@include('partials.icon', ['n' => 'megaphone'])</span><span>Atur banner dan teks sambutan</span></li>
    </ul>
  </aside>

  <section class="auth-main">
    <form class="card auth-card" method="POST" action="{{ route('admin.masuk.post') }}">
      @csrf
      <span class="auth-badge is-admin">Panel admin</span>
      <h1 class="auth-title">Masuk ke panel admin</h1>
      <p class="auth-sub"><a class="link" href="{{ \App\Support\Tautan::beranda() }}">Kembali ke situs</a></p>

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

      <button class="btn btn-block auth-submit" type="submit">Masuk ke panel admin</button>
    </form>
  </section>
</div>
@endsection
