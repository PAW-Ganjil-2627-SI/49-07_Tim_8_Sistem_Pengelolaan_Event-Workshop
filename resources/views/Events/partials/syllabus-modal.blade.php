<div class="modal-overlay" id="syllabusDetailModal">
  <div class="modal-container">
    <div class="modal-header">
      <div class="modal-heading">
        <h3 class="modal-title">Rincian Event & Silabus Materi</h3>
        <div id="modalEventCategory"></div>
      </div>
      <button type="button" class="modal-close" onclick="closeModal('syllabusDetailModal')" title="Tutup">&times;</button>
    </div>

    <div class="modal-body">
      <div id="modalEventCode" class="modal-code"></div>
      <h2 id="modalEventTitle" class="modal-event-title"></h2>
      <p id="modalEventDesc" class="modal-desc"></p>

      <div class="modal-meta">
        <div>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
          Alokasi Waktu: <strong id="modalEventDuration"></strong>
        </div>
        <div>Total Sesi: <strong id="modalEventSessions"></strong></div>
      </div>

      <h4 class="modal-section-title">Struktur Kurikulum / Silabus Sesi:</h4>
      <div class="syllabus-timeline" id="modalTimeline"></div>
    </div>

    <div class="modal-footer">
      <div class="modal-links">
        <a href="#" id="modalEditLink" class="btn btn-secondary btn-sm">Edit Event</a>
        <a href="#" id="modalSyllabusesLink" class="btn btn-primary btn-sm">Kelola Silabus</a>
      </div>
      <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal('syllabusDetailModal')">Tutup</button>
    </div>
  </div>
</div>