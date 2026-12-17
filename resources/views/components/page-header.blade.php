@props(['title', 'subtitle' => null, 'back' => null, 'create' => null, 'createLabel' => 'Tambah Data'])

<div class="page-header">
  <div>
    <h1 class="page-title">{{ $title }}</h1>
    @if ($subtitle)
      <p class="page-subtitle">{{ $subtitle }}</p>
    @endif
  </div>

  @if ($back)
    <a href="{{ $back }}" class="btn btn-secondary btn-sm">
      <svg viewBox="0 0 24 24" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
      <span>Kembali ke Daftar</span>
    </a>
  @endif

  @if ($create)
    <a href="{{ $create }}" class="btn btn-primary">
      <svg viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
      <span>{{ $createLabel }}</span>
    </a>
  @endif
</div>
