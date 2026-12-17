{{-- Tombol Edit dan Hapus pada baris tabel. Hapus hanya tampil untuk Admin, sama seperti aturan di route. --}}
@props(['edit', 'destroy', 'confirm'])

<div class="table-actions">
  <a href="{{ $edit }}" class="action-btn" title="Edit" aria-label="Edit">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
      <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
      <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
    </svg>
  </a>

  @if (auth()->user()->isAdmin())
    <form action="{{ $destroy }}" method="POST" style="margin: 0;" onsubmit="return confirm(@js($confirm))">
      @csrf
      @method('DELETE')
      <button type="submit" class="action-btn delete" title="Hapus" aria-label="Hapus">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <polyline points="3 6 5 6 21 6"></polyline>
          <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
        </svg>
      </button>
    </form>
  @endif
</div>
