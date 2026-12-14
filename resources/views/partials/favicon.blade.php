{{-- Ikon tab browser. Admin bisa menggantinya di Pengaturan situs > Logo, slide & akses cepat. --}}
@php $tabIkon = \App\Services\Logo::favicon(); @endphp
<link rel="icon" href="{{ $tabIkon['url'] }}" type="{{ $tabIkon['tipe'] }}">
@if($tabIkon['kustom'])
  <link rel="apple-touch-icon" href="{{ $tabIkon['url'] }}">
@else
  <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
@endif
