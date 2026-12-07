{{-- Header halaman jelajah: judul, kolom cari, dan tombol hapus pencarian. --}}
<div class="jelajah-hero">
  <div class="jelajah-hero-teks">
    <span class="jelajah-kicker">{{ $kicker }}</span>
    <h2>{{ $judul }}</h2>
    <p>{{ $deskripsi }}</p>
  </div>
  <form class="jelajah-search" method="GET" action="{{ $aksi }}" role="search">
    @include('partials.icon', ['n' => 'search'])
    <input type="search" name="q" value="{{ $q }}" placeholder="{{ $placeholder }}" aria-label="{{ $judul }}" autocomplete="off">
    @if($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
    <button type="submit">Cari</button>
  </form>
</div>
