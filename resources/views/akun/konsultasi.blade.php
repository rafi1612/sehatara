@extends('layouts.akun')
@section('title', 'Konsultasi '.$k->kode.' | SehatKu')
@section('panel')
<section class="fitur">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('akun.index') }}">Akun saya</a> / {{ $k->kode }}</div>

  <div class="dash-grid">
    <div class="stack">
      <article class="card">
        <div class="konsul-head">
          <span class="status-badge s-{{ $k->status }}">{{ $k->statusLabel() }}</span>
          <code>{{ $k->kode }}</code>
        </div>
        <h1 class="title" style="font-size:28px;margin:10px 0 4px">{{ $k->doctor->nama }}</h1>
        <p class="rev">{{ $k->doctor->namaBidang() }} · {{ $k->doctor->spesialis }}</p>
        <p style="margin-top:12px"><strong>{{ $k->tanggal->translatedFormat('l, d F Y') }}</strong> · pukul {{ $k->jamMulai() }}–{{ $k->jamSelesai() }}</p>
        @if($k->keluhan)<p class="prose-sm"><strong>Keluhan:</strong> {{ $k->keluhan }}</p>@endif

        @if($k->status === 'tidak_hadir')
          <div class="alert-box" style="margin-top:12px">
            Janji ini tercatat tidak hadir karena belum check-in hingga jadwal berakhir.
          </div>
        @endif

        @if($k->status === 'batal_dokter')
          <div class="alert-box" style="margin-top:12px">
            Jadwal ini dibatalkan {{ $k->dibatalkan_oleh === 'admin' ? 'oleh admin' : 'oleh dokter' }}{{ $k->alasan_batal ? ': '.$k->alasan_batal : '' }}.
            @if($k->rekomendasi)
              Dokter yang disarankan: <strong>{{ $k->rekomendasi->nama }}</strong>.
            @endif
            <a class="link" href="{{ route('akun.jadwal-ulang', $k) }}">Pilih jadwal ulang →</a>
          </div>
        @endif
        @if($k->status === 'dijadwal_ulang' && $k->ulang)
          <p class="rev" style="margin-top:12px">Jadwal ini sudah dipindahkan. <a class="link" href="{{ route('akun.konsultasi', $k->ulang) }}">Lihat jadwal baru</a></p>
        @endif
        @if($k->asal)
          <p class="rev" style="margin-top:12px">Jadwal ini merupakan penjadwalan ulang dari {{ $k->asal->kode }}.</p>
        @endif
        @if($k->status === 'selesai' && $k->catatan_dokter)
          <div class="ok-box" style="margin-top:12px"><strong>Catatan dokter:</strong> {{ $k->catatan_dokter }}</div>
        @endif
      </article>

      @include('partials.kartu-pembayaran', ['k' => $k])

      @if(in_array($k->status, ['terjadwal', 'check_in', 'dalam_konsultasi', 'selesai']))
        <article class="card">
          <h3 class="sub" style="margin-top:0">Alur konsultasi Anda</h3>
          @include('partials.alur-konsultasi', ['aktif' => $k->status, 'sebagai' => 'pasien'])
          @if($k->status === 'terjadwal')
            @php $buka = $k->waktuMulai()->subMinutes(\App\Services\KonsultasiService::CHECK_IN_SEBELUM_MENIT); @endphp
            <div class="alert-box" style="margin-top:14px">
              <strong>Langkah berikutnya:</strong> datang ke klinik dan check-in dengan memindai QR loket atau menunjukkan QR di samping.
              Check-in dibuka {{ $buka->isSameDay($k->tanggal) ? 'pukul '.$buka->format('H:i') : $buka->translatedFormat('l, d F Y \p\u\k\u\l H:i') }} dan ditutup pukul {{ $k->jamSelesai() }}.
            </div>
          @elseif($k->status === 'check_in')
            <p class="rev" style="margin-top:12px"><strong>Langkah berikutnya:</strong> tunggu di ruang tunggu sampai nomor antrean Anda dipanggil.</p>
          @elseif($k->status === 'dalam_konsultasi')
            <p class="rev" style="margin-top:12px"><strong>Langkah berikutnya:</strong> selesaikan pemeriksaan bersama dokter.</p>
          @endif
        </article>
      @endif

      @if($k->antrean)
        <article class="card">
          <h3 class="sub" style="margin-top:0">Antrean konsultasi</h3>
          <div class="antrean-box">
            <span>Nomor Anda</span>
            <b class="antrean-nomor">{{ $k->antrean->label }}</b>
            <small class="antrean-info">
              @if($k->antrean->status === 'dipanggil') Silakan menuju ruang dokter.
              @elseif($k->antrean->status === 'selesai') Konsultasi selesai.
              @elseif($k->antrean->status === 'dilewati') Nomor ini dilewati.
              @else {{ $didepan > 0 ? $didepan.' pasien di depan Anda.' : 'Anda berikutnya, mohon bersiap.' }}
              @endif
            </small>
          </div>
        </article>
      @endif

      @if($k->resep)
        <article class="card">
          <h3 class="sub" style="margin-top:0">Resep obat</h3>
          <p>Resep {{ $k->resep->kode }} · <span class="status-badge s-{{ $k->resep->status }}">{{ $k->resep->statusLabel() }}</span></p>
          @unless($k->resep->tagihan?->lunas())
            <p class="rev">Tagihan obat harus lunas sebelum resep diberikan.</p>
          @endunless
          @if($k->resep->antrean)
            <div class="antrean-box">
              <span>Nomor antrean obat</span>
              <b class="antrean-nomor">{{ $k->resep->antrean->label }}</b>
              <small class="antrean-info">
                @if($k->resep->antrean->status === 'dipanggil') Obat siap. Silakan ke loket apotek.
                @elseif($k->resep->antrean->status === 'selesai') Obat sudah diambil.
                @else Tunggu nomor Anda dipanggil di loket apotek.
                @endif
              </small>
            </div>
          @else
            <p class="rev">Resep belum diteruskan ke apotek. Teruskan dari halaman resep untuk mendapat nomor antrean obat.</p>
          @endif
          <a class="btn btn-ghost btn-sm" href="{{ route('akun.resep', $k->resep) }}">Lihat resep dan pelayanan apotek</a>
        </article>
      @endif
    </div>

    <aside class="stack">
      @if(in_array($k->status, ['terjadwal', 'check_in']))
        <article class="card">
          <h3 class="sub" style="margin-top:0">QR check-in janji ini</h3>
          <p class="rev">Tunjukkan QR ini kepada petugas saat Anda tiba di klinik. Check-in dibuka 60 menit sebelum jam janji.</p>
          <p class="rev" style="margin-top:8px">QR pribadi Anda untuk semua janji ada di <a class="link" href="{{ route('akun.index') }}">Profil Saya</a>.</p>
          <div class="qr-box" id="qr-box" data-isi="{{ $k->qrIsi() }}" style="margin-top:12px"></div>
          <p class="rev" style="margin-top:12px">Jika QR tidak terbaca, sebutkan kode <strong class="kode-besar">{{ $k->kode }}</strong></p>
        </article>
      @endif

      @if($tanpaQr && $k->status === 'terjadwal')
        <article class="card">
          <h3 class="sub" style="margin-top:0">Check-in tanpa QR</h3>
          <p class="rev">Gunakan jika QR tidak dapat dipindai. Check-in dibuka 60 menit sebelum jadwal.</p>
          <form method="POST" action="{{ route('akun.checkin', $k) }}" class="stack" style="margin-top:12px" @if($geofence) data-geo @endif>
            @csrf
            <input type="hidden" name="lat" value="">
            <input type="hidden" name="lng" value="">
            <button class="btn btn-block" type="submit">Check-in sekarang</button>
          </form>
        </article>
      @endif

      @if($k->status === 'terjadwal')
        <article class="card">
          @if($bisaBatal)
            <form method="POST" action="{{ route('akun.batal', $k) }}" class="stack" onsubmit="return confirm('Batalkan konsultasi ini?')">
              @csrf
              <div class="field" style="margin:0"><label>Alasan (opsional)</label><input name="alasan" maxlength="200"></div>
              <button class="btn btn-ghost btn-block" type="submit">Batalkan konsultasi</button>
            </form>
            <p class="rev" style="margin-top:10px">Pembatalan dapat dilakukan sampai pukul {{ $batasBatal->translatedFormat('H:i') }}, sebelum jadwal.</p>
          @else
            <p class="rev">Batas pembatalan telah lewat. Silakan hubungi petugas klinik untuk perubahan jadwal.</p>
          @endif
        </article>
      @endif
    </aside>
  </div>
</section>

@if(in_array($k->status, ['terjadwal', 'check_in']) || $tanpaQr)
@push('scripts')
@if(in_array($k->status, ['terjadwal', 'check_in']))
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
  var el = document.getElementById('qr-box');
  if (el && window.QRCode) {
    new QRCode(el, { text: el.dataset.isi, width: 200, height: 200, correctLevel: QRCode.CorrectLevel.M });
  }
})();
</script>
@endif
@if($tanpaQr)
@include('checkin._geo')
@endif
@endpush
@endif
@endsection
