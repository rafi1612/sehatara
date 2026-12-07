@extends('layouts.admin')
@section('title', 'Tampilan & Pembayaran')
@section('page_title', 'Tampilan beranda & pembayaran')
@section('content')
@include('admin.partials.pengaturan-tabs')
<p class="rev" style="margin:0 0 16px">Semua perubahan di halaman ini langsung tampil di beranda dan halaman pembayaran pasien. Kosongkan kolom tidak diperlukan kecuali yang bertanda wajib.</p>

<form method="POST" action="{{ route('admin.tampilan.update') }}" enctype="multipart/form-data" class="tampilan-form">
  @csrf
  @method('PUT')

  {{-- ===== Merek dan institusi ===== --}}
  <section class="card tf-blok">
    <h2 class="tf-judul">1. Merek dan institusi</h2>
    <p class="rev">Nama dan logo di kiri atas header. Lencana institusi di sebelahnya bisa diisi logo resmi dan diarahkan ke situs lain.</p>
    <div class="form-grid">
      <div class="field"><label for="logo_depan">Nama merek (bagian 1) *</label><input id="logo_depan" name="logo_depan" value="{{ old('logo_depan', $logo['depan']) }}" required maxlength="30"></div>
      <div class="field"><label for="logo_belakang">Nama merek (bagian 2, berwarna)</label><input id="logo_belakang" name="logo_belakang" value="{{ old('logo_belakang', $logo['belakang']) }}" maxlength="30"><small class="rev">Contoh: "Sehat" + "ara" menjadi Sehatara.</small></div>
      <div class="field">
        <label for="logo_file">Logo merek (opsional, menggantikan nama)</label>
        <input id="logo_file" type="file" name="logo_file" accept="image/png,image/jpeg,image/webp">
        @if($logo['gambar'])<p class="rev"><img src="{{ $logo['gambar'] }}" alt="" style="height:36px;vertical-align:middle"> Logo saat ini. <label class="check"><input type="checkbox" name="hapus_logo_gambar" value="1"> Hapus logo, kembali ke nama</label></p>@endif
      </div>
    </div>
    <div class="form-grid">
      <div class="field"><label for="institusi_nama">Nama institusi *</label><input id="institusi_nama" name="institusi_nama" value="{{ old('institusi_nama', $institusi['nama']) }}" required maxlength="60"></div>
      <div class="field"><label for="institusi_sub">Keterangan kecil di bawah nama institusi</label><input id="institusi_sub" name="institusi_sub" value="{{ old('institusi_sub', $institusi['sub']) }}" maxlength="80"></div>
      <div class="field"><label for="institusi_tautan">Tautan saat lencana diklik *</label><input id="institusi_tautan" name="institusi_tautan" value="{{ old('institusi_tautan', $institusi['tautan']) }}" required maxlength="255" placeholder="https://..."><small class="rev">Boleh alamat lengkap (https://...) atau alamat dalam situs seperti /artikel.</small></div>
      <div class="field">
        <label for="institusi_file">Logo institusi (opsional)</label>
        <input id="institusi_file" type="file" name="institusi_file" accept="image/png,image/jpeg,image/webp">
        @if(!empty($institusi['logo']))<p class="rev"><img src="{{ url('media/'.$institusi['logo']) }}" alt="" style="height:36px;vertical-align:middle"> Logo saat ini. <label class="check"><input type="checkbox" name="hapus_institusi_logo" value="1"> Hapus logo, kembali ke lencana bawaan</label></p>@endif
      </div>
    </div>
  </section>

  {{-- ===== Sorotan beranda (1 sampai 6 slide, dengan gambar) ===== --}}
  <section class="card tf-blok">
    <h2 class="tf-judul">2. Sorotan beranda (1 sampai 6 slide)</h2>
    <p class="rev">Slide berganti otomatis. Setiap slide bisa punya gambar sendiri. Pilih file baru untuk mengganti gambar, atau centang Hapus gambar. Gunakan rasio 16:9 (misalnya 1280 x 720), format PNG, JPG, atau WEBP, maksimal 2 MB.</p>
    <div id="daftar-slide" class="slide-daftar">
      @foreach($sorotan as $i => $s)
        @include('admin.tampilan._slide', ['i' => $i, 's' => $s, 'nomor' => $loop->iteration])
      @endforeach
    </div>
    <div class="slide-aksi">
      <button type="button" class="btn btn-ghost" id="tambah-slide">+ Tambah slide</button>
      <small class="rev">Maksimal 6 slide.</small>
    </div>
    <template id="slide-kosong">
      @include('admin.tampilan._slide', ['i' => '__I__', 's' => ['kicker' => '', 'judul' => '', 'teks' => '', 'cta' => 'Selengkapnya', 'url' => '/', 'gambar' => ''], 'nomor' => '__N__'])
    </template>
  </section>

  {{-- ===== Akses cepat ===== --}}
  <section class="card tf-blok">
    <h2 class="tf-judul">3. Akses cepat (4 tombol)</h2>
    <p class="rev">Ikon dan warna tetap. Anda hanya mengubah nama dan tautan.</p>
    <div class="form-grid">
      @foreach($akses as $i => $a)
        <fieldset class="tf-kotak">
          <legend>Tombol {{ $i + 1 }}</legend>
          <div class="field"><label>Nama *</label><input name="akses[{{ $i }}][nama]" value="{{ old("akses.$i.nama", $a['nama']) }}" required maxlength="40"></div>
          <div class="field"><label>Tautan *</label><input name="akses[{{ $i }}][url]" value="{{ old("akses.$i.url", $a['url']) }}" required maxlength="255"></div>
        </fieldset>
      @endforeach
    </div>
  </section>

  {{-- ===== Kartu FKUI ===== --}}
  <section class="card tf-blok">
    <h2 class="tf-judul">4. Kartu hijau (FKUI)</h2>
    <p class="rev">Seluruh kartu ini bisa diklik dan membuka tautan di bawah.</p>
    <div class="form-grid">
      <div class="field"><label>Judul *</label><input name="fkui_judul" value="{{ old('fkui_judul', $fkui['judul']) }}" required maxlength="120"></div>
      <div class="field"><label>Tombol *</label><input name="fkui_cta" value="{{ old('fkui_cta', $fkui['cta']) }}" required maxlength="40"></div>
    </div>
    <div class="field"><label>Teks *</label><textarea name="fkui_teks" required maxlength="220" rows="2">{{ old('fkui_teks', $fkui['teks']) }}</textarea></div>
    <div class="field"><label>Tautan *</label><input name="fkui_url" value="{{ old('fkui_url', $fkui['url']) }}" required maxlength="255"></div>
  </section>

  {{-- ===== Popup pemberitahuan ===== --}}
  <section class="card tf-blok">
    <h2 class="tf-judul">5. Popup pemberitahuan</h2>
    <p class="rev">Muncul di tengah layar saat pasien membuka beranda. Pasien bisa menutupnya, dan popup tidak muncul lagi untuk isi yang sama. Setiap kali isi diubah, popup muncul lagi untuk semua pasien.</p>
    <label class="check"><input type="checkbox" name="popup_aktif" value="1" @checked(old('popup_aktif', $popup['aktif']))> Tampilkan popup</label>
    <div class="field"><label>Judul popup</label><input name="popup_judul" value="{{ old('popup_judul', $popup['judul']) }}" maxlength="120"></div>
    <div class="field"><label>Isi popup</label><textarea name="popup_teks" maxlength="400" rows="3">{{ old('popup_teks', $popup['teks']) }}</textarea></div>
    <div class="form-grid">
      <div class="field"><label>Tombol (kosongkan jika tidak perlu)</label><input name="popup_tombol" value="{{ old('popup_tombol', $popup['tombol']) }}" maxlength="40"></div>
      <div class="field"><label>Tautan tombol</label><input name="popup_url" value="{{ old('popup_url', $popup['url']) }}" maxlength="255"></div>
    </div>
  </section>

  {{-- ===== Pembayaran: sekarang di menu terpisah ===== --}}
  <section class="card tf-blok">
    <h2 class="tf-judul">6. Pembayaran</h2>
    <p class="rev">Rekening bank, dompet digital, dan QRIS dikelola di menu <a href="{{ route('admin.metode-bayar.index') }}"><strong>Metode Pembayaran</strong></a>. Kredensial pembayaran online dan login Google ada di menu <a href="{{ route('admin.integrasi.edit') }}"><strong>Integrasi</strong></a>.</p>
  </section>

  <div class="tf-aksi">
    <button class="btn" type="submit">Simpan semua perubahan</button>
  </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
  var daftar = document.getElementById('daftar-slide');
  var sedia = document.getElementById('slide-kosong');
  var tombolTambah = document.getElementById('tambah-slide');
  if (!daftar || !sedia || !tombolTambah) { return; }
  var BATAS = 6;
  var urutan = 0;

  function slides() { return daftar.querySelectorAll('[data-slide]'); }

  // Nomor slide dan status tombol diperbarui setiap ada slide yang ditambah atau dihapus.
  function perbaruiTampilan() {
    var banyak = slides().length;
    slides().forEach(function (el, k) {
      var n = el.querySelector('[data-nomor]');
      if (n) { n.textContent = k + 1; }
      var hapus = el.querySelector('[data-hapus-slide]');
      if (hapus) { hapus.disabled = banyak <= 1; }
    });
    tombolTambah.disabled = banyak >= BATAS;
  }

  tombolTambah.addEventListener('click', function () {
    if (slides().length >= BATAS) { return; }
    urutan++;
    var kunci = 'baru' + urutan;
    var isi = sedia.content.cloneNode(true);
    isi.querySelectorAll('[name]').forEach(function (el) {
      el.name = el.name.split('__I__').join(kunci);
    });
    var baru = isi.querySelector('[data-slide]');
    daftar.appendChild(isi);
    perbaruiTampilan();
    if (baru) {
      var kicker = baru.querySelector('input[name$="[kicker]"]');
      if (kicker) { kicker.focus(); }
    }
  });

  daftar.addEventListener('click', function (e) {
    var tombol = e.target.closest('[data-hapus-slide]');
    if (!tombol) { return; }
    var slide = tombol.closest('[data-slide]');
    if (slide && slides().length > 1) {
      slide.remove();
      perbaruiTampilan();
    }
  });

  // Pratinjau langsung saat file gambar dipilih.
  daftar.addEventListener('change', function (e) {
    var input = e.target;
    if (!input.matches('input[type="file"]')) { return; }
    var file = input.files && input.files[0];
    var isi = input.closest('.slide-gambar-isi');
    var kotak = isi ? isi.querySelector('.slide-pratinjau') : null;
    if (!file || !kotak) { return; }
    var img = kotak.querySelector('img');
    if (!img) {
      img = document.createElement('img');
      img.alt = 'Pratinjau gambar slide';
      kotak.appendChild(img);
    }
    img.src = URL.createObjectURL(file);
  });

  perbaruiTampilan();
})();
</script>
@endpush
