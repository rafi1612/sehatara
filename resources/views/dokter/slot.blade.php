@extends('layouts.staf')
@section('title', 'Atur Slot per Tanggal')
@section('page_title', 'Atur slot per tanggal')
@section('actions')<a class="btn btn-ghost btn-sm" href="{{ route('dokter.jadwal') }}">Jadwal mingguan</a>@endsection
@section('content')
@php
  $jumlah = collect($slot)->countBy('status');
  $adaJadwalHariIni = count($slot) > 0;
@endphp
<div class="stack">
  <div class="card">
    <h3 class="sub" style="margin-top:0"><span class="langkah-no">1</span> Pilih tanggal</h3>
    <p class="rev">Angka di bawah tanggal adalah jumlah slot yang masih kosong. Pasien bisa memesan sampai {{ \App\Services\SlotService::HARI_BOOKING }} hari ke depan.</p>
    <div class="tgl-strip">
      @foreach($hari as $h)
        <a href="{{ route('dokter.slot', ['tanggal' => $h['tanggal']->format('Y-m-d')]) }}"
           class="tgl {{ $h['tanggal']->isSameDay($tanggal) ? 'on' : '' }} {{ $h['kosong'] ? '' : 'habis' }}">
          <span class="hr">{{ $h['tanggal']->translatedFormat('D') }}</span>
          <b>{{ $h['tanggal']->format('d') }}</b>
          <span class="bln">{{ $h['tanggal']->translatedFormat('M') }}</span>
          <em>{{ $h['kosong'] ? $h['kosong'].' slot' : 'Penuh' }}</em>
        </a>
      @endforeach
    </div>
  </div>

  <div class="card">
    <h3 class="sub" style="margin-top:0"><span class="langkah-no">2</span> Slot pada {{ $tanggal->translatedFormat('l, d F Y') }}</h3>
    @if($adaJadwalHariIni)
      <p class="rev">
        Tutup slot yang tidak bisa Anda layani, atau buka kembali slot yang sudah ditutup. Slot yang sudah dipesan pasien tidak bisa ditutup.
      </p>
      <div class="ringkas-slot" aria-label="Ringkasan slot">
        <span class="r-kosong"><b>{{ $jumlah['kosong'] ?? 0 }}</b> kosong</span>
        <span class="r-isi"><b>{{ $jumlah['terisi'] ?? 0 }}</b> dipesan pasien</span>
        <span class="r-tutup"><b>{{ $jumlah['ditutup'] ?? 0 }}</b> ditutup</span>
      </div>
      <div class="slot-grid" style="margin-top:12px">
        @foreach($slot as $s)
          <div class="slot-dokter {{ $s['status'] }}">
            <span>{{ $s['jam'] }}</span>
            <small>s.d. {{ $s['selesai'] }}</small>
            @if($s['status'] === 'kosong')
              <span class="status-slot">Kosong</span>
              <form method="POST" action="{{ route('dokter.slot.tutup') }}">
                @csrf
                <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
                <input type="hidden" name="jam" value="{{ $s['jam'] }}">
                <button class="btn btn-ghost btn-sm" type="submit">Tutup</button>
              </form>
            @elseif($s['status'] === 'terisi')
              <span class="status-slot">Dipesan pasien</span>
            @else
              <span class="status-slot">Ditutup</span>
              @if($s['libur_id'])
                <form method="POST" action="{{ route('dokter.slot.buka', $s['libur_id']) }}">
                  @csrf @method('DELETE')
                  <button class="btn btn-ghost btn-sm" type="submit">Buka</button>
                </form>
              @else
                <span class="status-slot">Libur terjadwal</span>
              @endif
            @endif
          </div>
        @endforeach
      </div>
      @if(! $dokter->menerima_janji)
        <p class="rev" style="margin-top:12px">Pemesanan baru sedang dijeda, jadi pasien belum melihat slot ini. Buka kembali di halaman Jadwal praktik.</p>
      @endif
    @else
      <p class="rev">Tidak ada slot pada tanggal ini. Bisa karena bukan hari praktik, semua jamnya sudah lewat, atau Anda belum menambah jam praktik khusus. Tambahkan di bawah.</p>
    @endif
  </div>

  <div class="dash-grid">
    <div class="card">
      <h3 class="sub" style="margin-top:0"><span class="langkah-no">3</span> Tambah jam praktik di tanggal ini</h3>
      <p class="rev" style="margin-bottom:12px">Menambah slot hanya untuk {{ $tanggal->translatedFormat('d F Y') }}, tanpa mengubah jadwal mingguan. Lama tiap pasien mengikuti pengaturan Anda ({{ $durasi }} menit), jadi 13:00–15:00 menghasilkan {{ intdiv(120, $durasi) }} slot.</p>
      <form method="POST" action="{{ route('dokter.slot.tambah') }}" class="form-grid">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
        <div class="field"><label for="jam_mulai">Jam mulai</label><input id="jam_mulai" type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required></div>
        <div class="field"><label for="jam_selesai">Jam selesai</label><input id="jam_selesai" type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" required></div>
        <div class="form-actions"><button class="btn" type="submit">Tambah slot</button></div>
      </form>
    </div>

    <div class="card">
      <h3 class="sub" style="margin-top:0">Jam tambahan di tanggal ini</h3>
      @forelse($khusus as $k)
        <div class="konsul-head" style="padding:10px 0;border-bottom:1px solid var(--line)">
          <div><strong>{{ $k->rentang() }}</strong><span class="rev"> · {{ $k->durasi_menit }} menit per pasien</span></div>
          <form method="POST" action="{{ route('dokter.slot.hapus', $k) }}" class="inline-form" onsubmit="return confirm('Hapus jam tambahan ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-ghost btn-sm" type="submit">Hapus</button>
          </form>
        </div>
      @empty
        <p class="rev">Belum ada jam tambahan pada tanggal ini.</p>
      @endforelse
      <p class="rev" style="margin-top:12px">Mengubah jam atau durasi yang berlaku tiap pekan? Lakukan di <a class="link" href="{{ route('dokter.jadwal') }}">Jadwal praktik</a>.</p>
    </div>
  </div>
</div>
@endsection
