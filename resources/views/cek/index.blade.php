@extends('layouts.app')
@section('title', 'Cek Kesehatan | SehatKu')
@section('content')
<section class="cek-wrap">
  <div class="crumb"><a href="{{ \App\Support\Tautan::beranda() }}">Beranda</a> / Cek Kesehatan</div>
  <h1 class="title">Cek Kesehatan Mandiri</h1>
  <p class="lead">Alat sederhana untuk membantu Anda memahami kondisi tubuh. Hasilnya adalah <b>perkiraan awal</b>, bukan diagnosis. Untuk kepastian, periksakan diri ke tenaga kesehatan.</p>

  <div class="cek-nav">
    <a href="#imt">Indeks Massa Tubuh</a>
    <a href="#kalori">Kebutuhan Kalori</a>
    <a href="#diabetes">Risiko Diabetes</a>
    <a href="#bahaya">Tanda Bahaya</a>
  </div>

  {{-- 1. IMT --}}
  <article class="card tool" id="imt">
    <div class="tool-head"><span class="cat-ico">@include('partials.icon', ['n' => 'user'])</span><div><h2>Indeks Massa Tubuh (IMT)</h2><p class="rev">Membandingkan berat badan dengan tinggi badan. Dipakai untuk melihat apakah berat badan berada di kisaran sehat.</p></div></div>
    <div class="row3">
      <div class="field"><label for="imtTinggi">Tinggi badan (cm)</label><input id="imtTinggi" type="number" inputmode="decimal" min="50" max="250" placeholder="contoh: 165"></div>
      <div class="field"><label for="imtBerat">Berat badan (kg)</label><input id="imtBerat" type="number" inputmode="decimal" min="10" max="300" placeholder="contoh: 60"></div>
      <div class="field"><label>&nbsp;</label><button class="btn btn-block" type="button" onclick="hitungIMT()">Hitung IMT</button></div>
    </div>
    <div class="result" id="imtHasil" hidden></div>
    <button type="button" class="btn btn-ghost btn-sm simpan-btn" id="simpan-imt" data-jenis="imt" onclick="simpanDariTombol(this)" hidden>Simpan ke riwayat</button>
    <details class="explain">
      <summary>Cara membaca hasil (standar Asia-Pasifik)</summary>
      <table class="mini-table">
        <tr><th>IMT</th><th>Kategori</th></tr>
        <tr><td>Kurang dari 18,5</td><td>Kurus</td></tr>
        <tr><td>18,5 – 22,9</td><td>Normal (kisaran sehat)</td></tr>
        <tr><td>23,0 – 24,9</td><td>Kelebihan berat badan (berisiko)</td></tr>
        <tr><td>25,0 atau lebih</td><td>Obesitas</td></tr>
      </table>
      <p class="rev">IMT tidak membedakan massa otot dan lemak, jadi pada atlet atau lansia hasilnya perlu ditafsirkan bersama dokter.</p>
    </details>
  </article>

  {{-- 2. Kebutuhan kalori --}}
  <article class="card tool" id="kalori">
    <div class="tool-head"><span class="cat-ico">@include('partials.icon', ['n' => 'apple'])</span><div><h2>Perkiraan Kebutuhan Kalori Harian</h2><p class="rev">Perkiraan energi yang dibutuhkan tubuh per hari untuk mempertahankan berat badan saat ini, dihitung dengan rumus Mifflin-St Jeor.</p></div></div>
    <div class="row3">
      <div class="field"><label for="kalSex">Jenis kelamin</label><select id="kalSex"><option value="l">Laki-laki</option><option value="p">Perempuan</option></select></div>
      <div class="field"><label for="kalUsia">Usia (tahun)</label><input id="kalUsia" type="number" min="15" max="100" placeholder="contoh: 30"></div>
      <div class="field"><label for="kalTinggi">Tinggi (cm)</label><input id="kalTinggi" type="number" min="100" max="250" placeholder="contoh: 165"></div>
      <div class="field"><label for="kalBerat">Berat (kg)</label><input id="kalBerat" type="number" min="30" max="300" placeholder="contoh: 60"></div>
      <div class="field"><label for="kalAktif">Tingkat aktivitas</label>
        <select id="kalAktif">
          <option value="1.2">Hampir tidak bergerak (kerja duduk, sedikit olahraga)</option>
          <option value="1.375">Ringan (olahraga 1–3 kali/minggu)</option>
          <option value="1.55">Sedang (olahraga 3–5 kali/minggu)</option>
          <option value="1.725">Berat (olahraga 6–7 kali/minggu, pekerjaan fisik)</option>
        </select>
      </div>
      <div class="field"><label>&nbsp;</label><button class="btn btn-block" type="button" onclick="hitungKalori()">Hitung kalori</button></div>
    </div>
    <div class="result" id="kalHasil" hidden></div>
    <button type="button" class="btn btn-ghost btn-sm simpan-btn" id="simpan-kalori" data-jenis="kalori" onclick="simpanDariTombol(this)" hidden>Simpan ke riwayat</button>
    <details class="explain">
      <summary>Catatan penting</summary>
      <p class="rev">Angka ini adalah perkiraan awal. Jangan gunakan untuk menurunkan berat badan secara drastis. Ibu hamil, ibu menyusui, anak, remaja, dan penderita penyakit tertentu perlu panduan ahli gizi atau dokter.</p>
    </details>
  </article>

  {{-- 3. Risiko diabetes --}}
  <article class="card tool" id="diabetes">
    <div class="tool-head"><span class="cat-ico">@include('partials.icon', ['n' => 'flask'])</span><div><h2>Cek Risiko Diabetes Tipe 2</h2><p class="rev">Enam pertanyaan singkat yang disederhanakan dari skor FINDRISC. Lingkar pinggang tidak dihitung, jadi hasilnya bersifat perkiraan.</p></div></div>
    <form id="dmForm" onsubmit="return false">
      <fieldset class="qset">
        <legend>1. Berapa usia Anda?</legend>
        <label><input type="radio" name="dm1" value="0" checked> Di bawah 45 tahun</label>
        <label><input type="radio" name="dm1" value="2"> 45 – 54 tahun</label>
        <label><input type="radio" name="dm1" value="3"> 55 – 64 tahun</label>
        <label><input type="radio" name="dm1" value="4"> 65 tahun ke atas</label>
      </fieldset>
      <fieldset class="qset">
        <legend>2. Berapa IMT Anda? (lihat bagian IMT di atas)</legend>
        <label><input type="radio" name="dm2" value="0" checked> Kurang dari 25</label>
        <label><input type="radio" name="dm2" value="1"> 25 – 30</label>
        <label><input type="radio" name="dm2" value="3"> Lebih dari 30</label>
      </fieldset>
      <fieldset class="qset">
        <legend>3. Seberapa sering Anda beraktivitas fisik minimal 30 menit per hari?</legend>
        <label><input type="radio" name="dm3" value="0" checked> Hampir setiap hari</label>
        <label><input type="radio" name="dm3" value="2"> Jarang atau tidak pernah</label>
      </fieldset>
      <fieldset class="qset">
        <legend>4. Apakah Anda makan sayur atau buah setiap hari?</legend>
        <label><input type="radio" name="dm4" value="0" checked> Ya</label>
        <label><input type="radio" name="dm4" value="1"> Tidak</label>
      </fieldset>
      <fieldset class="qset">
        <legend>5. Apakah Anda pernah didiagnosis tekanan darah tinggi?</legend>
        <label><input type="radio" name="dm5" value="0" checked> Tidak</label>
        <label><input type="radio" name="dm5" value="2"> Ya</label>
      </fieldset>
      <fieldset class="qset">
        <legend>6. Apakah ada keluarga yang mengidap diabetes?</legend>
        <label><input type="radio" name="dm6" value="0" checked> Tidak ada</label>
        <label><input type="radio" name="dm6" value="3"> Kakek, nenek, paman, bibi, atau sepupu</label>
        <label><input type="radio" name="dm6" value="5"> Orang tua, saudara kandung, atau anak</label>
      </fieldset>
      <button class="btn" type="button" onclick="hitungDM()">Lihat hasil</button>
    </form>
    <div class="result" id="dmHasil" hidden></div>
    <button type="button" class="btn btn-ghost btn-sm simpan-btn" id="simpan-diabetes" data-jenis="diabetes" onclick="simpanDariTombol(this)" hidden>Simpan ke riwayat</button>
  </article>

  {{-- 4. Tanda bahaya --}}
  <article class="card tool" id="bahaya">
    <div class="tool-head"><span class="cat-ico">@include('partials.icon', ['n' => 'alert'])</span><div><h2>Tanda Bahaya: Kapan Harus Segera Mencari Pertolongan</h2><p class="rev">Centang gejala yang sedang Anda alami. Jika ada yang dicentang, segera cari pertolongan medis.</p></div></div>
    <ul class="checklist" id="bahayaList">
      <li><label><input type="checkbox"> Nyeri dada yang menekan, menjalar ke lengan kiri, rahang, atau punggung</label></li>
      <li><label><input type="checkbox"> Sesak napas berat atau sulit bicara dalam satu kalimat</label></li>
      <li><label><input type="checkbox"> Bibir, lidah, atau kuku tampak kebiruan</label></li>
      <li><label><input type="checkbox"> Pingsan, sangat sulit dibangunkan, atau kebingungan mendadak</label></li>
      <li><label><input type="checkbox"> Kejang, atau wajah mencong, lengan atau kaki melemah sebelah, bicara pelo secara tiba-tiba</label></li>
      <li><label><input type="checkbox"> Muntah darah, BAB berwarna hitam atau berdarah banyak</label></li>
      <li><label><input type="checkbox"> Perdarahan yang tidak berhenti walaupun sudah ditekan</label></li>
      <li><label><input type="checkbox"> Bayi di bawah 3 bulan dengan demam</label></li>
      <li><label><input type="checkbox"> Demam tinggi disertai leher kaku atau ruam yang tidak hilang saat ditekan</label></li>
      <li><label><input type="checkbox"> Pikiran ingin menyakiti diri sendiri atau orang lain</label></li>
    </ul>
    <div class="result danger-box" id="bahayaHasil" hidden>
      <strong>Segera cari pertolongan.</strong> Hubungi nomor darurat <b>112</b> atau datang ke IGD fasilitas kesehatan terdekat. Jangan menunggu gejala membaik sendiri.
    </div>
    <p class="rev" style="margin-top:12px">Jika tidak ada tanda di atas tetapi keluhan mengganggu, buat janji dengan dokter. Anda juga bisa membaca <a class="link" href="{{ route('artikel.index') }}">artikel di kategori</a> untuk informasi lebih lanjut.</p>
  </article>
  @include('partials.riwayat-panel')
</section>
@endsection

@include('partials.riwayat-script')
@push('scripts')
<script>
function tampilkan(id, html, tipe){
  var el=document.getElementById(id); el.hidden=false; el.className='result '+(tipe||''); el.innerHTML=html;
}
function hitungIMT(){
  var h=parseFloat(document.getElementById('imtTinggi').value)/100, w=parseFloat(document.getElementById('imtBerat').value);
  if(!h||!w||h<=0||w<=0){ return tampilkan('imtHasil','Isi tinggi dan berat badan dengan angka yang benar.','salah'); }
  var imt=w/(h*h), kat, saran;
  if(imt<18.5){kat='Kurus';saran='Berat badan berada di bawah kisaran sehat. Perhatikan asupan makan yang cukup dan bergizi. Jika berat turun tanpa sebab, periksakan diri.';}
  else if(imt<23){kat='Normal';saran='Berat badan berada di kisaran sehat. Pertahankan dengan makan seimbang dan aktivitas fisik rutin.';}
  else if(imt<25){kat='Kelebihan berat badan';saran='Berat badan mulai berisiko. Kurangi minuman manis dan makanan olahan, serta tambah aktivitas fisik sedikit demi sedikit.';}
  else {kat='Obesitas';saran='Berat badan berisiko tinggi terhadap penyakit jantung, diabetes, dan tekanan darah tinggi. Konsultasikan rencana penurunan berat badan dengan dokter atau ahli gizi.';}
  var minK=(18.5*h*h).toFixed(1), maksK=(22.9*h*h).toFixed(1);
  tampilkan('imtHasil','<div class="res-big">IMT Anda: <strong>'+imt.toFixed(1)+'</strong></div><p><b>Kategori:</b> '+kat+'</p><p>'+saran+'</p><p class="rev">Untuk tinggi badan Anda, kisaran berat sehat adalah sekitar <b>'+minK+' – '+maksK+' kg</b>.</p>', imt>=18.5&&imt<23?'baik':'waspada');
  siapSimpan('imt',{judul:'Indeks Massa Tubuh (IMT)',ringkasan:'IMT '+imt.toFixed(1)+' ('+kat+'). Kisaran berat sehat untuk tinggi Anda sekitar '+minK+' sampai '+maksK+' kg.',data:{tinggi_cm:document.getElementById('imtTinggi').value,berat_kg:document.getElementById('imtBerat').value,imt:imt.toFixed(1),kategori:kat}});
}
function hitungKalori(){
  var sex=document.getElementById('kalSex').value, u=parseFloat(document.getElementById('kalUsia').value), t=parseFloat(document.getElementById('kalTinggi').value), b=parseFloat(document.getElementById('kalBerat').value), aktif=parseFloat(document.getElementById('kalAktif').value);
  if(!u||!t||!b){ return tampilkan('kalHasil','Lengkapi usia, tinggi, dan berat badan.','salah'); }
  var bmr=10*b+6.25*t-5*u+(sex==='l'?5:-161);
  var total=Math.round(bmr*aktif/10)*10, bmrBulat=Math.round(bmr/10)*10;
  tampilkan('kalHasil','<div class="res-big">Perkiraan kebutuhan harian: <strong>± '+total.toLocaleString('id-ID')+' kkal</strong></div><p>Energi yang dibutuhkan tubuh saat istirahat (BMR) sekitar '+bmrBulat.toLocaleString('id-ID')+' kkal. Angka ± '+total.toLocaleString('id-ID')+' kkal sudah memperhitungkan tingkat aktivitas yang Anda pilih.</p><p class="rev">Ini hanya perkiraan untuk menjaga berat badan. Untuk tujuan khusus, konsultasikan dengan ahli gizi.</p>','baik');
  siapSimpan('kalori',{judul:'Perkiraan kebutuhan kalori harian',ringkasan:'Perkiraan kebutuhan harian sekitar '+total.toLocaleString('id-ID')+' kkal.',data:{jenis_kelamin:sex==='l'?'Laki-laki':'Perempuan',usia:String(u),tinggi_cm:String(t),berat_kg:String(b),aktivitas:({'1.2':'Hampir tidak bergerak','1.375':'Ringan','1.55':'Sedang','1.725':'Berat'})[document.getElementById('kalAktif').value]||'',kebutuhan_kkal:String(total),bmr:String(bmrBulat)}});
}
function hitungDM(){
  var skor=0; ['dm1','dm2','dm3','dm4','dm5','dm6'].forEach(function(n){ var c=document.querySelector('input[name="'+n+'"]:checked'); skor+=parseInt(c?c.value:0,10); });
  var kat, saran, tipe;
  if(skor<7){kat='Risiko rendah';saran='Pertahankan gaya hidup sehat. Ulangi pemeriksaan secara berkala, minimal setiap 3 tahun atau sesuai anjuran dokter.';tipe='baik';}
  else if(skor<12){kat='Sedikit meningkat';saran='Mulai perbaiki pola makan dan rutin bergerak. Periksa gula darah ke fasilitas kesehatan dalam waktu dekat.';tipe='waspada';}
  else if(skor<15){kat='Sedang';saran='Risiko cukup tinggi. Periksakan gula darah dan konsultasikan langkah pencegahan dengan dokter.';tipe='waspada';}
  else {kat='Tinggi';saran='Risiko tinggi. Segera periksakan gula darah ke dokter atau fasilitas kesehatan.';tipe='salah';}
  tampilkan('dmHasil','<div class="res-big">Skor Anda: <strong>'+skor+'</strong></div><p><b>Tingkat risiko:</b> '+kat+'</p><p>'+saran+'</p><p class="rev">Hasil ini bukan diagnosis. Hanya pemeriksaan gula darah yang dapat memastikan kondisi Anda.</p>',tipe);
  siapSimpan('diabetes',{judul:'Skrining risiko diabetes tipe 2',ringkasan:'Skor '+skor+', tingkat risiko: '+kat+'. Hasil ini bukan diagnosis.',data:{skor:String(skor),tingkat_risiko:kat}});
}
document.getElementById('bahayaList').addEventListener('change',function(){
  var ada=document.querySelectorAll('#bahayaList input:checked').length>0;
  document.getElementById('bahayaHasil').hidden=!ada;
});
</script>
@endpush
