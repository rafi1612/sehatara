@extends('layouts.admin')
@section('title', 'Jenis Dokter')
@section('page_title', 'Jenis Dokter')
@section('actions')<a class="btn" href="{{ route('admin.jenis-dokter.create') }}">+ Tambah jenis</a>@endsection
@section('content')
<div class="callout tip" style="margin-top:0">
  <span class="ci">@include('partials.icon', ['n' => 'info'])</span>
  <div>
    <strong>Cara kerja</strong>
    <strong style="display:inline">Jenis</strong> adalah kartu besar di halaman <em>Pilih jenis dokter</em> (contoh: Dokter Umum, Dokter Spesialis).
    <strong style="display:inline">Bidang</strong> adalah pilihan di dalam jenis itu (contoh: Jantung, Anak). Jenis atau bidang yang aktif langsung tampil di situs.
    Setelah bidang dibuat, pilih bidang itu saat menambah atau mengubah dokter di menu <a href="{{ route('admin.doctors.index') }}">Tim Medis</a>.
  </div>
</div>

<div class="stack">
@forelse($items as $jenis)
  <div class="card">
    <div class="konsul-head">
      <div>
        <span class="tag">{{ $jenis->label }}</span>
        <h2 class="sub" style="margin:6px 0 4px"><span class="tt-ico" style="display:inline-grid;width:26px;vertical-align:middle;margin-right:6px">@include('partials.icon', ['n' => $jenis->ikonAman()])</span>{{ $jenis->nama }}</h2>
      </div>
      <div class="aksi-baris">
        <span class="status-badge {{ $jenis->aktif ? 's-selesai' : 's-batal_dokter' }}">{{ $jenis->aktif ? 'Tampil di situs' : 'Disembunyikan' }}</span>
        <a class="btn btn-ghost btn-sm" href="{{ route('admin.jenis-dokter.edit', $jenis) }}">Ubah jenis</a>
        <form method="POST" action="{{ route('admin.jenis-dokter.destroy', $jenis) }}" class="inline-form" onsubmit="return confirm('Hapus jenis ini?')">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm" type="submit">Hapus</button></form>
      </div>
    </div>
    <p class="rev" style="margin:4px 0 14px">{{ $jenis->deskripsi }}</p>

    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Bidang</th><th>Contoh keluhan</th><th>Dokter</th><th>Status</th><th>Urutan</th><th>Aksi</th></tr></thead>
        <tbody>
          @forelse($jenis->bidang as $b)
            <tr>
              <td><strong>{{ $b->nama }}</strong><br><small class="rev">kode: {{ $b->slug }}@if($b->bawaan()) · bawaan sistem @endif</small></td>
              <td><small class="rev">{{ $b->contoh ?: '—' }}</small></td>
              <td>{{ $jumlahDokter[$b->slug] ?? 0 }} dokter</td>
              <td><span class="status-badge {{ $b->aktif ? 's-selesai' : 's-batal_dokter' }}">{{ $b->aktif ? 'Aktif' : 'Disembunyikan' }}</span></td>
              <td>{{ $b->urutan }}</td>
              <td class="actions">
                <a class="link" href="{{ route('admin.bidang-dokter.edit', $b) }}">Ubah</a>
                @unless($b->bawaan())
                  <form method="POST" action="{{ route('admin.bidang-dokter.destroy', $b) }}" onsubmit="return confirm('Hapus bidang ini?')">@csrf @method('DELETE')<button class="link danger" type="submit">Hapus</button></form>
                @endunless
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="empty">Belum ada bidang. Jenis tanpa bidang tidak punya dokter yang bisa dipilih pasien.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:12px"><a class="btn btn-ghost btn-sm" href="{{ route('admin.bidang-dokter.create', ['jenis' => $jenis->id]) }}">+ Tambah bidang di {{ $jenis->nama }}</a></div>
  </div>
@empty
  <div class="card"><p class="rev">Belum ada jenis dokter.</p></div>
@endforelse
</div>
@endsection
