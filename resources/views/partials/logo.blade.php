{{-- Logo situs. Isi diatur di panel admin (Pengaturan situs > Logo, slide & akses cepat).
     Gambar logo menggantikan kotak ikon saja; nama situs tetap tampil. Pemakaian: @include('partials.logo', ['terang' => true]) --}}
@php
  $logo = \App\Services\Logo::ambil();
  $tujuan = $tujuan ?? \App\Support\Tautan::beranda();
  $terang = $terang ?? false;
  $namaLengkap = $logo['depan'].$logo['belakang'];
@endphp
<a class="logo{{ $terang ? ' light' : '' }}" href="{{ $tujuan }}" aria-label="{{ $namaLengkap }}">
  <span class="logo-mark{{ $logo['gambar'] ? ' ada-gambar' : '' }}" aria-hidden="true">@if($logo['gambar'])<img class="logo-img" src="{{ $logo['gambar'] }}" alt="">@else @include('partials.icon', ['n' => $logo['ikon']])@endif</span>{{ $logo['depan'] }}<span>{{ $logo['belakang'] }}</span>
</a>
