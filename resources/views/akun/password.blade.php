@extends('layouts.akun')
@section('title', 'Ubah Password | SehatKu')
@section('panel')
<div class="card">
  <h1 class="sub" style="margin-top:0">Ubah Password</h1>
  <p class="rev">Gunakan kata sandi yang kuat dan tidak dipakai di situs lain. Setelah diganti, perangkat lain akan keluar otomatis.</p>
  <div style="margin-top:16px">@include('partials.form-password', ['aksi' => $aksi])</div>
</div>
@endsection
