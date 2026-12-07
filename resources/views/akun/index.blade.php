@extends('layouts.akun')
@section('title', 'Profil Saya | SehatKu')
@section('panel')
<div class="profil-bar">
  <h1 class="sub" style="margin:0">Profil Saya</h1>
  <a class="btn btn-ghost btn-sm" href="{{ route('akun.profil.ubah') }}">Ubah</a>
</div>

<div class="card">
  <div class="akun-profil-head">
    @include('partials.user-avatar', ['u' => $user])
    <div>
      <strong class="akun-nama">{{ $user->name }}</strong>
      <div class="rev">{{ $user->telepon ?: 'Nomor telepon belum diisi' }}</div>
      <div class="rev">{{ $user->email }}</div>
    </div>
  </div>
  <dl class="akun-data">
    <div><dt>Tanggal Lahir</dt><dd>{{ $user->tanggal_lahir ? $user->tanggal_lahir->translatedFormat('d F Y') : '-' }}</dd></div>
    <div><dt>Jenis Kelamin</dt><dd>{{ $user->jenisKelaminLabel() }}</dd></div>
    <div><dt>Kota/Kabupaten</dt><dd>{{ $user->kota ?: '-' }}</dd></div>
  </dl>
</div>

@php
  $googleSiap = \App\Services\IntegrasiService::googleSiap();
  $statusHapus = \App\Services\AkunService::statusHapus($user);
@endphp
<div class="card" style="margin-top:16px" id="akun-google">
  <h2 class="sub" style="margin:0 0 6px">Login dengan Google</h2>
  @error('google')<div class="alert-box" style="margin:10px 0" role="alert">{{ $message }}</div>@enderror
  @if($user->google_id)
    <p class="rev">Akun Google terhubung. Klik &ldquo;Masuk dengan Google&rdquo; di halaman masuk untuk masuk tanpa mengetik kata sandi.</p>
    <form method="POST" action="{{ route('akun.google.putus') }}" style="margin-top:12px" onsubmit="return confirm('Lepas akun Google dari SehatKu?')">
      @csrf
      <button class="btn btn-ghost btn-sm" type="submit">Lepas akun Google</button>
    </form>
  @elseif($googleSiap)
    <p class="rev">Hubungkan akun Google agar bisa masuk tanpa mengetik kata sandi.</p>
    <a class="btn btn-ghost btn-sm" href="{{ route('akun.google.hubungkan') }}" style="margin-top:12px">Hubungkan akun Google</a>
  @else
    <p class="rev">Login Google belum aktif. Pengelola situs perlu mengisi Client ID dan Client Secret di menu Integrasi.</p>
  @endif
</div>

<div class="card" style="margin-top:16px" id="kelola-akun">
  <h2 class="sub" style="margin:0 0 6px">Kelola akun</h2>

  <h3 class="sub" style="font-size:15px;margin:14px 0 4px">Nonaktifkan akun</h3>
  <p class="rev">Akun disembunyikan dan Anda keluar. Data tetap tersimpan. Akun aktif lagi saat Anda masuk kembali.</p>
  <form method="POST" action="{{ route('akun.nonaktifkan') }}" style="margin-top:10px" onsubmit="return confirm('Nonaktifkan akun Anda sekarang?')">
    @csrf
    <button class="btn btn-ghost btn-sm" type="submit">Nonaktifkan akun</button>
  </form>

  <hr style="border:0;border-top:1px solid var(--line);margin:20px 0">

  <h3 class="sub" style="font-size:15px;margin:0 0 4px;color:#B42318">Hapus akun</h3>
  @if($statusHapus['bisa'])
    <p class="rev">Akun dan data pribadi Anda (nama, email, nomor HP, tanggal lahir, kota) dihapus permanen. Riwayat konsultasi, resep, dan pembayaran tetap disimpan tanpa identitas Anda.</p>
    <form method="POST" action="{{ route('akun.hapus') }}" style="display:grid;gap:12px;margin-top:12px" onsubmit="return confirm('Hapus akun secara permanen? Tindakan ini tidak bisa dibatalkan.')">
      @csrf
      @method('DELETE')
      <div class="field" style="margin:0">
        <label for="konfirmasi_email">Ketik email akun Anda untuk konfirmasi</label>
        <input id="konfirmasi_email" type="email" name="konfirmasi_email" placeholder="{{ $user->email }}" required autocomplete="off"
          @if($errors->has('konfirmasi_email')) class="is-invalid" @endif>
        @error('konfirmasi_email')<p class="field-err">{{ $message }}</p>@enderror
      </div>
      <label class="check"><input type="checkbox" name="setuju" value="1" required> Saya paham data pribadi saya akan dihapus dan tindakan ini tidak bisa dibatalkan.</label>
      @error('setuju')<p class="field-err">{{ $message }}</p>@enderror
      @error('hapus')<div class="alert-box" role="alert">{{ $message }}</div>@enderror
      <div><button class="btn btn-sm" type="submit" style="background:#B42318;border-color:#B42318">Hapus akun saya</button></div>
    </form>
  @else
    <p class="rev">Hapus akun belum bisa dilakukan:</p>
    <ul class="rev" style="margin:6px 0 0;padding-left:18px">
      @foreach($statusHapus['alasan'] as $alasan)<li>{{ $alasan }}</li>@endforeach
    </ul>
  @endif
</div>

<div class="card" style="margin-top:16px" id="qr-pasien">
  <h2 class="sub" style="margin:0 0 6px">QR Pasien Saya</h2>
  <p class="rev" style="margin:0 0 14px">QR pribadi untuk semua janji Anda. QR khusus satu janji ada di halaman detail janji.</p>
  <div class="qr-pasien">
    <div class="qr-box" id="qr-pasien-kotak" role="img" aria-label="QR pribadi {{ $user->name }}"></div>
    <div>
      <p class="rev">Tunjukkan QR ini ke petugas di meja pendaftaran. Petugas memindainya untuk check-in janji Anda hari ini, tanpa perlu mengetik kode.</p>
      <p><small>QR ini hanya milik Anda. Jika QR terlihat orang lain, buat QR baru agar QR lama tidak bisa dipakai lagi.</small></p>
      <form method="POST" action="{{ route('akun.qr.perbarui') }}" onsubmit="return confirm('Buat QR baru? QR lama tidak akan berlaku lagi.')">
        @csrf
        <button class="btn btn-ghost btn-sm" type="submit">Buat QR baru</button>
      </form>
    </div>
  </div>
  <p class="rev" id="qr-pasien-status" style="margin-top:10px"></p>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
  var kotak = document.getElementById('qr-pasien-kotak');
  var status = document.getElementById('qr-pasien-status');
  if (!window.QRCode) {
    status.textContent = 'QR tidak dapat dimuat. Periksa koneksi internet lalu muat ulang halaman.';
    return;
  }
  new QRCode(kotak, { text: @json($qrTeks), width: 180, height: 180, correctLevel: QRCode.CorrectLevel.M });
})();
</script>

@endsection
