{{-- Logo situs. Isi diatur di panel admin (Logo & Teks). Pemakaian: @include('partials.logo', ['terang' => true]) --}}
@php
  $logo = \App\Services\Logo::ambil();
  $tujuan = $tujuan ?? \App\Support\Tautan::beranda();
  $terang = $terang ?? false;
  $namaLengkap = $logo['depan'].$logo['belakang'];
@endphp
<a class="logo{{ $terang ? ' light' : '' }}" href="{{ $tujuan }}" aria-label="{{ $namaLengkap }}">
  @if($logo['gambar'])
    <img class="logo-img" src="{{ $logo['gambar'] }}" alt="{{ $namaLengkap }}">
  @else
    <span class="logo-mark" aria-hidden="true">@include('partials.icon', ['n' => $logo['ikon']])</span>{{ $logo['depan'] }}<span>{{ $logo['belakang'] }}</span>
  @endif
</a>
