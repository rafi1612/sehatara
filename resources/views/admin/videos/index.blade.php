@extends('layouts.admin')
@section('title', 'Video Edukasi')
@section('page_title', 'Video Edukasi')
@section('actions')<a class="btn" href="{{ route('admin.videos.create') }}">+ Tambah video</a>@endsection
@section('content')
<p class=\"rev\" style=\"margin-bottom:16px\">Setiap artikel otomatis menampilkan video yang sesuai topik dan kelompok usianya. Jika topik belum punya video, situs menampilkan video lain, jadi cukup tambahkan video di sini.</p>
<div class="card">
  <p class="rev" style="margin:0 0 14px">Tambahkan tautan video YouTube. Video tidak diunggah ke server, jadi tidak memakan ruang penyimpanan.</p>
  <div class="table-wrap">
  <table class="table">
    <thead><tr><th>Video</th><th>Judul</th><th>Kelompok</th><th>Topik</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
      <tr>
        <td><img src="{{ $item->thumbnail() }}" alt="" style="width:110px;aspect-ratio:16/9;object-fit:cover;border-radius:8px"></td>
        <td>{{ $item->judul }}</td>
        <td>{{ $item->namaKelompok() }}</td>
        <td>{{ $item->tag ?: '-' }}</td>
        <td class="actions">
          <a class="link" href="{{ route('admin.videos.edit', $item) }}">Ubah</a>
          <form method="POST" action="{{ route('admin.videos.destroy', $item) }}" onsubmit="return confirm('Hapus video ini?')">@csrf @method('DELETE')<button class="link danger" type="submit">Hapus</button></form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="empty">Belum ada video. Klik "Tambah video" untuk memulai.</td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
@endsection
