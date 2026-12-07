@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Bidang Dokter' : 'Tambah Bidang Dokter')
@section('page_title', $item->exists ? 'Ubah Bidang Dokter' : 'Tambah Bidang Dokter')
@section('content')
<form class="card admin-form" method="POST" action="{{ $item->exists ? route('admin.bidang-dokter.update', $item) : route('admin.bidang-dokter.store') }}">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="form-grid">
    <div class="field"><label for="jenis">Masuk ke jenis dokter</label>
      <select id="jenis" name="jenis_dokter_id" required>
        <option value="">Pilih jenis…</option>
        @foreach($jenisList as $j)
          <option value="{{ $j->id }}" @selected((int) old('jenis_dokter_id', $item->jenis_dokter_id) === $j->id)>{{ $j->nama }}</option>
        @endforeach
      </select>
    </div>
    <div class="field"><label for="nama">Nama bidang</label><input id="nama" name="nama" value="{{ old('nama', $item->nama) }}" required maxlength="80" placeholder="Contoh: THT (Telinga, Hidung, Tenggorokan)"></div>
  </div>
  <div class="field"><label for="contoh">Contoh keluhan (membantu pasien memilih)</label><input id="contoh" name="contoh" value="{{ old('contoh', $item->contoh) }}" maxlength="200" placeholder="Contoh: Telinga berdenging, sinusitis, amandel"></div>
  <div class="form-grid">
    <div class="field"><label for="urutan">Urutan (angka kecil tampil lebih dulu)</label><input id="urutan" type="number" name="urutan" min="0" max="999" value="{{ old('urutan', $item->urutan) }}"></div>
    @if($item->exists && $item->bawaan())
      <p class="rev" style="align-self:end">Bidang bawaan sistem: selalu tampil dan tidak bisa dihapus.</p>
    @else
      <label class="check" style="align-self:end"><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $item->exists ? $item->aktif : true))> Tampilkan di situs</label>
    @endif
  </div>
  @if($item->exists)<p class="rev">Kode bidang <strong>{{ $item->slug }}</strong> tidak bisa diubah karena dipakai di data dokter.</p>@endif
  <div class="form-actions"><button class="btn" type="submit">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.jenis-dokter.index') }}">Batal</a></div>
</form>
@endsection
