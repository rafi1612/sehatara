@extends('layouts.staf')
@section('title', 'Ubah Jadwal Praktik')
@section('page_title', 'Ubah jadwal praktik')
@section('content')
<div class="card" style="max-width:640px">
  <p class="rev">Jika perubahan membuat janji yang sudah ada berada di luar jadwal, Anda akan diminta memilih: mempertahankan atau membatalkannya.</p>
  <form method="POST" action="{{ route('dokter.jadwal.perbarui', $jadwal) }}" class="form-grid" style="margin-top:14px">
    @csrf @method('PUT')
    <div class="field"><label for="hari">Hari</label>
      <select id="hari" name="hari">@foreach($hari as $n => $nama)<option value="{{ $n }}" @selected((int) old('hari', $jadwal->hari) === $n)>{{ $nama }}</option>@endforeach</select>
    </div>
    <div class="field"><label for="durasi_menit">Durasi per pasien</label>
      <select id="durasi_menit" name="durasi_menit">@foreach([15, 20, 30, 45, 60] as $d)<option value="{{ $d }}" @selected((int) old('durasi_menit', $jadwal->durasi_menit) === $d)>{{ $d }} menit</option>@endforeach</select>
    </div>
    <div class="field"><label for="jam_mulai">Jam mulai</label><input id="jam_mulai" type="time" name="jam_mulai" value="{{ old('jam_mulai', $jadwal->jamMulai()) }}" required></div>
    <div class="field"><label for="jam_selesai">Jam selesai</label><input id="jam_selesai" type="time" name="jam_selesai" value="{{ old('jam_selesai', $jadwal->jamSelesai()) }}" required></div>
    <div class="form-actions">
      <button class="btn" type="submit">Simpan perubahan</button>
      <a class="btn btn-ghost" href="{{ route('dokter.jadwal') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
