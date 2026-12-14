<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Panel') | Sehatara</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>(function(){try{var t=localStorage.getItem('sehatku-tema');if(t){document.documentElement.setAttribute('data-theme',t);}}catch(e){}})();
function gantiTema(){var h=document.documentElement;var now=h.getAttribute('data-theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');var baru=now==='dark'?'light':'dark';h.setAttribute('data-theme',baru);try{localStorage.setItem('sehatku-tema',baru);}catch(e){}}
function tutupMenu(){document.documentElement.classList.remove('side-open');}
function bukaMenu(){document.documentElement.classList.add('side-open');}
</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('css/fitur.css') }}?v={{ filemtime(public_path('css/fitur.css')) }}">
<link rel="stylesheet" href="{{ asset('css/elegan.css') }}?v={{ filemtime(public_path('css/elegan.css')) }}">
<link rel="stylesheet" href="{{ asset('css/sehatara.css') }}?v={{ filemtime(public_path('css/sehatara.css')) }}">
@include('partials.favicon')
</head>
<body class="admin-body">
<div class="admin-shell">
  <div class="side-scrim" onclick="tutupMenu()"></div>
  <aside class="admin-side">
    <div class="side-top">@include('partials.logo', ['tujuan' => auth()->user()->beranda(), 'terang' => true])<button type="button" class="side-close" onclick="tutupMenu()" aria-label="Tutup menu">@include('partials.icon', ['n' => 'x'])</button></div>
    <div class="admin-role">{{ auth()->user()->namaPeran() }} · {{ auth()->user()->name }}</div>
    @php $jumlahNotif = auth()->user()->unreadNotifications()->count(); @endphp
    <nav>
      @if(auth()->user()->isPetugas())
        <a href="{{ route('petugas.index') }}" class="{{ request()->routeIs('petugas.index') ? 'on' : '' }}">@include('partials.icon', ['n' => 'activity']) Check-in pasien</a>
        <a href="{{ route('petugas.pemindai') }}" class="{{ request()->routeIs('petugas.pemindai') ? 'on' : '' }}">@include('partials.icon', ['n' => 'check']) Pemindai QR</a>
      @endif
      @if(auth()->user()->isDokter())
        <a href="{{ route('dokter.index') }}" class="{{ request()->routeIs('dokter.index') || request()->routeIs('dokter.konsultasi') ? 'on' : '' }}">@include('partials.icon', ['n' => 'activity']) Antrean hari ini</a>
        <a href="{{ route('dokter.jadwal') }}" class="{{ request()->routeIs('dokter.jadwal*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'clock']) Jadwal praktik</a>
        <a href="{{ route('dokter.slot') }}" class="{{ request()->routeIs('dokter.slot*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'clock']) Atur slot per tanggal</a>
      @elseif(auth()->user()->isApoteker())
        <a href="{{ route('apoteker.index') }}" class="on">@include('partials.icon', ['n' => 'pill']) Antrean apotek</a>
      @endif
      <a href="{{ route('staf.notifikasi') }}" class="{{ request()->routeIs('staf.notifikasi*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'alert']) Notifikasi @if($jumlahNotif > 0)<span class="badge">{{ $jumlahNotif }}</span>@endif</a>
      <a href="{{ route('staf.password') }}" class="{{ request()->routeIs('staf.password*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'shieldcheck']) Ubah password</a>
      <a href="{{ \App\Support\Tautan::beranda() }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'home']) Lihat situs</a>
    </nav>
    <div class="side-foot">
      <button type="button" class="theme-side" onclick="gantiTema()">Ganti mode gelap/terang</button>
      <form method="POST" action="{{ route('staf.keluar') }}">@csrf<button class="btn btn-ghost btn-block" type="submit">Keluar</button></form>
    </div>
  </aside>
  <main class="admin-main">
    <button type="button" class="side-toggle" onclick="bukaMenu()" aria-label="Buka menu">@include('partials.icon', ['n' => 'menu']) Menu</button>
    @if(session('success'))<div class="flash flash-success"><strong>✓</strong><span>{{ session('success') }}</span></div>@endif
    @if(session('error'))<div class="flash flash-error"><strong>!</strong><span>{{ session('error') }}</span></div>@endif
    @if($errors->any())<div class="flash flash-error"><strong>!</strong><span>{{ $errors->first() }}</span></div>@endif
    <div class="admin-head"><h1>@yield('page_title')</h1><div>@yield('actions')</div></div>
    @yield('content')
  </main>
</div>
@include('partials.realtime', ['urlPembaruan' => route('staf.pembaruan')])
<script src="{{ asset('js/validasi.js') }}?v={{ filemtime(public_path('js/validasi.js')) }}"></script>
@stack('scripts')
</body>
</html>
