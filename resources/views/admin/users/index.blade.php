@extends('layouts.admin')
@section('title', 'Pengguna')
@section('page_title', 'Pengguna dan peran')
@php
  $total = $hitung->sum();
  $infoPeran = [
    'user'     => ['ikon' => 'user',         'akses' => 'Akun konsultasi: janji, resep, dan riwayat. Masuk lewat halaman Masuk.'],
    'dokter'   => ['ikon' => 'stethoscope',  'akses' => 'Panel dokter. Wajib terhubung ke profil dokter. Masuk lewat Portal Staf.'],
    'apoteker' => ['ikon' => 'pill',         'akses' => 'Antrean dan status resep apotek. Masuk lewat Portal Staf.'],
    'petugas'  => ['ikon' => 'clock',        'akses' => 'Check-in pasien di loket. Masuk lewat Portal Staf.'],
    'admin'    => ['ikon' => 'shield',       'akses' => 'Seluruh panel admin. Masuk lewat /admin/masuk.'],
  ];
  $bukaBuat = old('name') || old('email') || $errors->has('name') || $errors->has('email') || $errors->has('telepon') || $errors->has('password');
  $adaFilter = ! empty($filter['q']) || ! empty($filter['peran']);
@endphp
@section('content')

{{-- 1. Ringkasan per peran. Setiap kartu juga menjadi filter daftar. --}}
<div class="u-ringkas" role="navigation" aria-label="Filter peran">
  <a class="u-tile u-r-semua {{ empty($filter['peran']) ? 'on' : '' }}" href="{{ route('admin.users.index', array_filter(['q' => $filter['q'] ?? null])) }}">
    <span class="u-tile-ik">@include('partials.icon', ['n' => 'users'])</span>
    <span class="u-tile-isi"><b>{{ $total }}</b><span>Semua pengguna</span><small>Akun aktif di semua peran{{ $nonaktif ? ', termasuk '.$nonaktif.' nonaktif' : '' }}.</small></span>
  </a>
  @foreach(\App\Models\User::PERAN as $kunci => $label)
    <a class="u-tile u-r-{{ $kunci }} {{ ($filter['peran'] ?? null) === $kunci ? 'on' : '' }}" href="{{ route('admin.users.index', array_filter(['peran' => $kunci, 'q' => $filter['q'] ?? null])) }}">
      <span class="u-tile-ik">@include('partials.icon', ['n' => $infoPeran[$kunci]['ikon']])</span>
      <span class="u-tile-isi"><b>{{ $hitung[$kunci] ?? 0 }}</b><span>{{ $label }}</span><small>{{ $infoPeran[$kunci]['akses'] }}</small></span>
    </a>
  @endforeach
</div>

@if($dokterTanpaProfil > 0)
  <div class="u-peringatan" role="status">
    @include('partials.icon', ['n' => 'alert'])
    <div>
      <b>{{ $dokterTanpaProfil }} akun dokter belum terhubung ke profil dokter.</b>
      <span>Akun ini belum bisa membuka panel dokter dan tidak menerima notifikasi jadwal. Buka "Ubah peran" pada akunnya, lalu pilih profil dokter yang sesuai.</span>
    </div>
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.users.index', ['peran' => 'dokter']) }}">Tampilkan</a>
  </div>
@endif

{{-- 2. Daftar pengguna --}}
<div class="card u-kartu">
  <div class="u-kepala">
    <div>
      <h2 class="sub" style="margin:0">Daftar pengguna</h2>
      <p class="rev" style="margin:4px 0 0">
        @if($items->total() > 0)
          Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} pengguna{{ ! empty($filter['peran']) ? ' berperan '.\App\Models\User::PERAN[$filter['peran']] : '' }}{{ ! empty($filter['q']) ? ' dengan kata kunci "'.$filter['q'].'"' : '' }}.
        @else
          Tidak ada pengguna yang cocok.
        @endif
      </p>
    </div>
    <form method="GET" action="{{ route('admin.users.index') }}" class="u-cari" role="search">
      <label class="u-cari-kolom">
        @include('partials.icon', ['n' => 'search'])
        <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari nama atau email" maxlength="120" aria-label="Cari nama atau email">
      </label>
      <select name="peran" aria-label="Filter peran" onchange="this.form.submit()">
        <option value="">Semua peran</option>
        @foreach(\App\Models\User::PERAN as $kunci => $label)
          <option value="{{ $kunci }}" @selected(($filter['peran'] ?? null) === $kunci)>{{ $label }}</option>
        @endforeach
      </select>
      <button class="btn btn-sm" type="submit">Cari</button>
      @if($adaFilter)<a class="btn btn-ghost btn-sm" href="{{ route('admin.users.index') }}">Reset</a>@endif
    </form>
  </div>

  @if($items->isEmpty())
    <div class="u-kosong">
      @include('partials.icon', ['n' => 'search'])
      <b>Tidak ada pengguna yang cocok</b>
      <span>Coba kata kunci lain atau tampilkan semua peran.</span>
      @if($adaFilter)<a class="btn btn-ghost btn-sm" href="{{ route('admin.users.index') }}">Tampilkan semua pengguna</a>@endif
    </div>
  @else
  <div class="table-wrap">
    <table class="table u-tabel">
      <thead>
        <tr><th>Pengguna</th><th>Peran</th><th>Kontak</th><th>Bergabung</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @foreach($items as $u)
          @php($diriSendiri = $u->id === auth()->id())
          <tr>
            <td data-label="Pengguna">
              <div class="u-orang">
                @include('partials.user-avatar', ['u' => $u])
                <div class="u-orang-teks">
                  <b>{{ $u->name }}@if($diriSendiri) <span class="u-chip u-chip-anda">Anda</span>@endif</b>
                  <span class="u-email">{{ $u->email }}</span>
                  @if($u->google_id)<span class="u-kecil">Terhubung akun Google</span>@endif
                </div>
              </div>
            </td>
            <td data-label="Peran">
              <span class="u-peran u-r-{{ $u->role }}"><i aria-hidden="true"></i>{{ $u->namaPeran() }}</span>
              @if($u->role === 'dokter')
                @if($u->dokter)
                  <span class="u-kecil">Profil: {{ $u->dokter->nama }}</span>
                @else
                  <span class="u-chip u-chip-peringatan">Belum terhubung profil dokter</span>
                @endif
              @endif
            </td>
            <td data-label="Kontak">
              @if($u->teleponSamar())<span class="u-tel">{{ $u->teleponSamar() }}</span>@else<span class="u-kecil">Telepon belum diisi</span>@endif
            </td>
            <td data-label="Bergabung">
              @if($u->created_at)
                <span>{{ $u->created_at->translatedFormat('j M Y') }}</span>
                <span class="u-kecil">{{ $u->created_at->diffForHumans() }}</span>
              @else
                <span class="u-kecil">—</span>
              @endif
            </td>
            <td data-label="Status">
              @if($u->nonaktif_at)
                <span class="u-chip u-chip-nonaktif">Nonaktif</span>
                <span class="u-kecil">sejak {{ $u->nonaktif_at->translatedFormat('j M Y') }}</span>
              @else
                <span class="u-chip u-chip-aktif">Aktif</span>
              @endif
            </td>
            <td data-label="Aksi">
              @if($diriSendiri)
                <span class="u-kecil">Peran akun sendiri tidak bisa diubah dari sini.</span>
              @else
                <details class="u-ubah">
                  <summary class="btn btn-ghost btn-sm">Ubah peran</summary>
                  <form method="POST" action="{{ route('admin.users.role', $u) }}" class="u-panel" data-nama="{{ $u->name }}" data-awal="{{ $u->role }}">
                    @csrf @method('PATCH')
                    <label>
                      <span>Peran untuk {{ $u->name }}</span>
                      <select name="role" data-peran>
                        @foreach(\App\Models\User::PERAN as $kunci => $label)
                          <option value="{{ $kunci }}" @selected($u->role === $kunci)>{{ $label }}</option>
                        @endforeach
                      </select>
                    </label>
                    <label data-dokter>
                      <span>Profil dokter <em>(wajib untuk peran Dokter)</em></span>
                      <select name="doctor_id">
                        <option value="">Pilih profil dokter</option>
                        @foreach($doctors as $d)
                          @php($pemakai = $profilTerpakai[$d->id] ?? null)
                          <option value="{{ $d->id }}" @selected($u->doctor_id === $d->id)>{{ $d->nama }}{{ $pemakai && $u->doctor_id !== $d->id ? ' (sudah dipakai '.$pemakai.')' : '' }}</option>
                        @endforeach
                      </select>
                    </label>
                    <p class="u-petunjuk" data-petunjuk></p>
                    <div class="u-panel-aksi">
                      <button class="btn btn-sm" type="submit">Simpan</button>
                      <button class="btn btn-ghost btn-sm" type="button" data-tutup>Batal</button>
                    </div>
                  </form>
                </details>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @include('partials.paginasi', ['paginator' => $items])
  @endif
</div>

{{-- 3. Buat akun petugas. Terbuka otomatis bila ada isian yang gagal divalidasi. --}}
<details class="card u-buat" @if($bukaBuat) open @endif>
  <summary>
    <span class="u-buat-ik">@include('partials.icon', ['n' => 'users'])</span>
    <span class="u-buat-judul"><b>Buat akun petugas</b><small>Petugas melakukan check-in pasien di loket dan masuk lewat Portal Staf.</small></span>
    <span class="u-buat-tanda" aria-hidden="true">@include('partials.icon', ['n' => 'chevronright'])</span>
  </summary>
  <form method="POST" action="{{ route('admin.users.store') }}" class="u-form">
    @csrf
    <label class="u-isian">
      <span>Nama lengkap</span>
      <input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="off" placeholder="Contoh: Siti Rahmawati">
    </label>
    <label class="u-isian">
      <span>Email</span>
      <input type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="off" placeholder="nama@contoh.com">
      <small>Dipakai untuk masuk. Tidak boleh sama dengan akun yang sudah ada.</small>
    </label>
    <label class="u-isian">
      <span>Telepon <em>(opsional)</em></span>
      <input name="telepon" value="{{ old('telepon') }}" maxlength="20" inputmode="tel" autocomplete="off" placeholder="0812 3456 7890">
      <small>Format +62 atau 0 diseragamkan otomatis.</small>
    </label>
    <label class="u-isian">
      <span>Kata sandi awal</span>
      <span class="u-sandi">
        <input id="u_sandi" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter">
        <button type="button" class="u-lihat" data-lihat aria-controls="u_sandi" aria-pressed="false">Lihat</button>
      </span>
      <small>Sampaikan kepada petugas, lalu minta mereka menggantinya setelah masuk.</small>
    </label>
    <div class="u-form-aksi"><button class="btn" type="submit">Buat akun petugas</button></div>
  </form>
</details>
@endsection

@push('scripts')
<script>
(function () {
  var NAMA = @json(\App\Models\User::PERAN);
  var PETUNJUK = {
    user: 'Pasien hanya melihat akun konsultasi miliknya.',
    dokter: 'Dokter membuka panel dokter. Pilih profil dokternya agar jadwal dan notifikasi tersambung.',
    apoteker: 'Apoteker membuka antrean dan status resep apotek.',
    petugas: 'Petugas membuka halaman check-in pasien di loket.',
    admin: 'Admin mendapat akses penuh ke seluruh panel ini, termasuk mengubah peran pengguna lain.'
  };

  document.querySelectorAll('.u-panel').forEach(function (f) {
    var sel = f.querySelector('[data-peran]'), baris = f.querySelector('[data-dokter]'), info = f.querySelector('[data-petunjuk]'), dok = baris.querySelector('select');
    function segarkan() {
      var dokter = sel.value === 'dokter';
      baris.hidden = !dokter;
      dok.required = dokter;
      info.textContent = PETUNJUK[sel.value] || '';
    }
    sel.addEventListener('change', segarkan);
    segarkan();

    f.querySelector('[data-tutup]').addEventListener('click', function () {
      f.closest('details').open = false;
      sel.value = f.dataset.awal;
      segarkan();
    });

    f.addEventListener('submit', function (e) {
      var awal = f.dataset.awal, baru = sel.value;
      if (baru === awal) { e.preventDefault(); f.closest('details').open = false; return; }
      var pesan = null;
      if (baru === 'admin') pesan = 'Jadikan ' + f.dataset.nama + ' sebagai Admin? Akun ini akan mendapat akses penuh ke panel admin.';
      else if (awal === 'admin') pesan = 'Cabut akses Admin dari ' + f.dataset.nama + '? Perannya menjadi ' + NAMA[baru] + '.';
      if (pesan && !confirm(pesan)) e.preventDefault();
    });
  });

  // Hanya satu panel "Ubah peran" yang terbuka pada satu waktu.
  document.querySelectorAll('.u-ubah').forEach(function (d) {
    d.addEventListener('toggle', function () {
      if (!d.open) return;
      document.querySelectorAll('.u-ubah[open]').forEach(function (lain) { if (lain !== d) lain.open = false; });
    });
  });

  var lihat = document.querySelector('[data-lihat]');
  if (lihat) lihat.addEventListener('click', function () {
    var i = document.getElementById(lihat.getAttribute('aria-controls')), tampil = i.type === 'password';
    i.type = tampil ? 'text' : 'password';
    lihat.textContent = tampil ? 'Sembunyikan' : 'Lihat';
    lihat.setAttribute('aria-pressed', tampil ? 'true' : 'false');
  });
})();
</script>
@endpush
