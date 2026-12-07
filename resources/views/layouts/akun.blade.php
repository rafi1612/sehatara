@extends('layouts.app')
@section('content')
<section class="fitur akun-wrap">
  <aside class="card akun-menu">
    <div class="akun-user">
      @include('partials.user-avatar', ['u' => auth()->user()])
      <div>
        <strong>{{ auth()->user()->name }}</strong>
        <small>{{ auth()->user()->email }}</small>
      </div>
    </div>
    <nav>
      <a href="{{ route('akun.index') }}" class="{{ request()->routeIs('akun.index', 'akun.profil.*') ? 'on' : '' }}">Profil Saya</a>
      <a href="{{ route('akun.janji') }}" class="{{ request()->routeIs('akun.janji', 'akun.konsultasi', 'akun.jadwal-ulang*') ? 'on' : '' }}">Janji Saya</a>
      <a href="{{ route('akun.resep-saya') }}" class="{{ request()->routeIs('akun.resep-saya', 'akun.resep') ? 'on' : '' }}">Resep Saya</a>
      <a href="{{ route('akun.notifikasi') }}" class="{{ request()->routeIs('akun.notifikasi*') ? 'on' : '' }}">Notifikasi @php $belumAkun = auth()->user()->unreadNotifications()->count(); @endphp @if($belumAkun)<span class="nav-dot">{{ $belumAkun }}</span>@endif</a>
      <a href="{{ route('akun.password') }}" class="{{ request()->routeIs('akun.password*') ? 'on' : '' }}">Ubah Password</a>
      <form method="POST" action="{{ route('logout') }}" class="akun-keluar-form">
        @csrf
        <button type="submit" class="akun-keluar">Keluar</button>
      </form>
    </nav>
  </aside>
  {{-- Pesan sukses dan galat ditampilkan oleh layouts.app, jadi tidak diulang di sini. --}}
  <div class="akun-panel">
    @yield('panel')
  </div>
</section>
@push('scripts')
  @include('partials.realtime', ['urlPembaruan' => route('akun.pembaruan')])
@endpush
@endsection
