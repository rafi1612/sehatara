{{-- Isi kotak ikon kartu: gambar unggahan admin bila ada, jika tidak ikon SVG bawaan.
     Pemakaian: @include('partials.ikon-kartu', ['ikon' => 'stethoscope', 'gambar' => $url ?? null]) --}}
@if(!empty($gambar))
  <img class="sx-ico-img" src="{{ $gambar }}" alt="" loading="lazy" decoding="async">
@else
  @include('partials.icon', ['n' => $ikon])
@endif
