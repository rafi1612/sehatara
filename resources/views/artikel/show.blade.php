@extends('layouts.app')
@section('title', $article->judul.' | SehatKu')
@section('content')
<section>
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <a href="{{ route('artikel.index') }}">Kategori</a> / {{ $article->tag }}</div>
  <article class="card article">
    @if($article->gambar)<img class="hero-img" src="{{ url('media/'.$article->gambar) }}" alt="" style="object-position:{{ $article->gambar_fokus_x }}% {{ $article->gambar_fokus_y }}%;transform:scale({{ $article->gambar_zoom / 100 }})">@endif
    <span class="tag">{{ $article->tag }}</span>
    <h1 class="title">{{ $article->judul }}</h1>
    <p class="lead">{{ $article->ringkasan }}</p>
    <div class="article-meta"><span class="verified-pill">✔ Ditinjau oleh {{ $article->peninjau }}</span><span>@include('partials.icon', ['n' => 'clock']) {{ $article->waktuBaca() }} menit baca</span><span>Diperbarui {{ $article->updated_at->translatedFormat('d F Y') }}</span></div>
    <div class="prose">
      @php $paragraf = explode("\n\n", $article->isi); $tengah = (int) floor(count($paragraf) / 2); @endphp
      @foreach($paragraf as $i => $p)
        <p>{{ $p }}</p>
        @if($i === $tengah && $videoTerkait->isNotEmpty())
          @include('partials.artikel-video')
        @endif
      @endforeach
    </div>
    <div class="callout tip"><span class="ci">@include('partials.icon', ['n' => 'info'])</span><div><strong>Ringkasan untuk Anda</strong>Bacaan ini bersifat edukatif dan sudah ditinjau tenaga medis. Gunakan sebagai pemahaman awal, bukan pengganti diagnosis.</div></div>
    <div class="callout danger"><span class="ci">@include('partials.icon', ['n' => 'stethoscope'])</span><div><strong>Kapan harus ke dokter?</strong>Periksakan diri jika gejala memburuk, berlangsung lebih lama dari yang wajar, atau disertai tanda bahaya. <a href="{{ route('cek.index') }}#bahaya">Lihat daftar tanda bahaya</a>.</div></div>
    <div class="hero-actions"><a class="btn" href="{{ route('artikel.index') }}">Artikel lainnya</a><a class="btn btn-ghost" href="{{ route('cari') }}">Cari topik lain</a></div>
  </article>

  @if($videoTerkait->isEmpty())
  <section class="vp vp-kosong-blok" aria-labelledby="videoKosongJudul">
    <div class="sh vp-head">
      <div>
        <span class="vp-kicker">@include('partials.icon', ['n' => 'play']) Video edukasi</span>
        <h2 id="videoKosongJudul">Video untuk artikel ini</h2>
      </div>
      <a class="link" href="{{ route('video.index') }}">Semua video →</a>
    </div>
    <div class="vp-kosong">
      <span class="vp-kosong-ikon" aria-hidden="true">@include('partials.icon', ['n' => 'play'])</span>
      <div>
        <strong>Belum ada video untuk artikel ini</strong>
        <p class="rev">Video edukasi yang berhubungan dengan topik {{ $article->tag }} akan tampil di sini dan bisa langsung diputar.</p>
      </div>
    </div>
  </section>
  @endif

  <div class="sh" style="margin-top:30px"><h2>Artikel lainnya</h2></div>
  <div class="grid art">
    @foreach($lainnya as $a)
    <a class="card" href="{{ route('artikel.show', $a) }}">@include('partials.thumb', ['m' => $a])<div class="b"><span class="tag">{{ $a->tag }}</span><h3>{{ $a->judul }}</h3></div></a>
    @endforeach
  </div>
</section>
@endsection
