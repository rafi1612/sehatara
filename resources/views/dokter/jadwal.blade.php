@extends('layouts.staf')
@section('title', 'Jadwal Praktik')
@section('page_title', 'Jadwal praktik')
@section('content')
<div class="stack">
  <div class="card saklar">
    <div>
      <h3 class="sub" style="margin:0">Terima janji baru</h3>
      <p class="rev" style="margin:4px 0 0">
        @if($dokter->menerima_janji)
          Pasien dapat memesan jam yang tersedia. Matikan sementara jika Anda perlu menjeda pemesanan tanpa menghapus jadwal.
        @else
          Pemesanan baru sedang dijeda. Pasien tidak melihat jam kosong, sedangkan janji yang sudah ada tetap berlaku.
        @endif
      </p>
    </div>
    <form method="POST" action="{{ route('dokter.terima-janji') }}" class="aksi-baris">
      @csrf @method('PATCH')
      <span class="status-badge {{ $dokter->menerima_janji ? 's-selesai' : 's-batal_dokter' }}">{{ $dokter->menerima_janji ? 'Aktif' : 'Dijeda' }}</span>
      <button class="btn btn-ghost btn-sm" type="submit">{{ $dokter->menerima_janji ? 'Jeda pemesanan' : 'Buka kembali' }}</button>
    </form>
  </div>

  <div class="dash-grid">
    <div class="stack">
      <div class="card">
        <h3 class="sub" style="margin-top:0"><span class="langkah-no">1</span> Jadwal praktik mingguan</h3>
        <p class="rev">Slot konsultasi dihitung otomatis dari jadwal yang aktif. Hari tanpa jadwal aktif tidak bisa dipesan pasien. Untuk menutup atau menambah slot di satu tanggal saja, pakai <a class="link" href="{{ route('dokter.slot') }}">Atur slot per tanggal</a>.</p>
        <div class="pekan-grid" style="margin-top:12px">
          @foreach($hari as $n => $nama)
            @php $aktifHari = $aturan->where('hari', $n)->where('aktif', true); $mati = $aturan->where('hari', $n)->where('aktif', false); @endphp
            <div class="pekan-hari {{ $aktifHari->isNotEmpty() ? 'buka' : '' }}">
              <strong>{{ $nama }}</strong>
              @forelse($aktifHari as $r)<small>{{ $r->rentang() }}</small>@empty<small>{{ $mati->isNotEmpty() ? 'Dimatikan' : 'Tidak praktik' }}</small>@endforelse
            </div>
          @endforeach
        </div>
        <div class="table-wrap" style="margin-top:12px">
          <table class="table">
            <thead><tr><th>Hari</th><th>Jam</th><th>Durasi</th><th>Status</th><th></th></tr></thead>
            <tbody>
              @forelse($aturan as $r)
                <tr>
                  <td>{{ $r->namaHari() }}</td>
                  <td>{{ $r->rentang() }}</td>
                  <td>{{ $r->durasi_menit }} menit</td>
                  <td><span class="status-badge {{ $r->aktif ? 's-selesai' : 's-batal_dokter' }}">{{ $r->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                  <td>
                    <div class="aksi-baris">
                      <a class="btn btn-ghost btn-sm" href="{{ route('dokter.jadwal.ubah', $r) }}">Ubah</a>
                      <form method="POST" action="{{ route('dokter.jadwal.toggle', $r) }}" class="inline-form">
                        @csrf @method('PATCH')
                        <button class="btn btn-ghost btn-sm" type="submit">{{ $r->aktif ? 'Matikan' : 'Hidupkan' }}</button>
                      </form>
                      <form method="POST" action="{{ route('dokter.jadwal.hapus', $r) }}" class="inline-form" onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-ghost btn-sm" type="submit">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5">Belum ada jadwal praktik.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h3 class="sub" style="margin-top:0"><span class="langkah-no">2</span> Tambah jadwal praktik</h3>
        <p class="rev" style="margin-bottom:12px">Pilih hari, jam praktik, dan lama tiap konsultasi. Contoh: Sabtu 09:00–12:00 dengan 30 menit per pasien menghasilkan 6 slot.</p>
        <form method="POST" action="{{ route('dokter.jadwal.simpan') }}" class="form-grid">
          @csrf
          <div class="field"><label for="hari">Hari</label>
            <select id="hari" name="hari">@foreach($hari as $n => $nama)<option value="{{ $n }}" @selected((int) old('hari', 1) === $n)>{{ $nama }}</option>@endforeach</select>
          </div>
          <div class="field"><label for="jam_mulai">Jam mulai</label><input id="jam_mulai" type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required></div>
          <div class="field"><label for="jam_selesai">Jam selesai</label><input id="jam_selesai" type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" required></div>
          <div class="field"><label for="durasi_menit">Durasi per pasien</label>
            <select id="durasi_menit" name="durasi_menit">@foreach([15, 20, 30, 45, 60] as $d)<option value="{{ $d }}" @selected((int) old('durasi_menit', $dokter->durasi_menit ?: 30) === $d)>{{ $d }} menit</option>@endforeach</select>
          </div>
          <div class="form-actions"><button class="btn" type="submit">Tambah jadwal</button></div>
        </form>
      </div>
    </div>

    <div class="stack">
      <div class="card">
        <h3 class="sub" style="margin-top:0"><span class="langkah-no">3</span> Libur atau cuti</h3>
        <ol class="rev alur-teks-kecil">
          <li>Isi tanggal (satu hari, atau dari–sampai).</li>
          <li>Klik <strong>Lanjut</strong> dan lihat janji yang terdampak.</li>
          <li>Pilih: batalkan janji terdampak, atau tutup slot kosong saja.</li>
        </ol>
        <form method="POST" action="{{ route('dokter.libur.konfirmasi') }}" class="stack" style="margin-top:12px">
          @csrf
          <div class="form-grid">
            <div class="field"><label for="tanggal">Dari tanggal</label><input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal') }}" required min="{{ today()->format('Y-m-d') }}"></div>
            <div class="field"><label for="tanggal_sampai">Sampai <span class="opsi">(opsional)</span></label><input id="tanggal_sampai" type="date" name="tanggal_sampai" value="{{ old('tanggal_sampai') }}" min="{{ today()->format('Y-m-d') }}"></div>
          </div>
          <label class="check"><input type="checkbox" name="seharian" id="seharian" value="1" @checked(old('seharian'))> Seharian penuh (abaikan jam di bawah)</label>
          <div class="form-grid">
            <div class="field"><label for="libur_mulai">Dari jam <span class="opsi">(jika tidak seharian)</span></label><input id="libur_mulai" type="time" name="jam_mulai" value="{{ old('jam_mulai') }}"></div>
            <div class="field"><label for="libur_selesai">Sampai jam</label><input id="libur_selesai" type="time" name="jam_selesai" value="{{ old('jam_selesai') }}"></div>
          </div>
          <div class="field"><label for="alasan">Alasan (opsional)</label><input id="alasan" name="alasan" maxlength="150" value="{{ old('alasan') }}" placeholder="Contoh: rapat, cuti, tugas luar"></div>
          <div><button class="btn" type="submit">Lanjut: lihat dampak</button></div>
        </form>
      </div>

      <div class="card">
        <h3 class="sub" style="margin-top:0">Libur yang sudah dijadwalkan</h3>
        @forelse($libur as $l)
          <div class="konsul-head" style="padding:10px 0;border-bottom:1px solid var(--line)">
            <div>
              <strong>{{ $l->tanggal->translatedFormat('d M Y') }}</strong>
              <span class="rev"> · {{ $l->jamMulai() && $l->jamSelesai() ? $l->jamMulai().'–'.$l->jamSelesai() : 'Seharian' }}</span>
              @if($l->alasan)<br><small class="rev">{{ $l->alasan }}</small>@endif
            </div>
            <form method="POST" action="{{ route('dokter.libur.hapus', $l) }}" class="inline-form" onsubmit="return confirm('Hapus libur ini?')">
              @csrf @method('DELETE')
              <button class="btn btn-ghost btn-sm" type="submit">Hapus</button>
            </form>
          </div>
        @empty
          <p class="rev">Tidak ada libur yang dijadwalkan.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
(function () {
  var cek = document.getElementById('seharian'), a = document.getElementById('libur_mulai'), b = document.getElementById('libur_selesai');
  if (!cek || !a || !b) return;
  function atur() { a.disabled = b.disabled = cek.checked; }
  cek.addEventListener('change', atur); atur();
})();
</script>
@endpush
