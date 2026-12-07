@php $riwayatCfg = config('sehatku.riwayat'); @endphp
<section class="card riwayat-panel" id="riwayat-panel" data-pdf="{{ route('cek.pdf') }}" data-jenis="{{ json_encode($riwayatCfg['jenis'], JSON_UNESCAPED_UNICODE) }}" data-labels="{{ json_encode($riwayatCfg['label'], JSON_UNESCAPED_UNICODE) }}">
  <div class="rp-head">
    <div>
      <h2>Riwayat hasil saya</h2>
      <p class="rev">Hasil disimpan di browser ini saja. Tidak dikirim ke server dan tidak perlu akun. Jika data browser dihapus, riwayat ikut hilang.</p>
    </div>
    <div class="rp-tombol">
      <button type="button" class="btn btn-sm" id="rp-unduh" disabled>Unduh semua (PDF)</button>
      <button type="button" class="btn btn-ghost btn-sm" id="rp-hapus-semua" disabled>Hapus semua</button>
    </div>
  </div>
  <p class="rp-jumlah" id="rp-jumlah"></p>
  <p class="rp-status" id="rp-status" role="status" aria-live="polite"></p>
  <div class="rp-daftar" id="rp-daftar"></div>
  <p class="rp-kosong" id="rp-kosong">Belum ada hasil tersimpan. Hitung dulu, lalu tekan <b>Simpan ke riwayat</b> di bawah hasilnya.</p>
</section>
