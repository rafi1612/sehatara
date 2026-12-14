<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Sehatara | Bersama FKUI untuk Indonesia Sehat')</title>
<script>
  // Tema disimpan per browser; tanpa pilihan, mengikuti pengaturan perangkat.
  (function(){try{var t=localStorage.getItem('sehatku-tema');if(t){document.documentElement.setAttribute('data-theme',t);}}catch(e){}})();
  function gantiTema(){var h=document.documentElement;var now=h.getAttribute('data-theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');var baru=now==='dark'?'light':'dark';h.setAttribute('data-theme',baru);try{localStorage.setItem('sehatku-tema',baru);}catch(e){}}
</script>
<script>(function(){try{if(localStorage.getItem('sehatara-lansia')==='1'){document.documentElement.classList.add('mode-lansia');}}catch(e){}})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('css/fitur.css') }}?v={{ filemtime(public_path('css/fitur.css')) }}">
<link rel="stylesheet" href="{{ asset('css/elegan.css') }}?v={{ filemtime(public_path('css/elegan.css')) }}">
<link rel="stylesheet" href="{{ asset('css/sehatara.css') }}?v={{ filemtime(public_path('css/sehatara.css')) }}">
<link rel="stylesheet" href="{{ asset('css/animasi.css') }}?v={{ filemtime(public_path('css/animasi.css')) }}">
<link rel="stylesheet" href="{{ asset('css/mobile.css') }}?v={{ filemtime(public_path('css/mobile.css')) }}">
<link rel="stylesheet" href="{{ asset('css/beranda-rapi.css') }}?v={{ filemtime(public_path('css/beranda-rapi.css')) }}">
@include('partials.favicon')
</head>
<body id="top">
<div class="bg-grid"></div>
@include('partials.header')

<main class="wrap">
  @if(session('success'))
    <div class="flash flash-success"><strong>✓</strong><span>{{ session('success') }}</span></div>
  @endif
  @if(session('error'))<div class="flash flash-error"><strong>!</strong><span>{{ session('error') }}</span></div>@endif
  @if($errors->any())
    <div class="flash flash-error"><strong>!</strong><span>{{ $errors->first() }}</span></div>
  @endif
  @yield('content')
</main>

@include('partials.popup')
@include('partials.footer')
@include('partials.bottom-nav')
<script>
  // Daftar mendatar yang bisa digeser: tombol panah, papan ketik, dan sentuh/geser.
  (function(){
    function pasang(root){
      var jalur = root.querySelector('.geser-jalur');
      if (!jalur) return;
      var prev = root.querySelector('[data-geser-prev]');
      var next = root.querySelector('[data-geser-next]');
      function langkah(){
        var item = jalur.querySelector('.geser-item');
        return item ? item.getBoundingClientRect().width + 16 : 300;
      }
      function perbarui(){
        var maks = jalur.scrollWidth - jalur.clientWidth - 2;
        if (prev) prev.disabled = jalur.scrollLeft <= 2;
        if (next) next.disabled = jalur.scrollLeft >= maks;
      }
      function geser(arah){
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        jalur.scrollBy({ left: arah * langkah(), behavior: reduce ? 'auto' : 'smooth' });
      }
      if (prev) prev.addEventListener('click', function(){ geser(-1); });
      if (next) next.addEventListener('click', function(){ geser(1); });
      jalur.addEventListener('keydown', function(e){
        if (e.key === 'ArrowRight') { e.preventDefault(); geser(1); }
        if (e.key === 'ArrowLeft') { e.preventDefault(); geser(-1); }
      });
      jalur.addEventListener('scroll', perbarui, { passive: true });
      window.addEventListener('resize', perbarui);
      perbarui();
    }
    document.querySelectorAll('[data-geser]').forEach(pasang);
  })();
</script>
<script src="{{ asset('js/validasi.js') }}?v={{ filemtime(public_path('js/validasi.js')) }}"></script>
<script src="{{ asset('js/vendor/gsap.min.js') }}?v={{ filemtime(public_path('js/vendor/gsap.min.js')) }}"></script>
<script src="{{ asset('js/vendor/ScrollTrigger.min.js') }}?v={{ filemtime(public_path('js/vendor/ScrollTrigger.min.js')) }}"></script>
<script src="{{ asset('js/vendor/lenis.min.js') }}?v={{ filemtime(public_path('js/vendor/lenis.min.js')) }}"></script>
<script src="{{ asset('js/vendor/motion.min.js') }}?v={{ filemtime(public_path('js/vendor/motion.min.js')) }}"></script>
<script src="{{ asset('js/animasi.js') }}?v={{ filemtime(public_path('js/animasi.js')) }}"></script>
@stack('scripts')
<button type="button" class="to-top" id="toTop" aria-label="Kembali ke atas" title="Kembali ke atas">@include('partials.icon', ['n' => 'arrowup'])</button>
<script>
  (function(){
    var tombol = document.getElementById('toTop');
    var semua = [tombol].filter(Boolean);
    if (!semua.length) return;
    var batas = 200, siap = false;
    function posisi(){
      return Math.max(window.pageYOffset || 0, document.documentElement.scrollTop || 0, document.body ? document.body.scrollTop || 0 : 0);
    }
    function cek(){
      siap = false;
      var on = posisi() > batas;
      semua.forEach(function(b){ b.classList.toggle('tampil', on); });
    }
    function minta(){ if (!siap) { siap = true; requestAnimationFrame(cek); } }
    function naik(){
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
      document.documentElement.scrollTop = 0;
      if (document.body) document.body.scrollTop = 0;
    }
    window.addEventListener('scroll', minta, { passive: true });
    document.addEventListener('scroll', minta, { passive: true, capture: true });
    window.addEventListener('resize', minta);
    window.addEventListener('pageshow', minta);
    semua.forEach(function(b){ b.addEventListener('click', naik); });
    cek();
  })();
</script>
</body>
</html>
