@extends('layouts.admin')
@section('title', 'Kategori Obat')
@section('page_title', 'Kategori Obat')
@section('actions')<a class="btn" href="{{ route('admin.kategori-obat.create') }}">+ Tambah kategori</a>@endsection
@section('content')
<p class="rev" style="margin-bottom:16px">Kategori menentukan filter keluhan di halaman Resep Obat. Kategori hanya tampil di situs jika sudah punya obat.</p>
<div class="card">
  <div class="table-wrap">
  <table class="table">
    <thead><tr><th>Foto / ikon</th><th>Nama kategori</th><th>Jumlah obat</th><th>Urutan</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
      <tr>
        <td class="td-thumb"><span class="tt">@if($item->gambar)<img src="{{ url('media/'.$item->gambar) }}" alt="">@else @include('partials.icon', ['n' => $item->ikonNama()])@endif</span></td>
        <td><strong>{{ $item->nama }}</strong><div class="rev" style="font-size:12px">kode: {{ $item->slug }}</div></td>
        <td>{{ $item->obat_count }} obat</td>
        <td>{{ $item->urutan }}</td>
        <td class="actions">
          <a class="link" href="{{ route('admin.kategori-obat.edit', $item) }}">Ubah</a>
          <form method="POST" action="{{ route('admin.kategori-obat.destroy', $item) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="link danger" type="submit">Hapus</button></form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="empty">Belum ada kategori.</td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
@endsection
