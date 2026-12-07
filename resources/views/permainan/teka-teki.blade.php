@extends('layouts.app')
@section('title', 'Teka-Teki Silang Kesehatan | SehatKu')
@section('content')
<section class="wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / <span>Teka-Teki Silang</span></div>
  <div class="sh"><h2>Teka-teki silang kesehatan</h2></div>
  <p class="rev" style="margin:-6px 0 18px">Baca petunjuk, lalu isi kotak sesuai nomornya. Huruf yang berpotongan harus sama untuk kata mendatar dan menurun.</p>

  <div class="tts-wrap">
    <div class="tts-grid" style="--cols: {{ $tts['cols'] }}" aria-label="Papan teka-teki silang">
      @foreach($tts['cells'] as $r => $baris)
        @foreach($baris as $c => $huruf)
          @if($huruf === '')
            <div class="tts-blok" aria-hidden="true"></div>
          @else
            <div class="tts-sel">
              @if($tts['numbers'][$r][$c])<span class="tts-no">{{ $tts['numbers'][$r][$c] }}</span>@endif
              <input type="text" maxlength="1" data-ans="{{ $huruf }}" aria-label="Baris {{ $r + 1 }}, kolom {{ $c + 1 }}" autocomplete="off" oninput="this.value=this.value.toUpperCase()">
            </div>
          @endif
        @endforeach
      @endforeach
    </div>
    <div class="tts-aksi">
      <button class="btn" type="button" onclick="ttsCek()">Cek jawaban</button>
      <button class="btn btn-ghost" type="button" onclick="ttsUlang()">Kosongkan</button>
      <span id="ttsStatus" class="rev" aria-live="polite"></span>
    </div>
  </div>

  <div class="tts-petunjuk">
    <div class="card">
      <h3 style="margin:0">Mendatar</h3>
      <ul class="petunjuk-list">
        @foreach($tts['clues']['mendatar'] as $e)
          <li><b>{{ $e['no'] }}.</b> {{ $e['clue'] }} <span class="rev">({{ $e['len'] }} huruf)</span></li>
        @endforeach
      </ul>
    </div>
    <div class="card">
      <h3 style="margin:0">Menurun</h3>
      <ul class="petunjuk-list">
        @foreach($tts['clues']['menurun'] as $e)
          <li><b>{{ $e['no'] }}.</b> {{ $e['clue'] }} <span class="rev">({{ $e['len'] }} huruf)</span></li>
        @endforeach
      </ul>
    </div>
  </div>
</section>
<script>
function ttsCek(){
  var kotak=document.querySelectorAll('.tts-sel input'), benar=0;
  kotak.forEach(function(k){
    var ok=k.value.toUpperCase()===k.dataset.ans;
    k.classList.toggle('ok',ok);
    k.classList.toggle('salah',!ok && k.value!=='');
    if(ok) benar++;
  });
  document.getElementById('ttsStatus').textContent = benar===kotak.length ? 'Semua jawaban benar.' : benar+' dari '+kotak.length+' huruf sudah benar.';
}
function ttsUlang(){
  document.querySelectorAll('.tts-sel input').forEach(function(k){ k.value=''; k.classList.remove('ok','salah'); });
  document.getElementById('ttsStatus').textContent='';
}
</script>
@endsection
