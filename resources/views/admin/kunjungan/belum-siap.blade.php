@extends('layouts.admin')
@section('title', 'Kunjungan situs')
@section('page_title', 'Kunjungan situs')
@section('content')
<div class="card">
  <h2 class="sub" style="margin-top:0">Database belum siap</h2>
  <p class="rev">Tabel <code>kunjungan_situs</code> belum dibuat di database ini. Jalankan migrasi di server, lalu muat ulang halaman ini.</p>
  <p class="rev" style="margin-top:10px">Perintah (di Terminal server): <code>php artisan migrate</code></p>
</div>
@endsection
