@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Video' : 'Tambah Video')
@section('page_title', $item->exists ? 'Ubah Video' : 'Tambah Video')
@section('content')
<form class="card admin-form" method="POST" action="{{ $item->exists ? route('admin.videos.update', $item) : route('admin.videos.store') }}">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="form-grid">
    <div class="field"><label>Judul video</label><input name="judul" value="{{ old('judul', $item->judul) }}" required maxlength="150"></div>
    <div class="field"><label>Tautan YouTube</label><input name="url" type="url" value="{{ old('url', $item->exists ? $item->tautanAsli() : '') }}" required maxlength="255" placeholder="https://youtu.be/xxxxxxxxxxx"></div>
    <div class="field"><label>Kelompok usia</label>
      <select name="kelompok" required>
        @foreach(\App\Models\Article::KELOMPOK as $k => $label)
          <option value="{{ $k }}" @selected(old('kelompok', $item->kelompok ?: 'dewasa') === $k)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="field"><label>Topik (opsional)</label>
      <select name="tag">
        <option value="">Tanpa topik khusus</option>
        @foreach(\App\Services\Beranda::semuaTag() as $t)
          <option @selected(old('tag', $item->tag) === $t)>{{ $t }}</option>
        @endforeach
      </select>
    </div>
    <div class="field"><label>Peninjau medis</label><input name="peninjau" value="{{ old('peninjau', $item->peninjau) }}" required maxlength="100"></div>
    <div class="field"><label>Durasi (menit, opsional)</label><input name="durasi_menit" type="number" min="1" max="600" value="{{ old('durasi_menit', $item->durasi_menit) }}"></div>
  </div>
  <div class="field"><label>Ringkasan</label><textarea name="ringkasan" rows="3" required maxlength="500">{{ old('ringkasan', $item->ringkasan) }}</textarea></div>
  <div class="form-actions"><button class="btn" type="submit">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.videos.index') }}">Batal</a></div>
</form>
@endsection
