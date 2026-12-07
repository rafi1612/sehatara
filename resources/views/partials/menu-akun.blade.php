{{-- Tombol akun di header: avatar + nama depan, membuka menu sesuai peran. --}}
@php
  $u = auth()->user();
  $belum = $u->isPasien() ? $u->unreadNotifications()->count() : 0;
  $keluar = $u->isStaf() ? route('staf.keluar') : route('logout');
@endphp
<div class="user-menu" id="userMenu">
  <button type="button" class="user-btn" id="userBtn" aria-haspopup="true" aria-expanded="false" aria-controls="userDrop" aria-label="Menu akun {{ $u->name }}">
    @include('partials.user-avatar', ['u' => $u, 'kecil' => true])
    <span class="user-nama">{{ $u->namaDepan() }}</span>
    @if($belum)<span class="nav-dot">{{ $belum }}</span>@endif
    <span class="user-caret" aria-hidden="true"></span>
  </button>
  <div class="user-drop" id="userDrop" hidden>
    <div class="user-drop-head">
      <strong>{{ $u->name }}</strong>
      <small>{{ $u->email }}</small>
    </div>
    @if($u->isPasien())
      <a href="{{ route('akun.index') }}">Profil Saya @if($belum)<span class="nav-dot">{{ $belum }}</span>@endif</a>
      <a href="{{ route('akun.janji') }}">Janji Saya</a>
      <a href="{{ route('akun.notifikasi') }}">Notifikasi @if($belum)<span class="nav-dot">{{ $belum }}</span>@endif</a>
      <a href="{{ route('akun.resep-saya') }}">Resep Saya</a>
      <a href="{{ route('akun.password') }}">Ubah Password</a>
    @elseif($u->isStaf())
      <a href="{{ $u->beranda() }}">Dasbor</a>
      @if($u->role === 'dokter')<a href="{{ route('dokter.jadwal') }}">Jadwal praktik</a>@endif
      <a href="{{ route('staf.password') }}">Ubah Password</a>
    @else
      <a href="{{ $u->beranda() }}">Panel Admin</a>
    @endif
    <form method="POST" action="{{ $keluar }}">
      @csrf
      <button type="submit" class="drop-keluar">Keluar</button>
    </form>
  </div>
</div>
