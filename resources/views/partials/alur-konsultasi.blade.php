@php
  $pasien = ($sebagai ?? 'dokter') === 'pasien';
  $langkah = [
    'terjadwal' => ['Terjadwal', $pasien ? 'Janji sudah dipesan. Datang ke klinik sesuai jadwal.' : 'Pasien sudah memesan, belum tiba di klinik'],
    'check_in' => ['Sudah check-in', $pasien ? 'Anda sudah check-in dan mendapat nomor antrean.' : 'Pasien tiba dan mendapat nomor antrean'],
    'dalam_konsultasi' => ['Sedang konsultasi', $pasien ? 'Dokter memanggil Anda. Silakan masuk ruang periksa.' : 'Dokter sedang memeriksa pasien'],
    'selesai' => ['Selesai', $pasien ? 'Konsultasi selesai. Resep (bila ada) muncul di akun Anda beserta nomor antrean obat.' : 'Pemeriksaan selesai, resep dapat diterbitkan'],
  ];
  $urutan = array_keys($langkah);
  $posisi = isset($aktif) ? array_search($aktif, $urutan, true) : false;
@endphp
<ol class="alur">
  @foreach($langkah as $kode => $info)
    @php
      $i = $loop->index;
      $kelas = $posisi === false ? '' : ($i < $posisi ? 'lewat' : ($i === $posisi ? 'kini' : ''));
    @endphp
    <li class="alur-langkah {{ $kelas }}">
      <span class="alur-no">{{ $kelas === 'lewat' ? '✓' : $loop->iteration }}</span>
      <div class="alur-teks">
        <strong>{{ $info[0] }}@isset($jumlah) <span class="alur-jml">{{ $jumlah[$kode] ?? 0 }}</span>@endisset</strong>
        <small>{{ $info[1] }}</small>
      </div>
    </li>
  @endforeach
</ol>
