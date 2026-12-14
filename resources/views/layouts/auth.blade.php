<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'Masuk') | Sehatara</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>(function(){try{var t=localStorage.getItem('sehatku-tema');if(t){document.documentElement.setAttribute('data-theme',t);}}catch(e){}})();
function gantiTema(){var h=document.documentElement;var now=h.getAttribute('data-theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');var baru=now==='dark'?'light':'dark';h.setAttribute('data-theme',baru);try{localStorage.setItem('sehatku-tema',baru);}catch(e){}}</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('css/elegan.css') }}?v={{ filemtime(public_path('css/elegan.css')) }}">
<link rel="stylesheet" href="{{ asset('css/sehatara.css') }}?v={{ filemtime(public_path('css/sehatara.css')) }}">
@include('partials.favicon')
</head>
<body class="auth-body">
<header class="auth-top">
  @include('partials.logo')
  <div class="auth-top-r">
    <a class="auth-back" href="{{ \App\Support\Tautan::beranda() }}">Kembali ke situs</a>
    <button type="button" class="theme-btn" onclick="gantiTema()" aria-label="Ganti mode gelap/terang" title="Ganti mode gelap/terang">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 1 0 18z" fill="currentColor"/></svg>
    </button>
  </div>
</header>

<main class="auth-page">
  @if(session('success'))
    <div class="flash flash-success auth-flash"><strong>✓</strong><span>{{ session('success') }}</span></div>
  @endif
  @yield('content')
</main>

<footer class="auth-foot-line">© {{ date('Y') }} Sehatara · Informasi edukatif, bukan pengganti dokter.</footer>

<script>
document.querySelectorAll('.pw-toggle').forEach(function(b){
  b.addEventListener('click', function(){
    var i=document.getElementById(b.dataset.target);
    var tampil=i.type==='password';
    i.type=tampil?'text':'password';
    b.textContent=tampil?'Sembunyikan':'Tampilkan';
    b.setAttribute('aria-label', (tampil?'Sembunyikan':'Tampilkan')+' kata sandi');
  });
});
</script>
<script src="{{ asset('js/validasi.js') }}?v={{ filemtime(public_path('js/validasi.js')) }}"></script>
@stack('scripts')
</body>
</html>
