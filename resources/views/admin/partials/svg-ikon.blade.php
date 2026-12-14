{{-- Peta ikon (kunci => markup SVG) untuk pratinjau langsung di halaman admin, plus perilaku editor ikon. Dimuat sekali per halaman. --}}
@php
  $semuaIkon = array_values(array_unique(array_merge(array_keys(\App\Services\Logo::IKON), array_keys(\App\Services\Beranda::IKON_KARTU))));
  $petaSvg = [];
  foreach ($semuaIkon as $k) { $petaSvg[$k] = view('partials.icon', ['n' => $k])->render(); }
@endphp
<script>
window.SVG_IKON = @json($petaSvg);
(function () {
  // Editor ikon kartu: pratinjau mengikuti ikon, warna, dan gambar yang dipilih.
  document.querySelectorAll('[data-ei]').forEach(function (root) {
    var tile = root.querySelector('[data-ei-tile]');
    var ikon = root.querySelector('[data-ei-ikon]');
    var warna = root.querySelector('[data-ei-warna]');
    var file = root.querySelector('[data-ei-file]');
    var hapus = root.querySelector('[data-ei-hapus]');
    var awalImg = tile.querySelector('img');
    var awal = awalImg ? awalImg.getAttribute('src') : null;
    var blob = null;

    function segarkan() {
      var url = blob || (awal && !(hapus && hapus.checked) ? awal : null);
      tile.style.setProperty('--c', warna.value);
      tile.innerHTML = url ? '<img class="sx-ico-img" alt="">' : (window.SVG_IKON[ikon.value] || '');
      if (url) { tile.firstChild.src = url; }
    }
    file.addEventListener('change', function () {
      if (blob) { URL.revokeObjectURL(blob); blob = null; }
      if (file.files && file.files[0]) { blob = URL.createObjectURL(file.files[0]); }
      segarkan();
    });
    ikon.addEventListener('change', segarkan);
    warna.addEventListener('input', segarkan);
    if (hapus) { hapus.addEventListener('change', segarkan); }
  });
})();
</script>
