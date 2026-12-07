@extends('layouts.admin')
@section('title', 'QR Loket')
@section('page_title', 'QR Loket check-in')
@section('content')
<div class="card" style="max-width:720px;text-align:center">
  <p class="rev">Tempelkan layar ini di meja pendaftaran atau tampilkan di layar. Pasien memindai QR dengan kamera HP untuk check-in sendiri.</p>

  <div id="qr-loket" style="display:inline-block;padding:16px;background:#fff;border-radius:16px;margin:16px 0"></div>

  <p class="rev" id="qr-status">QR diperbarui otomatis setiap 5 menit.</p>
  <p><small>Berganti dalam <span id="qr-sisa">{{ $sisa }}</span> detik</small></p>

  <p style="margin-top:14px"><a class="link" href="{{ route('admin.operasional.index') }}">← Kembali ke check-in &amp; antrean</a></p>
</div>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
  var kotak = document.getElementById('qr-loket');
  var status = document.getElementById('qr-status');
  var sisa = document.getElementById('qr-sisa');
  var terakhir = @json($url);

  function gambar(url) {
    if (!window.QRCode) {
      status.textContent = 'Pustaka QR tidak dapat dimuat. Periksa koneksi internet.';
      return;
    }
    kotak.textContent = '';
    new QRCode(kotak, { text: url, width: 360, height: 360, correctLevel: QRCode.CorrectLevel.M });
  }

  function segarkan() {
    fetch(@json(route('admin.operasional.qr.data')), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin', cache: 'no-store' })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(function (d) {
        if (d.url !== terakhir) {
          terakhir = d.url;
          gambar(d.url);
        }
        sisa.textContent = d.sisa;
        status.textContent = 'QR diperbarui otomatis. Terakhir dicek ' + new Date().toLocaleTimeString('id-ID');
      })
      .catch(function () {
        status.textContent = 'Gagal memperbarui QR. Muat ulang halaman ini.';
      });
  }

  gambar(terakhir);
  setInterval(segarkan, 15000);
})();
</script>
@endpush
