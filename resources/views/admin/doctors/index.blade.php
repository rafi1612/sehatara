@extends('layouts.admin')
@section('title', 'Tim Medis')
@section('page_title', 'Tim Medis')
@section('actions')<a class="btn" href="{{ route('admin.doctors.create') }}">+ Tambah dokter</a>@endsection
@section('content')
<div class="callout tip" style="margin-top:0">
  <span class="ci">@include('partials.icon', ['n' => 'info'])</span>
  <div>
    <strong>Cara mengelola tim medis</strong>
    Dokter yang <em>membuka praktik</em> tampil di halaman Konsultasi Dokter dan bisa dipesan pasien.
    Dokter yang <em>tidak membuka praktik</em> tetap tersimpan, tetapi tidak bisa dipesan.
    Untuk mengubah nama, bidang, atau jadwal, tekan <strong>Ubah</strong>.
    Akun login dokter (untuk Portal Staf dan notifikasi) juga dibuat di form Ubah.
    Akun apoteker dibuat di menu <em>Pengguna</em>, bukan di sini.
  </div>
</div>
<div class="card">
  <div class="table-wrap">
  <table class="table">
    <thead><tr><th>Foto</th><th>Nama</th><th>Bidang</th><th>Akun login</th><th>Praktik konsultasi</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
      <tr>
        <td class="td-thumb"><div class="tt">@if($item->gambar)<img src="{{ url('media/'.$item->gambar) }}" alt="" style="object-position:{{ $item->gambar_fokus_x }}% {{ $item->gambar_fokus_y }}%;transform:scale({{ $item->gambar_zoom / 100 }})">@else<span class="tt-ico">@include('partials.icon', ['n' => $item->ikonAman()])</span>@endif</div></td>
        <td>{{ $item->nama }}<br><small class="rev">{{ $item->spesialis }}</small></td>
        <td>
          <span class="tag">{{ $item->namaBidang() }}</span>
          @if($bidangMap->get($item->bidang ?: 'umum')?->jenis)
            <br><small class="rev">{{ $bidangMap->get($item->bidang ?: 'umum')->jenis->nama }}</small>
          @endif
        </td>
        <td>
          @if($item->akun)
            {{ $item->akun->email }}
          @elseif($item->profilApoteker())
            <small class="rev">Profil apoteker. Akun dibuat di menu Pengguna.</small>
          @else
            <small class="rev" style="color:var(--danger, #b91c1c)">Belum ada akun. Dokter tidak akan menerima notifikasi. Tekan Ubah untuk membuat akun.</small>
          @endif
        </td>
        <td>
          @if($item->aktif)
            <span class="status-badge s-selesai">Membuka praktik</span>
          @else
            <span class="status-badge s-batal_dokter">Tidak membuka praktik</span>
          @endif
          @if($item->profilApoteker())<br><small class="rev">Tidak bisa dipesan</small>@endif
        </td>
        <td class="actions">
          <a class="link" href="{{ route('admin.doctors.edit', $item) }}">Ubah</a>
          <form method="POST" action="{{ route('admin.doctors.destroy', $item) }}" onsubmit="return confirm('Hapus dokter ini beserta akun loginnya?')">@csrf @method('DELETE')<button class="link danger" type="submit">Hapus</button></form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="empty">Belum ada data dokter. Tekan "Tambah dokter" untuk menambahkan.</td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
@endsection
