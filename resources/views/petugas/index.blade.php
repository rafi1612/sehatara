@extends('layouts.staf')
@section('title', 'Check-in & pembayaran')
@section('page_title', 'Check-in & pembayaran')
@section('actions')
  <a class="btn btn-sm" href="{{ route('petugas.pemindai') }}">Buka pemindai QR</a>
@endsection
@section('content')
@php
  $menungguBayar = $janji->sum(fn ($k) => collect([$k->pembayaran, $k->resep?->tagihan])->filter(fn ($t) => $t && ! $t->lunas())->count());
  $metodeTerpilih = \App\Models\Pembayaran::METODE_MANUAL;
@endphp

<div class="card" style="margin-bottom:16px;display:flex;gap:28px;flex-wrap:wrap">
  <div><small class="rev">Janji hari ini</small><br><b style="font-size:22px">{{ $jumlahHariIni }}</b></div>
  <div><small class="rev">Janji {{ $batasHari }} hari ke depan</small><br><b style="font-size:22px">{{ $janji->count() }}</b></div>
  <div><small class="rev">Tagihan belum lunas</small><br><b style="font-size:22px">{{ $menungguBayar }}</b></div>
</div>

<div class="card" style="margin-bottom:16px">
  <h2 class="sub" style="margin-top:0">Cari dengan kode konsultasi</h2>
  <p class="rev">Untuk pasien yang tidak membawa QR. Ketik kode janji (contoh KNS-0L2QZE) atau tempel isi QR.</p>
  <form method="POST" action="{{ route('petugas.checkin') }}" class="stack" style="margin-top:12px">
    @csrf
    <div class="field" style="margin:0">
      <label for="qr">Kode konsultasi atau isi QR</label>
      <input id="qr" name="qr" maxlength="120" value="{{ old('qr') }}" autocomplete="off" required>
      @error('qr')<p class="field-err">{{ $message }}</p>@enderror
    </div>
    <button class="btn" type="submit">Check-in</button>
  </form>
</div>

<div class="card">
  <h2 class="sub" style="margin-top:0">Janji {{ $batasHari }} hari ke depan</h2>
  <p class="rev">Tagihan konsultasi dan tagihan obat bisa dilunasi di sini. Pasien juga bisa membayar online dari halaman janjinya.</p>

  @forelse($janji->groupBy(fn ($k) => $k->tanggal->format('Y-m-d')) as $tgl => $grup)
    @php $tanggal = \Carbon\Carbon::parse($tgl); @endphp
    <h3 class="sub" style="margin:22px 0 8px;font-size:16px">
      {{ $tanggal->translatedFormat('l, d F Y') }}
      @if($tanggal->isToday())<span class="nav-dot">Hari ini</span>@endif
      <small class="rev">· {{ $grup->count() }} janji</small>
    </h3>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Jam</th><th>Pasien</th><th>Dokter</th><th>Status</th><th>Tagihan</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($grup as $k)
            @php
              $bisaCheckIn = $k->status === 'terjadwal';
              $tagihanBaris = collect([$k->pembayaran, $k->resep?->tagihan])->filter();
            @endphp
            <tr>
              <td>{{ $k->jamMulai() }}–{{ $k->jamSelesai() }}</td>
              <td>{{ $k->user?->name ?? 'Akun dihapus' }}<br><small class="rev"><code>{{ $k->kode }}</code></small></td>
              <td>{{ $k->doctor->nama }}</td>
              <td>
                <span class="status-badge s-{{ $k->status }}">{{ $k->statusLabel() }}</span>
                @if($k->antrean)<br><small class="rev">Antrean {{ $k->antrean->label }}</small>@endif
              </td>
              <td>
                @forelse($tagihanBaris as $p)
                  <div class="petugas-tagihan">
                    <strong>{{ \App\Models\Pembayaran::rupiah((int) $p->jumlah) }}</strong>
                    <small class="rev">{{ $p->jenisLabel() }} · {{ $p->statusLabel() }}@if($p->metode) · {{ $p->tujuanLabel() }}@endif</small>
                    @if(! $p->lunas())
                      <form method="POST" action="{{ route('petugas.pembayaran.lunas', $p) }}" class="petugas-lunas">
                        @csrf
                        <select name="metode" aria-label="Cara bayar">
                          @foreach($metodeTerpilih as $kode => $label)
                            <option value="{{ $kode }}" @selected(($p->metode ?: 'tunai') === $kode)>{{ $label }}</option>
                          @endforeach
                        </select>
                        <button class="btn btn-sm" type="submit" onclick="return confirm('Tandai lunas? Pastikan pembayaran sudah diterima.')">Tandai lunas</button>
                      </form>
                    @endif
                  </div>
                @empty
                  <small class="rev">{{ $k->status === 'selesai' ? 'Tidak ada tagihan' : 'Setelah selesai' }}</small>
                @endforelse
              </td>
              <td>
                @if($bisaCheckIn)
                  <form method="POST" action="{{ route('petugas.checkin.janji', $k) }}">
                    @csrf
                    <button class="btn btn-sm" type="submit">Check-in</button>
                  </form>
                @else
                  <small class="rev">—</small>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @empty
    <p class="rev">Belum ada janji dalam {{ $batasHari }} hari ke depan.</p>
  @endforelse
</div>
@endsection
