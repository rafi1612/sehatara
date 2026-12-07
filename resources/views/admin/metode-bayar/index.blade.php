@extends('layouts.admin')
@section('title', 'Metode Pembayaran')
@section('page_title', 'Metode Pembayaran')
@section('actions')<a class="btn" href="{{ route('admin.metode-bayar.create') }}">+ Tambah metode</a>@endsection
@section('content')
@include('admin.partials.pengaturan-tabs')
<div class="callout tip" style="margin-top:0">
  <span class="ci">@include('partials.icon', ['n' => 'info'])</span>
  <div>
    <strong>Cara kerjanya</strong>
    Setiap baris yang <em>Tampil</em> muncul sebagai pilihan transfer di halaman pembayaran pasien. Urutan mengikuti kolom Urutan, dari angka terkecil.
    Nomor rekening disimpan terenkripsi. Mengubah atau menghapus metode tidak mengubah riwayat pembayaran lama, karena setiap pembayaran menyimpan salinan rekeningnya.
  </div>
</div>

<div class="card" style="margin-top:16px">
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Urutan</th><th>Nama</th><th>Jenis</th><th>Nomor</th><th>Atas nama</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($items as $m)
          <tr>
            <td>{{ $m->urutan }}</td>
            <td><strong>{{ $m->nama }}</strong>@if($m->gambar)<br><small class="rev">QRIS terlampir</small>@endif</td>
            <td>{{ $m->jenisLabel() }}</td>
            <td><code>{{ $m->nomor ?: '-' }}</code></td>
            <td>{{ $m->atas_nama ?: '-' }}</td>
            <td><span class="status-badge {{ $m->aktif ? 's-selesai' : 's-batal_dokter' }}">{{ $m->aktif ? 'Tampil' : 'Disembunyikan' }}</span></td>
            <td>
              <div class="aksi-baris">
                <a class="btn btn-ghost btn-sm" href="{{ route('admin.metode-bayar.edit', $m) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.metode-bayar.destroy', $m) }}" class="inline-form" onsubmit="return confirm('Hapus metode ini dari daftar pilihan pasien?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-ghost btn-sm" type="submit">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7">Belum ada metode. Tambahkan rekening BCA, Mandiri, dompet digital, atau QRIS klinik.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
