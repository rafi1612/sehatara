{{-- Tab Pengaturan Situs: dibagi dua kelompok. Urutan mengikuti letak di situs. --}}
@php
  $tabGrup = [
    'Tampilan situs' => [
      ['route' => 'admin.tampilan.edit', 'label' => 'Logo, slide & akses cepat', 'pola' => 'admin.tampilan.*', 'ket' => 'Logo, ikon tab, slide, akses cepat, banner, dan popup'],
      ['route' => 'admin.beranda.edit', 'label' => 'Menu & topik', 'pola' => 'admin.beranda.*', 'ket' => 'Menu cepat, kategori topik, dan badge'],
      ['route' => 'admin.layanan-beranda.edit', 'label' => 'Layanan & panduan', 'pola' => 'admin.layanan-beranda.*', 'ket' => '12 kartu layanan (ikon bisa diganti) dan 3 langkah panduan'],
      ['route' => 'admin.footer.edit', 'label' => 'Footer & sosial', 'pola' => 'admin.footer.*', 'ket' => 'Kontak, alamat, dan media sosial'],
    ],
    'Pembayaran & login' => [
      ['route' => 'admin.metode-bayar.index', 'label' => 'Metode pembayaran', 'pola' => 'admin.metode-bayar.*', 'ket' => 'Rekening, dompet, dan QRIS'],
      ['route' => 'admin.integrasi.edit', 'label' => 'Integrasi login & bayar', 'pola' => 'admin.integrasi.*', 'ket' => 'Kunci Google dan Midtrans'],
    ],
  ];
@endphp
<nav class="pg-tab" aria-label="Pilih halaman pengaturan situs">
  @foreach($tabGrup as $namaGrup => $tabs)
    <div class="pg-tab-grup-wrap">
      <p class="pg-tab-grup">{{ $namaGrup }}</p>
      <div class="pg-tab-baris">
        @foreach($tabs as $t)
          @php $aktif = request()->routeIs($t['pola']); @endphp
          <a href="{{ route($t['route']) }}" class="pg-tab-item {{ $aktif ? 'on' : '' }}" @if($aktif) aria-current="page" @endif>
            <b>{{ $t['label'] }}</b>
            <small>{{ $t['ket'] }}</small>
          </a>
        @endforeach
      </div>
    </div>
  @endforeach
</nav>
