@extends('layouts.admin')
@section('title', 'Layanan & Panduan Beranda')
@section('page_title', 'Layanan & Panduan Beranda')
@section('content')
@include('admin.partials.pengaturan-tabs')

@if(session('success'))
  <div class="kb-flash ok" role="status">{{ session('success') }}</div>
@endif
@if($errors->any())
  <div class="kb-flash err" role="alert">
    Ada isian yang belum benar. Periksa bagian yang diberi pesan merah.
    @foreach($errors->all() as $pesan)<div>{{ $pesan }}</div>@endforeach
  </div>
@endif

<div class="kb-panduan-info card">
  <h3>Cara memakai halaman ini</h3>
  <ol>
    <li>Ubah nama, keterangan, ikon, warna, atau kelompok sesuai kebutuhan.</li>
    <li>Isi <b>Urutan</b> dengan angka. Angka terkecil tampil paling awal.</li>
    <li>Hilangkan centang <b>Tampil</b> untuk menyembunyikan layanan dari beranda. Minimal satu layanan harus tampil.</li>
    <li>Klik <b>Simpan</b> di bagian paling bawah. Perubahan langsung tampil di situs.</li>
  </ol>
  <p>Foto dan jadwal dokter diatur di menu <b>Tim Medis</b>. Artikel diatur di menu <b>Artikel</b>. Akses cepat di sidebar diatur di <b>Pengaturan Situs &gt; Slide &amp; tampilan</b>.</p>
</div>

<form method="POST" action="{{ route('admin.layanan-beranda.update') }}" class="kb-form">
  @csrf
  @method('PUT')

  <section class="card bsec" aria-labelledby="kbLayanan">
    <div class="bsec-head">
      <h3 id="kbLayanan">1. Layanan Utama (kartu di beranda)</h3>
      <p>Mengubah tampilan kartu di beranda dan di halaman Layanan. Isi halaman detail, langkah, dan tautan tetap mengikuti data bawaan.</p>
    </div>

    <div class="kb-head" aria-hidden="true">
      <span>Nama</span><span>Keterangan</span><span>Ikon</span><span>Warna</span><span>Kelompok</span><span>Urutan</span><span>Tampil</span><span>Halaman</span>
    </div>

    @foreach($layanan as $i => $l)
      <div class="kb-baris">
        <input type="hidden" name="layanan[{{ $i }}][slug]" value="{{ $l['slug'] }}">
        <label class="kb-f"><span>Nama</span>
          <input type="text" name="layanan[{{ $i }}][nama]" value="{{ old("layanan.$i.nama", $l['nama']) }}" maxlength="40" required>
        </label>
        <label class="kb-f"><span>Keterangan</span>
          <input type="text" name="layanan[{{ $i }}][sub]" value="{{ old("layanan.$i.sub", $l['sub']) }}" maxlength="70">
        </label>
        <label class="kb-f"><span>Ikon</span>
          <select name="layanan[{{ $i }}][ikon]">
            @foreach($ikon as $k)
              <option value="{{ $k }}" @selected(old("layanan.$i.ikon", $l['ikon']) === $k)>{{ $k }}</option>
            @endforeach
          </select>
        </label>
        <label class="kb-f"><span>Warna</span>
          <input type="color" name="layanan[{{ $i }}][warna]" value="{{ strtolower($l['warna']) }}">
        </label>
        <label class="kb-f"><span>Kelompok</span>
          <select name="layanan[{{ $i }}][kelompok]">
            @foreach($kelompok as $nama)
              <option value="{{ $nama }}" @selected(old("layanan.$i.kelompok", $l['kelompok']) === $nama)>{{ $nama }}</option>
            @endforeach
          </select>
        </label>
        <label class="kb-f"><span>Urutan</span>
          <input type="number" min="1" max="99" name="layanan[{{ $i }}][urutan]" value="{{ old("layanan.$i.urutan", $l['urutan']) }}" required>
        </label>
        <label class="kb-cek">
          <input type="checkbox" name="layanan[{{ $i }}][tampil]" value="1" @checked(old("layanan.$i.tampil", $l['tampil']))> Tampil
        </label>
        <a class="kb-link" href="{{ route('layanan.show', $l['slug']) }}" target="_blank" rel="noopener">Lihat halaman</a>
      </div>
    @endforeach
  </section>

  <section class="card bsec" aria-labelledby="kbPanduan">
    <div class="bsec-head">
      <h3 id="kbPanduan">2. Panduan Penggunaan (kolom kanan beranda)</h3>
      <p>Tiga langkah yang tampil sebagai daftar bernomor. Tujuan boleh path (contoh <b>/artikel</b>), anchor (contoh <b>#layanan</b>), atau alamat https://.</p>
    </div>

    @foreach($panduan as $i => $p)
      <div class="kb-panduan-baris">
        <span class="kb-nomor">{{ $i + 1 }}</span>
        <label class="kb-f"><span>Judul</span>
          <input type="text" name="panduan[{{ $i }}][judul]" value="{{ old("panduan.$i.judul", $p['judul']) }}" maxlength="90" required>
        </label>
        <label class="kb-f"><span>Tujuan</span>
          <input type="text" name="panduan[{{ $i }}][url]" value="{{ old("panduan.$i.url", $p['url']) }}" maxlength="200" required>
        </label>
      </div>
    @endforeach
  </section>

  <div class="kb-aksi">
    <button class="btn" type="submit">Simpan layanan dan panduan</button>
  </div>
</form>
@endsection
