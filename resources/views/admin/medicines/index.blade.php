@extends('layouts.admin')
@section('title', 'Resep Obat')
@section('page_title', 'Resep Obat')
@section('actions')<a class="btn" href="{{ route('admin.medicines.create') }}">+ Tambah</a>@endsection
@section('content')
<div class="card">
  <div class="table-wrap">
  <table class="table">
    <thead><tr><th>Gambar</th><th>Nama</th><th>Jenis</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
      <tr>
        <td class="td-thumb"><div class="tt">@if($item->gambar)<img src="{{ url('media/'.$item->gambar) }}" alt="" style="object-position:{{ $item->gambar_fokus_x }}% {{ $item->gambar_fokus_y }}%;transform:scale({{ $item->gambar_zoom / 100 }})">@else<span class="tt-ico">@include('partials.icon', ['n' => $item->ikonKategori()])</span>@endif</div></td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->jenis }}</td>
        <td class="actions">
          <a class="link" href="{{ route('admin.medicines.edit', $item) }}">Ubah</a>
          <form method="POST" action="{{ route('admin.medicines.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="link danger" type="submit">Hapus</button></form>
        </td>
      </tr>
    @empty
      <tr><td colspan="4" class="empty">Belum ada data.</td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
@endsection
