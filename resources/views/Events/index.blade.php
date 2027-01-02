@extends('layouts.app')

@section('title', 'Master Event & Silabus')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/events-index.css') }}">
@endpush

@section('content')
  @php
    $items = method_exists($events, 'getCollection') ? $events->getCollection() : collect($events);

    // Pakai total durasi silabus; kalau kosong, pakai durasi sesi x jumlah sesi
    $minutes = fn ($ev) => collect($ev->syllabuses)->sum('duration')
        ?: ($ev->session_duration ?? 0) * ($ev->total_sessions ?? 1);

    $stats = [
        ['icon-purple', 'Total Master Event', method_exists($events, 'total') ? $events->total() : $items->count(), 'Semua kegiatan terdaftar',
            '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><path d="M16 2v4M8 2v4M3 10h18"/>'],
        ['icon-blue', 'Kategori Teknologi', $items->where('category', 'Teknologi')->count(), 'Pelatihan & Seminar IT',
            '<path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/>'],
        ['icon-green', 'Kategori Bisnis', $items->where('category', 'Bisnis')->count(), 'Workshop Startup & B2B',
            '<path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
        ['icon-amber', 'Total Alokasi Sesi', number_format($items->sum($minutes) / 60, 1) . ' Jam', 'Akumulasi durasi materi',
            '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>'],
    ];

    $modalData = $items->mapWithKeys(fn ($ev) => [$ev->id => [
        ...$ev->only(['id', 'event_code', 'title', 'category', 'description', 'session_duration', 'total_sessions', 'status']),
        'edit_url' => route('events.edit', $ev->id),
        'syllabuses_url' => route('event-syllabuses.index', ['event_id' => $ev->id]),
        'syllabuses' => collect($ev->syllabuses)->sortBy('module_number')->values()
            ->map(fn ($s) => $s->only(['module_number', 'title', 'duration', 'description'])),
    ]]);
  @endphp

  <div class="page-header">
    <div>
      <h1 class="page-title">Master Data Event & Workshop</h1>
      <p class="page-subtitle">Kelola judul event, deskripsi, kategori (Teknologi/Bisnis), alokasi durasi sesi, dan rincian silabus materi pembelajaran.</p>
    </div>
    <div>
      <a href="{{ route('events.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        <span>Tambah Event Baru</span>
      </a>
    </div>
  </div>

  <div class="stats-grid">
    @foreach ($stats as [$color, $label, $value, $subtext, $icon])
      <div class="stat-card">
        <div class="stat-icon {{ $color }}"><svg viewBox="0 0 24 24">{!! $icon !!}</svg></div>
        <div class="stat-data">
          <div class="stat-label">{{ $label }}</div>
          <div class="stat-value">{{ $value }}</div>
          <div class="stat-subtext">{{ $subtext }}</div>
        </div>
      </div>
    @endforeach
  </div>
  
  <form method="GET" action="{{ route('events.index') }}" class="filter-bar">
    <x-filter-select name="main_speaker_id" label="Pembicara Utama" :options="$speakers->pluck('name', 'id')" />
    <button type="submit" class="btn btn-primary">Saring</button>
    <a href="{{ route('events.index') }}" class="btn btn-secondary">Tampilkan semua</a>
  </form>

  <div class="filter-toolbar">
    <div class="category-tabs">
      <button type="button" class="cat-tab active" data-category="Semua">Semua Kategori</button>
      <button type="button" class="cat-tab" data-category="Teknologi">Teknologi</button>
      <button type="button" class="cat-tab" data-category="Bisnis">Bisnis</button>
    </div>
    <div class="table-search-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
      <input type="text" id="tableSearch" placeholder="Cari kode, judul, atau deskripsi event...">
    </div>
  </div>

  <div class="table-card">
    <div class="table-responsive">
      <table class="custom-table">
        <thead>
          <tr>
            <th class="col-code">Kode Event</th>
            <th>Judul & Deskripsi Event</th>
            <th class="col-category">Kategori</th>
            <th class="col-duration">Durasi Sesi</th>
            <th class="col-syllabus">Silabus Modul</th>
            <th class="col-status">Status</th>
            <th class="col-actions">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($events as $event)
            <tr
              class="event-row"
              data-category="{{ $event->category }}"
              data-search="{{ strtolower("{$event->event_code} {$event->title} {$event->description}") }}"
            >
              <td class="event-code-cell">
                {{ $event->event_code }}
                <span class="event-id-sub">ID #{{ $event->id }}</span>
              </td>
              <td>
                <div class="event-cell-info">
                  <span class="event-cell-title">{{ $event->title }}</span>
                  <span class="event-cell-desc" title="{{ $event->description }}">{{ $event->description }}</span>
                  @if (auth()->user()->isAdmin())
                    <span class="cell-sub">Pemilik: {{ $event->user->name ?? 'Tanpa pemilik' }}</span>
                  @endif
                </div>
              </td>
              <td>
                <span class="badge {{ $event->category === 'Teknologi' ? 'badge-tech' : 'badge-business' }}">
                  <span class="badge-dot"></span>
                  {{ $event->category }}
                </span>
              </td>
              <td>
                <strong>{{ $event->session_duration }} Mnt</strong> / sesi
                <div class="duration-total">{{ $event->total_sessions }} sesi ({{ $minutes($event) }} mnt total)</div>
              </td>
              <td>
                <button type="button" class="badge badge-syllabus" onclick="viewSyllabusModal({{ $event->id }})" title="Klik untuk lihat rincian materi">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                  {{ collect($event->syllabuses)->count() }} Modul Materi
                </button>
              </td>
              <td>
                <span @class([
                  'badge',
                  'badge-published' => $event->status === 'Published',
                  'badge-archived' => $event->status === 'Archived',
                  'badge-draft' => ! in_array($event->status, ['Published', 'Archived'], true),
                ])>
                  {{ $event->status ?? 'Draft' }}
                </span>
              </td>
              <td>
                <div class="table-actions">
                  <button type="button" class="action-btn" onclick="viewSyllabusModal({{ $event->id }})" title="Lihat Detail & Silabus">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>

                  <a href="{{ route('events.edit', $event->id) }}" class="action-btn" title="Edit Event">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                  </a>

                  @if (auth()->user()->isAdmin())
                    <form action="{{ route('events.destroy', $event->id) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="submit"
                        class="action-btn delete"
                        title="Hapus Event"
                        data-confirm="Apakah Anda yakin ingin menghapus permanen event [{{ $event->event_code }}] beserta seluruh data terkaitnya?"
                        onclick="return confirm(this.dataset.confirm)"
                      >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="table-empty">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/></svg>
                <p>Belum ada data event</p>
                <span>Klik tombol "Tambah Event Baru" untuk membuat master event pertama.</span>
              </td>
            </tr>
          @endforelse

          <tr id="filterEmptyRow" style="display: none;">
            <td colspan="7" class="table-empty">
              <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/></svg>
              <p>Tidak ada event yang ditemukan</p>
              <span>Coba ubah kata kunci pencarian atau kategori filter.</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    @if (method_exists($events, 'links') && $events->hasPages())
      <div class="pagination-wrapper">{{ $events->links() }}</div>
    @endif
  </div>

  @include('events.partials.syllabus-modal')
@endsection

@push('scripts')
<script>window.eventsDataMap = @json($modalData);</script>
<script src="{{ asset('js/events-index.js') }}"></script>
@endpush
