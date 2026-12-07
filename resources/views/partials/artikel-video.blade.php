{{-- Pemutar video edukasi di tengah isi artikel. Variabel: $article, $videoTerkait, $cocokTopik. --}}
  @php
    $utama = $videoTerkait->first();
    $dataVideo = $videoTerkait->values()->map(fn ($v) => [
        'judul' => $v->judul,
        'embed' => $v->embed(),
        'thumb' => $v->thumbnail(),
        'kelompok' => $v->namaKelompok(),
        'tag' => $v->tag,
        'peninjau' => $v->peninjau,
        'durasi' => $v->durasi_menit,
        'ringkasan' => $v->ringkasan,
        'url' => route('video.show', $v),
    ])->all();
  @endphp
  <section class="vp" id="videoEdukasi" aria-labelledby="videoTerkaitJudul">
    <div class="sh vp-head">
      <div>
        <span class="vp-kicker">@include('partials.icon', ['n' => 'play']) Video edukasi</span>
        <h2 id="videoTerkaitJudul">Tonton penjelasan topik ini</h2>
        <p class="rev">{{ $cocokTopik ? 'Video yang sesuai dengan topik '.$article->tag.'.' : 'Video edukasi lainnya untuk topik ini.' }} Pilih video di daftar untuk memutarnya di sini.</p>
      </div>
      <a class="link" href="{{ route('video.index') }}">Semua video →</a>
    </div>

    <div class="vp-grid">
      <div class="vp-utama">
        <div class="vp-layar" id="vpLayar">
          @include('partials.video-poster')
        </div>
        <template id="vpPosterTpl">@include('partials.video-poster')</template>
        <div class="vp-info">
          <div class="vp-meta">
            <span class="tag" id="vpKelompok">{{ $utama->namaKelompok() }}{{ $utama->tag ? ' · '.$utama->tag : '' }}</span>
            <span class="vp-durasi-teks" id="vpDurasi">{{ $utama->durasi_menit ? $utama->durasi_menit.' menit' : '' }}</span>
          </div>
          <h3 id="vpJudul">{{ $utama->judul }}</h3>
          <p class="rev" id="vpRingkasan">{{ $utama->ringkasan }}</p>
          <div class="vp-aksi">
            <span class="verified-pill">✔ Ditinjau oleh <span id="vpPeninjau">{{ $utama->peninjau }}</span></span>
            <a class="btn btn-ghost btn-sm" id="vpHalaman" href="{{ route('video.show', $utama) }}">Halaman video</a>
          </div>
        </div>
      </div>

      @if($videoTerkait->count() > 1)
      <ol class="vp-daftar" aria-label="Daftar video edukasi">
        @foreach($videoTerkait as $i => $v)
        <li>
          <button type="button" class="vp-item {{ $i === 0 ? 'on' : '' }}" data-indeks="{{ $i }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}">
            <span class="vp-item-gambar">
              <img src="{{ $v->thumbnail() }}" alt="" loading="lazy" onerror="this.remove()">
              <span class="vp-item-play" aria-hidden="true">@include('partials.icon', ['n' => 'play'])</span>
            </span>
            <span class="vp-item-teks">
              <strong>{{ $v->judul }}</strong>
              <small>{{ $v->namaKelompok() }}{{ $v->durasi_menit ? ' · '.$v->durasi_menit.' menit' : '' }}</small>
            </span>
          </button>
        </li>
        @endforeach
      </ol>
      @endif
    </div>
  </section>

  @push('scripts')
  <script>
    (function(){
      var data = @json($dataVideo);
      var layar = document.getElementById('vpLayar');
      var tpl = document.getElementById('vpPosterTpl');
      if (!layar || !tpl || !data.length) return;
      var daftar = document.querySelectorAll('.vp-item');
      var aktif = 0;

      function el(id){ return document.getElementById(id); }

      // Tampilkan gambar sampul dengan tombol putar.
      function sampul(v){
        var n = tpl.content.firstElementChild.cloneNode(true);
        var img = n.querySelector('img');
        img.src = v.thumb;
        img.onerror = function(){ img.remove(); };
        n.setAttribute('aria-label', 'Putar video: ' + v.judul);
        layar.replaceChildren(n);
      }

      // Ganti sampul dengan pemutar YouTube yang langsung jalan.
      function putar(v){
        var f = document.createElement('iframe');
        f.src = v.embed + '?autoplay=1&rel=0';
        f.title = v.judul;
        f.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
        f.setAttribute('allowfullscreen', '');
        f.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
        layar.replaceChildren(f);
      }

      function tampil(i){
        aktif = i;
        var v = data[i];
        sampul(v);
        el('vpJudul').textContent = v.judul;
        el('vpRingkasan').textContent = v.ringkasan || '';
        el('vpKelompok').textContent = v.kelompok + (v.tag ? ' · ' + v.tag : '');
        el('vpDurasi').textContent = v.durasi ? v.durasi + ' menit' : '';
        el('vpPeninjau').textContent = v.peninjau || '';
        el('vpHalaman').href = v.url;
        daftar.forEach(function(b, k){
          var on = k === i;
          b.classList.toggle('on', on);
          b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
      }

      layar.addEventListener('click', function(e){
        if (e.target.closest('.vp-poster')) putar(data[aktif]);
      });
      daftar.forEach(function(b){
        b.addEventListener('click', function(){
          tampil(parseInt(b.getAttribute('data-indeks'), 10));
          if (window.matchMedia('(max-width: 900px)').matches) {
            layar.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }
        });
      });

      tampil(0);
    })();
  </script>
  @endpush
