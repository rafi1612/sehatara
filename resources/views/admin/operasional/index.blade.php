@extends('layouts.admin')
@section('title', 'Operasional')
@section('page_title', 'Check-in dan operasional')
@section('content')
<div class="dash-grid">
  <div class="stack">
    <div class="card">
      <div class="inline-aksi" style="justify-content:space-between;align-items:center">
        <h3 class="sub" style="margin-top:0">Check-in pasien</h3>
        <a class="btn btn-ghost btn-sm" href="{{ route('admin.operasional.qr') }}">Buka QR Loket</a>
      </div>
      <p class="rev">Pindai QR Code dari layar pasien, atau ketik kode konsultasi (contoh: KNS-AB12CD).</p>
      <form method="POST" action="{{ route('admin.operasional.checkin') }}" class="inline-aksi" style="margin-top:12px">
        @csrf
        <div class="field" style="margin:0;flex:1;min-width:220px"><input id="qr-input" name="qr" required maxlength="120" placeholder="Isi atau pindai QR" autocomplete="off"></div>
        <button class="btn" type="submit">Check-in</button>
      </form>
      <div class="inline-aksi" style="margin-top:14px">
        <a class="btn btn-sm" href="{{ route('admin.operasional.pemindai') }}" target="_blank" rel="noopener">Buka layar pemindai (jendela terpisah)</a>
        <button type="button" class="btn btn-ghost btn-sm" id="btn-kamera" aria-pressed="false">Aktifkan kamera</button>
      </div>
      <p class="hint">Layar pemindai bisa dipindah ke monitor atau tablet lain di meja pendaftaran. Kamera hanya menyala saat Anda mengaktifkannya dan bisa dimatikan kapan saja.</p>
      <div id="pemindai" style="margin-top:14px;max-width:360px"></div>
    </div>

    <div class="card">
      <h3 class="sub" style="margin-top:0">Konsultasi hari ini</h3>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Jam</th><th>Pasien</th><th>Dokter</th><th>Status</th><th>Batalkan</th></tr></thead>
          <tbody>
            @forelse($konsultasi as $k)
              <tr>
                <td>{{ $k->jamMulai() }}</td>
                <td>{{ $k->user?->name ?? 'Akun dihapus' }}<br><small class="rev">{{ $k->kode }}</small></td>
                <td>{{ $k->doctor->nama }}</td>
                <td><span class="status-badge s-{{ $k->status }}">{{ $k->statusLabel() }}</span></td>
                <td>
                  @if($k->isAktif() && $k->status !== 'dalam_konsultasi')
                    <form method="POST" action="{{ route('admin.operasional.batal', $k) }}" class="inline-aksi" onsubmit="return confirm('Batalkan jadwal ini?')">
                      @csrf
                      <input name="alasan" required maxlength="200" placeholder="Alasan" style="min-width:140px">
                      <button class="btn btn-ghost btn-sm" type="submit">Batalkan</button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="5">Belum ada konsultasi hari ini.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card">
    <h3 class="sub" style="margin-top:0">Antrean hari ini</h3>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Loket</th><th>Nomor</th><th>Pasien</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($antrean as $a)
            <tr>
              <td>{{ $a->loket === 'apotek' ? 'Apotek' : ($a->konsultasi?->doctor?->nama ?? $a->loket) }}</td>
              <td><strong>{{ $a->label }}</strong></td>
              <td>{{ $a->konsultasi?->user?->name ?? $a->resep?->user?->name ?? '—' }}</td>
              <td>{{ $a->status }}</td>
            </tr>
          @empty
            <tr><td colspan="4">Belum ada antrean hari ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
(function () {
  var tombol = document.getElementById('btn-kamera');
  if (!tombol) return;
  var pemindai = null, aktif = false;

  function atur(on) {
    aktif = on;
    tombol.textContent = on ? 'Matikan kamera' : 'Aktifkan kamera';
    tombol.setAttribute('aria-pressed', on ? 'true' : 'false');
  }
  function matikan() {
    if (!pemindai) { atur(false); return Promise.resolve(); }
    var p = pemindai;
    pemindai = null;
    return p.stop().catch(function () {}).then(function () { try { p.clear(); } catch (e) {} atur(false); });
  }

  tombol.addEventListener('click', function () {
    if (aktif) { matikan(); return; }
    if (typeof Html5Qrcode === 'undefined') {
      alert('Pemindai kamera tidak tersedia. Ketik kode secara manual.');
      return;
    }
    pemindai = new Html5Qrcode('pemindai');
    pemindai.start({ facingMode: 'environment' }, { fps: 10, qrbox: 220 }, function (teks) {
      var input = document.getElementById('qr-input');
      input.value = teks;
      matikan().then(function () { input.form.submit(); });
    }).then(function () { atur(true); }).catch(function () {
      pemindai = null; atur(false);
      alert('Kamera tidak dapat diakses. Ketik kode secara manual.');
    });
  });
  window.addEventListener('pagehide', function () { if (pemindai) pemindai.stop().catch(function () {}); });
})();
</script>
@endpush
@endsection
