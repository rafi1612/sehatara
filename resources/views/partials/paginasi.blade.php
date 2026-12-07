@if ($paginator->hasPages())
<nav class="paginasi" role="navigation" aria-label="Halaman">
  @if ($paginator->onFirstPage())
    <span class="pg off" aria-disabled="true">‹ Sebelumnya</span>
  @else
    <a class="pg" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>
  @endif
  <span class="pg-info">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
  @if ($paginator->hasMorePages())
    <a class="pg" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>
  @else
    <span class="pg off" aria-disabled="true">Berikutnya ›</span>
  @endif
</nav>
@endif
