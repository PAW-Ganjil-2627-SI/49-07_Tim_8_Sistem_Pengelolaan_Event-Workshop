@extends('layouts.app')

@section('title', 'Tambah Master Event Baru')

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

    --danger: #dc2626;
    --danger-bg: #fef2f2;
    --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  }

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
  }

  .btn-sm {
    padding: 6px 12px;
    font-size: 0.8rem;
    border-radius: var(--radius-sm);
  }

  /* Form Layout */
  .form-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 28px;
    align-items: start;
  }

  .form-card {
    background: #ffffff;
    border-radius: var(--radius-lg);
    border: 1px solid var(--slate-200);
    box-shadow: var(--shadow-sm);
    padding: 28px;
    margin-bottom: 24px;
  }

  .form-card-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--slate-900);
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .form-card-subtitle {
    font-size: 0.85rem;
    color: var(--slate-500);
    margin-bottom: 20px;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--slate-700);
    margin-bottom: 6px;
  }

  .form-label .required {
    color: var(--danger);
  }

  .form-control {
    width: 100%;
    padding: 10px 14px;
    font-size: 0.9rem;
    border: 1px solid var(--slate-300);
    border-radius: var(--radius-md);
    color: var(--slate-800);
    background-color: #ffffff;
    transition: var(--transition);
    outline: none;
  }

  .form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-glow);
  }

  .form-control.is-invalid {
    border-color: var(--danger);
  }

  textarea.form-control {
    resize: vertical;
    min-height: 110px;
  }

  .form-help {
    font-size: 0.775rem;
    color: var(--slate-400);
    margin-top: 4px;
  }

  .form-error {
    font-size: 0.78rem;
    color: var(--danger);
    margin-top: 5px;
    font-weight: 500;
  }

  /* Category Selector Radio Cards */
  .category-radio-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
  }

  .category-radio-card {
    border: 2px solid var(--slate-200);
    border-radius: var(--radius-md);
    padding: 14px 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: var(--transition);
  }

  .category-radio-card:hover {
    border-color: var(--slate-300);
    background-color: var(--slate-50);
  }

  .category-radio-card input[type="radio"] {
    accent-color: var(--primary);
    width: 18px;
    height: 18px;
    flex-shrink: 0;
  }

  .category-radio-card.active-tech {
    border-color: var(--tech);
    background-color: var(--tech-bg);
  }

  .category-radio-card.active-biz {
    border-color: var(--business);
    background-color: var(--business-bg);
  }

  /* Duration & Grid Inputs */
  .duration-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  .input-with-unit {
    position: relative;
    display: flex;
    align-items: center;
  }

  .input-with-unit input {
    padding-right: 65px;
  }

  .unit-label {
    position: absolute;
    right: 14px;
    font-size: 0.8rem;
    color: var(--slate-500);
    font-weight: 500;
    pointer-events: none;
  }

  /* Sidebar Summary Card */
  .summary-box {
    background: #ffffff;
    border-radius: var(--radius-lg);
    border: 1px solid var(--slate-200);
    box-shadow: var(--shadow-sm);
    padding: 24px;
    position: sticky;
    top: calc(var(--header-height) + 24px);
  }

  .summary-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--slate-900);
    margin-bottom: 16px;
  }

  .summary-list {
    list-style: none;
    margin-bottom: 20px;
  }

  .summary-list li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid var(--slate-100);
    font-size: 0.85rem;
    gap: 12px;
  }

  .summary-list li span:first-child {
    color: var(--slate-500);
  }

  .summary-list li span:last-child {
    font-weight: 600;
    color: var(--slate-800);
    text-align: right;
  }

  .summary-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .summary-actions .btn {
    width: 100%;
    justify-content: center;
  }

  @media (max-width: 992px) {
    .form-layout {
      grid-template-columns: 1fr;
    }

    .summary-box {
      position: static;
    }
  }

  @media (max-width: 640px) {
    .category-radio-group,
    .duration-grid {
      grid-template-columns: 1fr;
    }
  }
</style>
@endpush

@section('content')
  @php
    $selectedCategory = old('category', 'Teknologi');
    $selectedStatus = old('status', 'Draft');
  @endphp

  <!-- Page Header -->
  <div class="page-header">
    <div>
      <h1 class="page-title">Tambah Master Event Baru</h1>
      <p class="page-subtitle">Isi informasi kode event, judul, klasifikasi kategori, alokasi durasi sesi, dan deskripsi kegiatan.</p>
    </div>
    <div>
      <a href="{{ route('events.index') }}" class="btn btn-secondary btn-sm">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        <span>Kembali ke Daftar</span>
      </a>
    </div>
  </div>

  <!-- Form Container Layout (2 Kolom: Form Utama + Panel Ringkasan) -->
  <form action="{{ route('events.store') }}" method="POST" id="eventForm">
    @csrf

    <div class="form-layout">
      <!-- Kolom Kiri: Form Utama -->
      <div class="form-main-col">

        <!-- 1. Card Informasi Dasar Event -->
        <div class="form-card">
          <h3 class="form-card-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--primary);">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <polyline points="14 2 14 8 20 8"></polyline>
              <line x1="16" y1="13" x2="8" y2="13"></line>
              <line x1="16" y1="17" x2="8" y2="17"></line>
              <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            1. Informasi Dasar Event
          </h3>
          <p class="form-card-subtitle">Pengaturan identitas kegiatan, kode unik, judul resmi, dan klasifikasi bidang studi kasus.</p>

          <!-- Kode Event -->
          <div class="form-group">
            <label for="event_code" class="form-label">
              Kode Event <span class="required">*</span>
            </label>
            <input
              type="text"
              id="event_code"
              name="event_code"
              maxlength="20"
              class="form-control @error('event_code') is-invalid @enderror"
              value="{{ old('event_code') }}"
              placeholder="Contoh: EVT-001"
              required
              oninput="updateEventSummary()"
            >
            <div class="form-help">Kode unik maksimal 20 karakter untuk identifikasi master event.</div>
            @error('event_code')
              <div class="form-error">{{ $message }}</div>
            @enderror
          </div>

          <!-- Judul Event -->
          <div class="form-group">
            <label for="title" class="form-label">
              Judul Event / Workshop <span class="required">*</span>
            </label>
            <input
              type="text"
              id="title"
              name="title"
              maxlength="255"
              class="form-control @error('title') is-invalid @enderror"
              value="{{ old('title') }}"
              placeholder="Contoh: Pelatihan RESTful API Laravel & Microservices Architecture"
              required
              oninput="updateEventSummary()"
            >
            <div class="form-help">Gunakan judul yang jelas, menarik, dan mencerminkan esensi materi kegiatan.</div>
            @error('title')
              <div class="form-error">{{ $message }}</div>
            @enderror
          </div>

          <!-- Kategori Event (Teknologi vs Bisnis) -->
          <div class="form-group">
            <label class="form-label">
              Kategori Bidang Event <span class="required">*</span>
            </label>
            <div class="category-radio-group">
              <label class="category-radio-card {{ $selectedCategory === 'Teknologi' ? 'active-tech' : '' }}" id="cardCategoryTech">
                <input
                  type="radio"
                  name="category"
                  value="Teknologi"
                  {{ $selectedCategory === 'Teknologi' ? 'checked' : '' }}
                  onchange="updateEventSummary()"
                  required
                >
                <div>
                  <strong style="color: var(--tech); display: block; font-size: 0.9rem;">Teknologi</strong>
                  <span style="font-size: 0.775rem; color: var(--slate-500);">Software, Cloud, Database, AI, & Coding</span>
                </div>
              </label>

              <label class="category-radio-card {{ $selectedCategory === 'Bisnis' ? 'active-biz' : '' }}" id="cardCategoryBiz">
                <input
                  type="radio"
                  name="category"
                  value="Bisnis"
                  {{ $selectedCategory === 'Bisnis' ? 'checked' : '' }}
                  onchange="updateEventSummary()"
                  required
                >
                <div>
                  <strong style="color: var(--business); display: block; font-size: 0.9rem;">Bisnis</strong>
                  <span style="font-size: 0.775rem; color: var(--slate-500);">Startup, Valuasi, B2B Sales, & Finansial</span>
                </div>
              </label>
            </div>
            @error('category')
              <div class="form-error">{{ $message }}</div>
            @enderror
          </div>

          <!-- Durasi Sesi & Total Sesi -->
          <div class="duration-grid" style="margin-bottom: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
              <label for="session_duration" class="form-label">
                Standar Durasi per Sesi <span class="required">*</span>
              </label>
              <div class="input-with-unit">
                <input
                  type="number"
                  id="session_duration"
                  name="session_duration"
                  class="form-control @error('session_duration') is-invalid @enderror"
                  min="1"
                  max="65535"
                  value="{{ old('session_duration', 60) }}"
                  required
                  oninput="updateEventSummary()"
                >
                <span class="unit-label">Menit</span>
              </div>
              <div class="form-help">Durasi rata-rata pelaksanaan tiap sesi kegiatan.</div>
              @error('session_duration')
                <div class="form-error">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group" style="margin-bottom: 0;">
              <label for="total_sessions" class="form-label">
                Total Sesi <span class="required">*</span>
              </label>
              <div class="input-with-unit">
                <input
                  type="number"
                  id="total_sessions"
                  name="total_sessions"
                  class="form-control @error('total_sessions') is-invalid @enderror"
                  min="1"
                  max="255"
                  value="{{ old('total_sessions', 1) }}"
                  required
                  oninput="updateEventSummary()"
                >
                <span class="unit-label">Sesi</span>
              </div>
              <div class="form-help">Jumlah total sesi / modul dalam event ini.</div>
              @error('total_sessions')
                <div class="form-error">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Status Publikasi -->
          <div class="form-group" style="margin-bottom: 0;">
            <label for="status" class="form-label">Status Publikasi</label>
            <select
              id="status"
              name="status"
              class="form-control @error('status') is-invalid @enderror"
              onchange="updateEventSummary()"
            >
              <option value="Draft" {{ $selectedStatus === 'Draft' ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
              <option value="Published" {{ $selectedStatus === 'Published' ? 'selected' : '' }}>Published (Publikasikan Langsung)</option>
              <option value="Archived" {{ $selectedStatus === 'Archived' ? 'selected' : '' }}>Archived (Arsipkan)</option>
            </select>
            <div class="form-help">Status menentukan apakah event siap dibuka untuk registrasi.</div>
            @error('status')
              <div class="form-error">{{ $message }}</div>
            @enderror
          </div>

          @if (auth()->user()->isAdmin())
            <!-- Pemilik Event (khusus Admin) -->
            <div class="form-group" style="margin: 20px 0 0;">
              <label for="user_id" class="form-label">Pemilik Event</label>
              <select id="user_id" name="user_id" class="form-control @error('user_id') is-invalid @enderror">
                @foreach ($owners as $owner)
                  <option value="{{ $owner->id }}" @selected(old('user_id', auth()->id()) == $owner->id)>{{ $owner->name }} ({{ $owner->role }})</option>
                @endforeach
              </select>
              <div class="form-help">Staff hanya dapat mengakses event miliknya sendiri. Admin dapat mengakses semua event.</div>
              @error('user_id')
                <div class="form-error">{{ $message }}</div>
              @enderror
            </div>
          @endif
        </div>

        <!-- 2. Card Deskripsi Event -->
        <div class="form-card">
          <h3 class="form-card-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--primary);">
              <line x1="21" y1="10" x2="3" y2="10"></line>
              <line x1="21" y1="6" x2="3" y2="6"></line>
              <line x1="21" y1="14" x2="3" y2="14"></line>
              <line x1="21" y1="18" x2="3" y2="18"></line>
            </svg>
            2. Deskripsi & Latar Belakang Event
          </h3>
          <p class="form-card-subtitle">Uraian mengenai tujuan pembelajaran, target peserta, dan kompetensi yang akan dicapai.</p>

          <div class="form-group" style="margin-bottom: 0;">
            <label for="description" class="form-label">
              Deskripsi Lengkap <span class="required">*</span>
            </label>
            <textarea
              id="description"
              name="description"
              class="form-control @error('description') is-invalid @enderror"
              rows="5"
              placeholder="Jelaskan secara mendalam mengenai latar belakang diadakannya event ini, materi yang akan dipelajari, dan hasil akhir kegiatan..."
              required
            >{{ old('description') }}</textarea>
            @error('description')
              <div class="form-error">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Ringkasan & Tombol Aksi (Sticky Sidebar) -->
      <div class="form-side-col">
        <div class="summary-box">
          <h4 class="summary-title">Ringkasan Konfigurasi Event</h4>

          <ul class="summary-list">
            <li>
              <span>Kode Event</span>
              <span id="sumCode" style="font-family: monospace;">{{ old('event_code') ?: '-' }}</span>
            </li>
            <li>
              <span>Kategori Bidang</span>
              <span id="sumCategory" style="color: {{ $selectedCategory === 'Teknologi' ? 'var(--tech)' : 'var(--business)' }};">{{ $selectedCategory }}</span>
            </li>
            <li>
              <span>Jumlah Sesi</span>
              <span id="sumTotalSessions">{{ old('total_sessions', 1) }} Sesi</span>
            </li>
            <li>
              <span>Durasi per Sesi</span>
              <span id="sumSessionDuration">{{ old('session_duration', 60) }} Menit</span>
            </li>
            <li>
              <span>Total Estimasi Waktu</span>
              <span id="sumTotalDuration">{{ (int) old('session_duration', 60) * (int) old('total_sessions', 1) }} Menit</span>
            </li>
            <li>
              <span>Status Publikasi</span>
              <span id="sumStatus">{{ $selectedStatus }}</span>
            </li>
          </ul>

          <div style="background-color: var(--slate-50); border: 1px solid var(--slate-200); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px;">
            <div style="font-size: 0.75rem; color: var(--slate-500); margin-bottom: 4px; font-weight: 600;">PREVIEW JUDUL:</div>
            <div id="sumTitle" style="font-size: 0.85rem; font-weight: 600; color: var(--slate-800); word-break: break-word;">
              {{ old('title') ?: '(Belum diisi)' }}
            </div>
          </div>

          <div class="summary-actions">
            <button type="submit" class="btn btn-primary">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                <polyline points="7 3 7 8 15 8"></polyline>
              </svg>
              <span>Simpan Master Event</span>
            </button>

            <a href="{{ route('events.index') }}" class="btn btn-secondary">
              <span>Batalkan & Kembali ke menu</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  function highlightSelectedCategory(selectedValue) {
    const techCard = document.getElementById('cardCategoryTech');
    const bizCard = document.getElementById('cardCategoryBiz');
    if (!techCard || !bizCard) return;

    if (selectedValue === 'Teknologi') {
      techCard.classList.add('active-tech');
      bizCard.classList.remove('active-biz');
    } else {
      bizCard.classList.add('active-biz');
      techCard.classList.remove('active-tech');
    }
  }

  function updateEventSummary() {
    const codeInput = document.getElementById('event_code');
    const titleInput = document.getElementById('title');
    const durationInput = document.getElementById('session_duration');
    const sessionsInput = document.getElementById('total_sessions');
    const statusInput = document.getElementById('status');
    const checkedCat = document.querySelector('input[name="category"]:checked');

    document.getElementById('sumCode').textContent = codeInput?.value.trim() || '-';
    document.getElementById('sumTitle').textContent = titleInput?.value.trim() || '(Belum diisi)';

    if (checkedCat) {
      const sumCat = document.getElementById('sumCategory');
      sumCat.textContent = checkedCat.value;
      sumCat.style.color = checkedCat.value === 'Teknologi' ? 'var(--tech)' : 'var(--business)';
      highlightSelectedCategory(checkedCat.value);
    }

    const dur = parseInt(durationInput?.value) || 0;
    const sess = parseInt(sessionsInput?.value) || 0;
    const totalMinutes = dur * sess;
    const hours = (totalMinutes / 60).toFixed(1);

    document.getElementById('sumSessionDuration').textContent = `${dur} Menit`;
    document.getElementById('sumTotalSessions').textContent = `${sess} Sesi`;
    document.getElementById('sumTotalDuration').textContent = `${totalMinutes} Menit (~${hours} Jam)`;

    if (statusInput) {
      document.getElementById('sumStatus').textContent = statusInput.value;
    }
  }

  document.addEventListener('DOMContentLoaded', updateEventSummary);
</script>
@endpush
