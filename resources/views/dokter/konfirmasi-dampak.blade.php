{{-- Langkah konfirmasi sebelum jadwal diubah/ditutup atau libur disimpan. Menampilkan janji terdampak dan pilihan tindakan. --}}
@extends('layouts.staf')
@section('title', $judul)
@section('page_title', $judul)
@section('content')
<div class="stack" style="max-width:860px">
  @if($janji->isEmpty())
    <div class="callout tip">
      <span class="ci">@include('partials.icon', ['n' => 'info'])</span>
      <div><strong>Tidak ada janji aktif yang terdampak.</strong>{{ $intro }} Slot kosong pada waktu itu akan ditutup.</div>
    </div>
  @else
    <div class="callout warn">
      <span class="ci">@include('partials.icon', ['n' => 'alert'])</span>
      <div><strong>{{ $janji->count() }} janji aktif terdampak.</strong>{{ $intro }}</div>
    </div>
    <div class="card">
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Tanggal</th><th>Jam</th><th>Pasien</th><th>Kode</th></tr></thead>
          <tbody>
            @foreach($janji as $k)
              <tr>
                <td>{{ $k->tanggal->translatedFormat('D, d M Y') }}</td>
                <td>{{ $k->jamMulai() }}–{{ $k->jamSelesai() }}</td>
                <td>{{ $k->user?->name ?? 'Akun dihapus' }}</td>
                <td><code>{{ $k->kode }}</code></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  <form method="POST" action="{{ $aksi }}" class="card stack">
    @csrf
    @if($method !== 'POST')@method($method)@endif
    @foreach($hidden as $nama => $nilai)
      <input type="hidden" name="{{ $nama }}" value="{{ $nilai }}">
    @endforeach
    <input type="hidden" name="konfirmasi" value="1">

    @if($janji->isNotEmpty())
      <h3 class="sub" style="margin:0">Apa yang dilakukan pada janji tersebut?</h3>
      @foreach($pilihan as $i => $p)
        <label class="pilihan-dampak">
          <input type="radio" name="mode" value="{{ $p['nilai'] }}" @checked($i === 0)>
          <span><strong>{{ $p['label'] }}</strong><small class="rev">{{ $p['keterangan'] }}</small></span>
        </label>
      @endforeach
    @endif

    <div class="inline-aksi">
      <button class="btn" type="submit">{{ $tombol }}</button>
      <a class="btn btn-ghost" href="{{ $batal }}">Kembali</a>
    </div>
  </form>
</div>
@endsection
