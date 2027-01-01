// window.eventsDataMap diisi dari index.blade.php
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
  const event = window.eventsDataMap[eventId];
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
    timelineContainer.innerHTML = `<p class="timeline-empty">Belum ada materi silabus yang ditambahkan untuk event ini.</p>`;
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