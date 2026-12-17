@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Artikel' : 'Tambah Artikel')
@section('page_title', $item->exists ? 'Ubah Artikel' : 'Tambah Artikel')
@section('content')
<form class="card admin-form" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.articles.update', $item) : route('admin.articles.store') }}">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="form-grid">
    <div class="field"><label>Judul</label><input name="judul" value="{{ old('judul', $item->judul) }}" required maxlength="150"></div>
    <div class="field"><label>Topik / tag</label>
      <input name="tag" list="daftar-tag" value="{{ old('tag', $item->tag) }}" required maxlength="60" placeholder="Ketik tag baru atau pilih dari saran" autocomplete="off">
      <datalist id="daftar-tag">
        @foreach(\App\Services\Beranda::semuaTag() as $t)
          <option value="{{ $t }}">
        @endforeach
      </datalist>
    </div>
    <div class="field"><label>Kelompok usia</label>
      <select name="kelompok" required>
        @foreach(\App\Models\Article::KELOMPOK as $k => $label)
          <option value="{{ $k }}" @selected(old('kelompok', $item->kelompok ?: 'dewasa') === $k)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="field"><label>Ikon cadangan (emoji, jika tanpa gambar)</label><input name="ikon" value="{{ old('ikon', $item->ikon) }}" maxlength="16"></div>
    <div class="field"><label>Peninjau medis</label><input name="peninjau" value="{{ old('peninjau', $item->peninjau) }}" required maxlength="100"></div>
  </div>
  <div class="field"><label>Ringkasan</label><textarea name="ringkasan" rows="2" required maxlength="300">{{ old('ringkasan', $item->ringkasan) }}</textarea></div>
  <div class="field"><label>Isi artikel (pisahkan paragraf dengan baris kosong)</label><textarea name="isi" rows="14" required>{{ old('isi', $item->isi) }}</textarea></div>
  @include('admin.partials.gambar', ['item' => $item])

  <div class="form-actions"><button class="btn" type="submit">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.articles.index') }}">Batal</a></div>
</form>
@endsection
