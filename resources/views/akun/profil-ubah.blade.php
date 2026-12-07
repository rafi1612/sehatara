@extends('layouts.akun')
@section('title', 'Ubah Profil | SehatKu')
@section('panel')
<div class="profil-bar">
  <h1 class="sub" style="margin:0">Ubah Profil</h1>
  <a class="btn btn-ghost btn-sm" href="{{ route('akun.index') }}">Batal</a>
</div>

<form method="POST" action="{{ route('akun.profil.simpan') }}" enctype="multipart/form-data" class="card stack form-akun">
  @csrf
  @method('PUT')

  <div class="foto-ubah">
    @include('partials.user-avatar', ['u' => $user])
    <div class="field" style="margin:0;flex:1">
      <label for="avatar">Foto profil (JPG, PNG, atau WEBP, maks. 2 MB)</label>
      <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
      @if($user->avatar)<label class="check"><input type="checkbox" name="hapus_avatar" value="1"> Hapus foto profil</label>@endif
      @error('avatar')<p class="field-err">{{ $message }}</p>@enderror
    </div>
  </div>

  <div class="field">
    <label for="name">Nama lengkap</label>
    <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="100" autocomplete="name">
    @error('name')<p class="field-err">{{ $message }}</p>@enderror
  </div>

  <div class="field">
    <label for="email">Email</label>
    <input id="email" value="{{ $user->email }}" disabled>
    <small class="rev">Email dipakai untuk masuk dan tidak dapat diubah di sini.</small>
  </div>

  <div class="field">
    <label for="telepon">Nomor telepon</label>
    <input id="telepon" name="telepon" value="{{ old('telepon', $user->telepon) }}" maxlength="20" inputmode="tel" placeholder="081234567890" autocomplete="tel">
    @error('telepon')<p class="field-err">{{ $message }}</p>@enderror
  </div>

  <div class="field">
    <label for="tanggal_lahir">Tanggal lahir</label>
    <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($user->tanggal_lahir)->format('Y-m-d')) }}" max="{{ today()->subDay()->format('Y-m-d') }}" min="1900-01-02">
    @error('tanggal_lahir')<p class="field-err">{{ $message }}</p>@enderror
  </div>

  <div class="field">
    <label for="jenis_kelamin">Jenis kelamin</label>
    <select id="jenis_kelamin" name="jenis_kelamin">
      <option value="">Pilih jenis kelamin</option>
      @foreach(\App\Models\User::JENIS_KELAMIN as $kode => $nama)
        <option value="{{ $kode }}" @selected(old('jenis_kelamin', $user->jenis_kelamin) === $kode)>{{ $nama }}</option>
      @endforeach
    </select>
    @error('jenis_kelamin')<p class="field-err">{{ $message }}</p>@enderror
  </div>

  <div class="field">
    <label for="kota">Kota/Kabupaten</label>
    <input id="kota" name="kota" value="{{ old('kota', $user->kota) }}" maxlength="100" placeholder="Contoh: Jakarta Timur" autocomplete="address-level2">
    @error('kota')<p class="field-err">{{ $message }}</p>@enderror
  </div>

  <div><button class="btn" type="submit">Simpan perubahan</button></div>
</form>
@endsection
