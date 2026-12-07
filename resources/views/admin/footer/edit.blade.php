@extends('layouts.admin')
@section('title', 'Footer & Sosial')
@section('page_title', 'Footer & Sosial Media')
@section('content')
@include('admin.partials.pengaturan-tabs')
<form class="card admin-form footer-admin" method="POST" enctype="multipart/form-data" action="{{ route('admin.footer.update') }}">
  @csrf @method('PUT')
  <p class="rev" style="margin-bottom:16px">Perubahan di sini langsung tampil di bagian bawah setiap halaman. <a href="{{ \App\Support\Tautan::beranda() }}#footer" target="_blank" rel="noopener">Lihat situs</a></p>

  <h2 class="admin-sub">Deskripsi & catatan kaki</h2>
  <div class="field">
    <label>Deskripsi singkat di kolom kiri</label>
    <textarea name="footer_deskripsi" rows="3" maxlength="500">{{ old('footer_deskripsi', $f['deskripsi']) }}</textarea>
  </div>
  <div class="field">
    <label>Catatan kaki (ditulis setelah tulisan © tahun SehatKu)</label>
    <textarea name="footer_disclaimer" rows="3" maxlength="600">{{ old('footer_disclaimer', $f['disclaimer']) }}</textarea>
  </div>

  <h2 class="admin-sub">Media sosial</h2>
  <p class="rev" style="margin-bottom:14px">Isi tautan untuk menampilkan ikon. Kosongkan tautan untuk menyembunyikannya. Ikon bawaan bisa diganti dengan logo sendiri (PNG, JPG, atau WEBP, maksimal 512 KB).</p>
  <div class="sosial-admin">
    @foreach($f['sosial'] as $s)
      <div class="sosial-kartu" style="--brand: {{ $s['warna'] }}">
        <div class="sosial-head">
          <span class="sosial-pratinjau" aria-hidden="true">
            @if($s['gambar'])<img src="{{ $s['gambar'] }}" alt="">@else @include('partials.icon', ['n' => $s['ikon']])@endif
          </span>
          <div>
            <strong>{{ $s['nama'] }}</strong>
            <small class="rev">{{ $s['url'] !== '' ? 'Tampil di footer' : 'Tersembunyi' }}</small>
          </div>
        </div>
        <div class="field">
          <label for="sosial-{{ $s['kunci'] }}">Tautan</label>
          <input id="sosial-{{ $s['kunci'] }}" name="sosial[{{ $s['kunci'] }}][url]" value="{{ old('sosial.'.$s['kunci'].'.url', $s['url']) }}" placeholder="{{ $s['contoh'] }}" maxlength="255" inputmode="url">
        </div>
        <div class="field">
          <label>Logo pengganti (opsional)</label>
          @if($s['gambar'])
            <label class="logo-hapus"><input type="checkbox" name="sosial[{{ $s['kunci'] }}][hapus]" value="1"> Hapus logo pengganti, kembali ke ikon bawaan</label>
          @endif
          <input type="file" name="sosial[{{ $s['kunci'] }}][ikon]" accept="image/png,image/jpeg,image/webp">
        </div>
      </div>
    @endforeach
  </div>

  <h2 class="admin-sub">Tautan di footer</h2>
  <p class="rev" style="margin-bottom:14px">Dua kolom tautan. Isi nama dan alamat untuk setiap tautan, lalu kosongkan baris yang tidak dipakai. Alamat boleh berupa halaman di situs (diawali /) atau tautan lengkap (https://).</p>
  <div class="kolom-admin">
    @foreach([0, 1] as $i)
      @php $k = $f['kolom'][$i] ?? ['judul' => '', 'tautan' => []]; @endphp
      <div class="kolom-admin-kartu">
        <div class="field">
          <label>Judul kolom {{ $i + 1 }}</label>
          <input name="kolom[{{ $i }}][judul]" value="{{ old('kolom.'.$i.'.judul', $k['judul']) }}" maxlength="40">
        </div>
        @for($j = 0; $j < 6; $j++)
          @php $t = $k['tautan'][$j] ?? ['nama' => '', 'url' => '']; @endphp
          <div class="kolom-admin-baris">
            <input name="kolom[{{ $i }}][tautan][{{ $j }}][nama]" value="{{ old('kolom.'.$i.'.tautan.'.$j.'.nama', $t['nama']) }}" placeholder="Nama tautan" maxlength="40" aria-label="Nama tautan {{ $j + 1 }} kolom {{ $i + 1 }}">
            <input name="kolom[{{ $i }}][tautan][{{ $j }}][url]" value="{{ old('kolom.'.$i.'.tautan.'.$j.'.url', $t['url']) }}" placeholder="/halaman atau https://" maxlength="255" aria-label="Alamat tautan {{ $j + 1 }} kolom {{ $i + 1 }}">
          </div>
        @endfor
      </div>
    @endforeach
  </div>

  <div class="form-actions"><button class="btn" type="submit">Simpan perubahan</button></div>
</form>
@endsection
