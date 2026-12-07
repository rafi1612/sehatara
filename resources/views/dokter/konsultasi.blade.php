@extends('layouts.staf')
@section('title', 'Konsultasi '.$k->kode)
@section('page_title', 'Konsultasi '.$k->kode)
@section('content')
<div class="stack" style="max-width:920px">
  <div class="card">
    <div class="konsul-head">
      <span class="status-badge s-{{ $k->status }}">{{ $k->statusLabel() }}</span>
      <span class="rev">{{ $k->tanggal->translatedFormat('l, d F Y') }} · {{ $k->jamMulai() }}–{{ $k->jamSelesai() }}</span>
    </div>
    <h2 class="sub" style="margin-top:12px">{{ $k->user?->name ?? 'Akun dihapus' }}</h2>
    <p class="rev">{{ $k->user?->telepon ?: 'Tanpa nomor telepon' }} · {{ $k->user?->email }}</p>
    @if($k->keluhan)<p style="margin-top:10px"><strong>Keluhan:</strong> {{ $k->keluhan }}</p>@endif
    @if($k->antrean)<p style="margin-top:10px"><span class="badge badge-admin">Antrean {{ $k->antrean->label }}</span></p>@endif
  </div>

  <div class="card">
    <h3 class="sub" style="margin-top:0">Posisi pasien dalam alur</h3>
    @include('partials.alur-konsultasi', ['aktif' => $k->status])
    @if($k->status === 'terjadwal')
      <p class="rev" style="margin-top:12px">Pasien belum check-in. Check-in dilakukan pasien lewat QR di klinik, atau Anda klik status pasien di halaman <a class="link" href="{{ route('dokter.index') }}">Antrean hari ini</a>.</p>
    @elseif($k->status === 'tidak_hadir')
      <p class="rev" style="margin-top:12px">Pasien tercatat tidak hadir karena belum check-in sampai jadwal berakhir.</p>
    @endif
  </div>

  @if(in_array($k->status, ['check_in', 'dalam_konsultasi']))
    <div class="card">
      <h3 class="sub" style="margin-top:0">{{ $k->status === 'check_in' ? 'Langkah berikutnya: mulai konsultasi' : 'Langkah berikutnya: selesaikan konsultasi' }}</h3>
      <p class="rev" style="margin:4px 0 12px">{{ $k->status === 'check_in' ? 'Pasien sudah check-in dan menunggu. Tekan tombol saat pasien masuk ke ruang periksa.' : 'Isi catatan bila perlu, lalu tandai selesai. Setelah selesai, resep dapat diterbitkan.' }}</p>
      <form method="POST" action="{{ route('dokter.status', $k) }}" class="stack">
        @csrf
        <input type="hidden" name="status" value="{{ $k->status === 'check_in' ? 'dalam_konsultasi' : 'selesai' }}">
        <div class="field"><label>Catatan dokter (opsional)</label><textarea name="catatan_dokter" rows="4" maxlength="2000">{{ $k->catatan_dokter }}</textarea></div>
        <div>
          <button class="btn" type="submit">{{ $k->status === 'check_in' ? 'Mulai konsultasi' : 'Tandai konsultasi selesai' }}</button>
        </div>
      </form>
    </div>
  @endif

  <div class="card">
    <h3 class="sub" style="margin-top:0">Resep obat</h3>
    @if($k->resep)
      <p>Resep <strong>{{ $k->resep->kode }}</strong> ·
        <span class="status-badge s-{{ $k->resep->status }}">{{ $k->resep->statusLabel() }}</span></p>
      <ul class="ing">
        @foreach($k->resep->items as $it)
          <li><strong>{{ $it->nama_obat }}</strong> — {{ $it->dosis }}, {{ $it->aturan_pakai }} (jumlah {{ $it->jumlah }})</li>
        @endforeach
      </ul>
      @if($k->resep->catatan)<p class="rev" style="margin-top:10px">Catatan: {{ $k->resep->catatan }}</p>@endif
    @elseif($k->status === 'selesai')
      <p class="rev">Resep resmi diterbitkan setelah pemeriksaan selesai. Isi obat yang diresepkan di bawah ini.</p>
      <form method="POST" action="{{ route('dokter.resep.simpan', $k) }}" class="stack" style="margin-top:12px">
        @csrf
        <div id="daftar-obat"></div>
        <datalist id="daftar-obat-katalog">@foreach($obatKatalog as $o)<option value="{{ $o->nama }}">@endforeach</datalist>
        <div class="inline-aksi">
          <button type="button" class="btn btn-ghost btn-sm" id="tambah-obat">+ Tambah obat</button>
        </div>
        <div class="field"><label>Catatan untuk pasien (opsional)</label><textarea name="catatan" rows="2" maxlength="1000"></textarea></div>
        <label class="check"><input type="checkbox" name="teruskan" value="1" checked> Teruskan ke apotek sekarang (nomor antrean apotek dibuat otomatis)</label>
        <div><button class="btn" type="submit">Terbitkan resep</button></div>
      </form>
    @else
      <p class="rev">Selesaikan konsultasi terlebih dahulu sebelum menerbitkan resep.</p>
    @endif
  </div>

  @if($k->isAktif() && $k->status !== 'dalam_konsultasi')
    <div class="card">
      <h3 class="sub" style="margin-top:0">Batalkan atau tolak jadwal</h3>
      <p class="rev">Gunakan jika Anda berhalangan. Pasien akan diberi tahu, lengkap dengan alasan dan pilihan jadwal ulang.</p>
      <form method="POST" action="{{ route('dokter.batal', $k) }}" class="stack" style="margin-top:12px" onsubmit="return confirm('Batalkan jadwal konsultasi ini?')">
        @csrf
        <div class="field"><label>Alasan pembatalan</label>
          <select name="alasan_kode" required>
            @foreach(\App\Models\Konsultasi::ALASAN_BATAL as $kode => $label)
              <option value="{{ $kode }}" @selected(old('alasan_kode') === $kode)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="field"><label>Keterangan (wajib jika memilih alasan lain)</label>
          <input name="alasan" maxlength="200" value="{{ old('alasan') }}" placeholder="Contoh: ada tugas mendadak">
        </div>
        <div class="field"><label>Sarankan dokter lain (opsional)</label>
          <select name="doctor_rekomendasi_id">
            <option value="">Tidak ada rekomendasi</option>
            @foreach($dokterLain as $d)
              <option value="{{ $d->id }}" @selected((int) old('doctor_rekomendasi_id') === $d->id)>{{ $d->nama }} · {{ $d->namaBidang() }}</option>
            @endforeach
          </select>
        </div>
        <div><button class="btn btn-ghost" type="submit">Batalkan jadwal</button></div>
      </form>
    </div>
  @endif
</div>

@if($k->resep === null && $k->status === 'selesai')
@push('scripts')
<script>
(function () {
  var idx = 0;
  var wrap = document.getElementById('daftar-obat');
  function tambahBaris() {
    var baris = document.createElement('div');
    baris.className = 'baris-obat';
    baris.innerHTML =
      '<div class="field" style="margin:0"><label>Nama obat</label><input name="obat[' + idx + '][nama]" list="daftar-obat-katalog" maxlength="120"></div>' +
      '<div class="field" style="margin:0"><label>Dosis</label><input name="obat[' + idx + '][dosis]" maxlength="60" placeholder="1 tablet"></div>' +
      '<div class="field" style="margin:0"><label>Aturan pakai</label><input name="obat[' + idx + '][aturan]" maxlength="190" placeholder="3x sehari sesudah makan"></div>' +
      '<div class="field" style="margin:0"><label>Jumlah</label><input type="number" min="1" max="999" name="obat[' + idx + '][jumlah]"></div>';
    idx++;
    wrap.appendChild(baris);
  }
  document.getElementById('tambah-obat').addEventListener('click', tambahBaris);
  tambahBaris();
  tambahBaris();
})();
</script>
@endpush
@endif
@endsection
