@php
  $f = \App\Services\Footer::ambil();
  $sosialAktif = array_values(array_filter($f['sosial'], fn ($s) => $s['url'] !== ''));
@endphp
<footer class="site-footer" id="footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        @include('partials.logo', ['terang' => true])
        @if($f['deskripsi'] !== '')<p class="foot-desk">{{ $f['deskripsi'] }}</p>@endif
      </div>

      @foreach($f['kolom'] as $k)
        <nav class="foot-kolom" aria-label="{{ $k['judul'] !== '' ? $k['judul'] : 'Tautan' }}">
          @if($k['judul'] !== '')<h4>{{ $k['judul'] }}</h4>@endif
          @foreach($k['tautan'] as $t)
            <a href="{{ $t['url'] }}">{{ $t['nama'] }}</a>
          @endforeach
        </nav>
      @endforeach

      @if($sosialAktif)
        <nav class="foot-kolom" aria-label="Ikuti Sehatara di media sosial">
          <h4>Ikuti kami</h4>
          @foreach($sosialAktif as $s)
            <a class="foot-ikuti-link" href="{{ $s['url'] }}" target="_blank" rel="noopener noreferrer" style="--brand: {{ $s['warna'] }}">
              <span class="foot-ikuti-ikon" aria-hidden="true">@if($s['gambar'])<img src="{{ $s['gambar'] }}" alt="">@else @include('partials.icon', ['n' => $s['ikon']])@endif</span>
              <span>{{ $s['nama'] }}</span>
            </a>
          @endforeach
        </nav>
      @endif
    </div>

    <div class="disc-bar">
      <p class="disc">© {{ date('Y') }} Sehatara. {{ $f['disclaimer'] }}</p>
    </div>
  </div>
</footer>
