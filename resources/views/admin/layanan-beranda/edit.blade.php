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
    <li>Ubah nama, keterangan, atau kelompok sesuai kebutuhan.</li>
    <li>Ganti <b>ikon</b> kartu dengan memilih ikon bawaan dan warnanya, atau <b>unggah gambar sendiri</b>. Pratinjau di sebelah kiri langsung berubah.</li>
    <li>Isi <b>Urutan</b> dengan angka. Angka terkecil tampil paling awal.</li>
    <li>Hilangkan centang <b>Tampil</b> untuk menyembunyikan layanan dari beranda. Minimal satu layanan harus tampil.</li>
    <li>Klik <b>Simpan</b> di bagian paling bawah. Perubahan langsung tampil di situs.</li>
  </ol>
  <p>Foto dan jadwal dokter diatur di menu <b>Tim Medis</b>. Artikel diatur di menu <b>Artikel</b>. Ikon <b>Akses Cepat</b> di sisi kanan beranda diatur di <b>Pengaturan situs &gt; Logo, slide &amp; akses cepat</b>.</p>
</div>

<form method="POST" action="{{ route('admin.layanan-beranda.update') }}" class="kb-form" enctype="multipart/form-data">
  @csrf
  @method('PUT')

  <section class="card bsec" aria-labelledby="kbLayanan">
    <div class="bsec-head">
      <h3 id="kbLayanan">1. Layanan Utama (kartu di beranda)</h3>
      <p>Mengubah tampilan kartu di beranda dan di halaman Layanan, termasuk ikonnya. Isi halaman detail, langkah, dan tautan tetap mengikuti data bawaan.</p>
    </div>

    <div class="kb-kartu-daftar">
    @foreach($layanan as $i => $l)
      @php
        $ikonL = old("layanan.$i.ikon", $l['ikon']);
        $warnaL = old("layanan.$i.warna", $l['warna']);
      @endphp
      <article class="kb-kartu">
        <input type="hidden" name="layanan[{{ $i }}][slug]" value="{{ $l['slug'] }}">
        <header class="kb-kartu-kepala">
          <b>{{ $i + 1 }}. {{ $l['nama'] }}</b>
          <label class="kb-cek">
            <input type="checkbox" name="layanan[{{ $i }}][tampil]" value="1" @checked(old("layanan.$i.tampil", $l['tampil']))> Tampil di beranda
          </label>
          <a class="kb-link" href="{{ route('layanan.show', $l['slug']) }}" target="_blank" rel="noopener">Lihat halaman</a>
        </header>

        <div class="kb-kartu-isi">
          <div class="kb-kartu-ikon">
            @include('admin.partials.editor-ikon', [
              'nama' => "layanan[$i]", 'kunci' => 'layanan'.$i, 'ikon' => $ikonL, 'warna' => $warnaL,
              'gambarUrl' => $l['ikon_gambar_url'], 'pilihan' => $ikon,
            ])
          </div>
          <div class="kb-kartu-teks">
            <label class="kb-f"><span>Nama</span>
              <input type="text" name="layanan[{{ $i }}][nama]" value="{{ old("layanan.$i.nama", $l['nama']) }}" maxlength="40" required>
            </label>
            <label class="kb-f"><span>Keterangan</span>
              <input type="text" name="layanan[{{ $i }}][sub]" value="{{ old("layanan.$i.sub", $l['sub']) }}" maxlength="70">
            </label>
            <div class="kb-dua">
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
            </div>
          </div>
        </div>
      </article>
    @endforeach
    </div>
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

@push('scripts')
@include('admin.partials.svg-ikon')
@endpush
