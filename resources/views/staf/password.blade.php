@extends('layouts.staf')
@section('title', 'Ubah Password')
@section('page_title', 'Ubah password')
@section('content')
<div class="card" style="max-width:640px">
  <p class="rev">Gunakan kata sandi yang kuat dan tidak dipakai di situs lain. Setelah diganti, perangkat lain akan keluar otomatis.</p>
  <div style="margin-top:16px">@include('partials.form-password', ['aksi' => $aksi])</div>
</div>
@endsection
