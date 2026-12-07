{{-- Tombol geser kiri dan kanan untuk daftar mendatar. Dipakai di dalam elemen dengan atribut data-geser. --}}
<div class="geser-tombol-grup">
  <button type="button" class="geser-tombol" data-geser-prev aria-label="Geser ke kiri" title="Geser ke kiri">@include('partials.icon', ['n' => 'chevronleft'])</button>
  <button type="button" class="geser-tombol" data-geser-next aria-label="Geser ke kanan" title="Geser ke kanan">@include('partials.icon', ['n' => 'chevronright'])</button>
</div>
