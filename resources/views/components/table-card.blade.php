{{-- Kartu tabel beserta pagination. Slot "head" berisi <th>, slot utama berisi <tr>. --}}
@props(['items', 'head'])

<div class="table-card">
  <div class="table-responsive">
    <table class="custom-table">
      <thead>
        <tr>{{ $head }}</tr>
      </thead>
      <tbody>
        {{ $slot }}
      </tbody>
    </table>
  </div>

  @if ($items->hasPages())
    <div class="pagination-wrapper">
      {{ $items->withQueryString()->links() }}
    </div>
  @endif
</div>
