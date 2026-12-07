{{-- Foto dokter bila ada. Jika belum ada, atau foto gagal dimuat, yang tampil adalah ikon garis sesuai jenis dokter.
     Ikon dirender sebagai SVG, bukan nama ikon sebagai teks. --}}
@php $ikon = $m->ikonAman(); @endphp
<div class="av {{ $m->gambar ? 'av-img' : '' }}" aria-hidden="true">
  <span class="av-ico">@include('partials.icon', ['n' => $ikon])</span>
  @if($m->gambar)
    <img src="{{ url('media/'.$m->gambar) }}" alt="" loading="lazy"
         style="object-position:{{ $m->gambar_fokus_x }}% {{ $m->gambar_fokus_y }}%;transform:scale({{ ($m->gambar_zoom ?: 100) / 100 }})"
         onerror="this.remove()">
  @endif
</div>
