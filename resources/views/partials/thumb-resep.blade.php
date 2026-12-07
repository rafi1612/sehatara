{{-- Gambar kartu resep. Tanpa foto, memakai ikon SVG sesuai kategori (bukan emoji). --}}
@if($m->gambar)
  @include('partials.thumb', ['m' => $m])
@else
<div class="thumb"><span class="thumb-ico">@include('partials.icon', ['n' => $m->ikonKategori()])</span></div>
@endif
