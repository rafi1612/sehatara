<div class="field">
  <label>Gambar (JPG, PNG, atau WEBP, maks. 2 MB)</label>
  <div class="crop-wrap">
    <div class="crop-box" id="cropBox" title="Geser gambar untuk mengatur posisi">
      <img id="cropImg" alt="" src="{{ $item->gambar ? url('media/'.$item->gambar) : '' }}"
           style="display:{{ $item->gambar ? 'block' : 'none' }};object-position:{{ $item->gambar_fokus_x ?? 50 }}% {{ $item->gambar_fokus_y ?? 50 }}%;transform:scale({{ ($item->gambar_zoom ?? 100) / 100 }})">
      <span class="crop-empty" id="cropKosong" style="display:{{ $item->gambar ? 'none' : 'flex' }}">Pratinjau gambar muncul di sini</span>
    </div>
    <div class="crop-tools">
      <label class="rng">Zoom <output id="outZoom">{{ $item->gambar_zoom ?? 100 }}%</output>
        <input type="range" id="inZoom" name="gambar_zoom" min="100" max="300" value="{{ $item->gambar_zoom ?? 100 }}"></label>
      <label class="rng">Posisi horizontal <output id="outFx">{{ $item->gambar_fokus_x ?? 50 }}%</output>
        <input type="range" id="inFx" name="gambar_fokus_x" min="0" max="100" value="{{ $item->gambar_fokus_x ?? 50 }}"></label>
      <label class="rng">Posisi vertikal <output id="outFy">{{ $item->gambar_fokus_y ?? 50 }}%</output>
        <input type="range" id="inFy" name="gambar_fokus_y" min="0" max="100" value="{{ $item->gambar_fokus_y ?? 50 }}"></label>
      <button type="button" class="btn btn-ghost btn-sm" id="resetCrop">Atur ulang posisi</button>
      <p class="rev">Tip: geser langsung gambar di kotak pratinjau, atau gunakan penggeser. Zoom di atas 100% memperbesar gambar.</p>
    </div>
  </div>
  <input type="file" name="gambar" id="gambarInput" accept="image/jpeg,image/png,image/webp" style="margin-top:12px">
  @if($item->gambar)
    <label class="check"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar ini</label>
  @endif
</div>
<script>
(function(){
  var box=document.getElementById('cropBox'), img=document.getElementById('cropImg'), kosong=document.getElementById('cropKosong');
  var zoom=document.getElementById('inZoom'), fx=document.getElementById('inFx'), fy=document.getElementById('inFy');
  var oz=document.getElementById('outZoom'), ox=document.getElementById('outFx'), oy=document.getElementById('outFy');
  var file=document.getElementById('gambarInput');
  function terapkan(){
    img.style.objectPosition=fx.value+'% '+fy.value+'%';
    img.style.transform='scale('+(zoom.value/100)+')';
    oz.textContent=zoom.value+'%'; ox.textContent=fx.value+'%'; oy.textContent=fy.value+'%';
  }
  [zoom,fx,fy].forEach(function(el){el.addEventListener('input',terapkan);});
  file.addEventListener('change',function(){
    var f=file.files[0]; if(!f){return;}
    img.src=URL.createObjectURL(f); img.style.display='block'; kosong.style.display='none';
  });
  document.getElementById('resetCrop').addEventListener('click',function(){
    zoom.value=100; fx.value=50; fy.value=50; terapkan();
  });
  // Geser gambar langsung di kotak pratinjau.
  var drag=null;
  box.addEventListener('pointerdown',function(e){ if(img.style.display==='none'){return;} drag={x:e.clientX,y:e.clientY}; box.setPointerCapture(e.pointerId); box.classList.add('dragging'); });
  box.addEventListener('pointermove',function(e){
    if(!drag){return;}
    var z=Math.max(zoom.value/100-1,0.01);
    var dx=(e.clientX-drag.x)/(box.clientWidth*z)*100;
    var dy=(e.clientY-drag.y)/(box.clientHeight*z)*100;
    fx.value=Math.min(100,Math.max(0,Math.round(fx.value-dx)));
    fy.value=Math.min(100,Math.max(0,Math.round(fy.value-dy)));
    drag={x:e.clientX,y:e.clientY}; terapkan();
  });
  ['pointerup','pointercancel'].forEach(function(t){box.addEventListener(t,function(){drag=null;box.classList.remove('dragging');});});
  terapkan();
})();
</script>
