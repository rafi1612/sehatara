{{-- Popup pemberitahuan dari menu Tampilan & Pembayaran. Bisa ditutup, dan tidak muncul lagi untuk isi yang sama. --}}
@php $pop = \App\Services\TampilanSitus::popup(); @endphp
@if($pop['aktif'] && trim($pop['judul'].$pop['teks']) !== '')
<div class="sx-popup-latar" id="sxPopup" data-versi="{{ $pop['versi'] }}" hidden>
  <div class="sx-popup" role="dialog" aria-modal="true" aria-labelledby="sxPopupJudul" aria-describedby="sxPopupTeks" tabindex="-1">
    <button type="button" class="sx-popup-x" data-tutup aria-label="Tutup pemberitahuan">@include('partials.icon', ['n' => 'x'])</button>
    <span class="sx-popup-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'megaphone'])</span>
    @if($pop['judul'] !== '')<h2 id="sxPopupJudul">{{ $pop['judul'] }}</h2>@endif
    @if($pop['teks'] !== '')<p id="sxPopupTeks">{{ $pop['teks'] }}</p>@endif
    <div class="sx-popup-aksi">
      @if($pop['tombol'] !== '' && $pop['url'] !== '')
        <a class="sx-cta" href="{{ $pop['url'] }}">{{ $pop['tombol'] }}</a>
      @endif
      <button type="button" class="sx-btn-garis" data-tutup>Tutup</button>
    </div>
  </div>
</div>
<script>
(function(){
  var el = document.getElementById('sxPopup');
  if (!el) { return; }
  var kunci = 'sehatara-popup-' + el.getAttribute('data-versi');
  try { if (localStorage.getItem(kunci) === '1') { return; } } catch (e) {}
  var dialog = el.querySelector('.sx-popup');
  var fokusAwal = null;
  function tombolEsc(e){ if (e.key === 'Escape') { tutup(); } }
  function tutup(){
    el.hidden = true;
    document.removeEventListener('keydown', tombolEsc);
    try { localStorage.setItem(kunci, '1'); } catch (e) {}
    if (fokusAwal) { fokusAwal.focus(); }
  }
  el.querySelectorAll('[data-tutup]').forEach(function(b){ b.addEventListener('click', tutup); });
  el.addEventListener('click', function(e){ if (e.target === el) { tutup(); } });
  setTimeout(function(){
    fokusAwal = document.activeElement;
    el.hidden = false;
    dialog.focus();
    document.addEventListener('keydown', tombolEsc);
  }, 600);
})();
</script>
@endif
