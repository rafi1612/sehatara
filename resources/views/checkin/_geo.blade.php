{{-- Mengambil lokasi sebelum formulir check-in dikirim. Bila lokasi gagal diambil, formulir tetap dikirim
     dan server yang menolak dengan pesan yang jelas. Hanya dipakai pada formulir dengan atribut data-geo. --}}
<script>
(function () {
  document.querySelectorAll('form[data-geo]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (form.dataset.siap === '1') { return; }
      e.preventDefault();

      function kirim(lat, lng) {
        if (lat !== null) {
          form.elements.lat.value = lat;
          form.elements.lng.value = lng;
        }
        form.dataset.siap = '1';
        form.submit();
      }

      if (!navigator.geolocation) { kirim(null, null); return; }
      navigator.geolocation.getCurrentPosition(
        function (p) { kirim(p.coords.latitude, p.coords.longitude); },
        function () { kirim(null, null); },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
      );
    });
  });
})();
</script>
