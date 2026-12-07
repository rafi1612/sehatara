<div class="brow komit">
  <div class="field"><label>Judul</label><input name="komitmen[{{ $i }}][judul]" value="{{ $m['judul'] ?? '' }}" maxlength="60" required></div>
  <div class="field"><label>Keterangan singkat</label><input name="komitmen[{{ $i }}][ket]" value="{{ $m['ket'] ?? '' }}" maxlength="100" required></div>
  <div class="field"><label>Ikon</label>
    <select name="komitmen[{{ $i }}][ikon]" required>
      @foreach($ikon as $k => $label)<option value="{{ $k }}" @selected(($m['ikon'] ?? '') === $k)>{{ $label }}</option>@endforeach
    </select>
  </div>
  <button type="button" class="brow-hapus" onclick="this.closest('.brow').remove()">Hapus</button>
</div>
