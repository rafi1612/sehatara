@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Resep Obat' : 'Tambah Resep Obat')
@section('page_title', $item->exists ? 'Ubah Resep Obat' : 'Tambah Resep Obat')
@section('content')
<form class="card admin-form" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.medicines.update', $item) : route('admin.medicines.store') }}">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="form-grid">
    <div class="field"><label>Nama obat / golongan</label><input name="nama" value="{{ old('nama', $item->nama) }}" required maxlength="120"></div>
    <div class="field"><label>Jenis</label><input name="jenis" value="{{ old('jenis', $item->jenis) }}" required maxlength="150" placeholder="Pereda demam dan nyeri ringan"></div>
    <div class="field"><label>Kategori</label><select name="kategori" required>@foreach(\App\Models\KategoriObat::semua() as $k => $kat)<option value="{{ $k }}" @selected(old('kategori', $item->kategori ?: 'lainnya') === $k)>{{ $kat->nama }}</option>@endforeach</select></div>
  </div>
  <div class="field"><label>Untuk apa</label><textarea name="untuk" rows="3" required>{{ old('untuk', $item->untuk) }}</textarea></div>
  <div class="field"><label>Cara pakai umum (tanpa angka dosis; arahkan ke label kemasan)</label><textarea name="cara_pakai" rows="3" required>{{ old('cara_pakai', $item->cara_pakai) }}</textarea></div>
  <div class="field"><label>Hal yang perlu diperhatikan (satu poin per baris)</label><textarea name="perhatian" rows="5" required>{{ old('perhatian', implode("\n", $item->perhatian ?? [])) }}</textarea></div>
  <div class="field"><label>Kapan harus ke dokter</label><textarea name="kapan_ke_dokter" rows="2" required>{{ old('kapan_ke_dokter', $item->kapan_ke_dokter) }}</textarea></div>
  @include('admin.partials.gambar', ['item' => $item])
  <div class="form-actions"><button class="btn" type="submit">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.medicines.index') }}">Batal</a></div>
</form>
@endsection
