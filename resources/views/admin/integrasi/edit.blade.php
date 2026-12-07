@extends('layouts.admin')
@section('title', 'Integrasi Login & Pembayaran')
@section('page_title', 'Integrasi Login & Pembayaran')
@section('content')
@include('admin.partials.pengaturan-tabs')
<div class="callout tip" style="margin-top:0">
  <span class="ci">@include('partials.icon', ['n' => 'info'])</span>
  <div>
    <strong>Isi di sini, tidak perlu mengubah .env.</strong>
    Client Secret dan Server Key disimpan <em>terenkripsi</em> di database. Biarkan kolom rahasia kosong jika tidak ingin mengubahnya.
    Login Google dan pembayaran online aktif begitu kolomnya terisi.
  </div>
</div>

<form method="POST" action="{{ route('admin.integrasi.update') }}" class="stack" style="margin-top:16px">
  @csrf
  @method('PUT')

  <section class="card stack">
    <h2 class="sub" style="margin:0">1. Masuk dengan Google</h2>
    <p class="rev">Status: <strong>{{ $googleSiap ? 'siap dipakai' : 'belum lengkap' }}</strong></p>
    <div class="form-grid">
      <div class="field">
        <label for="google_client_id">Client ID</label>
        <input id="google_client_id" name="google_client_id" value="{{ old('google_client_id', $googleClientId) }}" maxlength="255" placeholder="xxxx.apps.googleusercontent.com">
      </div>
      <div class="field">
        <label for="google_client_secret">Client Secret</label>
        <input id="google_client_secret" type="password" name="google_client_secret" maxlength="255" autocomplete="new-password"
          placeholder="{{ $googleSecretTersimpan ? 'Sudah tersimpan. Kosongkan jika tidak diubah' : 'Tempel client secret' }}">
      </div>
    </div>
    <div class="field">
      <label for="redirect_google">Redirect URI (salin ke Google Cloud Console)</label>
      <input id="redirect_google" value="{{ $redirectGoogle }}" readonly onclick="this.select()">
    </div>
  </section>

  <section class="card stack">
    <h2 class="sub" style="margin:0">2. Pembayaran online (Midtrans)</h2>
    <p class="rev">Status: <strong>{{ $midtransSiap ? 'siap dipakai' : 'belum diisi' }}</strong>. Notification URL di dashboard Midtrans: <code>{{ url('/pembayaran/notifikasi') }}</code></p>
    <div class="form-grid">
      <div class="field">
        <label for="midtrans_client_key">Client Key</label>
        <input id="midtrans_client_key" name="midtrans_client_key" value="{{ old('midtrans_client_key', $midtransClientKey) }}" maxlength="120">
      </div>
      <div class="field">
        <label for="midtrans_server_key">Server Key</label>
        <input id="midtrans_server_key" type="password" name="midtrans_server_key" maxlength="120" autocomplete="new-password"
          placeholder="{{ $midtransSecretTersimpan ? 'Sudah tersimpan. Kosongkan jika tidak diubah' : 'Tempel server key' }}">
      </div>
      <div class="field">
        <label for="midtrans_metode">Metode yang ditampilkan (opsional)</label>
        <input id="midtrans_metode" name="midtrans_metode" value="{{ old('midtrans_metode', $midtransMetode) }}" maxlength="255" placeholder="Contoh: credit_card,bca_va,gopay,qris">
        <small class="rev">Kosongkan untuk menampilkan semua metode yang aktif di Midtrans.</small>
      </div>
    </div>
    <label class="check"><input type="checkbox" name="midtrans_produksi" value="1" @checked($midtransProduksi)> Mode produksi (uang sungguhan). Biarkan tidak dicentang untuk uji sandbox.</label>
  </section>

  <div class="tf-aksi"><button class="btn btn-lg" type="submit">Simpan integrasi</button></div>
</form>

<section class="card" style="margin-top:16px">
  <h2 class="sub" style="margin:0 0 10px">Cara mengatur Login Google</h2>
  <ol style="margin:0;padding-left:20px;display:grid;gap:6px">
    <li>Buka console.cloud.google.com lalu pilih atau buat project.</li>
    <li>Menu APIs &amp; Services, lalu OAuth consent screen. Isi nama aplikasi <em>SehatKu</em> dan email dukungan.</li>
    <li>Menu Credentials, lalu Create Credentials, pilih OAuth client ID, dan tipe Web application.</li>
    <li>Di bagian Authorized redirect URIs, tempel <strong>Redirect URI</strong> dari form di atas.</li>
    <li>Salin Client ID dan Client Secret ke form ini, lalu simpan.</li>
  </ol>
  <h2 class="sub" style="margin:18px 0 10px">Cara mengatur Pembayaran Online</h2>
  <ol style="margin:0;padding-left:20px;display:grid;gap:6px">
    <li>Masuk ke dashboard.midtrans.com. Mulai dari Sandbox untuk uji coba.</li>
    <li>Menu Settings, lalu Access Keys. Salin Server Key dan Client Key.</li>
    <li>Menu Settings, lalu Configuration. Di Payment Notification URL, isi alamat notifikasi yang tertera di atas.</li>
    <li>Simpan di sini. Status di atas harus berubah menjadi <em>siap dipakai</em>.</li>
  </ol>
</section>
@endsection
