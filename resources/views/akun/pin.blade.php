@extends('layouts.akun')
@section('title', 'Ubah PIN | SehatKu')
@section('panel')
<div class="card">
  <h1 class="sub" style="margin-top:0">Ubah PIN</h1>
  <p class="rev">PIN 6 digit dipakai sebagai konfirmasi saat Anda membatalkan janji konsultasi.</p>

  <form method="POST" action="{{ route('akun.pin.simpan') }}" class="stack" style="margin-top:16px">
    @csrf
    @if($sudahAdaPin)
      <div class="field">
        <label for="pin_lama">PIN lama</label>
        <input id="pin_lama" type="password" name="pin_lama" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="off" class="pin-input">
        @error('pin_lama')<p class="field-err">{{ $message }}</p>@enderror
      </div>
    @endif
    <div class="field">
      <label for="pin_baru">PIN baru (6 digit)</label>
      <input id="pin_baru" type="password" name="pin_baru" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="off" class="pin-input">
      @error('pin_baru')<p class="field-err">{{ $message }}</p>@enderror
    </div>
    <div class="field">
      <label for="pin_baru_confirmation">Ulangi PIN baru</label>
      <input id="pin_baru_confirmation" type="password" name="pin_baru_confirmation" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="off" class="pin-input">
    </div>
    <div><button class="btn" type="submit">{{ $sudahAdaPin ? 'Simpan PIN baru' : 'Atur PIN' }}</button></div>
  </form>
</div>
@endsection
