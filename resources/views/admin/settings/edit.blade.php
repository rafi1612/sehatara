@extends('layouts.admin')
@section('title', 'Logo & Teks Beranda')
@section('page_title', 'Logo & Teks Beranda')
@section('content')
@include('admin.partials.pengaturan-tabs')

<form class="pg-form" id="formBeranda" method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
  @csrf @method('PUT')

  <div class="pg-info">
    <strong>Cara mengisi halaman ini</strong>
    <ol>
      <li>Isi bagian 1 sampai 3 dari atas ke bawah. Bagian 4 boleh dikosongkan.</li>
      <li>Setiap kolom menampilkan contoh isian dan jumlah karakter yang sudah dipakai.</li>
      <li>Klik <b>Simpan perubahan</b> di bagian bawah. Perubahan langsung tampil di situs.</li>
    </ol>
  </div>

  {{-- 1. LOGO --}}
  <section class="pg-kartu" aria-labelledby="pgLogo">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">1</span>
      <div>
        <h2 id="pgLogo">Logo situs</h2>
        <p>Logo tampil di kiri atas situs dan di panel admin. Pilih satu ikon, lalu isi nama situs dalam dua bagian.</p>
      </div>
    </header>

    <div class="pg-pratinjau-wrap">
      <span class="pg-label-kecil">Hasil di situs</span>
      <div class="pg-pratinjau" aria-live="polite">
        <span class="pg-pv-ikon" id="pvIkon" aria-hidden="true"></span>
        <span class="pg-pv-nama"><span id="pvDepan">{{ $logo['depan'] }}</span><span id="pvBelakang" class="pg-pv-warna">{{ $logo['belakang'] }}</span></span>
      </div>
      <small class="pg-hint">Pratinjau ini berubah saat Anda mengetik. Jika gambar logo diunggah di bawah, gambar itulah yang tampil.</small>
    </div>

    <fieldset class="pg-grup">
      <legend>Pilih ikon logo</legend>
      <div class="pg-ikon-grid">
        @foreach($ikonLogo as $kunciIkon => $ket)
          <label class="pg-ikon-pilih">
            <input type="radio" name="logo_ikon" value="{{ $kunciIkon }}" @checked($logo['ikon'] === $kunciIkon)>
            <span class="pg-ikon-kotak">@include('partials.icon', ['n' => $kunciIkon])</span>
            <span class="pg-ikon-nama">{{ $ket }}</span>
          </label>
        @endforeach
      </div>
    </fieldset>

    <div class="pg-dua-kolom">
      <div class="pg-field">
        <label for="logo_depan">Nama, bagian biasa</label>
        <input id="logo_depan" type="text" name="logo_depan" value="{{ old('logo_depan', $logo['depan']) }}" maxlength="30" placeholder="Contoh: Sehat">
        <small class="pg-hint">Tampil dengan warna biasa. Contoh: <b>Sehat</b></small>
      </div>
      <div class="pg-field">
        <label for="logo_belakang">Nama, bagian berwarna</label>
        <input id="logo_belakang" type="text" name="logo_belakang" value="{{ old('logo_belakang', $logo['belakang']) }}" maxlength="30" placeholder="Contoh: ara">
        <small class="pg-hint">Tampil dengan warna utama. Contoh: <b>ara</b>. Kosongkan jika tidak ingin ada bagian berwarna.</small>
      </div>
    </div>

    <div class="pg-field">
      <label for="logo_file">Gambar logo (opsional)</label>
      @if($logo['gambar'])
        <div class="pg-gambar-kini">
          <img src="{{ $logo['gambar'] }}" alt="Gambar logo saat ini">
          <label class="pg-cek"><input type="checkbox" name="hapus_logo_gambar" value="1"> Hapus gambar, kembali ke ikon dan nama</label>
        </div>
      @endif
      <input id="logo_file" type="file" name="logo_file" accept="image/png,image/jpeg,image/webp">
      <small class="pg-hint">Format PNG (transparan), JPG, atau WEBP. Ukuran maksimal 1 MB.</small>
    </div>
  </section>

  {{-- 2. JUDUL & PILIHAN CEPAT --}}
  <section class="pg-kartu" aria-labelledby="pgJudul">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">2</span>
      <div>
        <h2 id="pgJudul">Judul dan pilihan cepat</h2>
        <p>Teks paling atas di beranda, tepat di bawah kotak pencarian.</p>
      </div>
    </header>

    <div class="pg-field">
      <label for="hero_judul">Judul utama</label>
      <input id="hero_judul" type="text" name="hero_judul" value="{{ old('hero_judul', $nilai['hero_judul'] ?? '') }}" maxlength="500" placeholder="Contoh: Pahami kesehatan Anda dengan informasi yang ditinjau medis">
      <small class="pg-hint">Kalimat utama yang paling dulu dibaca pengunjung.</small>
    </div>

    <div class="pg-field">
      <label for="hero_deskripsi">Deskripsi singkat</label>
      <textarea id="hero_deskripsi" name="hero_deskripsi" rows="3" maxlength="500" placeholder="Contoh: Artikel, makanan sehat, dan resep obat yang jelas.">{{ old('hero_deskripsi', $nilai['hero_deskripsi'] ?? '') }}</textarea>
      <small class="pg-hint">Satu sampai dua kalimat. Tidak perlu panjang.</small>
    </div>

    <div class="pg-field">
      <label for="hero_chips">Pilihan cepat</label>
      <input id="hero_chips" type="text" name="hero_chips" value="{{ old('hero_chips', $nilai['hero_chips'] ?? '') }}" maxlength="500" placeholder="Contoh: Cek gejala, Konsultasi, Resep obat">
      <small class="pg-hint">Tulis dengan koma, paling banyak 8 pilihan. Contoh: <b>Cek gejala, Konsultasi, Resep obat</b></small>
      <div class="pg-chips" id="chipsPratinjau" aria-live="polite"></div>
      <small class="pg-hint" id="chipsInfo"></small>
    </div>
  </section>

  {{-- 3. GAMBAR BERANDA --}}
  <section class="pg-kartu" aria-labelledby="pgGambar">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">3</span>
      <div>
        <h2 id="pgGambar">Gambar beranda (opsional)</h2>
        <p>Kosongkan jika ingin memakai tampilan bawaan.</p>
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
      <label for="hero_gambar_file">Gambar ilustrasi di kanan</label>
      @if($hero['gambar'])
        <div class="pg-gambar-kini">
          <img src="{{ $hero['gambar'] }}" alt="Ilustrasi saat ini" style="height:90px;width:auto">
          <label class="pg-cek"><input type="checkbox" name="hapus_hero_gambar" value="1"> Hapus gambar, kembali ke ilustrasi bawaan</label>
        </div>
      @endif
      <input id="hero_gambar_file" type="file" name="hero_gambar_file" accept="image/png,image/jpeg,image/webp">
      <small class="pg-hint">PNG transparan atau JPG, maksimal 2 MB. Bawaannya ilustrasi kartu dan denyut jantung.</small>
    </div>
  </section>

  {{-- 4. BANNER --}}
  <section class="pg-kartu" aria-labelledby="pgBanner">
    <header class="pg-kartu-head">
      <span class="pg-nomor" aria-hidden="true">4</span>
      <div>
        <h2 id="pgBanner">Banner informasi (opsional)</h2>
        <p>Kotak informasi di sisi kanan beranda. Kosongkan judul dan isinya untuk menyembunyikan banner.</p>
      </div>
    </header>

    <div class="pg-field">
      <label for="banner_judul">Judul banner</label>
      <input id="banner_judul" type="text" name="banner_judul" value="{{ old('banner_judul', $nilai['banner_judul'] ?? '') }}" maxlength="500" placeholder="Contoh: Kenali depresi setelah melahirkan sejak dini">
      <small class="pg-hint">Usahakan singkat, satu baris.</small>
    </div>

    <div class="pg-field">
      <label for="banner_teks">Isi banner</label>
      <textarea id="banner_teks" name="banner_teks" rows="3" maxlength="500" placeholder="Contoh: Sedih berkepanjangan atau sulit tidur bisa menjadi tanda yang perlu diperiksa.">{{ old('banner_teks', $nilai['banner_teks'] ?? '') }}</textarea>
      <small class="pg-hint">Satu sampai dua kalimat.</small>
    </div>

    <div class="pg-dua-kolom">
      <div class="pg-field">
        <label for="banner_link">Tautan tombol</label>
        <input id="banner_link" type="text" name="banner_link" value="{{ old('banner_link', $nilai['banner_link'] ?? '') }}" maxlength="500" placeholder="Contoh: /artikel?topik=mental">
        <small class="pg-hint">Path di situs (diawali /) atau alamat lengkap (https://).</small>
      </div>
      <div class="pg-field">
        <label for="banner_link_text">Tulisan pada tombol</label>
        <input id="banner_link_text" type="text" name="banner_link_text" value="{{ old('banner_link_text', $nilai['banner_link_text'] ?? '') }}" maxlength="500" placeholder="Contoh: Lihat panduan">
        <small class="pg-hint">Contoh: Lihat panduan kesehatan mental</small>
      </div>
    </div>
  </section>

  <div class="pg-simpan" id="pgSimpan">
    <span id="pgStatus">Belum ada perubahan</span>
    <button class="btn" type="submit">Simpan perubahan</button>
  </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
  var form = document.getElementById('formBeranda');
  if (!form) { return; }

  // Pratinjau logo
  var pvIkon = document.getElementById('pvIkon');
  var pvDepan = document.getElementById('pvDepan');
  var pvBelakang = document.getElementById('pvBelakang');
  var inDepan = form.querySelector('[name="logo_depan"]');
  var inBelakang = form.querySelector('[name="logo_belakang"]');

  function perbaruiLogo() {
    var pilih = form.querySelector('input[name="logo_ikon"]:checked');
    if (pilih) {
      var kotak = pilih.closest('label').querySelector('.pg-ikon-kotak');
      if (kotak) { pvIkon.innerHTML = kotak.innerHTML; }
    }
    var kosong = !inDepan.value.trim() && !inBelakang.value.trim();
    pvDepan.textContent = kosong ? 'Nama situs' : inDepan.value;
    pvBelakang.textContent = kosong ? '' : inBelakang.value;
  }

  // Pilihan cepat: tampilkan sebagai pil, dan beri peringatan jika lebih dari 8
  var chips = form.querySelector('[name="hero_chips"]');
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
      chipsInfo.textContent = 'Belum ada pilihan cepat. Bagian ini boleh dikosongkan.';
      chipsInfo.className = 'pg-hint';
    } else if (daftar.length > 8) {
      chipsInfo.textContent = daftar.length + ' pilihan. Hanya 8 pertama yang tampil di situs.';
      chipsInfo.className = 'pg-hint pg-peringatan';
    } else {
      chipsInfo.textContent = daftar.length + ' dari 8 pilihan terisi.';
      chipsInfo.className = 'pg-hint';
    }
  }

  // Penghitung karakter di setiap kolom yang punya batas panjang
  form.querySelectorAll('input[maxlength], textarea[maxlength]').forEach(function (el) {
    var kotak = el.closest('.pg-field');
    if (!kotak) { return; }
    var hitung = document.createElement('small');
    hitung.className = 'pg-hitung';
    hitung.setAttribute('aria-live', 'off');
    kotak.appendChild(hitung);
    el._pgHitung = hitung;
  });

  function perbaruiHitung() {
    form.querySelectorAll('input[maxlength], textarea[maxlength]').forEach(function (el) {
      if (el._pgHitung) {
        el._pgHitung.textContent = el.value.length + ' dari ' + el.maxLength + ' karakter';
      }
    });
  }

  // Tanda perubahan yang belum disimpan
  var status = document.getElementById('pgStatus');
  var bar = document.getElementById('pgSimpan');
  var kotor = false;
  var sedangSimpan = false;

  function tandai() {
    kotor = true;
    status.textContent = 'Ada perubahan yang belum disimpan';
    bar.classList.add('kotor');
  }

  function perbaruiSemua() {
    perbaruiLogo();
    perbaruiChips();
    perbaruiHitung();
  }

  form.addEventListener('input', function () { perbaruiSemua(); tandai(); });
  form.addEventListener('change', function () { perbaruiSemua(); tandai(); });
  form.addEventListener('submit', function () { sedangSimpan = true; });
  window.addEventListener('beforeunload', function (e) {
    if (kotor && !sedangSimpan) { e.preventDefault(); e.returnValue = ''; }
  });

  perbaruiSemua();
})();
</script>
@endpush
