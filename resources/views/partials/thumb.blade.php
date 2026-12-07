@if($m->gambar)
<div class="thumb thumb-img"><img src="{{ url('media/'.$m->gambar) }}" alt="" loading="lazy" style="object-position:{{ $m->gambar_fokus_x }}% {{ $m->gambar_fokus_y }}%;transform:scale({{ $m->gambar_zoom / 100 }})" onerror="this.outerHTML='<span class=&quot;thumb-ico&quot;>{{ e($m->ikon) }}</span>'"></div>
@else
<div class="thumb"><span class="thumb-ico">{{ $m->ikon }}</span></div>
@endif
