@extends('layouts.app')

@section('title', 'Master Event & Silabus')

@push('styles')
<style>
  :root {
    --primary-glow: rgba(79, 70, 229, 0.15);

    --tech: #0284c7;
    --tech-bg: #f0f9ff;
    --tech-border: #bae6fd;

    --business: #059669;
    --business-bg: #ecfdf5;
    --business-border: #a7f3d0;

    --warning: #d97706;
    --warning-bg: #fffbeb;
    --warning-border: #fde68a;

    --danger: #dc2626;
    --danger-hover: #b91c1c;
    --danger-bg: #fef2f2;
    --danger-border: #fecaca;

    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
    --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  }

  /* Page Header */
  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 28px;
    flex-wrap: wrap;
    gap: 16px;
  }

  .page-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--slate-900);
    letter-spacing: -0.5px;
  }

  .page-subtitle {
    font-size: 0.9rem;
    color: var(--slate-500);
    margin-top: 4px;
    max-width: 720px;
  }

  .btn-sm {
    padding: 6px 12px;
    font-size: 0.8rem;
    border-radius: var(--radius-sm);
  }

  /* Stats Overview Cards */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
  }

  .stat-card {
    background: #ffffff;
    border-radius: var(--radius-lg);
    padding: 20px 24px;
    border: 1px solid var(--slate-200);
    box-shadow: var(--shadow-sm);
    display: flex;
    align-items: center;
    gap: 18px;
    transition: var(--transition);
  }

  .stat-card:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-2px);
  }

  .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .stat-icon svg {
    width: 24px;
    height: 24px;
    stroke: currentColor;
    stroke-width: 2;
    fill: none;
  }

  .icon-purple {
    background-color: var(--primary-light);
    color: var(--primary);
  }

  .icon-blue {
    background-color: var(--tech-bg);
    color: var(--tech);
  }

  .icon-green {
    background-color: var(--business-bg);
    color: var(--business);
  }

  .icon-amber {
    background-color: var(--warning-bg);
    color: var(--warning);
  }

  .stat-data .stat-label {
    font-size: 0.825rem;
    font-weight: 500;
    color: var(--slate-500);
  }

  .stat-data .stat-value {
    font-size: 1.55rem;
    font-weight: 700;
    color: var(--slate-900);
    line-height: 1.2;
    margin-top: 2px;
  }

  .stat-subtext {
    font-size: 0.75rem;
    color: var(--slate-400);
    margin-top: 2px;
  }

  /* Filter & Toolbar Bar */
  .filter-toolbar {
    background: #ffffff;
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    padding: 18px 24px;
    border: 1px solid var(--slate-200);
    border-bottom: none;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
  }

  .category-tabs {
    display: flex;
    background-color: var(--slate-100);
    padding: 4px;
    border-radius: var(--radius-md);
    gap: 4px;
  }

  .cat-tab {
    padding: 6px 14px;
    border-radius: var(--radius-sm);
    font-size: 0.825rem;
    font-weight: 600;
    color: var(--slate-600);
    border: none;
    background: transparent;
    cursor: pointer;
    transition: var(--transition);
  }

  .cat-tab.active {
    background-color: #ffffff;
    color: var(--slate-900);
    box-shadow: var(--shadow-sm);
  }

  .table-search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--slate-50);
    border: 1px solid var(--slate-200);
    padding: 7px 14px;
    border-radius: var(--radius-md);
    width: 280px;
  }

  .table-search-box svg {
    width: 16px;
    height: 16px;
    color: var(--slate-400);
    flex-shrink: 0;
  }

  .table-search-box input {
    border: none;
    background: transparent;
    outline: none;
    font-size: 0.85rem;
    width: 100%;
    color: var(--slate-800);
  }

  /* Table Component */
  .table-card {
    background: #ffffff;
    border: 1px solid var(--slate-200);
    border-radius: 0 0 var(--radius-lg) var(--radius-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
  }

  .table-responsive {
    width: 100%;
    overflow-x: auto;
  }

  .custom-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
  }

  .custom-table thead tr {
    background-color: var(--slate-50);
    border-bottom: 1px solid var(--slate-200);
  }

  .custom-table th {
    padding: 14px 20px;
    font-size: 0.775rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--slate-500);
  }

  .custom-table td {
    padding: 16px 20px;
    font-size: 0.875rem;
    color: var(--slate-700);
    border-bottom: 1px solid var(--slate-200);
    vertical-align: middle;
  }

  .custom-table tbody tr:hover {
    background-color: var(--slate-50);
  }

  .custom-table tbody tr:last-child td {
    border-bottom: none;
  }

  .event-code-cell {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--slate-600);
  }

  .event-id-sub {
    display: block;
    font-size: 0.7rem;
    font-weight: 500;
    color: var(--slate-400);
    margin-top: 2px;
  }

  .event-cell-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
  }

  .event-cell-title {
    font-weight: 600;
    color: var(--slate-900);
    font-size: 0.925rem;
  }

  .event-cell-desc {
    font-size: 0.8rem;
    color: var(--slate-500);
    max-width: 340px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* Badges */
  .badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
    white-space: nowrap;
  }

  .badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
  }

  .badge-tech {
    background-color: var(--tech-bg);
    color: var(--tech);
    border: 1px solid var(--tech-border);
  }
  .badge-tech .badge-dot { background-color: var(--tech); }

  .badge-business {
    background-color: var(--business-bg);
    color: var(--business);
    border: 1px solid var(--business-border);
  }
  .badge-business .badge-dot { background-color: var(--business); }

  .badge-syllabus {
    background-color: var(--slate-100);
    color: var(--slate-700);
    border: 1px solid var(--slate-200);
    cursor: pointer;
    transition: var(--transition);
  }

  .badge-syllabus:hover {
    background-color: var(--primary-light);
    color: var(--primary);
    border-color: rgba(79, 70, 229, 0.3);
  }

  .badge-published {
    background: var(--business-bg);
    color: var(--business);
    border: 1px solid var(--business-border);
  }

  .badge-draft {
    background: var(--warning-bg);
    color: var(--warning);
    border: 1px solid var(--warning-border);
  }

  .badge-archived {
    background: var(--slate-100);
    color: var(--slate-600);
    border: 1px solid var(--slate-300);
  }

  .table-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .action-btn {
    background: none;
    border: 1px solid var(--slate-200);
    border-radius: var(--radius-sm);
    padding: 6px 9px;
    cursor: pointer;
    color: var(--slate-600);
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .action-btn:hover {
    background-color: var(--slate-100);
    color: var(--primary);
    border-color: var(--primary);
  }

  .action-btn.delete:hover {
    background-color: var(--danger-bg);
    color: var(--danger);
    border-color: var(--danger-border);
  }

  .table-empty {
    text-align: center;
    padding: 48px 20px;
    color: var(--slate-400);
  }

  /* Pagination */
  .pagination-wrapper {
    padding: 16px 24px;
    border-top: 1px solid var(--slate-200);
    background-color: var(--slate-50);
    display: flex;
    justify-content: flex-end;
    align-items: center;
  }

  /* Modal Window */
  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 60;
    opacity: 0;
    visibility: hidden;
    transition: all 0.25s ease;
    padding: 20px;
  }

  .modal-overlay.active {
    opacity: 1;
    visibility: visible;
  }

  .modal-container {
    background: #ffffff;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-xl);
    width: 100%;
    max-width: 650px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    transform: translateY(20px);
    transition: transform 0.25s ease;
    overflow: hidden;
  }

  .modal-overlay.active .modal-container {
    transform: translateY(0);
  }

  .modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--slate-200);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .modal-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--slate-900);
  }

  .modal-close {
    background: none;
    border: none;
    font-size: 1.4rem;
    line-height: 1;
    cursor: pointer;
    color: var(--slate-400);
    transition: var(--transition);
  }

  .modal-close:hover {
    color: var(--slate-700);
  }

  .modal-body {
    padding: 24px;
    overflow-y: auto;
  }

  .modal-footer {
    padding: 16px 24px;
    border-top: 1px solid var(--slate-200);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    background-color: var(--slate-50);
    flex-wrap: wrap;
  }

  /* Syllabus Detail Timeline */
  .syllabus-timeline {
    display: flex;
    flex-direction: column;
    gap: 16px;
    position: relative;
    margin-top: 16px;
  }

  .syllabus-timeline::before {
    content: '';
    position: absolute;
    top: 12px;
    bottom: 12px;
    left: 17px;
    width: 2px;
    background-color: var(--slate-200);
  }

  .timeline-item {
    display: flex;
    gap: 16px;
    position: relative;
  }

  .timeline-node {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--primary);
    z-index: 1;
    flex-shrink: 0;
  }

  .timeline-content {
    background: var(--slate-50);
    border: 1px solid var(--slate-200);
    border-radius: var(--radius-md);
    padding: 14px 18px;
    flex: 1;
  }

  .timeline-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--slate-900);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
  }

  .timeline-duration {
    font-size: 0.75rem;
    color: var(--slate-500);
    font-weight: 500;
    background: #ffffff;
    padding: 2px 8px;
    border-radius: 999px;
    border: 1px solid var(--slate-200);
    white-space: nowrap;
  }

  .timeline-desc {
    font-size: 0.825rem;
    color: var(--slate-600);
    margin-top: 6px;
    line-height: 1.4;
  }

  @media (max-width: 860px) {
    .stats-grid {
      grid-template-columns: 1fr;
    }

    .filter-toolbar {
      flex-direction: column;
      align-items: stretch;
    }

    .table-search-box {
      width: 100%;
    }
  }
</style>
@endpush

@section('content')
  @php
    $eventCollection = method_exists($events, 'getCollection') ? $events->getCollection() : collect($events);
    $totalEventsCount = method_exists($events, 'total') ? $events->total() : $eventCollection->count();
    $techEventsCount = $eventCollection->where('category', 'Teknologi')->count();
    $bizEventsCount = $eventCollection->where('category', 'Bisnis')->count();
    $totalDurationMinutes = $eventCollection->sum(function ($ev) {
        $syllabiDuration = $ev->syllabuses ? $ev->syllabuses->sum('duration') : 0;
        return $syllabiDuration > 0
            ? $syllabiDuration
            : (($ev->session_duration ?? 0) * ($ev->total_sessions ?? 1));
    });
    $totalHours = number_format($totalDurationMinutes / 60, 1);

    $eventsModalData = $eventCollection->mapWithKeys(function ($ev) {
        return [
            $ev->id => [
                'id' => $ev->id,
                'event_code' => $ev->event_code,
                'title' => $ev->title,
                'category' => $ev->category,
                'description' => $ev->description,
                'session_duration' => $ev->session_duration,
                'total_sessions' => $ev->total_sessions,
                'status' => $ev->status,
                'edit_url' => route('events.edit', $ev->id),
                'syllabuses_url' => route('event-syllabuses.index', ['event_id' => $ev->id]),
                'syllabuses' => $ev->syllabuses
                    ? $ev->syllabuses->sortBy('module_number')->values()->map(function ($s) {
                        return [
                            'module_number' => $s->module_number,
                            'title' => $s->title,
                            'duration' => $s->duration,
                            'description' => $s->description,
                        ];
                    })->all()
                    : [],
            ],
        ];
    });
  @endphp

  <!-- Page Header -->
  <div class="page-header">
    <div>
      <h1 class="page-title">Master Data Event & Workshop</h1>
      <p class="page-subtitle">Kelola judul event, deskripsi, kategori (Teknologi/Bisnis), alokasi durasi sesi, dan rincian silabus materi pembelajaran.</p>
    </div>
    <div>
      <a href="{{ route('events.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        <span>Tambah Event Baru</span>
      </a>
    </div>
  </div>

  <!-- Stat Cards Overview -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon icon-purple">
        <svg viewBox="0 0 24 24">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
          <line x1="16" y1="2" x2="16" y2="6"></line>
          <line x1="8" y1="2" x2="8" y2="6"></line>
          <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
      </div>
      <div class="stat-data">
        <div class="stat-label">Total Master Event</div>
        <div class="stat-value" id="statTotalEvents">{{ $totalEventsCount }}</div>
        <div class="stat-subtext">Semua kegiatan terdaftar</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon icon-blue">
        <svg viewBox="0 0 24 24">
          <polyline points="16 18 22 12 16 6"></polyline>
          <polyline points="8 6 2 12 8 18"></polyline>
        </svg>
      </div>
      <div class="stat-data">
        <div class="stat-label">Kategori Teknologi</div>
        <div class="stat-value" id="statTechEvents">{{ $techEventsCount }}</div>
        <div class="stat-subtext">Pelatihan & Seminar IT</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon icon-green">
        <svg viewBox="0 0 24 24">
          <line x1="12" y1="1" x2="12" y2="23"></line>
          <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
        </svg>
      </div>
      <div class="stat-data">
        <div class="stat-label">Kategori Bisnis</div>
        <div class="stat-value" id="statBizEvents">{{ $bizEventsCount }}</div>
        <div class="stat-subtext">Workshop Startup & B2B</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon icon-amber">
        <svg viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
      </div>
      <div class="stat-data">
        <div class="stat-label">Total Alokasi Sesi</div>
        <div class="stat-value" id="statTotalHours">{{ $totalHours }} Jam</div>
        <div class="stat-subtext">Akumulasi durasi materi</div>
      </div>
    </div>
  </div>

  <!-- Filter Bar & Search Toolbar -->
  <div class="filter-toolbar">
    <div class="category-tabs">
      <button type="button" class="cat-tab active" data-category="Semua">Semua Kategori</button>
      <button type="button" class="cat-tab" data-category="Teknologi">Teknologi</button>
      <button type="button" class="cat-tab" data-category="Bisnis">Bisnis</button>
    </div>

    <div class="table-search-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>
      <input type="text" id="tableSearch" placeholder="Cari kode, judul, atau deskripsi event...">
    </div>
  </div>

  <!-- Tabel Master Event -->
  <div class="table-card">
    <div class="table-responsive">
      <table class="custom-table">
        <thead>
          <tr>
            <th style="width: 120px;">Kode Event</th>
            <th>Judul & Deskripsi Event</th>
            <th style="width: 145px;">Kategori</th>
            <th style="width: 175px;">Durasi Sesi</th>
            <th style="width: 165px;">Silabus Modul</th>
            <th style="width: 120px;">Status</th>
            <th style="width: 140px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody id="eventTableBody">
          @forelse ($events as $event)
            @php
              $syllabusCount = $event->syllabuses ? $event->syllabuses->count() : 0;
              $syllabusMins = $event->syllabuses ? $event->syllabuses->sum('duration') : 0;
              $totalEventMins = $syllabusMins > 0 ? $syllabusMins : (($event->session_duration ?? 0) * ($event->total_sessions ?? 1));
              $categoryBadgeClass = $event->category === 'Teknologi' ? 'badge-tech' : 'badge-business';
              $statusBadgeClass = match($event->status) {
                'Published' => 'badge-published',
                'Archived' => 'badge-archived',
                default => 'badge-draft',
              };
            @endphp
            <tr
              class="event-row"
              data-category="{{ $event->category }}"
              data-search="{{ strtolower(($event->event_code ?? '') . ' ' . ($event->title ?? '') . ' ' . ($event->description ?? '')) }}"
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
                <span class="badge {{ $categoryBadgeClass }}">
                  <span class="badge-dot"></span>
                  {{ $event->category }}
                </span>
              </td>
              <td>
                <div>
                  <strong>{{ $event->session_duration }} Mnt</strong> / sesi
                  <div style="font-size: 0.75rem; color: var(--slate-400);">
                    {{ $event->total_sessions }} sesi ({{ $totalEventMins }} mnt total)
                  </div>
                </div>
              </td>
              <td>
                <button
                  type="button"
                  class="badge badge-syllabus"
                  onclick="viewSyllabusModal({{ $event->id }})"
                  title="Klik untuk lihat rincian materi"
                >
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                  </svg>
                  {{ $syllabusCount }} Modul Materi
                </button>
              </td>
              <td>
                <span class="badge {{ $statusBadgeClass }}">
                  {{ $event->status ?? 'Draft' }}
                </span>
              </td>
              <td>
                <div class="table-actions">
                  <button
                    type="button"
                    class="action-btn"
                    onclick="viewSyllabusModal({{ $event->id }})"
                    title="Lihat Detail & Silabus"
                  >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                  </button>

                  <a href="{{ route('events.edit', $event->id) }}" class="action-btn" title="Edit Event">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                      <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                  </a>

                  @if (auth()->user()->isAdmin())
                    <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline; margin:0;">
                      @csrf
                      @method('DELETE')
                      <button
                        type="submit"
                        class="action-btn delete"
                        title="Hapus Event"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus permanen event [{{ $event->event_code }}] beserta seluruh data terkaitnya?')"
                      >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <polyline points="3 6 5 6 21 6"></polyline>
                          <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr id="dbEmptyRow">
              <td colspan="7" class="table-empty">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 12px; display: block; opacity: 0.5;">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                <p style="font-weight: 500; font-size: 0.95rem; color: var(--slate-600);">Belum ada data event</p>
                <span style="font-size: 0.8rem; color: var(--slate-400);">Klik tombol "Tambah Event Baru" untuk membuat master event pertama.</span>
              </td>
            </tr>
          @endforelse

          <tr id="filterEmptyRow" style="display: none;">
            <td colspan="7" class="table-empty">
              <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 12px; display: block; opacity: 0.5;">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="8" y1="12" x2="16" y2="12"></line>
              </svg>
              <p style="font-weight: 500; font-size: 0.95rem; color: var(--slate-600);">Tidak ada event yang ditemukan</p>
              <span style="font-size: 0.8rem; color: var(--slate-400);">Coba ubah kata kunci pencarian atau kategori filter.</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    @if(method_exists($events, 'links') && $events->hasPages())
      <div class="pagination-wrapper">
        {{ $events->links() }}
      </div>
    @endif
  </div>

  <!-- ======================================================================
       MODAL DETAIL EVENT & SILABUS
       ====================================================================== -->
  <div class="modal-overlay" id="syllabusDetailModal">
    <div class="modal-container">
      <div class="modal-header">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
          <h3 class="modal-title">Rincian Event & Silabus Materi</h3>
          <div id="modalEventCategory"></div>
        </div>
        <button type="button" class="modal-close" onclick="closeModal('syllabusDetailModal')" title="Tutup">&times;</button>
      </div>
      <div class="modal-body">
        <div>
          <div id="modalEventCode" style="font-family: monospace; font-size: 0.78rem; font-weight: 700; color: var(--primary); margin-bottom: 4px;"></div>
          <h2 id="modalEventTitle" style="font-size: 1.25rem; font-weight: 700; color: var(--slate-900); margin-bottom: 8px;"></h2>
          <p id="modalEventDesc" style="font-size: 0.875rem; color: var(--slate-600); line-height: 1.5; margin-bottom: 16px;"></p>

          <div style="display: flex; flex-wrap: wrap; gap: 16px; align-items: center; padding: 10px 14px; background: var(--slate-50); border: 1px solid var(--slate-200); border-radius: var(--radius-md); margin-bottom: 20px;">
            <div style="font-size: 0.8rem; color: var(--slate-500);">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
              Alokasi Waktu: <strong id="modalEventDuration" style="color: var(--slate-800);"></strong>
            </div>
            <div style="font-size: 0.8rem; color: var(--slate-500);">
              Total Sesi: <strong id="modalEventSessions" style="color: var(--slate-800);"></strong>
            </div>
          </div>

          <h4 style="font-size: 0.9rem; font-weight: 700; color: var(--slate-800); text-transform: uppercase; letter-spacing: 0.05em;">Struktur Kurikulum / Silabus Sesi:</h4>
          <div class="syllabus-timeline" id="modalTimeline"></div>
        </div>
      </div>
      <div class="modal-footer">
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <a href="#" id="modalEditLink" class="btn btn-secondary btn-sm">Edit Event</a>
          <a href="#" id="modalSyllabusesLink" class="btn btn-primary btn-sm">Kelola Silabus</a>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal('syllabusDetailModal')">Tutup</button>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const eventsDataMap = @json($eventsModalData);
  let currentCategoryFilter = 'Semua';
  let searchQuery = '';

  function escapeHTML(str) {
    if (!str) return '';
    return String(str).replace(/[&<>'"]/g, tag => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      "'": '&#39;',
      '"': '&quot;'
    }[tag] || tag));
  }

  function applyEventFilters() {
    const rows = document.querySelectorAll('.event-row');
    const filterEmptyRow = document.getElementById('filterEmptyRow');
    let visibleCount = 0;

    rows.forEach(row => {
      const rowCategory = row.dataset.category || '';
      const rowSearch = row.dataset.search || '';

      const matchesCategory = currentCategoryFilter === 'Semua' || rowCategory === currentCategoryFilter;
      const matchesSearch = rowSearch.includes(searchQuery.trim().toLowerCase());

      if (matchesCategory && matchesSearch) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    if (filterEmptyRow && rows.length > 0) {
      filterEmptyRow.style.display = visibleCount === 0 ? '' : 'none';
    }
  }

  function viewSyllabusModal(eventId) {
    const event = eventsDataMap[eventId];
    if (!event) return;

    const modal = document.getElementById('syllabusDetailModal');
    if (!modal) return;

    document.getElementById('modalEventCode').textContent = event.event_code || `EVT-${event.id}`;
    document.getElementById('modalEventTitle').textContent = event.title;
    document.getElementById('modalEventCategory').innerHTML = `
      <span class="badge ${event.category === 'Teknologi' ? 'badge-tech' : 'badge-business'}">
        <span class="badge-dot"></span>
        ${escapeHTML(event.category)}
      </span>
    `;
    document.getElementById('modalEventDesc').textContent = event.description;
    document.getElementById('modalEventDuration').textContent = `${event.session_duration} Menit / Sesi`;
    document.getElementById('modalEventSessions').textContent = `${event.total_sessions} Sesi`;

    document.getElementById('modalEditLink').href = event.edit_url;
    document.getElementById('modalSyllabusesLink').href = event.syllabuses_url;

    const timelineContainer = document.getElementById('modalTimeline');
    if (event.syllabuses && event.syllabuses.length > 0) {
      timelineContainer.innerHTML = event.syllabuses.map((item, index) => `
        <div class="timeline-item">
          <div class="timeline-node">${escapeHTML(item.module_number || (index + 1))}</div>
          <div class="timeline-content">
            <div class="timeline-title">
              <span>${escapeHTML(item.title)}</span>
              <span class="timeline-duration">${escapeHTML(item.duration || event.session_duration)} Menit</span>
            </div>
            <div class="timeline-desc">${escapeHTML(item.description || 'Tidak ada deskripsi tambahan.')}</div>
          </div>
        </div>
      `).join('');
    } else {
      timelineContainer.innerHTML = `<p style="color: var(--slate-400); font-style: italic; font-size: 0.875rem;">Belum ada materi silabus yang ditambahkan untuk event ini.</p>`;
    }

    modal.classList.add('active');
  }

  function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('active');
  }

  document.addEventListener('DOMContentLoaded', () => {
    const catTabs = document.querySelectorAll('.cat-tab');
    catTabs.forEach(tab => {
      tab.addEventListener('click', () => {
        catTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        currentCategoryFilter = tab.dataset.category;
        applyEventFilters();
      });
    });

    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
      searchInput.addEventListener('input', (e) => {
        searchQuery = e.target.value;
        applyEventFilters();
      });
    }

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
      overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
          overlay.classList.remove('active');
        }
      });
    });
  });
</script>
@endpush
