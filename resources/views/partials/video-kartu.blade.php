{{-- Kartu video edukasi. Variabel: $v (Video), $kelas (opsional, mis. geser-item). --}}
<a class="card video-kartu {{ $kelas ?? '' }}" href="{{ route('video.show', $v) }}">
  <div class="video-thumb">
    <img src="{{ $v->thumbnail() }}" alt="" loading="lazy" onerror="this.remove()">
    <span class="play-badge">@include('partials.icon', ['n' => 'play'])</span>
    @if($v->durasi_menit)<span class="video-durasi">{{ $v->durasi_menit }} menit</span>@endif
  </div>
  <div class="b">
    <span class="tag">{{ $v->namaKelompok() }}{{ $v->tag ? ' · '.$v->tag : '' }}</span>
    <h3>{{ $v->judul }}</h3>
    <div class="rev meta-line">Ditinjau oleh <b>{{ $v->peninjau }}</b></div>
  </div>
</a>
