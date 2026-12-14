{{-- Satu slide sorotan beranda. Parameter: $i (indeks), $s (data slide), $nomor (urutan tampil). --}}
<fieldset class="tf-kotak slide-kotak" data-slide>
  <legend>Slide <span data-nomor>{{ $nomor }}</span></legend>

  <div class="pg-dua-kolom">
    <div class="pg-field"><label>Label kecil (kicker) *</label><input name="sorotan[{{ $i }}][kicker]" value="{{ old("sorotan.$i.kicker", $s['kicker'] ?? '') }}" required maxlength="60" placeholder="Contoh: Kolaborasi Sehatara x FKUI"></div>
    <div class="pg-field"><label>Tulisan tombol *</label><input name="sorotan[{{ $i }}][cta]" value="{{ old("sorotan.$i.cta", $s['cta'] ?? '') }}" required maxlength="40" placeholder="Contoh: Jelajahi layanan"></div>
  </div>
  <div class="pg-field"><label>Judul besar * <span class="pg-hint">{{ $nomor === 1 || $nomor === '1' ? '(Slide 1 adalah judul utama beranda)' : '' }}</span></label><input name="sorotan[{{ $i }}][judul]" value="{{ old("sorotan.$i.judul", $s['judul'] ?? '') }}" required maxlength="140"></div>
  <div class="pg-field"><label>Teks pendukung *</label><textarea name="sorotan[{{ $i }}][teks]" required maxlength="260" rows="2">{{ old("sorotan.$i.teks", $s['teks'] ?? '') }}</textarea></div>
  <div class="pg-field"><label>Tautan tombol *</label><input name="sorotan[{{ $i }}][url]" value="{{ old("sorotan.$i.url", $s['url'] ?? '') }}" required maxlength="255"><small class="pg-hint">Contoh: /konsultasi, /cek-kesehatan, atau #layanan.</small></div>

  <div class="pg-field">
    <label>Gambar slide (opsional)</label>
    <div class="slide-gambar-isi">
      <div class="slide-pratinjau">
        @if(!empty($s['gambar'] ?? ''))
          <img src="{{ url('media/'.$s['gambar']) }}" alt="Gambar slide {{ $nomor }}" loading="lazy">
        @endif
      </div>
      <div class="slide-gambar-kontrol">
        <input type="hidden" name="sorotan[{{ $i }}][gambar]" value="{{ old("sorotan.$i.gambar", $s['gambar'] ?? '') }}">
        <input type="file" name="sorotan[{{ $i }}][gambar_file]" accept="image/png,image/jpeg,image/webp" aria-label="Pilih gambar untuk slide {{ $nomor }}">
        <small class="pg-hint">{{ !empty($s['gambar'] ?? '') ? 'Pilih file baru untuk mengganti gambar ini.' : 'Belum ada gambar. Pilih file untuk menambahkannya.' }} Rasio 16:9 (mis. 1280 x 720), PNG, JPG, atau WEBP, maksimal 2 MB.</small>
        @if(!empty($s['gambar'] ?? ''))
          <label class="pg-cek"><input type="checkbox" name="sorotan[{{ $i }}][hapus_gambar]" value="1"> Hapus gambar ini (slide tetap ada)</label>
        @endif
      </div>
    </div>
  </div>

  <div class="slide-aksi">
    <button type="button" class="btn btn-ghost btn-sm" data-hapus-slide>Hapus slide ini</button>
  </div>
</fieldset>
