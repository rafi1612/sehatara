@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Kategori Obat' : 'Tambah Kategori Obat')
@section('page_title', $item->exists ? 'Ubah Kategori Obat' : 'Tambah Kategori Obat')
@section('content')
<form class="card admin-form" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.kategori-obat.update', $item) : route('admin.kategori-obat.store') }}">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="form-grid">
    <div class="field"><label>Nama kategori</label><input name="nama" value="{{ old('nama', $item->nama) }}" required maxlength="60" placeholder="Contoh: Obat batuk"></div>
    <div class="field"><label>Urutan tampil (angka kecil tampil lebih dulu)</label><input type="number" name="urutan" min="0" max="999" value="{{ old('urutan', $item->urutan) }}"></div>
  </div>
  <div class="field">
    <label>Ikon</label>
    <div class="ikon-pilih">
      @foreach($ikon as $kunci => $ket)
        <label class="ikon-opsi">
          <input type="radio" name="ikon" value="{{ $kunci }}" @checked(old('ikon', $item->ikon) === $kunci) required>
          <span class="ikon-kotak">@include('partials.icon', ['n' => $kunci])</span>
          <small>{{ $ket }}</small>
        </label>
      @endforeach
    </div>
  </div>
  <h2 class="admin-sub">Foto kategori</h2>
  <p class="rev" style="margin-bottom:12px">Foto tampil sebagai kartu kategori di halaman Resep Obat. Jika kosong, ikon akan dipakai.</p>
  @include('admin.partials.gambar', ['item' => $item])
  <div class="form-actions"><button class="btn" type="submit">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.kategori-obat.index') }}">Batal</a></div>
</form>
@endsection
