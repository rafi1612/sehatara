@extends('layouts.admin')
@section('title', 'Kategori')
@section('page_title', 'Kategori')
@section('actions')<a class="btn" href="{{ route('admin.articles.create') }}">+ Tambah</a>@endsection
@section('content')
<div class="card">
  <div class="table-wrap">
  <table class="table">
    <thead><tr><th>Gambar</th><th>Judul</th><th>Topik</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
      <tr>
        <td class="td-thumb"><div class="tt">@if($item->gambar)<img src="{{ url('media/'.$item->gambar) }}" alt="" style="object-position:{{ $item->gambar_fokus_x }}% {{ $item->gambar_fokus_y }}%;transform:scale({{ $item->gambar_zoom / 100 }})">@else{{ $item->ikon }}@endif</div></td>
        <td>{{ $item->judul }}</td>
        <td>{{ $item->tag }}</td>
        <td class="actions">
          <a class="link" href="{{ route('admin.articles.edit', $item) }}">Ubah</a>
          <form method="POST" action="{{ route('admin.articles.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="link danger" type="submit">Hapus</button></form>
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
