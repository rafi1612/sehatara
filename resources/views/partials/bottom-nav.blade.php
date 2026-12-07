{{-- Navigasi bawah khusus ponsel (disembunyikan di layar lebar lewat css/mobile.css).
     Lima tujuan utama; tab terakhir menyesuaikan status masuk. --}}
@php
  $navUser = auth()->user();
  $navAkunUrl = $navUser ? ($navUser->isPasien() ? route('akun.index') : $navUser->beranda()) : route('masuk');
  $navAkunLabel = $navUser ? ($navUser->isPasien() ? 'Akun' : 'Dasbor') : 'Masuk';
  $navAkunAktif = request()->routeIs('akun.*', 'masuk', 'daftar');
  $navBelum = $navUser && $navUser->isPasien() ? $navUser->unreadNotifications()->count() : 0;
@endphp
<nav class="bottom-nav" aria-label="Navigasi utama">
  <a href="{{ \App\Support\Tautan::beranda() }}" class="{{ request()->routeIs('home') ? 'on' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif><span class="bn-ic">@include('partials.icon', ['n' => 'home'])</span><span>Beranda</span></a>
  <a href="{{ route('konsultasi.index') }}" class="{{ request()->routeIs('konsultasi.*') ? 'on' : '' }}" @if(request()->routeIs('konsultasi.*')) aria-current="page" @endif><span class="bn-ic">@include('partials.icon', ['n' => 'calendar'])</span><span>Dokter</span></a>
  <a href="{{ route('cek.index') }}" class="{{ request()->routeIs('cek.*') ? 'on' : '' }}" @if(request()->routeIs('cek.*')) aria-current="page" @endif><span class="bn-ic">@include('partials.icon', ['n' => 'stethoscope'])</span><span>Cek</span></a>
  <a href="{{ route('artikel.index') }}" class="{{ request()->routeIs('artikel.*') ? 'on' : '' }}" @if(request()->routeIs('artikel.*')) aria-current="page" @endif><span class="bn-ic">@include('partials.icon', ['n' => 'book'])</span><span>Artikel</span></a>
  <a href="{{ $navAkunUrl }}" class="{{ $navAkunAktif ? 'on' : '' }}" @if($navAkunAktif) aria-current="page" @endif @if($navBelum) aria-label="{{ $navAkunLabel }}, {{ $navBelum }} notifikasi belum dibaca" @endif><span class="bn-ic">@include('partials.icon', ['n' => 'user'])@if($navBelum)<span class="bn-dot" aria-hidden="true">{{ $navBelum }}</span>@endif</span><span>{{ $navAkunLabel }}</span></a>
</nav>
