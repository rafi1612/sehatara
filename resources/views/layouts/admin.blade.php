<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') | Sehatara</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>(function(){try{var t=localStorage.getItem('sehatku-tema');if(t){document.documentElement.setAttribute('data-theme',t);}}catch(e){}})();
function gantiTema(){var h=document.documentElement;var now=h.getAttribute('data-theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');var baru=now==='dark'?'light':'dark';h.setAttribute('data-theme',baru);try{localStorage.setItem('sehatku-tema',baru);}catch(e){}}</script>
<script>(function(){try{if(matchMedia('(min-width:901px)').matches&&localStorage.getItem('sehatku-menu')==='tutup'){document.documentElement.classList.add('side-closed');}}catch(e){}})();
function tutupMenu(){var h=document.documentElement;if(matchMedia('(max-width:900px)').matches){h.classList.remove('side-open');return;}h.classList.add('side-closed');try{localStorage.setItem('sehatku-menu','tutup');}catch(e){}}
function bukaMenu(){var h=document.documentElement;if(matchMedia('(max-width:900px)').matches){h.classList.add('side-open');return;}h.classList.remove('side-closed');try{localStorage.setItem('sehatku-menu','');}catch(e){}}
</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('css/fitur.css') }}?v={{ filemtime(public_path('css/fitur.css')) }}">
<link rel="stylesheet" href="{{ asset('css/elegan.css') }}?v={{ filemtime(public_path('css/elegan.css')) }}">
<link rel="stylesheet" href="{{ asset('css/sehatara.css') }}?v={{ filemtime(public_path('css/sehatara.css')) }}">
<link rel="stylesheet" href="{{ asset('css/admin-rapi.css') }}?v={{ filemtime(public_path('css/admin-rapi.css')) }}">
@include('partials.favicon')
</head>
<body class="admin-body">
<div class="admin-shell">
  <div class="side-scrim" onclick="tutupMenu()"></div>
  <aside class="admin-side">
    <div class="side-top">@include('partials.logo', ['tujuan' => route('admin.dashboard'), 'terang' => true])<button type="button" class="side-close" onclick="tutupMenu()" aria-label="Tutup menu">@include('partials.icon', ['n' => 'x'])</button></div>
    <div class="admin-role">Panel Admin · {{ auth()->user()->name }}</div>
    <nav aria-label="Menu admin">
      <span class="side-group">Ringkasan</span>
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">@include('partials.icon', ['n' => 'chart'])<span class="nv-teks"><b>Dasbor statistik</b><small>Kunjungan, status janji, dan grafik</small></span></a>

      <span class="side-group">Operasional harian</span>
      <a href="{{ route('admin.operasional.index') }}" class="{{ request()->routeIs('admin.operasional.index', 'admin.operasional.checkin', 'admin.operasional.batal') ? 'on' : '' }}">@include('partials.icon', ['n' => 'clock'])<span class="nv-teks"><b>Check-in &amp; antrean</b><small>Pasien datang dan nomor antrean hari ini</small></span></a>
      <a href="{{ route('admin.operasional.qr') }}" class="{{ request()->routeIs('admin.operasional.qr*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'grid'])<span class="nv-teks"><b>QR loket</b><small>Kode yang dipasang di meja loket</small></span></a>

      <span class="side-group">Dokter</span>
      <a href="{{ route('admin.doctors.index') }}" class="{{ request()->routeIs('admin.doctors.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'user'])<span class="nv-teks"><b>Tim medis</b><small>Dokter dan apoteker: foto, jadwal, tarif</small></span></a>
      <a href="{{ route('admin.jenis-dokter.index') }}" class="{{ request()->routeIs('admin.jenis-dokter.*', 'admin.bidang-dokter.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'stethoscope'])<span class="nv-teks"><b>Jenis &amp; bidang dokter</b><small>Kategori dokter umum dan spesialis</small></span></a>

      <span class="side-group">Konten edukasi</span>
      <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'book'])<span class="nv-teks"><b>Artikel &amp; kategori</b><small>Bacaan dan topik kesehatan</small></span></a>
      <a href="{{ route('admin.recipes.index') }}" class="{{ request()->routeIs('admin.recipes.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'apple'])<span class="nv-teks"><b>Makanan sehat</b><small>Resep dan panduan gizi</small></span></a>
      <a href="{{ route('admin.videos.index') }}" class="{{ request()->routeIs('admin.videos.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'play'])<span class="nv-teks"><b>Video edukasi</b><small>Tayangan kesehatan yang singkat</small></span></a>

      <span class="side-group">Obat</span>
      <a href="{{ route('admin.medicines.index') }}" class="{{ request()->routeIs('admin.medicines.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'pill'])<span class="nv-teks"><b>Katalog obat</b><small>Daftar obat untuk halaman Resep obat</small></span></a>
      <a href="{{ route('admin.kategori-obat.index') }}" class="{{ request()->routeIs('admin.kategori-obat.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'grid'])<span class="nv-teks"><b>Kategori obat</b><small>Pengelompokan obat di katalog</small></span></a>

      <span class="side-group">Situs &amp; akun</span>
      <a href="{{ route('admin.tampilan.edit') }}" class="{{ request()->routeIs('admin.settings.*', 'admin.beranda.*', 'admin.tampilan.*', 'admin.metode-bayar.*', 'admin.integrasi.*', 'admin.footer.*', 'admin.layanan-beranda.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'grid'])<span class="nv-teks"><b>Pengaturan situs</b><small>Logo, ikon tab, slide, layanan, footer, pembayaran</small></span></a>
      <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'users'])<span class="nv-teks"><b>Pengguna</b><small>Akun pasien, dokter, dan admin</small></span></a>
      <a href="{{ route('admin.kunjungan.index') }}" class="{{ request()->routeIs('admin.kunjungan.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'activity'])<span class="nv-teks"><b>Kunjungan situs</b><small>Riwayat halaman, pengguna, dan IP</small></span></a>
      <a href="{{ route('admin.kunjungan.aktif') }}" class="{{ request()->routeIs('admin.kunjungan.aktif*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'activity'])<span class="nv-teks"><b>Pengunjung aktif</b><small>Siapa yang sedang membuka situs, beserta IP</small></span></a>
      <a href="{{ \App\Support\Tautan::beranda() }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'home'])<span class="nv-teks"><b>Lihat situs</b><small>Buka beranda di tab baru</small></span></a>
    </nav>
    <div class="side-foot">
      <button type="button" class="theme-side" onclick="gantiTema()">Ganti mode gelap/terang</button>
      <form method="POST" action="{{ route('admin.keluar') }}">@csrf<button class="btn btn-ghost btn-block" type="submit">Keluar</button></form>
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
<script src="{{ asset('js/validasi.js') }}?v={{ filemtime(public_path('js/validasi.js')) }}"></script>
@stack('scripts')
</body>
</html>
