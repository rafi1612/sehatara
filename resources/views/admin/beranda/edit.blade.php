@extends('layouts.admin')
@section('title', 'Isi Beranda')
@section('page_title', 'Isi Beranda & Kategori')
@section('content')
@include('admin.partials.pengaturan-tabs')
<p class="rev" style="margin-bottom:18px">Atur tombol menu, kategori topik, dan badge komitmen di beranda. Perubahan langsung tampil di situs. Pengguna hanya melihat isi ini, sedangkan perubahannya dilakukan dari sini.</p>

<form method="POST" action="{{ route('admin.beranda.update') }}" class="beranda-form">
  @csrf @method('PUT')

  <div class="card bsec">
    <div class="bsec-head"><h3>Menu cepat</h3><p>Tombol ikon di bawah kolom pencarian beranda. Urutan sesuai urutan baris.</p></div>
    <div class="brow-list" data-list="menu">
      @foreach(old('menu', $menu) as $i => $m)@include('admin.beranda._menu', ['i' => $i, 'm' => $m])@endforeach
    </div>
    <button type="button" class="btn btn-ghost btn-sm" onclick="tambahBaris('menu')">+ Tambah menu</button>
  </div>

  <div class="card bsec">
    <div class="bsec-head"><h3>Kategori topik</h3><p>Kartu kategori di beranda dan filter di halaman Kategori. Tag artikel menentukan artikel yang masuk ke topik ini.</p></div>
    <div class="brow-list" data-list="topik">
      @foreach(old('topik', $topik) as $i => $t)@include('admin.beranda._topik', ['i' => $i, 't' => $t])@endforeach
    </div>
    <button type="button" class="btn btn-ghost btn-sm" onclick="tambahBaris('topik')">+ Tambah topik</button>
  </div>

  <div class="card bsec">
    <div class="bsec-head"><h3>Badge komitmen</h3><p>Empat keunggulan yang tampil di bagian komitmen beranda.</p></div>
    <div class="brow-list" data-list="komitmen">
      @foreach(old('komitmen', $komitmen) as $i => $m)@include('admin.beranda._komitmen', ['i' => $i, 'm' => $m])@endforeach
    </div>
    <button type="button" class="btn btn-ghost btn-sm" onclick="tambahBaris('komitmen')">+ Tambah badge</button>
  </div>

  <div class="form-actions"><button class="btn" type="submit">Simpan perubahan</button></div>
</form>

<template id="tpl-menu">@include('admin.beranda._menu', ['i' => '__I__', 'm' => ['nama' => '', 'ikon' => 'book', 'url' => '/']])</template>
<template id="tpl-topik">@include('admin.beranda._topik', ['i' => '__I__', 't' => ['slug' => '', 'nama' => '', 'ikon' => 'book', 'tags' => '', 'kelompok' => '']])</template>
<template id="tpl-komitmen">@include('admin.beranda._komitmen', ['i' => '__I__', 'm' => ['judul' => '', 'ket' => '', 'ikon' => 'shieldcheck']])</template>

<script>
function tambahBaris(jenis) {
  var tpl = document.getElementById('tpl-' + jenis);
  var daftar = document.querySelector('[data-list="' + jenis + '"]');
  var kunci = 'b' + Date.now() + Math.floor(Math.random() * 1000);
  var wadah = document.createElement('div');
  wadah.innerHTML = tpl.innerHTML.split('__I__').join(kunci);
  daftar.appendChild(wadah.firstElementChild);
  wadah.firstElementChild.querySelector('input').focus();
}
</script>
@endsection
