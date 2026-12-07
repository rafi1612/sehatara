{{-- Tagihan pasien. Satu konsultasi bisa punya dua tagihan: tarif konsultasi (setelah dokter menandai selesai)
     dan tagihan obat (harga dari apoteker). Resep baru diberikan setelah tagihan obat lunas. Parameter: $k (Konsultasi). --}}
@php
  $tagihanKonsul = $k->pembayaran;
  $resepK = $k->resep;
  $tagihanObat = $resepK?->tagihan;
  $online = app(\App\Services\MidtransGateway::class)->aktif();
  $metodeAktif = \App\Models\MetodeBayar::aktif()->orderBy('urutan')->orderBy('nama')->get();
  $daftar = collect([$tagihanKonsul, $tagihanObat])->filter()->values();
@endphp

@if($daftar->isNotEmpty())
  <div class="tagihan-stack" id="pembayaran">
    @foreach($daftar as $t)
      @include('partials.tagihan-satu', ['t' => $t, 'k' => $k, 'online' => $online, 'metodeAktif' => $metodeAktif])
    @endforeach
  </div>
@elseif($k->status === 'selesai' && ! $resepK && (int) ($k->doctor->biaya ?? 0) === 0)
  <article class="card"><p class="rev" style="margin:0">Konsultasi ini gratis, tidak ada tagihan.</p></article>
@endif

@if($resepK && ! $tagihanObat)
  <article class="card tagihan-tunggu" id="tagihan-obat-menunggu">
    <h3 class="sub" style="margin:0 0 6px">Tagihan obat</h3>
    @if($resepK->status === 'diterbitkan')
      <p class="rev" style="margin:0">Resep {{ $resepK->kode }} belum dikirim ke apotek. Kirim dari halaman resep, lalu apoteker akan menghitung harga obat.</p>
    @else
      <p class="rev" style="margin:0">Apoteker sedang menghitung harga obat Anda. Tagihan obat akan muncul di sini.</p>
    @endif
  </article>
@endif
