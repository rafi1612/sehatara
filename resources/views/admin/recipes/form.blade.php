@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Resep' : 'Tambah Makanan Sehat')
@section('page_title', $item->exists ? 'Ubah Resep' : 'Tambah Makanan Sehat')
@section('content')
<form class="card admin-form" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.recipes.update', $item) : route('admin.recipes.store') }}">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="form-grid">
    <div class="field"><label>Nama resep</label><input name="judul" value="{{ old('judul', $item->judul) }}" required maxlength="150"></div>
    <div class="field"><label>Kategori</label>
      <select name="kategori" required>
        @foreach(['Sarapan','Makan Utama','Makan Siang','Camilan','Minuman'] as $k)
          <option @selected(old('kategori', $item->kategori) === $k)>{{ $k }}</option>
        @endforeach
      </select>
    </div>
    <div class="field"><label>Waktu memasak (menit)</label><input type="number" name="waktu_menit" min="1" max="600" value="{{ old('waktu_menit', $item->waktu_menit) }}" required></div>
    <div class="field"><label>Jumlah porsi</label><input type="number" name="porsi" min="1" max="20" value="{{ old('porsi', $item->porsi) }}" required></div>
    <div class="field"><label>Ikon cadangan (emoji)</label><input name="ikon" value="{{ old('ikon', $item->ikon) }}" maxlength="16"></div>
  </div>
  <div class="field"><label>Tujuan / manfaat singkat</label><input name="tujuan" value="{{ old('tujuan', $item->tujuan) }}" required maxlength="200"></div>
  <div class="field"><label>Bahan-bahan (satu bahan per baris)</label><textarea name="bahan" rows="7" required>{{ old('bahan', implode("\n", $item->bahan ?? [])) }}</textarea></div>
  <div class="field"><label>Cara membuat (satu langkah per baris)</label><textarea name="langkah" rows="7" required>{{ old('langkah', implode("\n", $item->langkah ?? [])) }}</textarea></div>
  <div class="field"><label>Catatan (opsional)</label><textarea name="catatan" rows="3">{{ old('catatan', $item->catatan) }}</textarea></div>
  @include('admin.partials.gambar', ['item' => $item])
  <div class="form-actions"><button class="btn" type="submit">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.recipes.index') }}">Batal</a></div>
</form>
@endsection
