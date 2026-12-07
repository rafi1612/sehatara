@extends('layouts.staf')
@section('title', 'Atur harga obat')
@section('page_title', 'Atur harga obat')
@section('actions')
  <a class="btn btn-ghost btn-sm" href="{{ route('apoteker.index') }}">Kembali ke antrean</a>
@endsection
@section('content')
@php
  $rp = fn (int $n) => \App\Models\Pembayaran::rupiah($n);
@endphp
<div class="harga-wrap">
  <form method="POST" action="{{ route('apoteker.harga.simpan', $resep) }}" class="card harga-kartu" id="formHarga">
    @csrf
    <div class="harga-judul">
      <div>
        <h2 class="sub" style="margin:0">Resep {{ $resep->kode }}</h2>
        <p class="rev" style="margin:4px 0 0">Pasien {{ $resep->user?->name ?? 'Akun dihapus' }} · dari {{ $resep->doctor->nama }}</p>
      </div>
      @if($tagihan)
        <span class="tagihan-chip c-{{ $tagihan->status }}">{{ $tagihan->statusLabel() }}</span>
      @endif
    </div>

    @if($terkunci)
      <p class="ok-box" style="margin:14px 0">Tagihan obat sudah lunas. Harga tidak bisa diubah lagi.</p>
    @elseif($tagihan && $tagihan->status === 'menunggu_pembayaran')
      <p class="alert-box" style="margin:14px 0">Pasien sedang membayar lewat pembayaran online. Menyimpan harga baru akan membatalkan transaksi itu.</p>
    @else
      <p class="rev" style="margin:14px 0">Isi harga satuan setiap obat. Setelah disimpan, pasien langsung diberi tahu dan membayar sebelum obat diberikan.</p>
    @endif

    <div class="table-wrap">
      <table class="table harga-tabel">
        <thead>
          <tr><th>Obat</th><th>Dosis & aturan</th><th class="num">Jumlah</th><th class="num">Harga satuan</th><th class="num">Subtotal</th></tr>
        </thead>
        <tbody>
          @foreach($resep->items as $it)
            <tr>
              <td><strong>{{ $it->nama_obat }}</strong></td>
              <td><small class="rev">{{ $it->dosis }} · {{ $it->aturan_pakai }}</small></td>
              <td class="num">{{ $it->jumlah }}</td>
              <td class="num">
                <label class="sr-only" for="harga-{{ $it->id }}">Harga satuan {{ $it->nama_obat }}</label>
                <div class="harga-input-wrap">
                  <span aria-hidden="true">Rp</span>
                  <input id="harga-{{ $it->id }}" class="harga-input" type="number" name="harga[{{ $it->id }}]"
                    min="0" max="50000000" step="100" inputmode="numeric"
                    value="{{ old('harga.'.$it->id, $it->harga_satuan) }}" data-jumlah="{{ $it->jumlah }}" required @disabled($terkunci)>
                </div>
              </td>
              <td class="num" data-subtotal>{{ $it->subtotal() !== null ? $rp($it->subtotal()) : '—' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="harga-grid">
      <div class="field">
        <label for="biaya_layanan">Biaya layanan apotek</label>
        <input id="biaya_layanan" type="number" name="biaya_layanan" min="0" max="50000000" step="100" inputmode="numeric"
          value="{{ old('biaya_layanan', $resep->biaya_layanan) }}" @disabled($terkunci)>
        <small class="rev">Opsional, misalnya biaya racikan.</small>
        @error('biaya_layanan')<p class="field-err">{{ $message }}</p>@enderror
      </div>
      <div class="field">
        <label for="diskon">Diskon</label>
        <input id="diskon" type="number" name="diskon" min="0" max="50000000" step="100" inputmode="numeric"
          value="{{ old('diskon', $resep->diskon) }}" @disabled($terkunci)>
        <small class="rev">Tidak boleh melebihi total obat.</small>
        @error('diskon')<p class="field-err">{{ $message }}</p>@enderror
      </div>
    </div>

    @error('harga')<p class="field-err">{{ $message }}</p>@enderror

    <dl class="harga-total">
      <div><dt>Subtotal obat</dt><dd id="ringkasSubtotal">{{ $rp($resep->subtotalObat()) }}</dd></div>
      <div><dt>Biaya layanan</dt><dd id="ringkasLayanan">{{ $rp((int) $resep->biaya_layanan) }}</dd></div>
      <div><dt>Diskon</dt><dd id="ringkasDiskon">&minus; {{ $rp((int) $resep->diskon) }}</dd></div>
      <div class="total"><dt>Total tagihan obat</dt><dd id="ringkasTotal">{{ $rp($resep->totalObat()) }}</dd></div>
    </dl>

    @unless($terkunci)
      <button class="btn btn-lg btn-block" type="submit">Simpan harga dan tagih pasien</button>
    @endunless
  </form>

  <aside class="card harga-catatan">
    <h3 class="sub" style="margin:0 0 8px">Alurnya</h3>
    <ol class="harga-langkah">
      <li>Isi harga tiap obat. Harga bisa diubah selama pasien belum membayar.</li>
      <li>Pasien membayar online, atau tunai dan transfer yang dikonfirmasi petugas loket.</li>
      <li>Setelah lunas, obat disiapkan dan resep bisa dicetak oleh pasien.</li>
    </ol>
  </aside>
</div>

<script>
(function () {
  var form = document.getElementById('formHarga');
  if (!form) { return; }
  var fmt = new Intl.NumberFormat('id-ID');
  var inputs = form.querySelectorAll('.harga-input');
  var layanan = document.getElementById('biaya_layanan');
  var diskon = document.getElementById('diskon');
  function rp(n) { return 'Rp ' + fmt.format(Math.round(n)); }
  function angka(el) { var v = parseFloat(el && el.value); return isFinite(v) && v > 0 ? v : 0; }
  function hitung() {
    var subtotal = 0;
    inputs.forEach(function (inp) {
      var s = angka(inp) * (parseInt(inp.dataset.jumlah, 10) || 0);
      subtotal += s;
      var sel = inp.closest('tr').querySelector('[data-subtotal]');
      if (sel) { sel.textContent = rp(s); }
    });
    var total = Math.max(0, subtotal + angka(layanan) - angka(diskon));
    document.getElementById('ringkasSubtotal').textContent = rp(subtotal);
    document.getElementById('ringkasLayanan').textContent = rp(angka(layanan));
    document.getElementById('ringkasDiskon').textContent = '\u2212 ' + rp(angka(diskon));
    document.getElementById('ringkasTotal').textContent = rp(total);
  }
  form.addEventListener('input', hitung);
  hitung();
})();
</script>
@endsection
