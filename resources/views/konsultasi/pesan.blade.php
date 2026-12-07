@extends('layouts.app')
@section('title', 'Pesan Konsultasi | SehatKu')
@section('content')
@php
  $semuaSlot = collect($slot ?? []);
  $jumlahKosong = $semuaSlot->where('status', 'kosong')->count();
  // Jam dikelompokkan agar mudah dipindai: pagi (sebelum 11), siang (11 sampai 14), sore (15 ke atas).
  $kelompok = $semuaSlot->groupBy(function ($s) {
      $j = (int) substr($s['jam'], 0, 2);
      return $j < 11 ? 'Pagi' : ($j < 15 ? 'Siang' : 'Sore');
  });
  $bisaMemesan = auth()->check() && auth()->user()->isPasien();
  $dijeda = $dokter->menerima_janji === false;
  // Tombol pesan dikunci dari server bila tidak ada jam yang bisa dipesan, supaya tampilannya konsisten dengan skrip.
  $terkunci = $dijeda || $semuaSlot->isEmpty() || $jumlahKosong === 0;
  $jadwalHari = $dokter->jadwalPerHari();
  // Spesialis hanya ditampilkan bila berbeda dari nama bidang, supaya tidak tertulis dua kali.
  $tampilSpesialis = filled($dokter->spesialis) && $dokter->spesialis !== $dokter->namaBidang();
@endphp
<section class="fitur">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('konsultasi.index') }}">Konsultasi dokter</a> / {{ $dokter->nama }}</div>

  {{-- Kartu profil: identitas dokter, lalu jadwal dan lama konsultasi di bawahnya, tidak bertumpuk. --}}
  <div class="card profil-dokter">
    <div class="profil-dokter-atas">
      @include('partials.avatar', ['m' => $dokter])
      <div class="profil-dokter-teks">
        <span class="tag">{{ $dokter->namaBidang() }}</span>
        <h1>{{ $dokter->nama }}</h1>
        @if($tampilSpesialis)<p class="profil-spesialis">{{ $dokter->spesialis }}</p>@endif
      </div>
    </div>

    <div class="profil-info">
      <div class="info-kotak">
        <span class="info-label">Jadwal praktik</span>
        @if(count($jadwalHari))
          <ul class="jadwal-hari">
            @foreach($jadwalHari as $j)
              <li><b>{{ $j['hari'] }}</b><span>{{ $j['jam'] }}</span></li>
            @endforeach
          </ul>
        @else
          <span class="info-isi">{{ $dokter->ringkasanJadwal() }}</span>
        @endif
      </div>
    </div>
  </div>

  @if($dijeda)
    <div class="callout warn" style="margin-top:18px">
      <span class="ci">@include('partials.icon', ['n' => 'alert'])</span>
      <div><strong>Dokter ini sementara tidak menerima janji baru.</strong>Silakan coba lagi nanti atau <a href="{{ route('konsultasi.index') }}">pilih dokter lain</a>.</div>
    </div>
  @endif

  {{-- Panduan singkat untuk pasien. --}}
  <ol class="panduan-pesan" aria-label="Cara memesan">
    <li><span class="pn">1</span>Pilih tanggal</li>
    <li><span class="pn">2</span>Ketuk satu jam yang kosong</li>
    <li><span class="pn">3</span>Tekan &ldquo;Pesan jadwal ini&rdquo;</li>
  </ol>

  <div class="booking">
    <div class="booking-main">
      <h2 class="langkah-judul"><span class="langkah-no">1</span> Pilih tanggal</h2>
      <p class="bantu">Angka di bawah tanggal menunjukkan jumlah jam yang masih kosong. Tanggal yang bertuliskan &ldquo;Penuh&rdquo; belum bisa dipesan.</p>
      <div class="tgl-strip" role="navigation" aria-label="Pilih tanggal">
        @foreach($hari as $h)
          <a href="{{ route('konsultasi.jadwal', ['doctor' => $dokter, 'tanggal' => $h['tanggal']->format('Y-m-d')]) }}"
             class="tgl {{ $h['tanggal']->isSameDay($tanggal) ? 'on' : '' }} {{ $h['kosong'] ? '' : 'habis' }}"
             @if($h['tanggal']->isSameDay($tanggal)) aria-current="date" @endif>
            <span class="hr">{{ $h['tanggal']->translatedFormat('D') }}</span>
            <b>{{ $h['tanggal']->format('d') }}</b>
            <span class="bln">{{ $h['tanggal']->translatedFormat('M') }}</span>
            <em>{{ $h['kosong'] ? $h['kosong'].' jam kosong' : 'Penuh' }}</em>
          </a>
        @endforeach
      </div>

      <h2 class="langkah-judul"><span class="langkah-no">2</span> Pilih jam <small>{{ $tanggal->translatedFormat('l, d F Y') }}</small></h2>
      <p class="bantu">Ketuk salah satu kartu jam. Jam yang diberi garis coret sudah dipesan orang lain.</p>

      <form method="POST" action="{{ route('konsultasi.pesan', $dokter) }}" class="card form-pesan" id="formPesan">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">

        @if($semuaSlot->isEmpty())
          <div class="slot-kosong-info">
            <strong>Tidak ada jadwal praktik pada tanggal ini.</strong>
            Pilih tanggal lain di atas.
          </div>
        @else
          <div class="legenda-titik" aria-hidden="true">
            <span><i class="titik-kosong"></i> Bisa dipilih</span>
            <span><i class="titik-pilih"></i> Pilihan Anda</span>
            <span><i class="titik-isi"></i> Sudah dipesan</span>
          </div>

          @foreach(['Pagi', 'Siang', 'Sore'] as $nama)
            @if(isset($kelompok[$nama]))
              <div class="slot-kelompok">
                <h3>{{ $nama }} <small>{{ $kelompok[$nama]->where('status', 'kosong')->count() }} jam kosong</small></h3>
                <div class="slot-grid">
                  @foreach($kelompok[$nama] as $s)
                    @if($s['status'] === 'kosong')
                      <label class="slot-opsi">
                        <input type="radio" name="jam" value="{{ $s['jam'] }}" data-selesai="{{ $s['selesai'] }}" required @disabled($dijeda)>
                        <span class="slot-jam">{{ $s['jam'] }}</span>
                        <small>sampai {{ $s['selesai'] }}</small>
                        <span class="slot-centang" aria-hidden="true">@include('partials.icon', ['n' => 'check'])</span>
                      </label>
                    @else
                      <div class="slot-opsi terisi" aria-disabled="true" title="Jam ini sudah dipesan">
                        <span class="slot-jam">{{ $s['jam'] }}</span>
                        <small>Sudah dipesan</small>
                      </div>
                    @endif
                  @endforeach
                </div>
              </div>
            @endif
          @endforeach
        @endif

        <div class="field keluhan-box">
          <label for="keluhan">Keluhan singkat <span class="opsi">(boleh dikosongkan)</span></label>
          <textarea id="keluhan" name="keluhan" rows="3" maxlength="500" placeholder="Contoh: demam dua hari dan batuk ringan"></textarea>
          <span class="hint">Membantu dokter menyiapkan konsultasi. Maksimal 500 karakter.</span>
        </div>
      </form>
    </div>

    <aside class="card ringkasan" aria-label="Ringkasan janji">
      <div class="ringkasan-kepala">
        <small>Ringkasan janji Anda</small>
        <strong>{{ $dokter->nama }}</strong>
      </div>
      <div class="ringkasan-isi">
        <dl>
          <div><dt>Bidang</dt><dd>{{ $dokter->namaBidang() }}</dd></div>
          <div><dt>Tanggal</dt><dd>{{ $tanggal->translatedFormat('D, d M Y') }}</dd></div>
          <div style="border-bottom:0"><dt>Jam</dt><dd id="sumJam" class="belum">Belum dipilih</dd></div>
        </dl>
      </div>
      <div class="ringkasan-aksi">
        @if($bisaMemesan)
          <button class="btn btn-lg" type="submit" form="formPesan" id="btnPesan" data-terkunci="{{ $terkunci ? '1' : '0' }}" @disabled($terkunci)>Pesan jadwal ini</button>
          <p class="catatan" id="catatanPesan">
            @if($dijeda) Dokter sedang tidak menerima janji baru.
            @elseif($semuaSlot->isEmpty()) Tidak ada jadwal pada tanggal ini.
            @elseif($jumlahKosong === 0) Tidak ada jam kosong pada tanggal ini. Pilih tanggal lain.
            @else Pilih satu jam dulu, lalu tekan tombol di atas.
            @endif
          </p>
          <p class="catatan-kecil">Setelah memesan, Anda akan melihat kode janji dan QR check-in untuk janji tersebut.</p>
        @elseif(auth()->check())
          <p class="catatan">Hanya akun pasien yang dapat memesan konsultasi.</p>
        @else
          <a class="btn btn-lg" href="{{ route('masuk') }}">Masuk untuk memesan</a>
          <p class="catatan">Belum punya akun? <a class="link" href="{{ route('daftar') }}">Daftar gratis</a></p>
        @endif
      </div>
    </aside>
  </div>
</section>
@endsection

@push('scripts')
<script>
  // Tombol pesan aktif hanya setelah satu jam dipilih. Ringkasan di samping ikut berubah.
  (function(){
    var form = document.getElementById('formPesan');
    if (!form) return;
    var sum = document.getElementById('sumJam');
    var btn = document.getElementById('btnPesan');
    var cat = document.getElementById('catatanPesan');
    var terkunci = btn && btn.dataset.terkunci === '1';

    function perbarui() {
      var pilih = form.querySelector('input[name="jam"]:checked');

      if (sum) {
        sum.textContent = pilih ? pilih.value + ' – ' + (pilih.dataset.selesai || '') : 'Belum dipilih';
        sum.className = pilih ? 'terpilih' : 'belum';
      }
      if (btn && !terkunci) btn.disabled = !pilih;
      if (cat && !terkunci) {
        cat.textContent = pilih
          ? 'Jam sudah dipilih. Tekan tombol di atas untuk memesan. Anda masih bisa mengganti jam sebelum memesan.'
          : 'Pilih satu jam dulu, lalu tekan tombol di atas.';
      }
      form.querySelectorAll('.slot-opsi').forEach(function (kartu) {
        kartu.classList.toggle('dipilih', !!kartu.querySelector('input:checked'));
      });
    }

    form.addEventListener('change', perbarui);
    perbarui();
  })();
</script>
@endpush
