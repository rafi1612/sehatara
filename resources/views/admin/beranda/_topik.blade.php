@php
  $tagTeks = is_array($t['tags'] ?? null) ? implode(', ', $t['tags']) : ($t['tags'] ?? '');
  $kel = is_array($t['kelompok'] ?? null) ? ($t['kelompok'][0] ?? '') : ($t['kelompok'] ?? '');
@endphp
<div class="brow topik">
  <input type="hidden" name="topik[{{ $i }}][slug]" value="{{ $t['slug'] ?? '' }}">
  <div class="field"><label>Nama topik</label><input name="topik[{{ $i }}][nama]" value="{{ $t['nama'] ?? '' }}" maxlength="60" required></div>
  <div class="field"><label>Ikon</label>
    <select name="topik[{{ $i }}][ikon]" required>
      @foreach($ikon as $k => $label)<option value="{{ $k }}" @selected(($t['ikon'] ?? '') === $k)>{{ $label }}</option>@endforeach
    </select>
  </div>
  <div class="field"><label>Tag artikel (pisahkan dengan koma)</label><input name="topik[{{ $i }}][tags]" value="{{ $tagTeks }}" maxlength="300" placeholder="Flu, Gaya Hidup" required></div>
  <div class="field"><label>Khusus kelompok</label>
    <select name="topik[{{ $i }}][kelompok]">
      <option value="">Semua usia</option>
      @foreach($kelompok as $k => $label)<option value="{{ $k }}" @selected($kel === $k)>{{ $label }}</option>@endforeach
    </select>
  </div>
  <button type="button" class="brow-hapus" onclick="this.closest('.brow').remove()">Hapus</button>
</div>
