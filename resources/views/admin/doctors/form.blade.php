@extends('layouts.admin')
@section('title', $item->exists ? 'Ubah Dokter' : 'Tambah Dokter')
@section('page_title', $item->exists ? 'Ubah Dokter' : 'Tambah Dokter')
@section('content')
<form class="card admin-form" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.doctors.update', $item) : route('admin.doctors.store') }}">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="form-grid">
    <div class="field"><label>Nama lengkap dan gelar</label><input name="nama" value="{{ old('nama', $item->nama) }}" required maxlength="120" placeholder="Contoh: dr. Nama Dokter, Sp.A"></div>
    <div class="field"><label>Keterangan spesialis (tampil di kartu dokter)</label><input name="spesialis" value="{{ old('spesialis', $item->spesialis) }}" required maxlength="120" placeholder="Contoh: Spesialis Anak atau Dokter Umum"></div>
    <div class="field"><label>Jadwal praktik atau ketersediaan</label><input name="jadwal" value="{{ old('jadwal', $item->jadwal) }}" maxlength="150" placeholder="Contoh: Senin dan Rabu, 09.00–12.00"></div>
    <div class="field"><label>Jenis dan bidang dokter</label>
      <select name="bidang">
        @foreach($jenisList as $jenis)
          <optgroup label="{{ $jenis->nama }}{{ $jenis->aktif ? '' : ' (disembunyikan)' }}">
            @foreach($jenis->bidang as $b)
              <option value="{{ $b->slug }}" @selected(old('bidang', $item->bidang ?: 'umum') === $b->slug)>{{ $b->nama }}{{ $b->aktif ? '' : ' (disembunyikan)' }}</option>
            @endforeach
          </optgroup>
        @endforeach
      </select>
      <small class="rev">Pilih "Dokter Umum" untuk dokter umum, atau bidang di bawah "Dokter Spesialis" untuk dokter spesialis.</small>
    </div>
    <div class="field"><label>Bidang spesialis baru (opsional)</label>
      <input name="bidang_baru" value="{{ old('bidang_baru') }}" maxlength="40" placeholder="Contoh: THT">
      <select name="bidang_baru_jenis" style="margin-top:6px" aria-label="Jenis untuk bidang baru">
        @foreach($jenisList as $jenis)
          <option value="{{ $jenis->id }}" @selected((int) old('bidang_baru_jenis', $jenisList->firstWhere('slug', 'spesialis')?->id) === $jenis->id)>Masuk ke {{ $jenis->nama }}</option>
        @endforeach
      </select>
      <small class="rev">Isi hanya bila bidangnya belum ada di daftar. Bidang baru dibuat otomatis dan dipakai dokter ini.</small>
    </div>
    <div class="field"><label>Durasi per konsultasi</label>
      <select name="durasi_menit" required>@foreach([15, 20, 30, 45, 60] as $d)<option value="{{ $d }}" @selected((int) old('durasi_menit', $item->durasi_menit ?: 30) === $d)>{{ $d }} menit</option>@endforeach</select>
    </div>
    <div class="field">
      <label>Tarif konsultasi (Rp)</label>
      <input type="number" name="biaya" min="0" max="10000000" step="1000" required value="{{ old('biaya', $item->biaya ?? 0) }}">
      <small class="rev">Dibayar pasien setelah konsultasi selesai. Isi 0 jika gratis.</small>
    </div>
    <div class="field" style="align-self:end">
      <label class="check"><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $item->exists ? $item->aktif : true))> Membuka praktik konsultasi</label>
      <small class="rev">Jika tidak dicentang, dokter tetap tersimpan tetapi tidak bisa dipesan pasien.</small>
    </div>
  </div>
  <div class="field">
    <label>Ikon cadangan (dipakai saat foto belum diunggah)</label>
    <div class="ikon-pilih">
      @foreach(\App\Models\Doctor::IKON as $kunci => $ket)
        <label class="ikon-opsi">
          <input type="radio" name="ikon" value="{{ $kunci }}" @checked(old('ikon', $item->ikonAman()) === $kunci)>
          <span class="ikon-kotak">@include('partials.icon', ['n' => $kunci])</span>
          <small>{{ $ket }}</small>
        </label>
      @endforeach
    </div>
  </div>
  <p class="rev" style="margin:-4px 0 12px">Foto terbaik berupa potret wajah yang terlihat jelas di tengah. Kotak foto di situs berbentuk persegi panjang, jadi atur posisi dan zoom agar wajah pas di kotak.</p>
  @include('admin.partials.gambar', ['item' => $item])
  <h2 class="sub" style="margin:22px 0 6px">Akun login dokter</h2>
  <p class="rev" style="margin:0 0 12px">
    @if($item->exists && $item->profilApoteker())
      Profil ini adalah apoteker, jadi tidak perlu akun di sini. Akun apoteker dibuat di menu Pengguna dengan peran Apoteker.
    @elseif($akun)
      Akun ini dipakai dokter untuk masuk di Portal Staf dan menerima notifikasi. Kosongkan kata sandi bila tidak ingin mengubahnya.
    @else
      Isi email dan kata sandi (minimal 8 karakter) agar dokter bisa masuk di Portal Staf dan menerima notifikasi. Jika dibiarkan kosong, dokter tidak akan menerima notifikasi pemesanan dan check-in, dan akun bisa dibuat nanti lewat Ubah.
    @endif
  </p>
  <div class="form-grid">
    <div class="field"><label>Email akun</label><input type="email" name="akun_email" value="{{ old('akun_email', $akun?->email) }}" maxlength="190" autocomplete="off" placeholder="dokter@sehatku.test"></div>
    <div class="field"><label>{{ $akun ? 'Kata sandi baru (opsional)' : 'Kata sandi' }}</label><input type="password" name="akun_password" minlength="8" maxlength="100" autocomplete="new-password" placeholder="Minimal 8 karakter"></div>
  </div>
  @unless($item->exists)
    <p class="rev" style="margin:0 0 12px">Dokter baru otomatis mendapat jadwal Senin sampai Jumat, 09.00 sampai 12.00. Dokter dapat mengubahnya sendiri di panel dokter.</p>
  @endunless
  <div class="form-actions"><button class="btn" type="submit">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.doctors.index') }}">Batal</a></div>
</form>
@endsection
