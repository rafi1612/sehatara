{{-- Header situs publik Sehatara. Baris 1: merek, pencarian, dan aksi. Baris 2: menu navigasi.
     Di layar kecil, menu disembunyikan dan dibuka lewat tombol menu. --}}
@php
  $logo = \App\Services\Logo::ambil();
  $namaSitus = $logo['depan'].$logo['belakang'];
  $belumBaca = auth()->check() && auth()->user()->isPasien() ? auth()->user()->unreadNotifications()->count() : 0;
@endphp
<header class="sx-header">
  <div class="wrap sx-bar">
    <a class="sx-brand" href="{{ \App\Support\Tautan::beranda() }}" aria-label="{{ $namaSitus }}, ke beranda">
      {{-- Kotak ikon: gambar logo unggahan admin bila ada, jika tidak ikon pilihan admin (bawaan: tanda tambah). --}}
      <span class="sx-brand-mark{{ $logo['gambar'] ? ' ada-gambar' : '' }}" aria-hidden="true">
        @if($logo['gambar'])<img src="{{ $logo['gambar'] }}" alt="">@else @include('partials.icon', ['n' => $logo['ikon']])@endif
      </span>
      <span class="sx-brand-teks">
        <strong>{{ $logo['depan'] }}<span>{{ $logo['belakang'] }}</span></strong>
        @if($logo['slogan'])<small>{{ $logo['slogan'] }}</small>@endif
      </span>
    </a>

    <span class="sx-div" aria-hidden="true"></span>

    {{-- Lencana institusi. Ganti dengan logo resmi bila sudah tersedia. --}}
    @php $inst = \App\Services\TampilanSitus::institusi(); @endphp
    <a class="sx-inst" href="{{ $inst['tautan'] }}" target="_blank" rel="noopener" aria-label="{{ $inst['nama'] }} (membuka situs baru)">
      @if(!empty($inst['logo']))<img class="sx-inst-img" src="{{ url('media/'.$inst['logo']) }}" alt="" width="44" height="44">@else<span class="sx-emblem" aria-hidden="true"></span>@endif
      <span class="sx-inst-teks"><b>{{ $inst['nama'] }}</b>@if($inst['sub'])<small>{{ $inst['sub'] }}</small>@endif</span>
    </a>

    <form class="sx-search" method="GET" action="{{ route('cari') }}" role="search">
      <input name="q" value="{{ request('q') }}" placeholder="Cari layanan atau artikel kesehatan" aria-label="Cari layanan, artikel, atau informasi kesehatan">
      <button type="submit" aria-label="Cari">@include('partials.icon', ['n' => 'search'])</button>
    </form>

    <div class="sx-acts">
      @auth
        @if(auth()->user()->isPasien())
          <a class="sx-icon-btn" href="{{ route('akun.notifikasi') }}" title="Notifikasi" aria-label="Notifikasi{{ $belumBaca ? ', '.$belumBaca.' belum dibaca' : '' }}">
            @include('partials.icon', ['n' => 'bell'])
            @if($belumBaca)<span class="sx-dot">{{ $belumBaca }}</span>@endif
          </a>
        @endif
      @endauth

      <button type="button" class="sx-icon-btn sx-teks-besar" id="btnLansia" onclick="gantiLansia()" aria-pressed="false" title="Tampilan huruf besar" aria-label="Tampilan huruf besar">Aa</button>

      <button type="button" class="sx-icon-btn theme-btn" onclick="gantiTema()" aria-label="Ganti mode gelap atau terang" title="Ganti mode gelap atau terang">
        <span class="ic-moon">@include('partials.icon', ['n' => 'moon'])</span>
        <span class="ic-sun">@include('partials.icon', ['n' => 'sun'])</span>
      </button>

      @guest
        <a class="btn btn-ghost btn-sm nav-auth" href="{{ route('masuk') }}" title="Masuk ke akun pasien">Masuk</a>
        <a class="btn btn-sm nav-auth" href="{{ route('daftar') }}" title="Buat akun pasien baru">Daftar</a>
      @endguest
      @auth
        @if(auth()->user()->isPasien())
          @include('partials.menu-akun')
        @endif
      @endauth

      <button type="button" class="sx-icon-btn sx-menu-btn menu-btn" id="menuBtn" aria-expanded="false" aria-controls="mainNav" aria-label="Buka menu" onclick="bukaMenu()">
        <span class="ic-buka">@include('partials.icon', ['n' => 'menu'])</span>
        <span class="ic-tutup">@include('partials.icon', ['n' => 'x'])</span>
      </button>
    </div>
  </div>

  <div class="sx-navrow" id="sxNavRow">
    <nav class="wrap sx-nav" id="mainNav" aria-label="Menu utama">
      <a href="{{ \App\Support\Tautan::beranda() }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">@include('partials.icon', ['n' => 'home']) Beranda</a>
      <a href="{{ route('konsultasi.index') }}" class="{{ request()->routeIs('konsultasi.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'calendar']) Layanan Dokter</a>
      <a href="{{ route('cek.index') }}" class="{{ request()->routeIs('cek.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'stethoscope']) Cek Kesehatan</a>
      <a href="{{ route('artikel.index') }}" class="{{ request()->routeIs('artikel.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'book']) Artikel</a>
      <a href="{{ route('resep.index') }}" class="{{ request()->routeIs('resep.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'apple']) Makanan Sehat</a>
      <a href="{{ route('obat.index') }}" class="{{ request()->routeIs('obat.*') ? 'on' : '' }}">@include('partials.icon', ['n' => 'pill']) Resep Obat</a>
      <a href="{{ \App\Support\Tautan::beranda() }}#tentang">@include('partials.icon', ['n' => 'info']) Tentang</a>
      @guest
        <div class="nav-auth-mobile">
          <a class="btn btn-ghost btn-sm" href="{{ route('masuk') }}">Masuk</a>
          <a class="btn btn-sm" href="{{ route('daftar') }}">Daftar</a>
        </div>
      @endguest
    </nav>
    {{-- Alat tampilan: di ponsel dipindah ke menu supaya baris atas tidak sesak. --}}
    <div class="wrap sx-nav-tools">
      <button type="button" class="sx-tool" data-lansia-btn onclick="gantiLansia()" aria-pressed="false"><b aria-hidden="true">Aa</b><span>Huruf besar</span></button>
      <button type="button" class="sx-tool" onclick="gantiTema()" aria-label="Ganti mode gelap atau terang"><span class="ic-moon">@include('partials.icon', ['n' => 'moon'])</span><span class="ic-sun">@include('partials.icon', ['n' => 'sun'])</span><span>Mode gelap</span></button>
    </div>
  </div>
</header>
<script>
  function bukaMenu(){
    var n = document.getElementById('mainNav'), r = document.getElementById('sxNavRow'), b = document.getElementById('menuBtn');
    var terbuka = !n.classList.contains('open');
    n.classList.toggle('open', terbuka);
    r.classList.toggle('open', terbuka);
    b.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
    b.setAttribute('aria-label', terbuka ? 'Tutup menu' : 'Buka menu');
    document.body.classList.toggle('menu-buka', terbuka);
    document.querySelector('.sx-header').classList.remove('sx-sembunyi');
  }
  function tutupMenu(){ if (document.getElementById('mainNav').classList.contains('open')) { bukaMenu(); } }
  // Menu ponsel menutup sendiri: ketuk di luar header, tekan Esc, atau pilih tautan.
  document.addEventListener('click', function(e){
    if (!document.body.classList.contains('menu-buka')) return;
    var h = document.querySelector('.sx-header');
    if (!h.contains(e.target) || e.target.closest('#mainNav a')) tutupMenu();
  });
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape' && document.body.classList.contains('menu-buka')) { tutupMenu(); document.getElementById('menuBtn').focus(); }
  });
  // Header ponsel: sembunyi saat menggulir turun, muncul lagi saat menggulir naik.
  (function(){
    var h = document.querySelector('.sx-header'); if (!h) return;
    var terakhir = window.pageYOffset || 0, antre = false;
    var mobil = window.matchMedia('(max-width:760px)');
    function atur(){
      antre = false;
      var y = Math.max(window.pageYOffset || 0, 0);
      if (!mobil.matches || y < 90 || document.body.classList.contains('menu-buka')) { h.classList.remove('sx-sembunyi'); }
      else if (y > terakhir + 8) { h.classList.add('sx-sembunyi'); }
      else if (y < terakhir - 8) { h.classList.remove('sx-sembunyi'); }
      terakhir = y;
    }
    window.addEventListener('scroll', function(){ if (!antre) { antre = true; requestAnimationFrame(atur); } }, { passive: true });
    h.addEventListener('focusin', function(){ h.classList.remove('sx-sembunyi'); });
  })();
  // Mode huruf besar: disimpan per browser dan langsung diterapkan.
  function gantiLansia(){
    var h = document.documentElement;
    var on = h.classList.toggle('mode-lansia');
    try { localStorage.setItem('sehatara-lansia', on ? '1' : '0'); } catch (e) {}
    document.querySelectorAll('#btnLansia, [data-lansia-btn]').forEach(function(b){
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
      b.title = on ? 'Matikan huruf besar' : 'Tampilan huruf besar';
    });
  }
  (function(){
    var aktif = document.documentElement.classList.contains('mode-lansia') ? 'true' : 'false';
    document.querySelectorAll('#btnLansia, [data-lansia-btn]').forEach(function(b){ b.setAttribute('aria-pressed', aktif); });
  })();
  // Menu akun: buka/tutup dengan klik, tutup saat klik di luar atau menekan Esc.
  (function(){
    var w = document.getElementById('userMenu');
    if (!w) return;
    var b = document.getElementById('userBtn'), d = document.getElementById('userDrop');
    function tutup(fokus){ d.hidden = true; b.setAttribute('aria-expanded', 'false'); if (fokus) b.focus(); }
    function buka(){ d.hidden = false; b.setAttribute('aria-expanded', 'true'); }
    b.addEventListener('click', function(e){ e.stopPropagation(); if (d.hidden) { buka(); } else { tutup(false); } });
    document.addEventListener('click', function(e){ if (!w.contains(e.target)) tutup(false); });
    document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && !d.hidden) tutup(true); });
  })();
</script>
