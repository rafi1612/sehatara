@extends('layouts.app')
@section('title', 'Cari Jurnal Ilmiah | SehatKu')
@section('content')
<section class="wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <span>Cari Jurnal</span></div>
  <div class="sh"><h2>Cari jurnal ilmiah</h2></div>
  <p class="rev" style="margin:-6px 0 16px">Hasil diambil dari PubMed, basis data jurnal kedokteran dan kesehatan yang dikelola National Library of Medicine, Amerika Serikat. Kata kunci berbahasa Inggris biasanya memberi lebih banyak hasil, misalnya <i>dengue</i>, <i>hypertension</i>, atau <i>falls in elderly</i>.</p>

  <form method="GET" action="{{ route('jurnal.index') }}" class="card" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
    <input type="search" name="q" value="{{ $q }}" placeholder="contoh: dengue fever children" aria-label="Kata kunci jurnal" style="flex:1;min-width:220px">
    <button class="btn" type="submit">Cari jurnal</button>
  </form>

  <div style="margin-top:22px">
    @if($q === '')
      <div class="card empty">Masukkan kata kunci untuk mencari jurnal.</div>
    @elseif(! $hasil['ok'])
      <div class="callout danger">
        <span class="ci">@include('partials.icon', ['n' => 'alert'])</span>
        <div><strong>Belum bisa terhubung ke PubMed</strong>Periksa koneksi internet, lalu coba lagi. Anda juga bisa mencari langsung lewat tautan di bawah.</div>
      </div>
    @elseif(! $hasil['items'])
      <div class="card empty">Tidak ada jurnal untuk "{{ $q }}". Coba kata kunci lain dalam bahasa Inggris.</div>
    @else
      <p class="rev">Menampilkan {{ $hasil['halaman'] }} halaman dari {{ number_format($hasil['total']) }} hasil untuk "{{ $q }}"</p>
      <div class="jurnal-list">
        @foreach($hasil['items'] as $j)
          <article class="card jurnal-item">
            <h3><a href="{{ $j['url'] }}" target="_blank" rel="noopener">{{ $j['judul'] }}</a></h3>
            @if($j['penulis'])<p class="rev" style="margin:0 0 4px">{{ $j['penulis'] }}</p>@endif
            <p class="rev" style="margin:0"><b>{{ $j['jurnal'] }}</b>{{ $j['tahun'] ? ' · '.$j['tahun'] : '' }}</p>
          </article>
        @endforeach
      </div>
      @if($hasil['halaman'] * \App\Services\PubMedService::PER_HALAMAN < $hasil['total'])
        <div class="center" style="margin-top:18px">
          <a class="btn" href="{{ route('jurnal.index', ['q' => $q, 'halaman' => $halaman + 1]) }}">Muat lebih banyak</a>
        </div>
      @endif
    @endif
  </div>

  @if($q !== '')
    <div class="callout tip" style="margin-top:22px">
      <span class="ci">@include('partials.icon', ['n' => 'search'])</span>
      <div><strong>Cari juga di sumber lain</strong>
        <a href="https://pubmed.ncbi.nlm.nih.gov/?term={{ urlencode($q) }}" target="_blank" rel="noopener">PubMed</a> ·
        <a href="https://scholar.google.com/scholar?q={{ urlencode($q) }}" target="_blank" rel="noopener">Google Scholar</a>
      </div>
    </div>
  @endif
</section>
@endsection
