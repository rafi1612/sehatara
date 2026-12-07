@extends('layouts.app')
@section('title', 'Saran Olahraga & Obat | SehatKu')
@section('content')
<section class="wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <span>Saran Olahraga & Obat</span></div>
  <div class="sh"><h2>Saran Olahraga dan Obat</h2></div>
  <p class="rev" style="margin:-6px 0 16px">Saran umum untuk membantu Anda mulai bergerak lebih sehat dan memahami obat yang sering dibahas. Sesuaikan dengan kondisi Anda.</p>

  <div class="filter-row" style="margin-bottom:18px">
    <a class="chip" href="#olahraga">Saran olahraga</a>
    <a class="chip" href="#obat">Saran obat</a>
  </div>

  <section id="olahraga" class="card tool">
    <div class="tool-head">
      <span class="cat-ico">@include('partials.icon', ['n' => 'activity'])</span>
      <div><h2>Saran olahraga</h2><p class="rev">Pilih tujuan dan tingkat latihan Anda. Mulai pelan, lalu naikkan sedikit demi sedikit.</p></div>
    </div>

    <form method="GET" action="{{ route('saran.index') }}#olahraga">
      <fieldset class="opsi-grup">
        <legend>Tujuan</legend>
        <div class="filter-row">
          @foreach($olahraga as $k => $o)
            <label class="chip-radio"><input type="radio" name="tujuan" value="{{ $k }}" @checked($tujuan === $k)><span>{{ $o['nama'] }}</span></label>
          @endforeach
        </div>
      </fieldset>
      <fieldset class="opsi-grup">
        <legend>Tingkat latihan</legend>
        <div class="filter-row">
          <label class="chip-radio"><input type="radio" name="level" value="pemula" @checked($level === 'pemula')><span>Pemula</span></label>
          <label class="chip-radio"><input type="radio" name="level" value="menengah" @checked($level === 'menengah')><span>Menengah</span></label>
        </div>
      </fieldset>
      <button class="btn" type="submit">Tampilkan saran</button>
    </form>

    @if($tujuan)
      <div class="result" style="margin-top:18px">
        <h3 style="margin:0 0 10px">{{ $olahraga[$tujuan]['nama'] }} · {{ $level === 'menengah' ? 'Menengah' : 'Pemula' }}</h3>
        <ul class="saran-list" style="padding-left:20px;margin:0">
          @foreach($olahraga[$tujuan][$level] as $baris)
            <li>{{ $baris }}</li>
          @endforeach
        </ul>
      </div>
    @else
      <p class="rev" style="margin-top:14px">Pilih tujuan di atas untuk melihat saran latihan.</p>
    @endif

    <div class="callout warn" style="margin-top:18px">
      <span class="ci">@include('partials.icon', ['n' => 'alert'])</span>
      <div><strong>Konsultasikan dulu jika punya kondisi tertentu</strong>Jika Anda punya penyakit jantung, diabetes, hipertensi, nyeri sendi, atau sedang hamil, tanyakan dokter sebelum mulai. Berhenti dan periksakan diri jika muncul nyeri dada, sesak napas berat, atau pusing.</div>
    </div>
  </section>

  <section id="obat" class="card tool" style="margin-top:20px">
    <div class="tool-head">
      <span class="cat-ico">@include('partials.icon', ['n' => 'pill'])</span>
      <div><h2>Saran obat umum</h2><p class="rev">Gambaran obat yang sering dibahas untuk keluhan ringan. Ini bukan resep.</p></div>
    </div>

    <div class="callout warn">
      <span class="ci">@include('partials.icon', ['n' => 'info'])</span>
      <div><strong>Tidak ada dosis di halaman ini</strong>Gunakan obat sesuai label kemasan atau saran apoteker dan dokter. Untuk anak, lansia, ibu hamil, atau orang yang sedang minum obat lain, konsultasikan dulu sebelum memakai obat apa pun.</div>
    </div>

    <div class="table-wrap" style="overflow-x:auto;margin-top:12px">
      <table class="tabel-saran" style="width:100%;border-collapse:collapse;font-size:15px">
        <thead>
          <tr><th style="text-align:left;padding:10px;border-bottom:1px solid var(--line)">Keluhan</th><th style="text-align:left;padding:10px;border-bottom:1px solid var(--line)">Pilihan yang umum dibahas</th><th style="text-align:left;padding:10px;border-bottom:1px solid var(--line)">Catatan penting</th></tr>
        </thead>
        <tbody>
          @foreach($keluhanObat as $o)
            <tr>
              <td style="padding:10px;border-bottom:1px solid var(--line);vertical-align:top"><b>{{ $o['keluhan'] }}</b></td>
              <td style="padding:10px;border-bottom:1px solid var(--line);vertical-align:top">{{ $o['umum'] }}</td>
              <td style="padding:10px;border-bottom:1px solid var(--line);vertical-align:top;color:var(--text-2)">{{ $o['catatan'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <p style="margin-top:14px"><a class="btn btn-ghost btn-sm" href="{{ route('obat.index') }}">Lihat daftar Resep Obat</a></p>
  </section>
</section>
@endsection
