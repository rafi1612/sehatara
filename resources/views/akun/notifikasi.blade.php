@extends('layouts.akun')
@section('title', 'Notifikasi | Sehatara')
@section('panel')
<div class="profil-bar">
  <h1 class="sub" style="margin:0">Notifikasi @if($belumDibaca)<span class="nav-dot">{{ $belumDibaca }}</span>@endif</h1>
  @if($belumDibaca)
    <form method="POST" action="{{ route('akun.notifikasi.semua') }}">
      @csrf
      <button class="btn btn-ghost btn-sm" type="submit">Tandai semua dibaca</button>
    </form>
  @endif
</div>

<div class="card" style="margin-top:14px">
  <p class="rev" style="margin:0 0 12px">Pemberitahuan muncul di sini setiap ada pemesanan, check-in, panggilan dokter, tagihan, atau resep.</p>
  <div class="notif-list">
    @forelse($notifikasi as $n)
      <a href="{{ route('akun.notifikasi.baca', $n->id) }}" class="notif-item {{ $n->read_at ? '' : 'baru' }}">
        <strong>{{ $n->data['judul'] ?? 'Pemberitahuan' }}</strong>
        <span>{{ $n->data['pesan'] ?? '' }}</span>
        <small>{{ $n->created_at->translatedFormat('d M Y, H:i') }} · {{ $n->created_at->diffForHumans() }}</small>
      </a>
    @empty
      <p class="rev">Belum ada notifikasi.</p>
    @endforelse
  </div>
  <div style="margin-top:14px">{{ $notifikasi->links() }}</div>
</div>
@endsection
