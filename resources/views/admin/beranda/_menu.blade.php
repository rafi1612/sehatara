<div class="brow menu">
  <div class="field"><label>Nama menu</label><input name="menu[{{ $i }}][nama]" value="{{ $m['nama'] ?? '' }}" maxlength="40" required></div>
  <div class="field"><label>Ikon</label>
    <select name="menu[{{ $i }}][ikon]" required>
      @foreach($ikon as $k => $label)<option value="{{ $k }}" @selected(($m['ikon'] ?? '') === $k)>{{ $label }}</option>@endforeach
    </select>
  </div>
  <div class="field"><label>Tautan (contoh: /artikel atau /cek-kesehatan#imt)</label><input name="menu[{{ $i }}][url]" value="{{ $m['url'] ?? '' }}" maxlength="200" required></div>
  <button type="button" class="brow-hapus" onclick="this.closest('.brow').remove()">Hapus</button>
</div>
