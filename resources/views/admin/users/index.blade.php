@extends('layouts.admin')
@section('title', 'Pengguna')
@section('page_title', 'Pengguna dan peran')
@section('content')
<div class="card" style="margin-bottom:16px">
  <h2 class="sub" style="margin-top:0">Buat akun petugas</h2>
  <p class="rev">Petugas melakukan check-in pasien di loket. Akun ini masuk lewat Portal Staf.</p>
  <form method="POST" action="{{ route('admin.users.store') }}" class="stack" style="margin-top:12px">
    @csrf
    <div class="field" style="margin:0"><label for="p_nama">Nama lengkap</label><input id="p_nama" name="name" value="{{ old('name') }}" required maxlength="120"></div>
    <div class="field" style="margin:0"><label for="p_email">Email</label><input id="p_email" type="email" name="email" value="{{ old('email') }}" required maxlength="190"></div>
    <div class="field" style="margin:0"><label for="p_telepon">Telepon (opsional)</label><input id="p_telepon" name="telepon" value="{{ old('telepon') }}" maxlength="20"></div>
    <div class="field" style="margin:0"><label for="p_sandi">Kata sandi awal (minimal 8 karakter)</label><input id="p_sandi" type="password" name="password" required minlength="8"></div>
    <div><button class="btn" type="submit">Buat akun petugas</button></div>
  </form>
</div>

<div class="card">
  <p class="rev">Peran menentukan dashboard yang dapat diakses. Pasien masuk ke akun konsultasi. Dokter harus dihubungkan ke profil dokter dan memiliki akun login agar menerima notifikasi. Apoteker masuk ke antrean apotek. Petugas melakukan check-in pasien.</p>
  <div class="table-wrap" style="margin-top:12px">
    <table class="table">
      <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Ubah peran</th></tr></thead>
      <tbody>
        @foreach($items as $u)
          <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>
              <span class="badge {{ $u->isAdmin() ? 'badge-admin' : '' }}">{{ $u->namaPeran() }}</span>
              @if($u->role === 'dokter' && ! $u->doctor_id)<br><small class="rev">Belum terhubung profil dokter</small>@endif
            </td>
            <td>
              <form method="POST" action="{{ route('admin.users.role', $u) }}" class="inline-aksi">
                @csrf @method('PATCH')
                <select name="role" aria-label="Peran">
                  @foreach(\App\Models\User::PERAN as $kunci => $label)
                    <option value="{{ $kunci }}" @selected($u->role === $kunci)>{{ $label }}</option>
                  @endforeach
                </select>
                <select name="doctor_id" aria-label="Profil dokter">
                  <option value="">— profil dokter —</option>
                  @foreach($doctors as $d)
                    <option value="{{ $d->id }}" @selected($u->doctor_id === $d->id)>{{ $d->nama }}</option>
                  @endforeach
                </select>
                <button class="btn btn-ghost btn-sm" type="submit">Simpan</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
