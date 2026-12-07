@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Jenis Dokter' : 'Tambah Jenis Dokter')
@section('page_title', $item->exists ? 'Ubah Jenis Dokter' : 'Tambah Jenis Dokter')
@section('content')
<form class="card admin-form" method="POST" action="{{ $item->exists ? route('admin.jenis-dokter.update', $item) : route('admin.jenis-dokter.store') }}">
  @csrf
  @if($item->exists) @method('PUT') @endif

  <h2 class="admin-sub">1. Isi kartu</h2>
  <div class="form-grid">
    <div class="field"><label for="nama">Nama jenis</label><input id="nama" name="nama" value="{{ old('nama', $item->nama) }}" required maxlength="60" placeholder="Contoh: Psikolog & Konselor"></div>
    <div class="field"><label for="label">Label kecil di atas nama</label><input id="label" name="label" value="{{ old('label', $item->label) }}" required maxlength="40" placeholder="Contoh: Kesehatan mental"></div>
  </div>
  <div class="field"><label for="deskripsi">Deskripsi untuk pasien (kapan jenis ini dipilih)</label><textarea id="deskripsi" name="deskripsi" rows="3" required maxlength="400" placeholder="Contoh: Untuk keluhan emosi, stres, kecemasan, dan masalah tidur.">{{ old('deskripsi', $item->deskripsi) }}</textarea></div>

  <div class="field">
    <label>Ikon kartu</label>
    <div class="ikon-pilih">
      @foreach(\App\Models\JenisDokter::IKON as $kunci => $ket)
        <label class="ikon-opsi">
          <input type="radio" name="ikon" value="{{ $kunci }}" @checked(old('ikon', $item->ikonAman()) === $kunci) required>
          <span class="ikon-kotak">@include('partials.icon', ['n' => $kunci])</span>
          <small>{{ $ket }}</small>
        </label>
      @endforeach
    </div>
  </div>

  <h2 class="admin-sub">2. Urutan dan tampilan</h2>
  <div class="form-grid">
    <div class="field"><label for="urutan">Urutan (angka kecil tampil lebih dulu)</label><input id="urutan" type="number" name="urutan" min="0" max="999" value="{{ old('urutan', $item->urutan) }}"></div>
    <label class="check" style="align-self:end"><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $item->exists ? $item->aktif : true))> Tampilkan di halaman Pilih jenis dokter</label>
  </div>

  <h2 class="admin-sub">Pratinjau di situs</h2>
  <div class="kategori-kartu card" style="max-width:420px;border:2px solid var(--primary)">
    <span class="tag" id="pv-label">{{ old('label', $item->label) ?: 'Label' }}</span>
    <h2 class="sub" style="margin:4px 0 0" id="pv-nama">{{ old('nama', $item->nama) ?: 'Nama jenis' }}</h2>
    <p class="rev" id="pv-desk">{{ old('deskripsi', $item->deskripsi) ?: 'Deskripsi akan tampil di sini.' }}</p>
  </div>

  <div class="form-actions"><button class="btn" type="submit">{{ $item->exists ? 'Simpan' : 'Simpan dan tambah bidang' }}</button><a class="btn btn-ghost" href="{{ route('admin.jenis-dokter.index') }}">Batal</a></div>
</form>
@endsection
@push('scripts')
<script>
(function () {
  [['nama', 'pv-nama', 'Nama jenis'], ['label', 'pv-label', 'Label'], ['deskripsi', 'pv-desk', 'Deskripsi akan tampil di sini.']].forEach(function (p) {
    var i = document.getElementById(p[0]), o = document.getElementById(p[1]);
    if (!i || !o) return;
    i.addEventListener('input', function () { o.textContent = i.value || p[2]; });
  });
})();
</script>
@endpush
