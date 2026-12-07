@extends('layouts.staf')
@section('title', 'Antrean Apotek')
@section('page_title', 'Antrean apotek hari ini')
@section('content')
<p class="rev" style="margin:0 0 14px">Atur harga obat dulu. Pasien membayar, lalu obat disiapkan setelah tagihan obat lunas. Setiap resep ditangani satu apoteker.</p>
<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Antrean</th><th>Pasien & resep</th><th>Obat & harga</th><th>Status</th><th>Ditangani</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($antrean as $a)
          @php
            $resep = $a->resep;
            $berikut = $resep ? (\App\Models\Resep::ALUR_APOTEK[$resep->status] ?? null) : null;
            $labelAksi = ['sedang_disiapkan' => 'Mulai siapkan', 'siap_diambil' => 'Siap & panggil', 'diambil' => 'Sudah diambil'];
            $milikSaya = $resep && (! $resep->apoteker_id || $resep->apoteker_id === $saya);
            $lunas = (bool) $resep?->tagihan?->lunas();
          @endphp
          <tr>
            <td><strong>{{ $a->label }}</strong><br><small class="rev">{{ $a->status }}</small></td>
            <td>
              @if($resep)
                {{ $resep->user?->name ?? 'Akun dihapus' }}<br>
                <small class="rev"><code>{{ $resep->kode }}</code> · dari {{ $resep->doctor->nama }}</small><br>
                <a class="link" href="{{ route('apoteker.resep.cetak', $resep) }}" target="_blank" rel="noopener">Cetak resep</a>
              @endif
            </td>
            <td>
              @if($resep)
                <ul class="ing" style="margin:0">
                  @foreach($resep->items as $it)
                    <li>{{ $it->nama_obat }} · {{ $it->jumlah }} ({{ $it->aturan_pakai }})</li>
                  @endforeach
                </ul>
                @if($resep->harga_diatur_at)
                  <small class="rev">Total {{ \App\Models\Pembayaran::rupiah($resep->totalObat()) }}</small>
                @endif
              @endif
            </td>
            <td>
              {{ $resep ? (\App\Models\Resep::STATUS[$resep->status] ?? $resep->status) : '—' }}
              @if($resep && $resep->harga_diatur_at)
                <br><span class="tagihan-chip c-{{ $lunas ? 'lunas' : 'belum_bayar' }}">{{ $lunas ? 'Sudah dibayar' : 'Menunggu pembayaran' }}</span>
              @endif
            </td>
            <td>
              @if($resep && $resep->apoteker_id)
                <strong>{{ $resep->penangan?->name ?? 'Apoteker' }}</strong>
                @if($resep->apoteker_id === $saya)<br><small class="rev">Anda</small>@endif
              @else
                <small class="rev">Belum ada</small>
              @endif
            </td>
            <td>
              @if($resep && $resep->status !== 'diambil')
                @if(! $resep->harga_diatur_at)
                  <a class="btn btn-sm" href="{{ route('apoteker.harga', $resep) }}">Atur harga</a>
                @elseif(! $lunas)
                  <small class="rev">Menunggu pembayaran pasien</small><br>
                  <a class="link" href="{{ route('apoteker.harga', $resep) }}" style="font-size:13px">Ubah harga</a>
                @elseif($berikut && $milikSaya)
                  <form method="POST" action="{{ route('apoteker.status', $resep) }}">
                    @csrf
                    <input type="hidden" name="status" value="{{ $berikut }}">
                    <button class="btn btn-sm" type="submit">{{ $labelAksi[$berikut] ?? 'Perbarui' }}</button>
                  </form>
                @elseif($berikut)
                  <small class="rev">Ditangani apoteker lain</small>
                @endif
              @elseif($resep)
                <span class="rev">Selesai</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6">Belum ada resep yang diteruskan ke apotek hari ini.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
