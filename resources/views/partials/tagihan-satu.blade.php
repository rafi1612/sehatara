{{-- Satu tagihan. Parameter: $t (Pembayaran), $k (Konsultasi), $online (bool), $metodeAktif (Collection MetodeBayar). --}}
@php
  $obat = $t->jenis === 'obat';
  $resepT = $obat ? $t->resep : null;
  $lunas = $t->lunas();
  $gratis = $lunas && (int) $t->jumlah === 0;
  $menunggu = $t->status === 'menunggu_pembayaran';
  $bisaPilih = $t->bisaDibayar() && ! $menunggu;
  $rupiah = \App\Models\Pembayaran::rupiah((int) $t->jumlah);
@endphp
<article class="tagihan" id="tagihan-{{ $t->jenis }}" aria-labelledby="judul-tagihan-{{ $t->jenis }}">
  <header class="tagihan-head">
    <div>
      <h3 class="tagihan-judul" id="judul-tagihan-{{ $t->jenis }}">{{ $obat ? 'Tagihan obat' : 'Tarif konsultasi' }}</h3>
      <p class="tagihan-jumlah">{{ $rupiah }}</p>
      <p class="rev tagihan-sub">
        @if($obat && $resepT)
          Resep {{ $resepT->kode }} · harga ditetapkan apoteker
        @else
          {{ $k->doctor->nama }} · {{ $k->tanggal->translatedFormat('d M Y') }}
        @endif
      </p>
    </div>
    <span class="tagihan-chip c-{{ $t->status }}">{{ $t->statusLabel() }}</span>
  </header>

  @if($obat && $resepT && $resepT->items->isNotEmpty())
    <ul class="tagihan-rincian" aria-label="Rincian tagihan obat">
      @foreach($resepT->items as $it)
        <li>
          <span>{{ $it->nama_obat }} <small class="rev">× {{ $it->jumlah }}</small></span>
          <strong>{{ $it->subtotal() !== null ? \App\Models\Pembayaran::rupiah($it->subtotal()) : '—' }}</strong>
        </li>
      @endforeach
      @if((int) $resepT->biaya_layanan > 0)
        <li><span>Biaya layanan apotek</span><strong>{{ \App\Models\Pembayaran::rupiah((int) $resepT->biaya_layanan) }}</strong></li>
      @endif
      @if((int) $resepT->diskon > 0)
        <li><span>Diskon</span><strong>&minus; {{ \App\Models\Pembayaran::rupiah((int) $resepT->diskon) }}</strong></li>
      @endif
    </ul>
  @endif

  @if($lunas)
    <p class="ok-box tagihan-info">
      @if($gratis)
        Tagihan ini tidak dikenakan biaya.
      @else
        Lunas pada {{ $t->lunas_at?->translatedFormat('d F Y, H:i') }} · {{ $t->tujuanLabel() }}. Terima kasih.
      @endif
    </p>
  @else
    @if($obat)
      <p class="rev tagihan-catatan">Resep dan obat baru diberikan setelah tagihan ini lunas.</p>
    @endif

    @if($menunggu)
      <div class="alert-box tagihan-info">Pembayaran online sedang berjalan. Status akan berubah otomatis setelah pembayaran diterima.</div>
      <div class="tagihan-aksi">
        <form method="POST" action="{{ route('akun.pembayaran.online', $k) }}">
          @csrf
          <input type="hidden" name="jenis" value="{{ $t->jenis }}">
          <button class="btn" type="submit">Lanjutkan pembayaran</button>
        </form>
        <form method="POST" action="{{ route('akun.pembayaran.sinkron', $k) }}">
          @csrf
          <input type="hidden" name="jenis" value="{{ $t->jenis }}">
          <button class="btn btn-ghost" type="submit">Periksa status</button>
        </form>
      </div>
    @elseif($t->status === 'menunggu_konfirmasi')
      <div class="alert-box tagihan-info">
        Pilihan Anda: <strong>{{ $t->tujuanLabel() }}</strong>. Menunggu konfirmasi petugas loket. Halaman ini diperbarui otomatis.
      </div>
    @endif

    @if($bisaPilih)
      @if($online)
        <form method="POST" action="{{ route('akun.pembayaran.online', $k) }}" class="tagihan-online">
          @csrf
          <input type="hidden" name="jenis" value="{{ $t->jenis }}">
          <button class="btn btn-lg btn-block" type="submit">Bayar online · {{ $rupiah }}</button>
          <p class="tagihan-catatan">Pilih VA bank, QRIS, e-wallet, kartu, atau gerai ritel di halaman pembayaran aman Midtrans.</p>
        </form>
      @endif

      <form method="POST" action="{{ route('akun.pembayaran.pilih', $k) }}" class="tagihan-manual">
        @csrf
        <input type="hidden" name="jenis" value="{{ $t->jenis }}">
        <fieldset class="metode-grup">
          <legend>{{ $online ? 'Atau bayar dengan transfer atau tunai' : 'Pilih cara bayar' }}</legend>
          <div class="metode-grid">
            <label class="metode">
              <input type="radio" name="pilihan" value="tunai" @checked($t->metode === 'tunai') required>
              <span class="metode-judul">Tunai di loket</span>
              <small class="rev">Bayar langsung ke petugas loket.</small>
            </label>
            @foreach($metodeAktif as $m)
              <label class="metode">
                <input type="radio" name="pilihan" value="{{ $m->id }}" @checked($t->metode_bayar_id === $m->id) required>
                <span class="metode-judul">{{ $m->judulPilihan() }}</span>
                <small class="rev">
                  @if($m->jenis === 'qris')
                    Scan kode QRIS berikut.
                  @else
                    {{ $m->nomor }}@if($m->atas_nama) · a.n. {{ $m->atas_nama }}@endif
                  @endif
                </small>
                @if($m->catatan)<small class="rev">{{ $m->catatan }}</small>@endif
                @if($m->gambar)<img class="metode-qris" src="{{ url('media/'.$m->gambar) }}" alt="Kode QRIS {{ $m->nama }}" loading="lazy">@endif
              </label>
            @endforeach
          </div>
        </fieldset>
        @if($metodeAktif->isEmpty())
          <p class="rev tagihan-catatan">Belum ada rekening atau dompet yang diatur. Hubungi loket untuk membayar.</p>
        @endif
        @if(old('jenis') === $t->jenis)
          @error('metode')<p class="field-err">{{ $message }}</p>@enderror
        @endif
        <p class="tagihan-catatan">Transfer tepat <strong>{{ $rupiah }}</strong>, lalu tunggu konfirmasi petugas.</p>
        <button class="btn btn-ghost btn-block" type="submit">Konfirmasi cara bayar</button>
      </form>
    @endif
  @endif
</article>
