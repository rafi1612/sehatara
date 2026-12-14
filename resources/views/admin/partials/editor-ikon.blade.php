{{-- Editor ikon satu kartu: pilih ikon bawaan + warna, atau unggah gambar sendiri. Pratinjau berubah langsung.
     Parameter: $nama (awalan field, mis. akses[0]), $ikon, $warna, $gambarUrl (alamat gambar unggahan saat ini atau null),
                $pilihan (kunci => nama ikon), $kunci (id unik untuk label). Nama field: ikon, warna, ikon_file, hapus_ikon. --}}
@php $uid = 'ei-'.$kunci; @endphp
<div class="ei" data-ei>
  <div class="ei-pratinjau">
    <span class="sx-ico ei-tile" data-ei-tile style="--c: {{ $warna }}" aria-hidden="true">
      @if($gambarUrl)<img class="sx-ico-img" src="{{ $gambarUrl }}" alt="">@else @include('partials.icon', ['n' => $ikon])@endif
    </span>
    <small>Pratinjau</small>
  </div>
  <div class="ei-kontrol">
    <div class="pg-dua-kolom">
      <div class="pg-field">
        <label for="{{ $uid }}-ikon">Ikon bawaan</label>
        <select id="{{ $uid }}-ikon" name="{{ $nama }}[ikon]" data-ei-ikon>
          @foreach($pilihan as $k => $label)
            <option value="{{ $k }}" @selected($ikon === $k)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="pg-field">
        <label for="{{ $uid }}-warna">Warna ikon</label>
        <input id="{{ $uid }}-warna" type="color" name="{{ $nama }}[warna]" value="{{ strtolower($warna) }}" data-ei-warna>
      </div>
    </div>
    <div class="pg-field">
      <label for="{{ $uid }}-file">Atau unggah gambar ikon sendiri (menggantikan ikon bawaan)</label>
      <input id="{{ $uid }}-file" type="file" name="{{ $nama }}[ikon_file]" accept="image/png,image/jpeg,image/webp" data-ei-file>
      <small class="pg-hint">Gambar persegi (1:1), disarankan PNG transparan 256 x 256 px. Maksimal 1 MB.</small>
      @if($gambarUrl)
        <label class="pg-cek"><input type="checkbox" name="{{ $nama }}[hapus_ikon]" value="1" data-ei-hapus> Hapus gambar ini, kembali ke ikon bawaan</label>
      @endif
    </div>
  </div>
</div>
