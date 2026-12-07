@extends('layouts.akun')
@section('title', 'Resep '.$resep->kode.' | SehatKu')
@section('panel')
<section class="fitur">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('akun.index') }}">Akun saya</a> / Resep</div>

  <article class="card">
    <div class="konsul-head">
      <h1 class="title" style="font-size:26px;margin:0">Resep {{ $resep->kode }}</h1>
      <span class="status-badge s-{{ $resep->status }}">{{ $resep->statusLabel() }}</span>
    </div>
    <p class="rev" style="margin-top:6px">Resep resmi dari {{ $resep->doctor->nama }} · {{ $resep->created_at->translatedFormat('d F Y') }}</p>

    @if($resep->tagihan)
      <p style="margin-top:12px">Tagihan obat: <strong>{{ \App\Models\Pembayaran::rupiah((int) $resep->tagihan->jumlah) }}</strong> · {{ $resep->tagihan->statusLabel() }}</p>
    @endif

    @if(! $lunas)
      <div class="callout tip" style="margin-top:16px">
        <span class="ci">@include('partials.icon', ['n' => 'lock'])</span>
        <div>
          <strong>Resep belum bisa diberikan</strong>
          Isi resep dan salinan untuk dicetak baru tampil setelah tagihan obat lunas.
          <br><a class="link" href="{{ route('akun.konsultasi', $resep->konsultasi_id) }}">Buka tagihan obat →</a>
        </div>
      </div>
    @else
      <p style="margin-top:10px"><a class="btn btn-ghost btn-sm" href="{{ route('akun.resep.cetak', $resep) }}" target="_blank" rel="noopener">Cetak atau simpan PDF</a></p>

      <h3 class="sub">Daftar obat</h3>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Obat</th><th>Dosis</th><th>Aturan pakai</th><th>Jumlah</th></tr></thead>
          <tbody>
            @foreach($resep->items as $it)
              <tr><td><strong>{{ $it->nama_obat }}</strong></td><td>{{ $it->dosis }}</td><td>{{ $it->aturan_pakai }}</td><td>{{ $it->jumlah }}</td></tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if($resep->catatan)
        <div class="callout tip" style="margin-top:16px"><span class="ci">@include('partials.icon', ['n' => 'info'])</span><div><strong>Catatan dokter</strong>{{ $resep->catatan }}</div></div>
      @endif
    @endif
  </article>

  <article class="card" style="margin-top:14px">
    <h3 class="sub" style="margin-top:0">Pelayanan apotek</h3>
    @if($resep->antrean)
      @php $statusAntrean = ['menunggu' => 'Menunggu giliran', 'dipanggil' => 'Silakan ke loket apotek', 'selesai' => 'Selesai', 'dilewati' => 'Dilewati']; @endphp
      <div class="antrean-box">
        <span>Nomor antrean apotek</span>
        <b class="antrean-nomor">{{ $resep->antrean->label }}</b>
        <small class="antrean-info">{{ $statusAntrean[$resep->antrean->status] ?? $resep->antrean->status }}</small>
      </div>
    @endif

    @if($resep->status === 'diterbitkan')
      <p class="rev" style="margin:12px 0">Resep ini belum dikirim ke apotek. Kirim sekarang untuk mendapatkan nomor antrean apotek.</p>
      <form method="POST" action="{{ route('akun.resep.kirim', $resep) }}">
        @csrf
        <button class="btn" type="submit">Kirim ke apotek</button>
      </form>
    @endif
  </article>
</section>
@endsection
