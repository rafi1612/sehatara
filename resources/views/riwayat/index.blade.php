@extends('layouts.app')
@section('title', 'Riwayat cek kesehatan | SehatKu')
@section('content')
<section class="wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('dasbor') }}">Dasbor saya</a> / <span>Riwayat</span></div>
  <div class="sh"><h2>Riwayat cek kesehatan</h2></div>
  <p class="rev" style="margin:-6px 0 16px">Hasil dari alat cek kesehatan yang Anda simpan. Hanya Anda yang bisa melihatnya, dan Anda bisa mengunduhnya sebagai PDF.</p>

  <div class="riwayat-bar">
    <div class="filter-row">
      <a class="chip {{ $jenis ? '' : 'on' }}" href="{{ route('riwayat.index') }}">Semua</a>
      @foreach($semuaJenis as $k => $label)
        <a class="chip {{ $jenis === $k ? 'on' : '' }}" href="{{ route('riwayat.index', ['jenis' => $k]) }}">{{ $label }}</a>
      @endforeach
    </div>
    @if($items->isNotEmpty())
      <a class="btn" href="{{ route('riwayat.pdf.semua', array_filter(['jenis' => $jenis])) }}">Unduh PDF</a>
    @endif
  </div>

  @if($items->isEmpty())
    <div class="card empty" style="margin-top:18px">
      Belum ada riwayat{{ $jenis ? ' untuk '.$semuaJenis[$jenis] : '' }}. Hasil akan muncul di sini setelah Anda menekan <b>Simpan ke riwayat</b> pada alat cek kesehatan.
      <div class="hero-actions" style="margin-top:12px;justify-content:center">
        <a class="btn" href="{{ route('cek.index') }}">Buka Cek Kesehatan</a>
        <a class="btn btn-ghost" href="{{ route('gejala.index') }}">Cek gejala</a>
      </div>
    </div>
  @else
    <div class="riwayat-list">
      @foreach($items as $r)
        <article class="card riwayat-item">
          <div class="hasil-head">
            <span class="badge-urg">{{ $r->namaJenis() }}</span>
            <span class="rev">{{ $r->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</span>
          </div>
          <h3 style="margin:10px 0 6px;font-size:18px">{{ $r->judul }}</h3>
          <p style="margin:0;line-height:1.6">{{ $r->ringkasan }}</p>
          @if($r->data)
            <dl>
              @foreach($r->data as $k => $v)
                <dt>{{ \App\Models\RiwayatCek::labelData((string) $k) }}</dt><dd>{{ $v }}</dd>
              @endforeach
            </dl>
          @endif
          <div class="aksi">
            <a class="btn btn-ghost btn-sm" href="{{ route('riwayat.pdf', $r) }}">Unduh PDF</a>
            <form method="POST" action="{{ route('riwayat.destroy', $r) }}" onsubmit="return confirm('Hapus riwayat ini?')">
              @csrf @method('DELETE')
              <button class="link danger" type="submit">Hapus</button>
            </form>
          </div>
        </article>
      @endforeach
    </div>
  @endif

  <div class="callout warn" style="margin-top:22px">
    <span class="ci">@include('partials.icon', ['n' => 'info'])</span>
    <div><strong>Hasil ini bukan diagnosis</strong>Riwayat membantu Anda memantau angka dari waktu ke waktu. Bawa PDF ini saat berkonsultasi dengan dokter.</div>
  </div>
</section>
@endsection
