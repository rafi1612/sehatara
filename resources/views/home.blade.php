@extends('layouts.app')

@section('content')
@php
  $hero = \App\Services\Hero::ambil();
  $bannerJudul = \App\Models\Setting::get('banner_judul');
  $bannerTeks = \App\Models\Setting::get('banner_teks');
  $bannerLink = \App\Models\Setting::get('banner_link', '#');
  $bannerLinkTeks = \App\Models\Setting::get('banner_link_text', 'Selengkapnya');
  $bannerId = md5(($bannerJudul ?? '').'|'.($bannerTeks ?? ''));
  $tautanAkun = auth()->check() ? route('akun.index') : route('masuk');

  // Isi sorotan, akses cepat, dan kartu FKUI diambil dari pengaturan admin (menu Tampilan & Pembayaran).
  $sorotan = \App\Services\TampilanSitus::sorotan();
  $akses = \App\Services\TampilanSitus::akses();
  $fkui = \App\Services\TampilanSitus::fkui();

  $layanan = collect(\App\Services\Beranda::layananTampil())->map(fn ($l) => [
    'ikon' => $l['ikon'],
    'gambar' => $l['ikon_gambar_url'],
    'nama' => $l['nama'],
    'sub' => $l['sub'],
    'warna' => $l['warna'],
    'url' => route('layanan.show', $l['slug']),
  ])->all();
@endphp

<div class="wrap sx-page">

  {{-- ===== Kolom utama atas: sorotan dan strip darurat ===== --}}
  <div class="sx-atas">
    <section class="sx-slides{{ $hero['bg'] ? ' ada-gambar' : '' }}" id="sxHero" aria-roledescription="carousel" aria-label="Sorotan utama"
             @if($hero['bg']) style="--hero-img: url('{{ $hero['bg'] }}')" @endif>
      @foreach($sorotan as $s)
        <article class="sx-slide{{ $loop->first ? ' is-on' : '' }}" aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ count($sorotan) }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
          <span class="sx-kicker">{{ $s['kicker'] }}</span>
          @if($loop->first)
            <h1>{{ $s['judul'] }}</h1>
          @else
            <h2 class="sx-judul">{{ $s['judul'] }}</h2>
          @endif
          <p>{{ $s['teks'] }}</p>
          <a class="sx-cta" href="{{ $s['url'] }}">{{ $s['cta'] }} @include('partials.icon', ['n' => 'arrowright'])</a>
          @if(!empty($s['gambar']))
            <span class="sx-slide-art sx-slide-foto" aria-hidden="true"><img src="{{ url('media/'.$s['gambar']) }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}"></span>
          @elseif($loop->first && $hero['gambar'])
            <span class="sx-slide-art sx-slide-foto" aria-hidden="true"><img src="{{ $hero['gambar'] }}" alt=""></span>
          @else
            <span class="sx-slide-art" aria-hidden="true">
              <svg viewBox="0 0 200 200"><circle cx="100" cy="100" r="96" fill="none" stroke="#fff" stroke-width="2"/><path d="M84 40h32v44h44v32h-44v44H84v-44H40V84h44z" fill="#fff"/></svg>
            </span>
          @endif
        </article>
      @endforeach
      <div class="sx-slide-nav">
        <div class="sx-dots">
          @foreach($sorotan as $s)
            <button type="button" data-dot aria-label="Tampilkan sorotan {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
          @endforeach
        </div>
        <div class="sx-arah">
          <button type="button" class="sx-arrow" data-prev aria-label="Sorotan sebelumnya">@include('partials.icon', ['n' => 'chevronleft'])</button>
          <button type="button" class="sx-arrow" data-next aria-label="Sorotan berikutnya">@include('partials.icon', ['n' => 'chevronright'])</button>
        </div>
      </div>
    </section>

    <div class="sx-darurat" role="note">
      <div>
        <strong>@include('partials.icon', ['n' => 'alert']) Gejala darurat? Jangan menunggu.</strong>
        <p>Periksa tanda bahaya sekarang. Untuk keadaan gawat darurat, hubungi <b>112</b>.</p>
      </div>
      <a class="sx-cta" href="{{ route('cek.index') }}#bahaya">Cek tanda bahaya</a>
    </div>
  </div>

  {{-- ===== Kolom kanan: akses cepat, informasi, panduan, dan FKUI ===== --}}
  <aside class="sx-side" aria-label="Akses cepat dan informasi">
    <section class="sx-card sx-akses-kartu" aria-labelledby="jdlAkses">
      <div class="sx-card-head"><h3 id="jdlAkses">@include('partials.icon', ['n' => 'activity']) Akses Cepat</h3></div>
      <div class="sx-akses">
        @foreach($akses as $a)
          <a href="{{ $a['url'] }}" style="--c: {{ $a['warna'] }}">
            <span class="sx-ico">@include('partials.ikon-kartu', ['ikon' => $a['ikon'], 'gambar' => $a['gambar_url']])</span>
            <span>{{ $a['nama'] }}</span>
          </a>
        @endforeach
      </div>
    </section>

    @if($bannerTeks)
      <section class="sx-card sx-info" id="bannerWrap" data-banner-id="{{ $bannerId }}" aria-labelledby="jdlInfo">
        <button type="button" class="sx-tutup" onclick="tutupBanner()" aria-label="Tutup informasi penting" title="Tutup">@include('partials.icon', ['n' => 'x'])</button>
        <p class="sx-tanda">@include('partials.icon', ['n' => 'megaphone']) Informasi penting</p>
        @if($bannerJudul)<h3 id="jdlInfo">{{ $bannerJudul }}</h3>@endif
        <p>{{ $bannerTeks }}</p>
        <a class="sx-cta" href="{{ $bannerLink }}">{{ $bannerLinkTeks }} @include('partials.icon', ['n' => 'arrowright'])</a>
      </section>
    @endif

    <section class="sx-card" id="panduan" aria-labelledby="jdlPanduan">
      <div class="sx-card-head">
        <h3 id="jdlPanduan">@include('partials.icon', ['n' => 'book']) Panduan Penggunaan</h3>
        <a class="sx-lihat" href="{{ route('artikel.index') }}">Lihat panduan</a>
      </div>
      <ol class="sx-steps">
        @foreach(\App\Services\Beranda::panduan() as $p)
          <li><a href="{{ $p['url'] }}"><span class="sx-num">{{ $loop->iteration }}</span>{{ $p['judul'] }}</a></li>
        @endforeach
      </ol>
    </section>

    <section class="sx-card sx-fkui" aria-labelledby="jdlFkui">
      <h3 id="jdlFkui">{{ $fkui['judul'] }}</h3>
      <p>{{ $fkui['teks'] }}</p>
      <a class="sx-cta sx-stretch" href="{{ $fkui['url'] }}">{{ $fkui['cta'] }} @include('partials.icon', ['n' => 'arrowright'])</a>
    </section>
  </aside>

  {{-- ===== Kolom utama bawah: layanan, artikel, tim medis, dan tentang ===== --}}
  <div class="sx-bawah">
    <section class="sx-sec" id="layanan" aria-labelledby="jdlLayanan">
      <div class="sx-sec-head">
        <div>
          <h2 id="jdlLayanan">@include('partials.icon', ['n' => 'grid']) Layanan Utama</h2>
          <p>Pilih layanan yang Anda butuhkan. Semuanya ada di satu tempat.</p>
        </div>
        <a class="sx-lihat" href="{{ route('layanan.index') }}">Lihat semua @include('partials.icon', ['n' => 'arrowright'])</a>
      </div>
      <div class="sx-layanan-grid">
        @foreach($layanan as $l)
          <a class="sx-layanan" href="{{ $l['url'] }}" style="--c: {{ $l['warna'] }}">
            <span class="sx-ico">@include('partials.ikon-kartu', ['ikon' => $l['ikon'], 'gambar' => $l['gambar']])</span>
            <span>{{ $l['nama'] }}<small class="sx-layanan-sub">{{ $l['sub'] }}</small></span>
          </a>
        @endforeach
      </div>
    </section>

    <section class="sx-sec" aria-labelledby="jdlArtikel">
      <div class="sx-sec-head">
        <div>
          <h2 id="jdlArtikel">@include('partials.icon', ['n' => 'file']) Artikel &amp; Berita Terbaru</h2>
          <p>Ditinjau oleh tenaga medis sebelum terbit.</p>
        </div>
        <a class="sx-lihat" href="{{ route('artikel.index') }}">Lihat semua artikel @include('partials.icon', ['n' => 'arrowright'])</a>
      </div>

      @if($topik && count($topik))
        <div class="sx-chips" aria-label="Topik kesehatan">
          @foreach($topik as $t)
            <a href="{{ route('artikel.index', ['topik' => $t['slug']]) }}">{{ $t['nama'] }}</a>
          @endforeach
        </div>
      @endif

      <p class="sx-geser">Geser ke kanan untuk melihat artikel lainnya</p>
      <div class="sx-art-grid" role="region" aria-label="Daftar artikel, geser ke kanan" tabindex="0">
        @forelse($artikel->take(6) as $a)
          <a class="sx-art" href="{{ route('artikel.show', $a) }}">
            <div class="sx-art-media">
              <span class="sx-art-tag">{{ $a->tag }}</span>
              @include('partials.thumb', ['m' => $a])
            </div>
            <div class="sx-art-body">
              <h3>{{ $a->judul }}</h3>
              <div class="sx-art-meta"><b>{{ $a->peninjau ?: 'Sehatara' }}</b><span>{{ $a->created_at->translatedFormat('d M Y') }} · {{ $a->waktuBaca() }} menit baca</span></div>
            </div>
          </a>
        @empty
          <p class="sx-tentang-teks">Belum ada artikel. Silakan kembali lagi nanti.</p>
        @endforelse
      </div>
    </section>

    <section class="sx-sec" id="tim" aria-labelledby="jdlTim">
      <div class="sx-sec-head">
        <div>
          <h2 id="jdlTim">@include('partials.icon', ['n' => 'user']) Tim Medis Kami</h2>
          <p>Materi di Sehatara ditinjau tenaga kesehatan. Untuk keluhan pribadi, hubungi dokter atau fasilitas kesehatan terdekat.</p>
        </div>
        <a class="sx-lihat" href="{{ route('konsultasi.index') }}">Buat janji @include('partials.icon', ['n' => 'arrowright'])</a>
      </div>
      <p class="sx-geser">Geser ke kanan untuk melihat tim medis lainnya</p>
      <div class="sx-tim-grid" role="region" aria-label="Daftar tim medis, geser ke kanan" tabindex="0">
        @foreach($pakar->take(8) as $p)
          <article class="sx-dok">
            <div class="sx-dok-foto">
              @include('partials.icon', ['n' => $p->ikonAman()])
              @if($p->gambar)
                <img src="{{ url('media/'.$p->gambar) }}" alt="Foto {{ $p->nama }}" loading="lazy" style="object-position:{{ $p->gambar_fokus_x }}% {{ $p->gambar_fokus_y }}%;transform:scale({{ $p->gambar_zoom / 100 }})" onerror="this.remove()">
              @endif
            </div>
            <h3>{{ $p->nama }}</h3>
            <p class="sx-spes">{{ $p->spesialis }}</p>
            <p class="sx-jadwal">@include('partials.icon', ['n' => 'clock']) {{ $p->ringkasanJadwal() }}</p>
            <p class="sx-jadwal">Tarif: {{ $p->biayaLabel() }}</p>
          </article>
        @endforeach
      </div>
    </section>

    <section class="sx-sec" id="tentang" aria-labelledby="jdlTentang">
      <div class="sx-sec-head">
        <div>
          <h2 id="jdlTentang">@include('partials.icon', ['n' => 'shieldcheck']) Tentang Sehatara</h2>
          <p class="sx-tentang-teks">Sehatara adalah layanan informasi dan konsultasi kesehatan yang bekerja sama dengan Fakultas Kedokteran Universitas Indonesia. Kami membantu Anda memahami kesehatan, bukan menggantikan dokter.</p>
        </div>
      </div>
      <div class="sx-tentang">
        @foreach($komitmen as $m)
          <div>
            <span class="sx-ico" style="--c:#1F6FD1">@include('partials.icon', ['n' => $m['ikon']])</span>
            <strong>{{ $m['judul'] }}</strong>
            <small>{{ $m['ket'] }}</small>
          </div>
        @endforeach
      </div>
    </section>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  var root = document.getElementById('sxHero');
  if (!root) { return; }
  var slides = root.querySelectorAll('.sx-slide');
  var dots = root.querySelectorAll('[data-dot]');
  var prev = root.querySelector('[data-prev]');
  var next = root.querySelector('[data-next]');
  var aktif = 0, timer = null;
  var kurangGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function tampil(n){
    aktif = (n + slides.length) % slides.length;
    slides.forEach(function(s, k){
      s.classList.toggle('is-on', k === aktif);
      s.setAttribute('aria-hidden', k === aktif ? 'false' : 'true');
    });
    dots.forEach(function(d, k){ d.setAttribute('aria-current', k === aktif ? 'true' : 'false'); });
    if (window.sxSlideAktif) { window.sxSlideAktif(slides[aktif]); }
  }
  function berhenti(){ if (timer) { clearInterval(timer); timer = null; } }
  function jalan(){
    berhenti();
    if (!kurangGerak && slides.length > 1) { timer = setInterval(function(){ tampil(aktif + 1); }, 7000); }
  }
  if (prev) { prev.addEventListener('click', function(){ tampil(aktif - 1); jalan(); }); }
  if (next) { next.addEventListener('click', function(){ tampil(aktif + 1); jalan(); }); }
  dots.forEach(function(d, k){ d.addEventListener('click', function(){ tampil(k); jalan(); }); });
  // Geser jari: kiri = berikutnya, kanan = sebelumnya. Gerakan dominan vertikal diabaikan (itu gulir halaman).
  var x0 = 0, y0 = 0, geser = false;
  root.addEventListener('touchstart', function(e){ var t = e.touches[0]; x0 = t.clientX; y0 = t.clientY; geser = true; berhenti(); }, { passive: true });
  root.addEventListener('touchend', function(e){
    if (!geser) { return; }
    geser = false;
    var t = e.changedTouches[0], dx = t.clientX - x0, dy = t.clientY - y0;
    if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.4) { tampil(aktif + (dx < 0 ? 1 : -1)); }
    jalan();
  }, { passive: true });
  root.addEventListener('touchcancel', function(){ geser = false; jalan(); }, { passive: true });
  root.addEventListener('mouseenter', berhenti);
  root.addEventListener('mouseleave', jalan);
  root.addEventListener('focusin', berhenti);
  root.addEventListener('focusout', jalan);
  tampil(0);
  jalan();
})();

// Pengumuman yang sudah ditutup tidak muncul lagi, kecuali isinya diganti dari admin.
(function(){
  try {
    var w = document.getElementById('bannerWrap');
    if (w && localStorage.getItem('sehatku-banner') === w.dataset.bannerId) { w.remove(); }
  } catch (e) {}
})();
function tutupBanner(){
  var w = document.getElementById('bannerWrap');
  if (!w) { return; }
  try { localStorage.setItem('sehatku-banner', w.dataset.bannerId); } catch (e) {}
  w.remove();
}
</script>
@endpush
