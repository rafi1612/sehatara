{{-- Salinan resep untuk dicetak atau disimpan sebagai PDF (Cetak > Simpan sebagai PDF). Memuat harga dan struktur pembayaran. --}}
@php
  $tagihanObat = $resep->tagihan;
  $tagihanKonsul = $resep->konsultasi?->pembayaran;
  $rp = fn ($n) => \App\Models\Pembayaran::rupiah((int) $n);
  $dokter = $resep->doctor;
  $bidang = $dokter->namaBidang();
  $spesialis = $dokter->spesialis;
  $jumlahTagihan = (int) ($tagihanKonsul?->jumlah ?? 0) + (int) ($tagihanObat?->jumlah ?? 0);
  $semuaLunas = (! $tagihanKonsul || $tagihanKonsul->lunas()) && (! $tagihanObat || $tagihanObat->lunas());
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Resep {{ $resep->kode }} | SehatKu</title>
<style>
  * { box-sizing: border-box; }
  body { margin: 0; background: #eef0f3; color: #111; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; font-size: 14px; line-height: 1.5; }
  .kertas { max-width: 820px; margin: 24px auto; background: #fff; padding: 36px 40px; border-radius: 12px; box-shadow: 0 4px 18px rgba(0,0,0,.08); }
  .kepala { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; border-bottom: 2px solid #111; padding-bottom: 12px; }
  .kepala h1 { font-size: 22px; margin: 0; letter-spacing: .3px; }
  .kecil { font-size: 12.5px; color: #444; }
  .kanan { text-align: right; }
  .kode { font-family: ui-monospace, Menlo, Consolas, monospace; font-weight: 700; font-size: 15px; }
  .blok { margin-top: 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; }
  .blok div span { display: block; font-size: 12px; color: #555; }
  h2 { font-size: 15px; margin: 22px 0 8px; }
  table { width: 100%; border-collapse: collapse; margin-top: 8px; }
  th, td { border: 1px solid #b9bec7; padding: 7px 9px; text-align: left; vertical-align: top; }
  th { background: #f1f3f6; font-size: 13px; }
  .kanan-tbl { text-align: right; white-space: nowrap; }
  tfoot td { background: #fafbfc; }
  .total-baris td { border-top: 2px solid #111; font-weight: 700; }
  .catatan { margin-top: 16px; padding: 10px 12px; border: 1px dashed #9aa3b2; border-radius: 8px; }
  .apotek { margin-top: 14px; font-size: 13px; }
  .lunas { color: #0a6b3a; font-weight: 700; }
  .belum { color: #a4281c; font-weight: 700; }
  .kaki { margin-top: 26px; border-top: 1px solid #ccc; padding-top: 10px; font-size: 11.5px; color: #555; }
  .aksi { max-width: 820px; margin: 0 auto; padding: 0 4px; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
  .aksi a, .aksi button { font: inherit; font-size: 14px; padding: 8px 14px; border-radius: 8px; border: 1px solid #111; background: #111; color: #fff; text-decoration: none; cursor: pointer; }
  .aksi a { background: #fff; color: #111; }
  @media print {
    body { background: #fff; }
    .kertas { max-width: none; margin: 0; padding: 0; box-shadow: none; border-radius: 0; }
    .aksi { display: none; }
    @page { size: A4; margin: 14mm; }
  }
</style>
</head>
<body>
<div class="aksi">
  <a href="{{ $kembali }}">← Kembali</a>
  <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<main class="kertas">
  <header class="kepala">
    <div>
      <h1>Resep Obat</h1>
      <div class="kecil">SehatKu · Konsultasi dokter</div>
    </div>
    <div class="kanan">
      <div class="kode">{{ $resep->kode }}</div>
      <div class="kecil">Diterbitkan {{ $resep->created_at->translatedFormat('d F Y, H:i') }}</div>
      <div class="kecil">Status: {{ $resep->statusLabel() }}</div>
    </div>
  </header>

  <section class="blok">
    <div>
      <span>Dokter</span>
      <strong>{{ $dokter->nama }}</strong><br>
      <span class="kecil">{{ $bidang }}@if($spesialis && $spesialis !== $bidang) · {{ $spesialis }}@endif</span>
    </div>
    <div>
      <span>Pasien</span>
      <strong>{{ $resep->user?->name ?? 'Akun dihapus' }}</strong><br>
      <span class="kecil">Tanggal lahir: {{ $resep->user?->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</span>
    </div>
    <div>
      <span>Konsultasi</span>
      <strong>{{ $resep->konsultasi?->kode ?? '-' }}</strong><br>
      <span class="kecil">{{ $resep->konsultasi?->tanggal?->translatedFormat('d F Y') ?? '' }}</span>
    </div>
  </section>

  <h2>Obat dan harga</h2>
  <table>
    <thead>
      <tr>
        <th style="width:34px">No</th>
        <th>Nama obat</th>
        <th>Dosis</th>
        <th>Aturan pakai</th>
        <th style="width:50px">Jml</th>
        <th class="kanan-tbl" style="width:110px">Harga satuan</th>
        <th class="kanan-tbl" style="width:120px">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @forelse($resep->items as $i => $it)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td><strong>{{ $it->nama_obat }}</strong></td>
          <td>{{ $it->dosis }}</td>
          <td>{{ $it->aturan_pakai }}</td>
          <td>{{ $it->jumlah }}</td>
          <td class="kanan-tbl">{{ $it->harga_satuan !== null ? $rp($it->harga_satuan) : '-' }}</td>
          <td class="kanan-tbl">{{ $it->subtotal() !== null ? $rp($it->subtotal()) : '-' }}</td>
        </tr>
      @empty
        <tr><td colspan="7">Tidak ada obat pada resep ini.</td></tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr><td colspan="6" class="kanan-tbl">Subtotal obat</td><td class="kanan-tbl">{{ $rp($resep->subtotalObat()) }}</td></tr>
      <tr><td colspan="6" class="kanan-tbl">Biaya layanan apotek</td><td class="kanan-tbl">{{ $rp($resep->biaya_layanan) }}</td></tr>
      <tr><td colspan="6" class="kanan-tbl">Diskon</td><td class="kanan-tbl">&minus; {{ $rp($resep->diskon) }}</td></tr>
      <tr class="total-baris"><td colspan="6" class="kanan-tbl">Total tagihan obat</td><td class="kanan-tbl">{{ $rp($resep->totalObat()) }}</td></tr>
    </tfoot>
  </table>

  <h2>Struktur pembayaran</h2>
  <table>
    <thead>
      <tr><th>Komponen</th><th class="kanan-tbl">Tarif</th><th>Status</th><th>Cara bayar</th></tr>
    </thead>
    <tbody>
      <tr>
        <td>Tarif konsultasi dokter</td>
        <td class="kanan-tbl">{{ $tagihanKonsul ? $rp($tagihanKonsul->jumlah) : 'Gratis' }}</td>
        <td class="{{ $tagihanKonsul?->lunas() ? 'lunas' : 'belum' }}">{{ $tagihanKonsul?->statusLabel() ?? '-' }}</td>
        <td>{{ $tagihanKonsul?->lunas() ? $tagihanKonsul->tujuanLabel() : '-' }}</td>
      </tr>
      <tr>
        <td>Tagihan obat</td>
        <td class="kanan-tbl">{{ $tagihanObat ? $rp($tagihanObat->jumlah) : 'Belum ditetapkan' }}</td>
        <td class="{{ $tagihanObat?->lunas() ? 'lunas' : 'belum' }}">{{ $tagihanObat?->statusLabel() ?? 'Menunggu harga apoteker' }}</td>
        <td>{{ $tagihanObat?->lunas() ? $tagihanObat->tujuanLabel() : '-' }}</td>
      </tr>
    </tbody>
    <tfoot>
      <tr>
        <td>Total</td>
        <td class="kanan-tbl">{{ $rp($jumlahTagihan) }}</td>
        <td colspan="2" class="{{ $semuaLunas ? 'lunas' : 'belum' }}">{{ $semuaLunas ? 'Semua tagihan lunas' : 'Masih ada tagihan yang belum lunas' }}</td>
      </tr>
    </tfoot>
  </table>
  @if($tagihanObat?->lunas())
    <p class="kecil">Tagihan obat dilunasi {{ $tagihanObat->lunas_at?->translatedFormat('d F Y, H:i') }}.@if($tagihanObat->penerima) Dikonfirmasi oleh {{ $tagihanObat->penerima->name }}.@endif</p>
  @endif

  @if($resep->catatan)
    <div class="catatan"><strong>Catatan dokter:</strong> {{ $resep->catatan }}</div>
  @endif

  @if($resep->antrean)
    <div class="apotek">Nomor antrean apotek: <strong>{{ $resep->antrean->label }}</strong></div>
  @endif

  <footer class="kaki">
    Dokumen ini adalah salinan resep yang diterbitkan melalui SehatKu. Tunjukkan kepada apoteker saat mengambil obat.
    Ikuti aturan pakai dan dosis yang tertulis, dan tanyakan kepada apoteker bila ada yang belum jelas.
  </footer>
</main>
</body>
</html>
