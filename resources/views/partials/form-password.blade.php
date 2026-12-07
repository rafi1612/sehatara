{{-- Formulir ubah kata sandi. Dipakai pasien (akun.password) dan staf (staf.password). Butuh $aksi. --}}
<form method="POST" action="{{ $aksi }}" class="stack form-akun" autocomplete="off">
  @csrf
  @method('PUT')
  <div class="field">
    <label for="password_lama">Kata sandi lama</label>
    <input id="password_lama" type="password" name="password_lama" required autocomplete="current-password" @error('password_lama') class="is-invalid" aria-invalid="true" @enderror>
    @error('password_lama')<p class="field-err">{{ $message }}</p>@enderror
  </div>
  <div class="field">
    <label for="password_baru">Kata sandi baru (minimal 8 karakter)</label>
    <input id="password_baru" type="password" name="password_baru" required minlength="8" autocomplete="new-password" @error('password_baru') class="is-invalid" aria-invalid="true" @enderror>
    @error('password_baru')<p class="field-err">{{ $message }}</p>@enderror
  </div>
  <div class="field">
    <label for="password_baru_confirmation">Ulangi kata sandi baru</label>
    <input id="password_baru_confirmation" type="password" name="password_baru_confirmation" required minlength="8" autocomplete="new-password">
  </div>
  <div><button class="btn" type="submit">Simpan kata sandi</button></div>
</form>
