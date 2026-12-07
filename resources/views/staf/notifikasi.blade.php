@extends('layouts.staf')
@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('actions')
  @if(auth()->user()->unreadNotifications()->count())
    <form method="POST" action="{{ route('staf.notifikasi.semua') }}">@csrf
      <button class="btn btn-ghost btn-sm" type="submit">Tandai semua dibaca</button>
    </form>
  @endif
@endsection
@section('content')
<div class="card">
  <p class="rev">Notifikasi muncul di sini setiap ada pemesanan, pembatalan, check-in, atau resep yang menyangkut Anda.</p>

  @forelse($items as $n)
    <div class="notif-baris {{ $n->read_at ? '' : 'belum' }}" style="display:grid;gap:4px;padding:14px 4px;border-top:1px solid var(--line)">
      <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center">
        <strong>{{ $n->data['judul'] ?? 'Notifikasi' }}</strong>
        <small class="rev">{{ $n->created_at->translatedFormat('d M Y, H:i') }}@unless($n->read_at) · <span class="badge">Baru</span>@endunless</small>
      </div>
      <p class="rev" style="margin:0">{{ $n->data['pesan'] ?? '' }}</p>
      <div>
        <a class="btn btn-ghost btn-sm" href="{{ route('staf.notifikasi.baca', $n->id) }}">{{ !empty($n->data['url']) ? 'Buka' : 'Tandai dibaca' }}</a>
      </div>
    </div>
  @empty
    <p class="rev" style="margin:0">Belum ada notifikasi.</p>
  @endforelse
</div>
@endsection
