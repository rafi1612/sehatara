@extends('layouts.app')
@section('title', 'Profil Saya | SehatKu')
@section('content')
<section class="profile-wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / Profil saya</div>
  <div class="profile-head card">
    @include('partials.user-avatar', ['u' => $user])
    <div>
      <h1 class="title" style="margin:0;font-size:28px">{{ $user->name }}</h1>
      <div class="rev">{{ $user->email }} · <span class="badge {{ $user->isAdmin() ? 'badge-admin' : '' }}">{{ $user->isAdmin() ? 'Administrator' : 'Pengguna' }}</span></div>
      <div class="rev" style="margin-top:4px">Bergabung {{ $user->created_at->translatedFormat('d F Y') }}</div>
    </div>
  </div>

  <div class="grid two" style="margin-top:20px">
    <form class="card" method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <h3 class="sub" style="margin-top:0">Data diri</h3>
      <div class="field"><label>Nama lengkap</label><input name="name" value="{{ old('name', $user->name) }}" required maxlength="100"></div>
      <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="150"></div>
      <div class="field"><label>Foto profil (JPG, PNG, atau WEBP, maks. 2 MB)</label>
        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
        @if($user->avatar)<label class="check"><input type="checkbox" name="hapus_avatar" value="1"> Hapus foto profil</label>@endif
      </div>
      <button class="btn btn-block" type="submit">Simpan profil</button>
    </form>

    <form class="card" method="POST" action="{{ route('profil.sandi') }}">
      @csrf @method('PUT')
      <h3 class="sub" style="margin-top:0">Ganti kata sandi</h3>
      <div class="field"><label>Kata sandi sekarang</label><input type="password" name="password_sekarang" required></div>
      <div class="field"><label>Kata sandi baru (minimal 8 karakter)</label><input type="password" name="password" required minlength="8"></div>
      <div class="field"><label>Ulangi kata sandi baru</label><input type="password" name="password_confirmation" required minlength="8"></div>
      <button class="btn btn-block" type="submit">Ganti kata sandi</button>
    </form>
  </div>

  @if($user->isAdmin())
    <div class="card" style="margin-top:20px"><b>Anda adalah administrator.</b> <a class="link" href="{{ route('admin.dashboard') }}">Buka panel admin →</a></div>
  @endif
</section>
@endsection
