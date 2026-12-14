@extends('layouts.admin')
@section('title', 'Logo, Slide & Akses Cepat')
@section('page_title', 'Logo, slide & akses cepat')
@section('content')
@include('admin.partials.pengaturan-tabs')

<form class="pg-form tampilan-form" id="formTampilan" method="POST" enctype="multipart/form-data" action="{{ route('admin.tampilan.update') }}">
  @csrf
  @method('PUT')

  @if($errors->any())
    <div class="pg-galat" role="alert">
      <strong>Perubahan belum disimpan. Periksa isian berikut:</strong>
      <ul>@foreach($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="pg-info">
    <strong>Satu halaman untuk seluruh tampilan beranda</strong>
    <p>Logo, ikon tab browser, slide, dan akses cepat kini diatur di sini. Semua perubahan langsung tampil di situs setelah Anda menekan <b>Simpan semua perubahan</b>.</p>
    <nav class="pg-loncat" aria-label="Loncat ke bagian">
      <a href="#logo">1. Logo & ikon tab</a>
      <a href="#latar">2. Latar & saran cari</a>
      <a href="#slide">3. Slide</a>
      <a href="#akses">4. Akses cepat</a>
      <a href="#banner">5. Banner</a>
      <a href="#fkui">6. Kartu FKUI</a>
      <a href="#popup">7. Popup</a>
    </nav>
  </div>

  {{-- ===== 1. Logo, ikon tab, dan institusi ===== --}}
  <section class="pg-kartu" id="logo" aria-labelledby="pgLogo">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">1</span>
      <div>
        <h2 id="pgLogo">Logo, ikon tab browser, dan institusi</h2>
        <p>Bagian kiri atas situs: kotak ikon, nama, slogan, dan lencana institusi. Ikon tab browser adalah gambar kecil di tab, di samping judul halaman.</p>
      </div>
    </header>

    <div class="pg-pratinjau-wrap">
      <span class="pg-label-kecil">Hasil di header situs</span>
      <div class="pv-header" aria-live="polite">
        <span class="sx-brand-mark{{ $logo['gambar'] ? ' ada-gambar' : '' }}" id="pvMerek" aria-hidden="true">
          @if($logo['gambar'])<img src="{{ $logo['gambar'] }}" alt="">@else @include('partials.icon', ['n' => $logo['ikon']])@endif
        </span>
        <span class="sx-brand-teks">
          <strong><em class="pv-depan" id="pvDepan">{{ $logo['depan'] }}</em><span id="pvBelakang">{{ $logo['belakang'] }}</span></strong>
          <small id="pvSlogan">{{ $logo['slogan'] }}</small>
        </span>
        <span class="sx-div" aria-hidden="true"></span>
        <span class="sx-inst">
          <span class="pv-emblem" id="pvEmblem" aria-hidden="true">@if(!empty($institusi['logo']))<img class="sx-inst-img" src="{{ url('media/'.$institusi['logo']) }}" alt="">@else<span class="sx-emblem"></span>@endif</span>
          <span class="sx-inst-teks"><b id="pvInstNama">{{ $institusi['nama'] }}</b><small id="pvInstSub">{{ $institusi['sub'] }}</small></span>
        </span>
      </div>
      <small class="pg-hint">Pratinjau berubah saat Anda mengetik atau memilih gambar. Kosongkan gambar logo untuk kembali ke tampilan bawaan: kotak hijau bertanda tambah.</small>
    </div>

    <div class="pg-sub">
      <h3>A. Logo merek (kiri atas)</h3>
      <p class="pg-hint">Gambar yang Anda unggah menggantikan <b>kotak ikon</b> saja. Nama dan slogan tetap tampil di sebelahnya.</p>

      <fieldset class="pg-grup">
        <legend>Pilih ikon (dipakai bila tidak ada gambar logo)</legend>
        <div class="pg-ikon-grid">
          @foreach($ikonLogo as $kunciIkon => $ket)
            <label class="pg-ikon-pilih">
              <input type="radio" name="logo_ikon" value="{{ $kunciIkon }}" @checked(old('logo_ikon', $logo['ikon']) === $kunciIkon)>
              <span class="pg-ikon-kotak">@include('partials.icon', ['n' => $kunciIkon])</span>
              <span class="pg-ikon-nama">{{ $ket }}</span>
            </label>
          @endforeach
        </div>
      </fieldset>

      <div class="pg-field">
        <label for="logo_file">Gambar logo (opsional, menggantikan kotak ikon)</label>
        @if($logo['gambar'])
          <div class="pg-gambar-kini">
            <img src="{{ $logo['gambar'] }}" alt="Gambar logo saat ini" style="height:56px;width:auto">
            <label class="pg-cek"><input type="checkbox" name="hapus_logo_gambar" value="1" id="hapus_logo_gambar"> Hapus gambar, kembali ke ikon bawaan</label>
          </div>
        @endif
        <input id="logo_file" type="file" name="logo_file" accept="image/png,image/jpeg,image/webp">
        <small class="pg-hint">Gambar persegi (1:1), disarankan PNG transparan 256 x 256 px. Maksimal 1 MB.</small>
      </div>

      <div class="pg-dua-kolom">
        <div class="pg-field">
          <label for="logo_depan">Nama, bagian biasa *</label>
          <input id="logo_depan" type="text" name="logo_depan" value="{{ old('logo_depan', $logo['depan']) }}" maxlength="30" required placeholder="Contoh: Sehat">
        </div>
        <div class="pg-field">
          <label for="logo_belakang">Nama, bagian berwarna</label>
          <input id="logo_belakang" type="text" name="logo_belakang" value="{{ old('logo_belakang', $logo['belakang']) }}" maxlength="30" placeholder="Contoh: ara">
          <small class="pg-hint">Contoh: "Sehat" + "ara" menjadi Sehatara.</small>
        </div>
      </div>
      <div class="pg-field">
        <label for="logo_slogan">Slogan di bawah nama (boleh dikosongkan)</label>
        <input id="logo_slogan" type="text" name="logo_slogan" value="{{ old('logo_slogan', $logo['slogan']) }}" maxlength="80" placeholder="Contoh: Bersama FKUI untuk Indonesia Sehat">
      </div>
    </div>

    <div class="pg-sub">
      <h3>B. Ikon tab browser (favicon)</h3>
      <p class="pg-hint">Gambar kecil yang tampil di tab browser dan di daftar bookmark. Tanpa gambar, dipakai ikon bawaan Sehatara (kotak hijau bertanda tambah), bukan ikon globe.</p>
      <div class="pv-tab-baris">
        <div class="pv-tab" aria-hidden="true">
          <span class="pv-tab-ikon"><img id="pvFavicon" src="{{ $favicon['url'] }}" alt="" width="16" height="16"></span>
          <span class="pv-tab-judul">Sehatara | Bersama FKUI untuk Indonesia Sehat</span>
          <span class="pv-tab-x">×</span>
        </div>
      </div>
      <div class="pg-field">
        <label for="favicon_file">Unggah ikon tab</label>
        <input id="favicon_file" type="file" name="favicon_file" accept="image/png,image/jpeg,image/webp">
        @if($favicon['kustom'])
          <label class="pg-cek"><input type="checkbox" name="hapus_favicon" value="1" id="hapus_favicon"> Hapus ikon ini, kembali ke ikon bawaan</label>
        @endif
        <small class="pg-hint">Gambar persegi (1:1), PNG disarankan, minimal 64 x 64 px (ideal 256 x 256 px). Maksimal 1 MB. Browser menyimpan ikon tab cukup lama; bila belum berubah, muat ulang halaman dengan Ctrl + F5.</small>
      </div>
    </div>

    <div class="pg-sub">
      <h3>C. Lencana institusi (di sebelah logo)</h3>
      <div class="pg-dua-kolom">
        <div class="pg-field"><label for="institusi_nama">Nama institusi *</label><input id="institusi_nama" name="institusi_nama" value="{{ old('institusi_nama', $institusi['nama']) }}" required maxlength="60"></div>
        <div class="pg-field"><label for="institusi_sub">Keterangan kecil di bawah nama</label><input id="institusi_sub" name="institusi_sub" value="{{ old('institusi_sub', $institusi['sub']) }}" maxlength="80"></div>
      </div>
      <div class="pg-field"><label for="institusi_tautan">Tautan saat lencana diklik *</label><input id="institusi_tautan" name="institusi_tautan" value="{{ old('institusi_tautan', $institusi['tautan']) }}" required maxlength="255" placeholder="https://..."><small class="pg-hint">Boleh alamat lengkap (https://...) atau alamat dalam situs seperti /artikel.</small></div>
      <div class="pg-field">
        <label for="institusi_file">Logo institusi (opsional, menggantikan lingkaran emas bawaan)</label>
        @if(!empty($institusi['logo']))
          <div class="pg-gambar-kini">
            <img src="{{ url('media/'.$institusi['logo']) }}" alt="Logo institusi saat ini" style="height:56px;width:auto">
            <label class="pg-cek"><input type="checkbox" name="hapus_institusi_logo" value="1" id="hapus_institusi_logo"> Hapus logo, kembali ke lencana bawaan</label>
          </div>
        @endif
        <input id="institusi_file" type="file" name="institusi_file" accept="image/png,image/jpeg,image/webp">
        <small class="pg-hint">Gambar persegi atau bulat, PNG transparan disarankan. Maksimal 1 MB.</small>
      </div>
    </div>
  </section>

  {{-- ===== 2. Latar beranda dan saran pencarian ===== --}}
  <section class="pg-kartu" id="latar" aria-labelledby="pgLatar">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">2</span>
      <div>
        <h2 id="pgLatar">Gambar latar dan saran pencarian</h2>
        <p>Judul utama beranda diatur di <a href="#slide">bagian 3 (Slide 1)</a>. Bagian ini untuk latar, ilustrasi, dan kata saran di halaman pencarian. Semuanya boleh dikosongkan.</p>
      </div>
    </header>

    <div class="pg-field">
      <label for="hero_bg_file">Gambar latar bagian utama</label>
      @if($hero['bg'])
        <div class="pg-latar-kini" style="background-image:url('{{ $hero['bg'] }}')" role="img" aria-label="Latar saat ini"></div>
        <label class="pg-cek"><input type="checkbox" name="hapus_hero_bg" value="1"> Hapus latar, kembali ke warna hijau</label>
      @endif
      <input id="hero_bg_file" type="file" name="hero_bg_file" accept="image/png,image/jpeg,image/webp">
      <small class="pg-hint">JPG atau WEBP, maksimal 2 MB. Disarankan lebar 1600 px atau lebih. Warna gelap ditambahkan otomatis agar tulisan tetap terbaca.</small>
    </div>

    <div class="pg-field">
      <label for="hero_gambar_file">Gambar ilustrasi di kanan slide 1</label>
      @if($hero['gambar'])
        <div class="pg-gambar-kini">
          <img src="{{ $hero['gambar'] }}" alt="Ilustrasi saat ini" style="height:90px;width:auto">
          <label class="pg-cek"><input type="checkbox" name="hapus_hero_gambar" value="1"> Hapus gambar, kembali ke ilustrasi bawaan</label>
        </div>
      @endif
      <input id="hero_gambar_file" type="file" name="hero_gambar_file" accept="image/png,image/jpeg,image/webp">
      <small class="pg-hint">PNG transparan atau JPG, maksimal 2 MB. Dipakai bila slide 1 tidak punya gambar sendiri.</small>
    </div>

    <div class="pg-field">
      <label for="hero_chips">Saran pencarian</label>
      <input id="hero_chips" type="text" name="hero_chips" value="{{ old('hero_chips', $nilai['hero_chips'] ?? '') }}" maxlength="500" placeholder="Contoh: Demam, Flu, Gula darah">
      <small class="pg-hint">Kata yang disarankan di halaman hasil pencarian. Pisahkan dengan koma, paling banyak 8.</small>
      <div class="pg-chips" id="chipsPratinjau" aria-live="polite"></div>
      <small class="pg-hint" id="chipsInfo"></small>
    </div>
  </section>

  {{-- ===== 3. Slide sorotan (1 sampai 6) ===== --}}
  <section class="pg-kartu" id="slide" aria-labelledby="pgSlide">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">3</span>
      <div>
        <h2 id="pgSlide">Slide sorotan beranda (1 sampai 6 slide)</h2>
        <p>Slide berganti otomatis. <b>Judul besar slide 1 adalah judul utama beranda.</b> Setiap slide bisa punya gambar sendiri: pilih file baru untuk mengganti, atau centang Hapus gambar.</p>
      </div>
    </header>
    <div id="daftar-slide" class="slide-daftar">
      @foreach($sorotan as $i => $s)
        @include('admin.tampilan._slide', ['i' => $i, 's' => $s, 'nomor' => $loop->iteration])
      @endforeach
    </div>
    <div class="slide-aksi">
      <button type="button" class="btn btn-ghost" id="tambah-slide">+ Tambah slide</button>
      <small class="pg-hint">Maksimal 6 slide.</small>
    </div>
    <template id="slide-kosong">
      @include('admin.tampilan._slide', ['i' => '__I__', 's' => ['kicker' => '', 'judul' => '', 'teks' => '', 'cta' => 'Selengkapnya', 'url' => '/', 'gambar' => ''], 'nomor' => '__N__'])
    </template>
  </section>

  {{-- ===== 4. Akses cepat ===== --}}
  <section class="pg-kartu" id="akses" aria-labelledby="pgAkses">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">4</span>
      <div>
        <h2 id="pgAkses">Akses cepat (4 tombol)</h2>
        <p>Tombol di kolom kanan beranda. Untuk tiap tombol Anda bisa mengubah nama, tautan, ikon, warna, atau mengunggah gambar ikon sendiri.</p>
      </div>
    </header>
    <div class="akses-admin">
      @foreach($akses as $i => $a)
        @php
          $ikonAkses = old("akses.$i.ikon", $a['ikon']);
          $warnaAkses = old("akses.$i.warna", $a['warna']);
        @endphp
        <fieldset class="tf-kotak">
          <legend>Tombol {{ $i + 1 }}</legend>
          <div class="pg-dua-kolom">
            <div class="pg-field"><label for="akses-{{ $i }}-nama">Nama *</label><input id="akses-{{ $i }}-nama" name="akses[{{ $i }}][nama]" value="{{ old("akses.$i.nama", $a['nama']) }}" required maxlength="40"></div>
            <div class="pg-field"><label for="akses-{{ $i }}-url">Tautan *</label><input id="akses-{{ $i }}-url" name="akses[{{ $i }}][url]" value="{{ old("akses.$i.url", $a['url']) }}" required maxlength="255"></div>
          </div>
          @include('admin.partials.editor-ikon', [
            'nama' => "akses[$i]", 'kunci' => 'akses'.$i, 'ikon' => $ikonAkses, 'warna' => $warnaAkses,
            'gambarUrl' => $a['gambar_url'], 'pilihan' => $ikonKartu,
          ])
        </fieldset>
      @endforeach
    </div>
    <p class="pg-hint">Ikon dan gambar untuk 12 kartu <b>Layanan Utama</b> diatur di menu <a href="{{ route('admin.layanan-beranda.edit') }}">Layanan &amp; panduan</a>.</p>
  </section>

  {{-- ===== 5. Banner informasi ===== --}}
  <section class="pg-kartu" id="banner" aria-labelledby="pgBanner">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">5</span>
      <div>
        <h2 id="pgBanner">Banner informasi (opsional)</h2>
        <p>Kotak informasi di kolom kanan beranda. Kosongkan isi banner untuk menyembunyikannya.</p>
      </div>
    </header>
    <div class="pg-field">
      <label for="banner_judul">Judul banner</label>
      <input id="banner_judul" type="text" name="banner_judul" value="{{ old('banner_judul', $nilai['banner_judul'] ?? '') }}" maxlength="500" placeholder="Contoh: Kenali depresi setelah melahirkan sejak dini">
    </div>
    <div class="pg-field">
      <label for="banner_teks">Isi banner</label>
      <textarea id="banner_teks" name="banner_teks" rows="3" maxlength="500" placeholder="Contoh: Sedih berkepanjangan atau sulit tidur bisa menjadi tanda yang perlu diperiksa.">{{ old('banner_teks', $nilai['banner_teks'] ?? '') }}</textarea>
    </div>
    <div class="pg-dua-kolom">
      <div class="pg-field">
        <label for="banner_link">Tautan tombol</label>
        <input id="banner_link" type="text" name="banner_link" value="{{ old('banner_link', $nilai['banner_link'] ?? '') }}" maxlength="500" placeholder="Contoh: /artikel?topik=mental">
        <small class="pg-hint">Alamat dalam situs (diawali /) atau alamat lengkap (https://).</small>
      </div>
      <div class="pg-field">
        <label for="banner_link_text">Tulisan pada tombol</label>
        <input id="banner_link_text" type="text" name="banner_link_text" value="{{ old('banner_link_text', $nilai['banner_link_text'] ?? '') }}" maxlength="500" placeholder="Contoh: Lihat panduan">
      </div>
    </div>
  </section>

  {{-- ===== 6. Kartu FKUI ===== --}}
  <section class="pg-kartu" id="fkui" aria-labelledby="pgFkui">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">6</span>
      <div>
        <h2 id="pgFkui">Kartu hijau (FKUI)</h2>
        <p>Seluruh kartu ini bisa diklik dan membuka tautan di bawah.</p>
      </div>
    </header>
    <div class="pg-dua-kolom">
      <div class="pg-field"><label for="fkui_judul">Judul *</label><input id="fkui_judul" name="fkui_judul" value="{{ old('fkui_judul', $fkui['judul']) }}" required maxlength="120"></div>
      <div class="pg-field"><label for="fkui_cta">Tulisan tombol *</label><input id="fkui_cta" name="fkui_cta" value="{{ old('fkui_cta', $fkui['cta']) }}" required maxlength="40"></div>
    </div>
    <div class="pg-field"><label for="fkui_teks">Teks *</label><textarea id="fkui_teks" name="fkui_teks" required maxlength="220" rows="2">{{ old('fkui_teks', $fkui['teks']) }}</textarea></div>
    <div class="pg-field"><label for="fkui_url">Tautan *</label><input id="fkui_url" name="fkui_url" value="{{ old('fkui_url', $fkui['url']) }}" required maxlength="255"></div>
  </section>

  {{-- ===== 7. Popup pemberitahuan ===== --}}
  <section class="pg-kartu" id="popup" aria-labelledby="pgPopup">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">7</span>
      <div>
        <h2 id="pgPopup">Popup pemberitahuan</h2>
        <p>Muncul di tengah layar saat pasien membuka beranda. Pasien bisa menutupnya dan popup tidak muncul lagi untuk isi yang sama. Setiap kali isi diubah, popup muncul lagi untuk semua pasien.</p>
      </div>
    </header>
    <label class="pg-cek"><input type="checkbox" name="popup_aktif" value="1" @checked(old('popup_aktif', $popup['aktif']))> Tampilkan popup</label>
    <div class="pg-field"><label for="popup_judul">Judul popup</label><input id="popup_judul" name="popup_judul" value="{{ old('popup_judul', $popup['judul']) }}" maxlength="120"></div>
    <div class="pg-field"><label for="popup_teks">Isi popup</label><textarea id="popup_teks" name="popup_teks" maxlength="400" rows="3">{{ old('popup_teks', $popup['teks']) }}</textarea></div>
    <div class="pg-dua-kolom">
      <div class="pg-field"><label for="popup_tombol">Tombol (kosongkan jika tidak perlu)</label><input id="popup_tombol" name="popup_tombol" value="{{ old('popup_tombol', $popup['tombol']) }}" maxlength="40"></div>
      <div class="pg-field"><label for="popup_url">Tautan tombol</label><input id="popup_url" name="popup_url" value="{{ old('popup_url', $popup['url']) }}" maxlength="255"></div>
    </div>
  </section>

  <p class="pg-hint">Rekening, dompet digital, dan QRIS dikelola di menu <a href="{{ route('admin.metode-bayar.index') }}"><strong>Metode pembayaran</strong></a>. Kunci Google dan Midtrans ada di menu <a href="{{ route('admin.integrasi.edit') }}"><strong>Integrasi login &amp; bayar</strong></a>.</p>

  <div class="pg-simpan" id="pgSimpan">
    <span id="pgStatus">Belum ada perubahan</span>
    <button class="btn" type="submit">Simpan semua perubahan</button>
  </div>
</form>
@endsection

@push('scripts')
@include('admin.partials.svg-ikon')
<script>
(function () {
  var form = document.getElementById('formTampilan');
  if (!form) { return; }
  var SVG = window.SVG_IKON || {};

  /* ---------- Pratinjau logo, institusi, dan ikon tab ---------- */
  var pvMerek = document.getElementById('pvMerek');
  var pvEmblem = document.getElementById('pvEmblem');
  var pvFavicon = document.getElementById('pvFavicon');
  var faviconAwal = pvFavicon.getAttribute('src');
  var blobLogo = null, blobInst = null, blobFav = null;
  var logoAwal = pvMerek.querySelector('img') ? pvMerek.querySelector('img').getAttribute('src') : null;
  var instAwal = pvEmblem.querySelector('img') ? pvEmblem.querySelector('img').getAttribute('src') : null;

  function nilai(nama) { var el = form.elements[nama]; return el ? el.value : ''; }
  function dicentang(id) { var el = document.getElementById(id); return !!(el && el.checked); }
  function teks(id, v) { document.getElementById(id).textContent = v; }

  function ganti(file, lama) {
    if (lama) { URL.revokeObjectURL(lama); }
    return file && file.files && file.files[0] ? URL.createObjectURL(file.files[0]) : null;
  }

  function perbaruiLogo() {
    var url = blobLogo || (logoAwal && !dicentang('hapus_logo_gambar') ? logoAwal : null);
    if (url) {
      pvMerek.classList.add('ada-gambar');
      pvMerek.innerHTML = '<img alt="">';
      pvMerek.firstChild.src = url;
    } else {
      var pilih = form.querySelector('input[name="logo_ikon"]:checked');
      pvMerek.classList.remove('ada-gambar');
      pvMerek.innerHTML = pilih ? (SVG[pilih.value] || '') : '';
    }
    var depan = nilai('logo_depan').trim(), belakang = nilai('logo_belakang').trim();
    teks('pvDepan', depan || belakang ? depan : 'Nama situs');
    teks('pvBelakang', belakang);
    teks('pvSlogan', nilai('logo_slogan').trim());
  }

  function perbaruiInstitusi() {
    var url = blobInst || (instAwal && !dicentang('hapus_institusi_logo') ? instAwal : null);
    if (url) {
      pvEmblem.innerHTML = '<img class="sx-inst-img" alt="">';
      pvEmblem.firstChild.src = url;
    } else {
      pvEmblem.innerHTML = '<span class="sx-emblem"></span>';
    }
    teks('pvInstNama', nilai('institusi_nama'));
    teks('pvInstSub', nilai('institusi_sub'));
  }

  function perbaruiFavicon() {
    pvFavicon.src = blobFav || (dicentang('hapus_favicon') ? '{{ asset('favicon.svg') }}' : faviconAwal);
  }

  /* ---------- Saran pencarian: tampil sebagai pil ---------- */
  var chips = form.elements['hero_chips'];
  var chipsBox = document.getElementById('chipsPratinjau');
  var chipsInfo = document.getElementById('chipsInfo');
  function perbaruiChips() {
    var daftar = chips.value.split(',').map(function (t) { return t.trim(); }).filter(Boolean);
    chipsBox.textContent = '';
    daftar.slice(0, 8).forEach(function (t) {
      var pil = document.createElement('span');
      pil.className = 'pg-chip';
      pil.textContent = t;
      chipsBox.appendChild(pil);
    });
    if (daftar.length === 0) {
      chipsInfo.textContent = 'Belum ada saran pencarian. Boleh dikosongkan.';
      chipsInfo.className = 'pg-hint';
    } else if (daftar.length > 8) {
      chipsInfo.textContent = daftar.length + ' saran. Hanya 8 pertama yang tampil di situs.';
      chipsInfo.className = 'pg-hint pg-peringatan';
    } else {
      chipsInfo.textContent = daftar.length + ' dari 8 saran terisi.';
      chipsInfo.className = 'pg-hint';
    }
  }

  /* ---------- Penghitung karakter ---------- */
  function pasangHitung(akar) {
    akar.querySelectorAll('input[maxlength], textarea[maxlength]').forEach(function (el) {
      var kotak = el.closest('.pg-field');
      if (!kotak || el._pgHitung) { return; }
      var hitung = document.createElement('small');
      hitung.className = 'pg-hitung';
      kotak.appendChild(hitung);
      el._pgHitung = hitung;
    });
  }
  function perbaruiHitung() {
    form.querySelectorAll('input[maxlength], textarea[maxlength]').forEach(function (el) {
      if (el._pgHitung) { el._pgHitung.textContent = el.value.length + ' dari ' + el.maxLength + ' karakter'; }
    });
  }

  /* ---------- Penanda perubahan yang belum disimpan ---------- */
  var status = document.getElementById('pgStatus');
  var bar = document.getElementById('pgSimpan');
  var kotor = false, sedangSimpan = false;
  function tandai() {
    kotor = true;
    status.textContent = 'Ada perubahan yang belum disimpan';
    bar.classList.add('kotor');
  }

  function perbaruiSemua() {
    perbaruiLogo(); perbaruiInstitusi(); perbaruiFavicon(); perbaruiChips(); perbaruiHitung();
  }

  form.addEventListener('change', function (e) {
    if (e.target.name === 'logo_file') { blobLogo = ganti(e.target, blobLogo); }
    if (e.target.name === 'institusi_file') { blobInst = ganti(e.target, blobInst); }
    if (e.target.name === 'favicon_file') { blobFav = ganti(e.target, blobFav); }
    perbaruiSemua(); tandai();
  });
  form.addEventListener('input', function () { perbaruiSemua(); tandai(); });
  form.addEventListener('submit', function () { sedangSimpan = true; });
  window.addEventListener('beforeunload', function (e) {
    if (kotor && !sedangSimpan) { e.preventDefault(); e.returnValue = ''; }
  });

  /* ---------- Slide: tambah, hapus, dan pratinjau gambar ---------- */
  var daftar = document.getElementById('daftar-slide');
  var sedia = document.getElementById('slide-kosong');
  var tombolTambah = document.getElementById('tambah-slide');
  var BATAS = 6, urutan = 0;
  function slides() { return daftar.querySelectorAll('[data-slide]'); }

  function perbaruiSlide() {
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
    isi.querySelectorAll('[name]').forEach(function (el) { el.name = el.name.split('__I__').join(kunci); });
    var baru = isi.querySelector('[data-slide]');
    daftar.appendChild(isi);
    perbaruiSlide();
    pasangHitung(baru);
    perbaruiHitung();
    tandai();
    var kicker = baru.querySelector('input[name$="[kicker]"]');
    if (kicker) { kicker.focus(); }
  });

  daftar.addEventListener('click', function (e) {
    var tombol = e.target.closest('[data-hapus-slide]');
    if (!tombol) { return; }
    var slide = tombol.closest('[data-slide]');
    if (slide && slides().length > 1) { slide.remove(); perbaruiSlide(); tandai(); }
  });

  daftar.addEventListener('change', function (e) {
    var input = e.target;
    if (!input.matches('input[type="file"]')) { return; }
    var file = input.files && input.files[0];
    var kotak = input.closest('.slide-gambar-isi');
    kotak = kotak ? kotak.querySelector('.slide-pratinjau') : null;
    if (!file || !kotak) { return; }
    var img = kotak.querySelector('img');
    if (!img) { img = document.createElement('img'); img.alt = 'Pratinjau gambar slide'; kotak.appendChild(img); }
    img.src = URL.createObjectURL(file);
  });

  pasangHitung(form);
  perbaruiSlide();
  perbaruiSemua();
})();
</script>
@endpush
