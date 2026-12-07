{{-- Satu dokter beserta slot kosong terdekat, untuk halaman jadwal ulang. --}}
<article class="card" style="margin-top:14px">
  <div class="konsul-head">
    <h3 style="margin:0">{{ $item['dokter']->nama }}</h3>
    @if(!empty($label))<span class="badge badge-admin">{{ $label }}</span>@endif
  </div>
  <p class="rev">{{ $item['dokter']->namaBidang() }} · {{ $item['dokter']->spesialis }}</p>

  @if(empty($item['slot']))
    <p class="rev" style="margin-top:10px">Belum ada jadwal kosong dalam 14 hari ke depan.</p>
  @else
    <div class="inline-aksi" style="margin-top:10px">
      @foreach($item['slot'] as $s)
        <a class="btn btn-ghost btn-sm"
           href="{{ route('akun.jadwal-ulang.konfirmasi', ['konsultasi' => $k, 'doctor' => $item['dokter']->id, 'tanggal' => $s['tanggal']->format('Y-m-d'), 'jam' => $s['jam']]) }}">
          {{ $s['tanggal']->translatedFormat('D, d M') }} · {{ $s['jam'] }}
        </a>
      @endforeach
    </div>
  @endif

  <div style="margin-top:12px">
    <a class="link" href="{{ route('akun.jadwal-ulang.dokter', ['konsultasi' => $k, 'doctor' => $item['dokter']->id]) }}">Lihat semua jadwal →</a>
  </div>
</article>
