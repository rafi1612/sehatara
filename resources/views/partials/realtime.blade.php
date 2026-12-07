{{-- Pembaruan langsung. Setiap 3 detik halaman menanyakan sidik jari data (ringan, hanya status).
     Jika ada perubahan dari pasien atau petugas, halaman otomatis dimuat ulang dengan data terbaru.
     Bila pengguna sedang mengisi kolom, pemuatan ditunda dan muncul tombol "Muat ulang" agar isian tidak hilang.
     Parameter: $urlPembaruan (rute pembaruan peran ini). --}}
@php
  $tanggalFilter = request('tanggal');
  $urlCek = $urlPembaruan.(is_string($tanggalFilter) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalFilter) ? '?tanggal='.$tanggalFilter : '');
  $sigAwal = app(\App\Services\PembaruanStatus::class)->sig(auth()->user(), is_string($tanggalFilter) ? $tanggalFilter : null);
@endphp
<div id="pembaruanBanner" role="status" aria-live="polite" hidden
     style="position:fixed;left:50%;bottom:20px;transform:translateX(-50%);z-index:60;background:var(--primary);color:#fff;padding:12px 20px;border-radius:999px;font-weight:700;box-shadow:0 12px 30px -12px rgba(0,0,0,.5);cursor:pointer;border:0;font:inherit">
  Ada pembaruan. Ketuk untuk memuat ulang.
</div>
<div id="pembaruanToast" role="status" aria-live="polite" hidden
     style="position:fixed;left:50%;bottom:20px;transform:translateX(-50%);z-index:60;background:var(--sx-hijau-d,#0A5C39);color:#fff;padding:12px 20px;border-radius:999px;font-weight:700;box-shadow:0 12px 30px -12px rgba(0,0,0,.5);display:flex;align-items:center;gap:10px">
  <span aria-hidden="true" style="width:10px;height:10px;border-radius:50%;background:#FFC72C;display:inline-block"></span>
  Ada data baru. Memperbarui halaman…
</div>
<script>
(function () {
  var URL_CEK = @json($urlCek);
  var sig = @json($sigAwal);
  var JEDA_CEK = 3000;
  var tertunda = false;
  var sudahMuat = false;
  var banner = document.getElementById('pembaruanBanner');
  var toast = document.getElementById('pembaruanToast');

  function sedangMengisi() {
    var a = document.activeElement;
    return !!a && (a.tagName === 'INPUT' || a.tagName === 'TEXTAREA' || a.tagName === 'SELECT' || a.isContentEditable);
  }

  function muatUlang() { if (document.querySelector('[data-pilih]:checked')) { return; } window.location.reload(); }

  function cek() {
    if (document.hidden || sudahMuat) { return; }
    fetch(URL_CEK, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (j) {
        if (!j || !j.sig || j.sig === sig) { return; }
        sig = j.sig;
        if (sedangMengisi()) {
          tertunda = true;
          banner.hidden = false;
          return;
        }
        sudahMuat = true;
        toast.hidden = false;
        setTimeout(muatUlang, 700);
      })
      .catch(function () { /* jaringan putus sementara: coba lagi pada pengecekan berikutnya */ });
  }

  banner.addEventListener('click', muatUlang);
  document.addEventListener('focusout', function () {
    if (tertunda) {
      setTimeout(function () { if (!sedangMengisi()) { muatUlang(); } }, 200);
    }
  });
  // Saat tab kembali aktif, langsung cek tanpa menunggu.
  document.addEventListener('visibilitychange', function () { if (!document.hidden) { cek(); } });
  setInterval(cek, JEDA_CEK);
})();
</script>
