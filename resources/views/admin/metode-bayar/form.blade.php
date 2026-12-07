@extends('layouts.admin')
@php $editing = $item->exists; @endphp
@section('title', $editing ? 'Ubah metode pembayaran' : 'Tambah metode pembayaran')
@section('page_title', $editing ? 'Ubah metode pembayaran' : 'Tambah metode pembayaran')
@section('actions')<a class="btn btn-ghost btn-sm" href="{{ route('admin.metode-bayar.index') }}">Kembali</a>@endsection
@section('content')
<div class="callout tip" style="margin-top:0">
  <span class="ci">@include('partials.icon', ['n' => 'info'])</span>
  <div>
    <strong>Cara mengisi</strong>
    <ol style="margin:6px 0 0;padding-left:18px">
      <li><b>Rekening bank</b> (BCA, Mandiri, dan lainnya): pilih Jenis <em>Rekening bank</em>. Isi nomor rekening dan atas nama persis seperti di buku tabungan.</li>
      <li><b>Dompet digital</b> (GoPay, OVO, DANA): pilih Jenis <em>Dompet digital</em>. Isi nomor HP yang terdaftar.</li>
      <li><b>QRIS</b>: pilih Jenis <em>QRIS</em>, lalu unggah gambar QRIS klinik. Nomor boleh dikosongkan.</li>
      <li>Centang <em>Tampilkan</em>, lalu simpan. Pilihan langsung muncul di halaman pembayaran pasien.</li>
    </ol>
  </div>
</div>

<form method="POST" action="{{ $editing ? route('admin.metode-bayar.update', $item) : route('admin.metode-bayar.store') }}"
      enctype="multipart/form-data" class="card stack" style="max-width:820px;margin-top:16px">
  @csrf
  @if($editing) @method('PUT') @endif

  <div class="form-grid">
    <div class="field">
      <label for="nama">Nama bank atau dompet</label>
      <input id="nama" name="nama" value="{{ old('nama', $item->nama) }}" maxlength="60" required placeholder="Contoh: BCA">
      @error('nama')<p class="field-err">{{ $message }}</p>@enderror
    </div>
    <div class="field">
      <label for="jenis">Jenis</label>
      <select id="jenis" name="jenis" required>
        @foreach(\App\Models\MetodeBayar::JENIS as $kode => $label)
          <option value="{{ $kode }}" @selected(old('jenis', $item->jenis) === $kode)>{{ $label }}</option>
        @endforeach
      </select>
      @error('jenis')<p class="field-err">{{ $message }}</p>@enderror
    </div>
    <div class="field">
      <label for="nomor">Nomor rekening atau nomor dompet</label>
      <input id="nomor" name="nomor" value="{{ old('nomor', $item->nomor) }}" maxlength="40" inputmode="numeric" placeholder="Contoh: 1234567890">
      @error('nomor')<p class="field-err">{{ $message }}</p>@enderror
    </div>
    <div class="field">
      <label for="atas_nama">Atas nama</label>
      <input id="atas_nama" name="atas_nama" value="{{ old('atas_nama', $item->atas_nama) }}" maxlength="120" placeholder="Nama pemilik rekening">
      @error('atas_nama')<p class="field-err">{{ $message }}</p>@enderror
    </div>
    <div class="field">
      <label for="catatan">Catatan untuk pasien (opsional)</label>
      <input id="catatan" name="catatan" value="{{ old('catatan', $item->catatan) }}" maxlength="255" placeholder="Contoh: tulis nama pasien di berita transfer">
      @error('catatan')<p class="field-err">{{ $message }}</p>@enderror
    </div>
    <div class="field">
      <label for="urutan">Urutan tampil</label>
      <input id="urutan" type="number" min="0" max="999" name="urutan" value="{{ old('urutan', $item->urutan) }}" required>
      @error('urutan')<p class="field-err">{{ $message }}</p>@enderror
    </div>
  </div>

  <div class="field">
    <label for="gambar">Gambar QRIS (opsional, PNG/JPG/WEBP, maksimal 1 MB)</label>
    <input id="gambar" type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
    @error('gambar')<p class="field-err">{{ $message }}</p>@enderror
    @if($item->gambar)
      <p class="rev"><img src="{{ url('media/'.$item->gambar) }}" alt="" style="height:90px;border-radius:8px"> Gambar saat ini.
        <label class="check"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar</label></p>
    @endif
  </div>

  <label class="check"><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $item->aktif))> Tampilkan di halaman pembayaran pasien</label>

  <div><button class="btn btn-lg" type="submit">{{ $editing ? 'Simpan perubahan' : 'Tambah metode' }}</button></div>
</form>
@endsection
