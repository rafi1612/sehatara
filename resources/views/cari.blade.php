@extends('layouts.app')
@section('title', ($q !== '' ? 'Hasil pencarian "'.$q.'"' : 'Cari informasi kesehatan').' | SehatKu')
@section('content')
@php
  $total = $artikel->count() + $video->count() + $resep->count() + $obat->count();
@endphp
<section class="jelajah cari">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / Cari</div>

  @include('partials.jelajah-cari', [
    'kicker' => 'Pencarian',
    'judul' => 'Cari informasi kesehatan',
    'deskripsi' => 'Satu kolom untuk artikel, video, makanan sehat, dan resep obat. Ketik gejala, penyakit, bahan makanan, atau nama obat.',
    'aksi' => route('cari'),
    'placeholder' => 'Contoh: demam, sarapan, diabetes, atau nama obat',
    'q' => $q,
    'kategori' => null,
  ])

  @if($q === '')
    <div class="cari-blok-head"><h3>Pencarian populer</h3></div>
    <div class="cari-populer">
      @foreach($saran as $s)
        <a class="chip" href="{{ route('cari', ['q' => $s]) }}">{{ $s }}</a>
      @endforeach
    </div>

    <div class="cari-blok-head"><h3>Mulai dari sini</h3></div>
    <div class="cari-cepat-grid">
      <a class="card cari-cepat" href="{{ route('artikel.index') }}">
        <span class="cari-cepat-ico">@include('partials.icon', ['n' => 'book'])</span>
        <strong>Kategori</strong><small>Artikel edukasi per topik dan kelompok usia</small>
      </a>
      <a class="card cari-cepat" href="{{ route('resep.index') }}">
        <span class="cari-cepat-ico">@include('partials.icon', ['n' => 'apple'])</span>
        <strong>Makanan Sehat</strong><small>Resep sederhana dengan tujuan yang jelas</small>
      </a>
      <a class="card cari-cepat" href="{{ route('obat.index') }}">
        <span class="cari-cepat-ico">@include('partials.icon', ['n' => 'pill'])</span>
        <strong>Resep Obat</strong><small>Informasi obat umum dan cara aman menggunakannya</small>
      </a>
      <a class="card cari-cepat" href="{{ route('cek.index') }}">
        <span class="cari-cepat-ico">@include('partials.icon', ['n' => 'stethoscope'])</span>
        <strong>Cek Kesehatan</strong><small>Kalkulator IMT, kalori, dan risiko diabetes</small>
      </a>
    </div>
  @else
    <div class="jelajah-meta">
      <span><strong>{{ $total }}</strong> hasil untuk "<strong>{{ $q }}</strong>"</span>
      <a href="{{ route('cari') }}">Hapus pencarian</a>
    </div>

    @if($total > 0)
      <div class="jelajah-chips" role="list" aria-label="Lompat ke hasil">
        <a class="chip on" href="#hasil">Semua <span class="n">{{ $total }}</span></a>
        @if($artikel->isNotEmpty())<a class="chip" href="#artikel">Artikel <span class="n">{{ $artikel->count() }}</span></a>@endif
        @if($video->isNotEmpty())<a class="chip" href="#video">Video <span class="n">{{ $video->count() }}</span></a>@endif
        @if($resep->isNotEmpty())<a class="chip" href="#resep">Makanan Sehat <span class="n">{{ $resep->count() }}</span></a>@endif
        @if($obat->isNotEmpty())<a class="chip" href="#obat">Resep Obat <span class="n">{{ $obat->count() }}</span></a>@endif
      </div>
    @endif

    @if($total === 0)
      <div class="card jelajah-kosong">
        <span class="jelajah-kosong-ico">@include('partials.icon', ['n' => 'search'])</span>
        <h3>Belum ada yang cocok dengan "{{ $q }}"</h3>
        <p>Coba kata yang lebih umum, periksa ejaan, atau pilih salah satu pencarian populer di bawah.</p>
        <div class="cari-populer">
          @foreach($saran as $s)
            <a class="chip" href="{{ route('cari', ['q' => $s]) }}">{{ $s }}</a>
          @endforeach
        </div>
      </div>
    @endif

    <div id="hasil"></div>

    @if($artikel->isNotEmpty())
      <div class="cari-blok" id="artikel">
        <div class="cari-blok-head"><h3>Artikel</h3><span class="n">{{ $artikel->count() }}</span></div>
        <div class="cari-grid">
          @foreach($artikel as $a)
          <a class="card cari-kartu" href="{{ route('artikel.show', $a) }}">
            @include('partials.thumb', ['m' => $a])
            <div class="b">
              <span class="tag">{{ $a->tag }}</span>
              <h3>{!! \App\Services\Sorot::tandai($a->judul, $q) !!}</h3>
              <p class="line-clamp">{!! \App\Services\Sorot::tandai($a->ringkasan, $q) !!}</p>
            </div>
          </a>
          @endforeach
        </div>
      </div>
    @endif

    @if($video->isNotEmpty())
      <div class="cari-blok" id="video">
        <div class="cari-blok-head"><h3>Video edukasi</h3><span class="n">{{ $video->count() }}</span></div>
        <div class="cari-grid">
          @foreach($video as $v)
          <a class="card cari-kartu" href="{{ route('video.show', $v) }}">
            <div class="cari-video-thumb"><img src="{{ $v->thumbnail() }}" alt="" loading="lazy" onerror="this.remove()"></div>
            <div class="b">
              <span class="tag">{{ $v->namaKelompok() }}</span>
              <h3>{!! \App\Services\Sorot::tandai($v->judul, $q) !!}</h3>
              <p class="line-clamp">{!! \App\Services\Sorot::tandai($v->ringkasan, $q) !!}</p>
            </div>
          </a>
          @endforeach
        </div>
      </div>
    @endif

    @if($resep->isNotEmpty())
      <div class="cari-blok" id="resep">
        <div class="cari-blok-head"><h3>Makanan sehat</h3><span class="n">{{ $resep->count() }}</span></div>
        <div class="cari-grid">
          @foreach($resep as $r)
          <a class="card cari-kartu" href="{{ route('resep.show', $r) }}">
            @include('partials.thumb-resep', ['m' => $r])
            <div class="b">
              <span class="tag">{{ $r->kategori }}</span>
              <h3>{!! \App\Services\Sorot::tandai($r->judul, $q) !!}</h3>
              <p class="line-clamp">{!! \App\Services\Sorot::tandai($r->tujuan, $q) !!}</p>
            </div>
          </a>
          @endforeach
        </div>
      </div>
    @endif

    @if($obat->isNotEmpty())
      <div class="cari-blok" id="obat">
        <div class="cari-blok-head"><h3>Resep obat</h3><span class="n">{{ $obat->count() }}</span></div>
        <div class="cari-grid">
          @foreach($obat as $o)
          <a class="card cari-kartu" href="{{ route('obat.show', $o) }}">
            @include('partials.thumb-obat', ['m' => $o])
            <div class="b">
              <span class="tag">{{ $o->namaKategori() }}</span>
              <h3>{!! \App\Services\Sorot::tandai($o->nama, $q) !!}</h3>
              <p class="line-clamp">{!! \App\Services\Sorot::tandai($o->untuk, $q) !!}</p>
            </div>
          </a>
          @endforeach
        </div>
      </div>
    @endif
  @endif
</section>
@endsection
